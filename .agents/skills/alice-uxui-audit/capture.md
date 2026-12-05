# Alice capture defaults

Prefer the configured Playwright MCP visible isolated Chrome session. Use localhost:8080 only. Track Markdown reports in docs/frontend/audits/. Save screenshots in docs/frontend/audits/screenshots/<report-or-run>/ and raw measurement/verification logs in docs/frontend/audits/logs/<report-or-run>/ so all evidence is available in the Linux checkout and committed with its report. Temporary captures may be staged locally, then copy the evidence needed to reproduce findings into these directories. Never store persistent audit evidence in a Windows-only directory; never commit browser profiles, authentication state, or secrets.

For major responsive audits use 320x568, 390x844, 844x390, 768x1024, and 1440x900. Probe immediately below/at/above 600px and 840px where behavior changes. Scale coverage to the change. Record exact size, orientation, input mode and state. Resizing a desktop context is not touch-device emulation; use a touch context/device profile when verifying touch behavior.

Wait for relevant fonts/images and inspect rendered content; network idle or a fixed sleep alone does not prove readiness. Keep natural motion for behavior review and record any reduced-motion or screenshot stabilization. Capture full-page and viewport/detail shots as needed.

Use DOM evaluation for bounds/computed styles and actual keyboard/pointer interactions for behavior. Inspect screenshots visually. Keep profiles and auth state out of Git. Site Editor and purchasing are outside the pilot.

The upstream methods below are alternatives subject to these Alice defaults and toolkit.md. Do not add screenshot dependencies to the theme.
# Capture — getting the screenshots

Three methods, pick by what's installed. All feed the same Analyze phase.

---

## Method A — bundled Playwright script (recommended, generic)

Works against any running web app via a JSON config. No project coupling.

**Requirements**: Node ≥ 18 and Playwright.

```bash
npm i -D playwright           # or: npm i -g playwright
npx playwright install chromium
```

**Run**:

```bash
cp scripts/capture.config.example.json uxui-audit.config.json
# edit uxui-audit.config.json — baseUrl, routes, viewports, (optional) auth
node scripts/capture.mjs uxui-audit.config.json
# → temporary screenshots in ./.uxui-audit-runs/<timestamp>/
# Copy report screenshots to docs/frontend/audits/screenshots/<report-or-run>/ and useful raw logs to docs/frontend/audits/logs/<report-or-run>/ before handoff
```

Config keys:

| key | meaning |
|---|---|
| `baseUrl` *(required)* | the running app, e.g. `http://localhost:3000` |
| `routes[]` | strings (`"/settings"`) or `{ "name", "path" }` objects |
| `viewports[]` | `{ "name", "width", "height" }`; default mobile/tablet/desktop |
| `storageState` | path to a Playwright auth state for gated UIs (see below) |
| `fullPage` | capture below-the-fold (default `true`) |
| `waitMs` | settle delay after load (default `600`) |
| `waitUntil` | goto wait (`networkidle` default; `load`/`domcontentloaded`) |
| `outDir` | parent dir; a timestamped run folder is created inside |

The script keeps going on per-page errors and **keeps the screenshot of a
broken/error page** — a 500 or a login-bounce is itself a finding, not a
capture failure to hide.

### Auth-gated UIs — `storageState`

Generate a logged-in browser state **once**, then reuse it:

```bash
# interactive: log in by hand, state is saved on close
npx playwright codegen --save-storage=storageState.json http://localhost:3000/login
```

Point `"storageState": "./storageState.json"` in the config. Do **not** commit
it (the `.gitignore` already excludes it). Never put real passwords in the
config or the repo.

---

## Method B — Playwright MCP (no script)

If a Playwright MCP server (e.g. `@playwright/mcp`) is connected to your agent,
the agent can navigate and screenshot through MCP tools directly — no Node
script. Drive it the same way: for each surface × viewport, navigate, settle,
screenshot, save to a run folder. Use this when you want the agent to also
*explore* (click into states) while capturing.

---

## Method C — bring your own screenshots (zero dependencies)

No tooling at all: drop PNGs into a folder (name them
`<surface>-<viewport>.png`) and point the skill at it. The heuristic analysis
runs unchanged. Good for designs, Figma exports, or environments where you
can't run a browser.

> **Analysis fallback**: if the model isn't multimodal, see the Analyze phase
> in `workflow.md` for the image-description MCP fallback path.

---

---

## Viewport presets (reasonable defaults)

| name | size | represents |
|---|---|---|
| mobile | 390 × 844 | modern phone (portrait) |
| tablet | 768 × 1024 | tablet (portrait) |
| desktop | 1440 × 900 | laptop |

Override per the product's real audience (e.g. add `1920×1080`, or a small
`360×640` for low-end Android).
