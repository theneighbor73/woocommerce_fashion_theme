# Agent Toolkit

This document lists tools and capabilities approved for use throughout the project, when to use them, and the permissions or limits that apply. These approvals are project-wide; they do not depend on which task introduced the tool.

- If an approved tool or capability fails, is unavailable, or returns an access error, report the tool and error to the owner so its setup or access can be resolved. Do not silently work around the failure by using a restricted path or an unapproved substitute.
- Use the command instructions below for the environment where the agent is running. Commands run directly in WSL do not need a `wsl.exe` bridge. If an operation must be launched from Windows into Ubuntu WSL, get the project owner's approval before each run.

## Browser research

- Use the side tab or Playwright MCP to inspect public reference sites at compact, medium, and expanded widths. Playwright reference-site inspection is read-only; do not sign in or change data on those sites. Use the local site and the live-site browser rules below for Alice frontend checks.
- Treat reference-site observations as research evidence, not Alice specifications. If no inspiration URLs are provided, research current UX conventions and relevant examples online; include links, concise findings, and why a pattern may suit Alice.
- Figma subscription or Figma MCP is not required or assumed available.
- The localhost storefront is the working visual draft. Keep research and implementation evidence in the active temporary sprint record only while it supports an unresolved choice or finding.

## Project media and icon assets

Use only project-owner-provided assets, as supplied. The current inventory is in [Media Asset Inventory](docs/media-assets.md). Do not create, generate, draw, source, download, crop, resize, compress, convert, or otherwise edit media files. If needed media assets (eg. images, videos, svg icons, etc.) are not currently available, flag the project owner to provide them instead of creating media assets independently.

- Use native blocks and CSS to control media presentation.
- Record supplied source and license details before shipping theme-bundled media.

## Live-site browser inspection

- Use the frontend sprint’s dedicated Docker WordPress preview URL for live frontend checks; start and verify it with the worktree preview helper below. Port `8080` is the existing shared site, not the default for sprint review. Use Playwright MCP for quick localhost testing, including UX/UI review, layout and responsive checks, and interaction states. The AWS-hosted site is for the owner's own remote/device checks; agent audits do not need to visit it.
- Reserve taking over the authorized browser for debugging that needs direct DevTools or browser interaction, device/browser emulation controls, or final rendered frontend testing of a completed UI slice. Review major completed UI slices by default; review small changes when the risk warrants it or the owner requests it. The owner operates authenticated Site Editor controls for merchant editing sprints.
- When browser takeover is needed, use DevTools details such as network events to verify resource request status/completion, then inspect visible behavior at relevant widths. Review network completion where appropriate for the task.
- Playwright MCP is approved for localhost frontend inspection with an isolated, visible Chromium-based browser session. The Windows Codex server uses @playwright/mcp@0.0.86 through npx.cmd; Node.js 20+ is required. Store only evidence needed for active decisions with the temporary record under `docs/frontend/sprints/`; remove it after closeout. Keep browser profiles/auth state out of Git. Use the Alice UX/UI audit skill for proportionate rendered review.
- In WSL, the separate Codex MCP configuration uses `npx -y @playwright/mcp@0.0.86` with `--executable-path /home/theneighbor73/.cache/ms-playwright/chromium-1194/chrome-linux/chrome`. Its `LD_LIBRARY_PATH` points to `/home/theneighbor73/.local/share/playwright-linux-libs/usr/lib/x86_64-linux-gnu` for user-installed Chromium dependencies. Check `codex mcp list` in the same environment as the chat. A listed server confirms registration, not that its browser can launch; verify by calling `browser_navigate` on the sprint’s verified preview URL. The default MCP browser launch seeks Google Chrome at `/opt/google/chrome/chrome`, which is absent in this WSL environment. Keep the executable path current if the Playwright browser revision changes.
- Agents should find the `playwright` MCP tools in the chat's available tools and call them directly for navigation, resizing, snapshots, interaction and DOM checks. If the tools are absent from that chat, inspect the WSL `codex mcp list` entry and start a new chat in the same environment so the tool catalog can refresh. Do not claim an audit passed from registration alone. If browser launch fails, report the exact MCP error and use the configured executable path above; do not switch to TinyFish for localhost testing.
- If a WSL chat has no Playwright tools, or its registered server cannot launch because another chat holds the shared browser profile, use the approved local MCP bridge at `.agents/skills/alice-uxui-audit/scripts/playwright-mcp-bridge.py`. It starts the same pinned server with `--isolated`, giving the call its own in-memory browser profile, then sends MCP `initialize`, `notifications/initialized`, and `tools/call`. Run from the theme root, substituting the assigned sprint port (8081 below), for example: `python3 .agents/skills/alice-uxui-audit/scripts/playwright-mcp-bridge.py --actions '[{"name":"browser_navigate","arguments":{"url":"http://localhost:8081/"}}]'`. Pass several action objects in the same JSON array to keep one browser session for navigation, resizing, DOM evaluation and screenshots. Use `--output-dir` for temporary MCP artifacts; keep only evidence needed in the active sprint record. A successful call returns the page URL/title and `isError` is absent. The bridge exits nonzero on an MCP error. This fallback works within the current chat without closing another session's browser.

