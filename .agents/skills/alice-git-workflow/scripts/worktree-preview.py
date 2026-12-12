#!/usr/bin/env python3
"""Manage dedicated Alice WordPress web previews; never modify shared services/data."""

import argparse
import fcntl
import hashlib
import json
import os
import re
from pathlib import Path
import shutil
import socket
import subprocess
import sys
import time
import urllib.error
import urllib.request

STATE_ROOT = Path.home() / '.codex' / 'alice-previews'
OWNER = 'dev.alice.preview'
THEME_TARGET = '/var/www/html/wp-content/themes/alice'
BOOTSTRAP = Path(__file__).with_name('preview-bootstrap.php')


def command(args, *, env=None, missing=False):
    result = subprocess.run(args, capture_output=True, text=True, env=env)
    if result.returncode and not missing:
        # Never relay Docker output: source inspection/environment may contain secrets.
        raise RuntimeError(f'{args[0]} {args[1]} failed (exit {result.returncode}); no resources from other previews were changed')
    return result


def inspect(name):
    result = command(['docker', 'container', 'inspect', name], missing=True)
    if result.returncode:
        # Distinguish a missing container from an unavailable Docker daemon.
        command(['docker', 'info', '--format', '{{.ServerVersion}}'])
        if 'No such' in result.stderr:
            return None
        raise RuntimeError('Docker inspection failed; check Docker access')
    return json.loads(result.stdout)[0]


def git(tree, *args):
    return command(['git', '-C', str(tree), *args]).stdout.strip()


def validate_tree(tree):
    if git(tree, 'rev-parse', '--show-toplevel') != str(tree):
        raise RuntimeError('Specify the Alice worktree root')
    own_root = BOOTSTRAP.parents[4]
    if git(tree, 'rev-parse', '--path-format=absolute', '--git-common-dir') != git(own_root, 'rev-parse', '--path-format=absolute', '--git-common-dir'):
        raise RuntimeError('The worktree must belong to this Alice repository')
    if not (tree / 'theme.json').is_file():
        raise RuntimeError('Alice theme.json is missing')


def save(records):
    temporary = STATE_ROOT / 'state.tmp'
    temporary.write_text(json.dumps(records, indent=2) + '\n')
    temporary.replace(STATE_ROOT / 'state.json')


def owned(container, record):
    labels = container['Config'].get('Labels') or {}
    if labels.get(OWNER) != record['id'] or labels.get(OWNER + '.worktree') != record['worktree']:
        raise RuntimeError('Container ownership mismatch; refusing to change it')
    mounts = {m['Destination']: m for m in container['Mounts']}
    mount = mounts.get(THEME_TARGET, {})
    if mount.get('Source') != record['worktree'] or mount.get('RW') is not False:
        raise RuntimeError('Preview theme mount differs from its registered read-only worktree')
    if container['HostConfig']['PortBindings'].get('80/tcp') != [{'HostIp': '127.0.0.1', 'HostPort': str(record['port'])}]:
        raise RuntimeError('Preview port differs from its registration')


def available_port(records):
    reserved = {r['port'] for r in records.values()}
    for port in range(8081, 8181):
        if port in reserved:
            continue
        with socket.socket() as listener:
            try:
                listener.bind(('127.0.0.1', port))
            except OSError:
                continue
            return port
    raise RuntimeError('No free preview port in 8081–8180; preserve existing previews')


def healthy(record, wait=False):
    deadline = time.monotonic() + (30 if wait else 0)
    while True:
        try:
            with urllib.request.urlopen(record['url'] + '/', timeout=3) as response:
                if response.status == 200 and response.url.rstrip('/') == record['url']:
                    return True
        except (OSError, urllib.error.URLError):
            pass
        if time.monotonic() >= deadline:
            return False
        time.sleep(1)


def describe(record):
    container = inspect(record['container'])
    result = dict(record)
    result['running'] = bool(container and container['State']['Running'])
    if container:
        owned(container, record)
    result['ready'] = result['running'] and healthy(record)
    tree = Path(record['worktree'])
    if tree.exists():
        result.update(branch=git(tree, 'branch', '--show-current'), commit=git(tree, 'rev-parse', 'HEAD'), dirty=bool(git(tree, 'status', '--porcelain')))
    return result


