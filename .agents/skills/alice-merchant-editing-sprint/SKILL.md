---
name: alice-merchant-editing-sprint
description: Build and verify Alice merchant editing through native WordPress controls and an isolated Site Editor preview.
---

# Alice merchant editing sprint

Use the Project Tracker and Technical Constraints to frame the merchant task. Follow the Alice Git workflow for issue, file reservation, worktree, draft PR, acceptance, and merge steps. Use the frontend sprint and UX/UI audit skills when changes affect shopper presentation.

## Frame the task

Identify the merchant action, the WordPress control that should perform it, the expected editor preview and saved storefront result, and the reset behavior. Check current `theme.json`, theme CSS, block styles, patterns, and the UI Implementation Guide. Preserve saved Global Styles and per-block overrides. Treat native controls outside the task as available unless WordPress or an approved project decision restricts them. Clarify consequential ambiguity before implementing.

## Build and test

Start the worktree preview with `python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py start <worktree> --isolated-db`. This copies the development database into a database owned by the sprint preview. It also gives the preview separate uploads, including uploaded fonts. Use the preview's own Site Editor and storefront on its assigned port. Never use the port-8080 editor for a worktree-only preset.

Read the development login values from `.env.local` without printing or storing them in Git. Sign in through Playwright MCP. Before changing styles, inspect the existing saved state and record the specific settings being tested. Make one representative merchant change at a time, save it, refresh the preview storefront and editor, and check the affected routes and states. Test native reset for the changed setting and confirm the default result returns. If a setting existed in the cloned database, restore its original value instead of resetting unrelated merchant styles.

Test typography with a substantially different merchant font when font selection is in scope. Test colors and site background with distinct values that expose missed components and contrast problems. Check frontend and editor appearance, responsive reflow, saved-style precedence, per-block overrides, and WooCommerce controls in proportion to the change. The local preview is a development test fixture. Do not treat its saved styles or uploaded fonts as theme files.

## Handoff

Report the preview URL, worktree commit and dirty state, merchant actions tested, saved frontend result, reset result, and gaps. Keep the preview available for owner review. After acceptance, file lasting decisions in the relevant permanent guidance and remove temporary evidence. The Git workflow owns merge authorization and preview cleanup.