- Do not use TinyFish for live-site verification.
- Merchant editing sprints use the isolated Site Editor preview described below. Agree with the owner on the control path and representative values, then give them that preview's editor URL to save the choices. The agent inspects saved values without changing them and verifies the frontend on the same port. The owner checks native reset and reapplies the review choices; record an unreported reset or editor behavior as unverified. For owner-requested editor debugging only, the development login is in the root `.env.local` as `EDITOR_LOG_IN_USER` and `EDITOR_LOG_IN_PASSWORD`; read it without printing credentials or committing browser state.
- For checkout review, use a non-production payment gateway; do not run test purchases through a production gateway.

### Playwright profile contention across chats

The error `Browser is already in use for .../mcp-chrome-...` means two Playwright MCP servers tried to use the same browser profile. It does not establish that Docker or `http://localhost:8080/` is down. First, verify the sprint’s assigned site independently with `curl -I --max-time 5 "$ALICE_PREVIEW_URL/"` in an environment that can reach the host. If a restricted shell refuses the connection, repeat the check through the approved host access path before diagnosing the site. Then use the isolated bridge above and continue the review; its `--isolated` mode was verified to navigate localhost while the normal MCP browser was active.

If the owner asks to release the older session's browser, inspect before terminating anything: `pgrep -af 'playwright-mcp|@playwright/mcp'` lists server candidates, and `ps -eo pid,ppid,etime,args | rg 'playwright-mcp|mcp-chrome-'` shows parent/child relationships and the Chrome `--user-data-dir`. Match that directory to the profile path in the error. Identify which server belongs to the current chat and which older process holds the profile. Send `kill -TERM` only to the verified older Chrome and MCP process tree; never use a blanket `pkill`, remove profile files, or terminate a session that may still be doing work. If ownership is unclear, leave those processes alone and use the isolated bridge. Confirm any targeted processes exited, then retry `browser_navigate` on the sprint’s preview URL. In the 2026-12-05 recovery, an older MCP server held the shared profile; terminating that server and its Chrome process let the current chat navigate successfully.

For routine switching between independent chats, the owner can add `--isolated` to the WSL Playwright MCP launch arguments and restart the MCP connection. As checked on 2026-12-05, the WSL registration does not include it. Isolated sessions do not persist a browser profile to disk; use an explicitly managed storage state only when an authorized review needs login state.

## WordPress runtime and WP-CLI

- **Approval:** Get the project owner's approval before every WP-CLI command, regardless of whether the agent is running in Windows or WSL/Linux.
- **When running in Windows:** Invoke WP-CLI through `wsl.exe` from the Docker Compose directory configured by `DOCKER_COMPILE_DIR` in the root `.env.local`. Use that directory only to reach the `wpcli` service (for example, `docker compose run --rm wpcli wp --info`).
- **When running in WSL/Linux:** After approval, invoke WP-CLI with `docker exec wp_woocommerce-wpcli-1 <wp-cli arguments>` (for example, `docker exec wp_woocommerce-wpcli-1 wp --info`). Do not use `docker compose run`, `wsl.exe`, a TCP Docker endpoint, or another container/access path for WP-CLI.
- Limit WP-CLI to targeted, theme-related checks and read-only database queries. Do not dump the database, query customer/order data, or make database, site-setting, or Docker configuration changes without separate authorization.
- Do not browse or edit the surrounding WordPress installation, Docker configuration, database files, or other plugins/themes. The dedicated preview procedure below is a narrow exception: agents may inspect Docker runtime metadata in memory and create/manage their own preview containers and local runtime files. It does not authorize reading credential-bearing configuration files, changing shared containers/configuration, or editing the shared installation or data. Do not request or store database credentials or inspect credential-bearing configuration files.
- If Redis prevents a read-only WP-CLI query from bootstrapping, the documented one-invocation workaround is `wp --exec='define("WP_REDIS_DISABLED", true);' <command>`. Do not change persistent Redis or WordPress settings as a workaround.
- The documented local CLI versions are environment details, not the project's minimum supported versions; use the compatibility baseline in Technical Constraints for support decisions.