def start(record, source_name):
    container = inspect(record['container'])
    if container:
        owned(container, record)
        if not container['State']['Running']:
            command(['docker', 'start', record['container']])
    else:
        source = inspect(source_name)
        if not source or not source['State']['Running']:
            raise RuntimeError('The existing shared WordPress container must be running')
        networks = list(source['NetworkSettings']['Networks'])
        roots = [m for m in source['Mounts'] if m['Destination'] == '/var/www/html' and m['Type'] == 'bind']
        if len(networks) != 1 or len(roots) != 1:
            raise RuntimeError('Expected one shared WordPress bind root and network; refusing an ambiguous runtime')
        runtime = STATE_ROOT / record['id']
        runtime.mkdir(mode=0o700, exist_ok=True)
        shutil.copyfile(BOOTSTRAP, runtime / 'bootstrap.php')
        (runtime / 'preview.ini').write_text('auto_prepend_file=/opt/alice-preview/bootstrap.php\nsession.save_path=/tmp\n')
        for file in runtime.iterdir():
            file.chmod(0o644)
        environment = os.environ.copy()
        inherited = dict(item.split('=', 1) for item in source['Config']['Env'])
        inherited.update(ALICE_PREVIEW_URL=record['url'], ALICE_PREVIEW_ID=record['id'], ALICE_PREVIEW_SOURCE_URL='http://localhost:8080')
        environment.update(inherited)
        args = ['docker', 'create', '--name', record['container'], '--label', f'{OWNER}={record["id"]}', '--label', f'{OWNER}.worktree={record["worktree"]}', '--network', networks[0], '--publish', f'127.0.0.1:{record["port"]}:80', '--restart', 'unless-stopped', '--entrypoint', 'apache2-foreground']
        branch = git(Path(record['worktree']), 'branch', '--show-current')
        issue = re.match(r'codex/(\d+)-', branch)
        if issue:
            args += ['--label', f'{OWNER}.issue={issue[1]}']
        for key in inherited:
            args += ['--env', key]  # Values travel in subprocess environment, never CLI arguments/files.
        for source_path, destination in [(roots[0]['Source'], '/var/www/html'), (record['worktree'], THEME_TARGET), (str(runtime / 'bootstrap.php'), '/opt/alice-preview/bootstrap.php'), (str(runtime / 'preview.ini'), '/usr/local/etc/php/conf.d/zz-alice-preview.ini')]:
            if ',' in source_path:
                raise RuntimeError('Docker bind source paths containing commas are unsupported')
            args += ['--mount', f'type=bind,src={source_path},dst={destination},readonly']
        # Reuse the exact installed image; skip the image entrypoint's copying/chowning.
        args.append(source['Image'])
        command(args, env=environment)
        command(['docker', 'start', record['container']])
    owned(inspect(record['container']), record)
    if not healthy(record, wait=True):
        raise RuntimeError('Preview did not become ready on its assigned URL; registration retained for retry/status')


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('action', choices=['start', 'status', 'stop'])
    parser.add_argument('worktree', nargs='?', help='Absolute or relative Alice worktree root; status without a path lists all')
    parser.add_argument('--source-container', default='wp_woocommerce-wordpress-1', help='Existing WordPress runtime (start only)')
    parser.add_argument('--forget', action='store_true', help='Release registration and runtime files after stop (completed sprint only)')
    args = parser.parse_args()
    if not args.worktree and args.action != 'status':
        parser.error('start and stop require a worktree path')
    if args.forget and args.action != 'stop':
        parser.error('--forget requires stop')
    STATE_ROOT.mkdir(mode=0o700, parents=True, exist_ok=True)
    with (STATE_ROOT / 'lock').open('a') as lock:
        fcntl.flock(lock, fcntl.LOCK_EX)
        state_file = STATE_ROOT / 'state.json'
        records = json.loads(state_file.read_text()) if state_file.exists() else {}
        if not args.worktree:
            print(json.dumps([describe(r) for r in records.values()], indent=2))
            return
        tree = Path(args.worktree).resolve()
        key = str(tree)
        record = records.get(key)
        if args.action == 'start':
            validate_tree(tree)
            if not record:
                identifier = hashlib.sha256(key.encode()).hexdigest()[:16]
                port = available_port(records)
                record = dict(id=identifier, worktree=key, port=port, url=f'http://localhost:{port}', container=f'alice-preview-{identifier}')
                records[key] = record
                save(records)  # Retain ownership/port even when creation/readiness fails.
            start(record, args.source_container)
        elif args.action == 'stop' and record:
            container = inspect(record['container'])
            if container:
                owned(container, record)
                if container['State']['Running']:
                    command(['docker', 'stop', '--time', '10', record['container']])
                command(['docker', 'rm', record['container']])
            if args.forget:
                runtime = STATE_ROOT / record['id']
                if runtime.exists():
                    shutil.rmtree(runtime)
                del records[key]
                save(records)
                record = None
        print(json.dumps(describe(record) if record else {'worktree': key, 'registered': False}, indent=2))


if __name__ == '__main__':
    try:
        main()
    except (RuntimeError, OSError, ValueError) as error:
        print(f'Preview error: {error}', file=sys.stderr)
        sys.exit(1)
