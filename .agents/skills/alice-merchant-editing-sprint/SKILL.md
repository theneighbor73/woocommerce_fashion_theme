---
name: alice-merchant-editing-sprint
description: Build and verify Alice merchant editing through native WordPress controls and an isolated Site Editor preview.
---

# Alice merchant editing sprint

Use the Project Tracker and Technical Constraints to frame the merchant task. Follow the Alice Git workflow for issue, file reservation, worktree, draft PR, acceptance, and merge steps. Use the frontend sprint and UX/UI audit skills when changes affect shopper presentation.

During the owner-directed workflow trial, also use [Alice trial integration sprint](../alice-trial-integration-sprint/SKILL.md) to select the trial branch and draft PR target.

## Frame the task

Agree with the owner on the merchant action before implementation: the native WordPress control path, representative value to save, expected editor and storefront effects, affected routes and states, and native reset behavior. Check current `theme.json`, theme CSS, block styles, patterns, and the UI Implementation Guide to confirm the control is available. Preserve saved Global Styles and per-block overrides. Treat native controls outside the task as available unless WordPress or an approved project decision restricts them. Clarify consequential ambiguity before implementing.

## Build and test

Start the worktree preview with `python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py start <worktree> --isolated-db`. This copies the development database into a database owned by the sprint preview. It also gives the preview separate uploads, including uploaded fonts. Give the owner the preview's Site Editor URL and agreed setup steps; use the same port for storefront review. Never ask the owner to use the port-8080 editor for a worktree-only preset.

The owner makes and saves the agreed Site Editor choices. If a new preset must be registered first, add it in a scoped code checkpoint and refresh the worktree preview before the owner configures it; finish the wiring after the owner saves. Wait for the owner to confirm the choices are saved before testing their frontend effect. Inspect the saved values through read-only WordPress or browser checks when needed, without changing them. Do not sign in to operate Site Editor controls or reset owner-saved styles during routine implementation. If the owner requests direct editor debugging, read `.env.local` credentials without printing or storing them in Git and limit changes to that request.

Ask the owner to choose a substantially different font for typography tests, or distinct colors and site background values that expose missed components and contrast problems, when those controls are in scope. After the owner saves them, check the frontend, responsive reflow, saved-style precedence, per-block overrides, and WooCommerce controls in proportion to the change. Ask the owner to check native reset and report the result, then reapply the review choices so the preview remains visibly customized. Record an unreported or unavailable editor or reset check as unverified; frontend evidence alone does not prove it. The local preview is a development test fixture. Do not treat its saved styles or uploaded fonts as theme files.

## Handoff

Report the preview URL, worktree commit and dirty state, owner-saved choices, where each appears on the storefront, the owner-reported reset result, and gaps. Confirm the saved choices still appear in the preview before handoff; do not reset them to theme defaults. Keep the preview available for owner review. After acceptance, file lasting decisions in the relevant permanent guidance and remove temporary evidence. The Git workflow owns merge authorization and preview cleanup.