## Local PHP and debug diagnostics

- **When running in Windows:** Run PHP lint on changed PHP files when relevant, using `PHP_EXECUTABLE` from the root `.env.local`.
- **When running in WSL/Linux:** Use the installed Linux `php` command (`php -l <file>`) for changed PHP files; for a theme-wide syntax pass, use `find . -type f -name '*.php' -not -path './.git/*' -print0 | xargs -0 -r php -l`. If the Linux PHP executable or check is unavailable or fails to launch, report that clearly.
- `debug.log` is available in this workspace root directory and granted read access for troubleshooting when relevant. Read only the excerpts needed for the task; do not expose secrets or personal data.

## Lint, build, accessibility, and performance tools

- Run relevant existing lint, build, and validation checks by default; report exactly what ran and the result. Do not create a new test suite without approval.
- Run existing lint, build, and validation commands when relevant; report which commands ran and their results. The project docs specify PHP lint setup but do not name the other exact commands.
- Review theme-authored UI against WCAG 2.2 AA and check for styling regressions in native WordPress/WooCommerce controls. Use broad accessibility and WordPress Theme Check passes at meaningful milestones or pre-release.
- No specific performance measurement tool is mandated. When measuring Core Web Vitals on the controlled reference store, record the host, catalog/media fixture, browser, and active plugins. Label lab measurements provisional when field data is unavailable.
- Starter CI must be configured and verified before parallel implementation begins. Read the [Alice Git workflow](.agents/skills/alice-git-workflow/SKILL.md) for the readiness gate and required checks. GitHub setup is a separate task; report missing CI accurately until it is available.

## Git and release

- **When running in Windows:** Run Git checks inside WSL by invoking `wsl.exe`; do not run them from the Windows shell. Use `GIT_DIR` in the root `.env.local` as the source of truth for the repository location, translating its Windows UNC path to the corresponding WSL path when building the command. Get the project owner's approval before each command launched into WSL.
- **When running in WSL/Linux:** Run Git commands directly in the checked-out repository (for example, `git status --short`, `git diff`, and `git diff --check`).
- Follow [Alice Git workflow](.agents/skills/alice-git-workflow/SKILL.md) for reservations, worktrees, commits, pushes, and PRs. Agents commit and push task branches within agreed scope without repeated permission. After owner acceptance, commit and push documentation closeout to the same PR; obtain separate final merge authorization. Preserve working commits with merge commits. Never force-push or push directly to `dev` or `main`.

## Previewing a task worktree

Every frontend sprint prepares its own WordPress web container and stable localhost port before self-review or owner handoff. Merchant editing sprints use `--isolated-db` to clone the development database and uploads into preview-owned Docker volumes. Do this automatically; give the owner the editor link for setup and keep their saved choices in place for frontend review. Use the current helper from the workflow checkout if an older sprint worktree does not contain it yet.

From a checkout containing the helper:

```bash
python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py start /absolute/path/to/sprint/alice
python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py start /absolute/path/to/merchant-sprint/alice --isolated-db
python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py status
```

`start` returns the URL, container, worktree, current branch/commit, dirty state, and readiness. Use that URL in browser tools and set `ALICE_PREVIEW_URL` to it for the curl diagnostic above. It validates the repository, mounts the selected theme read-only, verifies the Docker mount and loopback port, and waits for a successful homepage response on that URL. Repeated starts reuse the existing container and port; a stopped environment is recreated on its registered port. `status /absolute/path/to/sprint/alice` inspects one environment. If readiness fails, report it and fix the owning preview before requesting review; do not substitute another worktree’s URL.

### Protect the original site on port 8080

Port `8080` is the owner's original WordPress site, served by `wp_woocommerce-wordpress-1`. It must use the original theme under the shared WordPress root bind (`/home/theneighbor73/wp_woocommerce/wordpress` → `/var/www/html`). Never switch this container to a sprint worktree, including with a legacy Compose mount override. Use the dedicated helper and its assigned port instead.

Before starting a dedicated preview from the original container, and before deleting any sprint worktree, inspect the original container's mounts. After stopping the sprint preview, check that no running **or stopped** container still mounts the worktree or a path inside it. A stopped container can still retain a bind mount and fail at the next restart. Do not treat successful preview cleanup as proof that the worktree is safe to remove.

Run these read-only checks in WSL:

