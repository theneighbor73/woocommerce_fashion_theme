#!/usr/bin/env python3
"""Call the configured local Playwright MCP server when chat tools are absent."""

import argparse
import json
import os
from pathlib import Path
import select
import subprocess
import sys
import time


def receive(process, request_id, timeout=30):
    deadline = time.monotonic() + timeout
    while time.monotonic() < deadline:
        ready, _, _ = select.select([process.stdout], [], [], 0.5)
        if not ready:
            if process.poll() is not None:
                raise RuntimeError("Playwright MCP exited before responding")
            continue
        line = process.stdout.readline()
        if not line:
            raise RuntimeError("Playwright MCP closed stdout")
        try:
            response = json.loads(line)
        except json.JSONDecodeError:
            continue
        if response.get("id") == request_id:
            return response
    raise TimeoutError(f"Playwright MCP did not respond to request {request_id}")


def send(process, payload):
    process.stdin.write(json.dumps(payload) + "\n")
    process.stdin.flush()


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--actions", required=True, help="JSON array of MCP tool calls: name and arguments")
    parser.add_argument("--output-dir", default="/tmp/alice-playwright-mcp", help="MCP artifact directory")
    args = parser.parse_args()
    actions = json.loads(args.actions)
    if not isinstance(actions, list) or not all(isinstance(x, dict) and "name" in x for x in actions):
        parser.error("--actions must be an array of objects with name and optional arguments")

    browser = sorted(Path.home().glob(".cache/ms-playwright/chromium-*/chrome-linux/chrome"))
    if not browser:
        parser.error("Playwright Chromium executable is missing; install the Linux browser first")
    library_dir = Path.home() / ".local/share/playwright-linux-libs/usr/lib/x86_64-linux-gnu"
    env = os.environ.copy()
    env["LD_LIBRARY_PATH"] = str(library_dir) + (":" + env["LD_LIBRARY_PATH"] if env.get("LD_LIBRARY_PATH") else "")
    Path(args.output_dir).mkdir(parents=True, exist_ok=True)
    command = ["npx", "-y", "@playwright/mcp@0.0.86", "--isolated", "--executable-path", str(browser[-1]), "--output-dir", args.output_dir]
    process = subprocess.Popen(command, stdin=subprocess.PIPE, stdout=subprocess.PIPE, stderr=subprocess.DEVNULL, text=True, env=env)
    try:
        send(process, {"jsonrpc": "2.0", "id": 1, "method": "initialize", "params": {"protocolVersion": "2025-03-26", "capabilities": {}, "clientInfo": {"name": "alice-playwright-bridge", "version": "1"}}})
        response = receive(process, 1)
        if "error" in response:
            raise RuntimeError(response["error"])
        send(process, {"jsonrpc": "2.0", "method": "notifications/initialized"})
        for index, action in enumerate(actions, start=2):
            send(process, {"jsonrpc": "2.0", "id": index, "method": "tools/call", "params": {"name": action["name"], "arguments": action.get("arguments", {})}})
            result = receive(process, index, timeout=60)
            print(json.dumps({"tool": action["name"], "response": result}, ensure_ascii=False))
            if "error" in result or result.get("result", {}).get("isError"):
                return 1
    finally:
        process.terminate()
        try:
            process.wait(timeout=5)
        except subprocess.TimeoutExpired:
            process.kill()
    return 0


if __name__ == "__main__":
    sys.exit(main())