```bash
docker inspect --format '{{range .Mounts}}{{println .Source .Destination}}{{end}}' wp_woocommerce-wordpress-1
curl --silent --show-error --max-time 10 --output /dev/null --write-out '%{http_code}\n' http://localhost:8080/
```

The WordPress root bind should be the original folder above, with no additional mount at or inside the active theme directory (now `/var/www/html/wp-content/themes/linciel` after local migration). The dedicated preview helper derives the theme mount from the primary Git checkout, not the task worktree name; use the latest helper from local `dev` for older worktrees. Existing isolated databases retain their registered theme slug so saved Site Editor customizations are preserved. Confirm the actual storefront returns HTTP 200, not a setup or error page. If the mount is wrong, 8080 is unhealthy, or a container still references the worktree, preserve the worktree and report the blocker. Recheck the storefront after cleanup.

Restoring the shared site is separate from normal preview cleanup and needs owner approval. If the original container has a stale sprint mount, use the original Compose file with **no preview override**. From the shared WordPress Compose directory in WSL, recreate only the original web service:

```bash
docker compose -p wp_woocommerce -f docker-compose.yml up -d --no-deps --no-build --pull never --force-recreate wordpress
```

Leave the database, Redis, uploads, and other previews alone. Do not use `docker compose down`, volume deletion, or prune for this recovery. Verify the original mount and storefront before resuming cleanup.

### How dedicated previews work

The helper reuses the exact running image, root WordPress bind mount, database connection environment, and Docker network from `wp_woocommerce-wordpress-1` (`--source-container` can explicitly select another approved source). Credentials are passed in process memory without printing them or saving them in project files. Shared services must already be running. It skips image initialization and mounts the shared installation read-only; it never starts, recreates, stops, or changes the source container, database, Redis, or shared volumes.

Ports are allocated from 8081–8180 and bound to `127.0.0.1`. A lock and registry under `~/.codex/alice-previews/` serialize allocation and retain each worktree’s port. Occupied ports are skipped for new registrations; an existing registration never silently moves. Preview containers are labeled by worktree and identity; ownership, theme mount, and port mismatches block changes. Do not edit the registry manually. Runtime PHP/INI snapshots also live outside Git; after a helper bootstrap change, stop/start the owning preview to refresh its snapshot.

The container-local PHP bootstrap overrides URL options before WordPress initializes, rebases saved absolute `http://localhost:8080` URLs in HTML/JSON responses, separates PHP/WordPress cookies and PHP session storage, disables persistent cache loading and preview-triggered cron, and disables automatic core updates. It does not alter the shared wp-config.php. Standard previews share the development database and uploads; use them only for storefront review, with no Site Editor, checkout, settings, or content changes. An `--isolated-db` preview clones the development database and uploads once into preview-owned Docker resources. Use its Site Editor to test merchant changes against the worktree, then restore test values. Its WordPress files and theme mount remain read-only, while its uploads are writable for merchant font tests. Do not run WP-CLI through either preview; existing WP-CLI approvals still apply. The bootstrap enables WordPress theme development mode so each preview discovers block patterns from its mounted checkout. Restart an existing preview to pick up an updated bootstrap.

Use Playwright MCP or the isolated bridge against the assigned URL. Verify representative routes, navigation/redirects, and assets remain on that port and that the rendered result matches the owning worktree. Record the preview URL and relevant page links alongside branch, commit, uncommitted changes, viewport, coverage, and gaps in the owning issue and active sprint record; mirror the review link in the tracker. Keep previews running across owner review and chat handoffs. Containers restart automatically with Docker unless explicitly stopped. Never switch or restore another sprint’s preview mount.

To temporarily stop only the owning preview, preserving its assigned port:

```bash
python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py stop /absolute/path/to/sprint/alice
```

After authorized integration and verification, before removing the completed sprint’s worktree, release only its preview registration and runtime files:

```bash
python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py stop /absolute/path/to/completed-sprint/alice --forget
```

The helper removes only its verified container. For an isolated merchant preview, `stop --forget` also removes its owned database container, database volume, and uploads volume. No shared volume is removed. Keep the preview and its test data through owner review. Once an approved merge is verified, automatically record necessary test settings and clean up the sprint preview, worktree and merged branch. Merge approval includes this cleanup and requires no separate confirmation. Routine preview lifecycle operations within an authorized sprint require no repeated permission. Preserve other running previews and report blocked cleanup. Follow the [port 8080 safety checks](#protect-the-original-site-on-port-8080) before removing the worktree. If a legacy mount is discovered, preserve the worktree until the owner authorizes recovery and the original site is verified.
