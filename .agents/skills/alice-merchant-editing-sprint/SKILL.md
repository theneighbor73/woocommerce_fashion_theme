---
name: alice-merchant-editing-sprint
description: Wire merchant-saved WordPress settings to Alice's storefront and document the native customization steps.
---

# Alice merchant editing sprint

Use the Project Tracker and Technical Constraints to frame the merchant task. Follow the Alice Git workflow for issue, file reservation, worktree, draft PR, acceptance, and merge steps. Use the UX/UI audit skill for affected storefront states. If the task reveals a shopper-facing design, layout, or interaction outcome, notify the owner and open a separate issue and PR. Resolve that frontend task first under the frontend sprint skill, then resume merchant wiring.

During the owner-directed workflow trial, also use [Alice trial integration sprint](../alice-trial-integration-sprint/SKILL.md) to select the trial branch and draft PR target.

## Frame the task

Agree with the owner on the merchant action before implementation: the native WordPress control path, representative value to save, expected editor and storefront effects, affected routes and states, and native reset behavior. Check current `theme.json`, theme CSS, block styles, patterns, and the UI Implementation Guide to confirm the control is available. Preserve saved Global Styles and per-block overrides. Treat native controls outside the task as available unless WordPress or an approved project decision restricts them. Clarify consequential ambiguity before implementing.

## Build and test

Start the worktree preview with `python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py start <worktree> --isolated-db`. This copies the development database into a database owned by the sprint preview. It also gives the preview separate uploads, including uploaded fonts. Give the owner the preview's Site Editor URL and agreed setup steps; use the same port for storefront review. Never ask the owner to use the port-8080 editor for a worktree-only preset.

The owner makes and saves the agreed Site Editor choices. If a new preset must be registered first, add it in a scoped code checkpoint and refresh the worktree preview before the owner configures it; finish the wiring after the owner saves. Wait for the owner to confirm the choices are saved before testing their frontend effect. Inspect the saved values through read-only WordPress or browser checks when needed, without changing them. Operate Site Editor controls only when the owner explicitly requests it. For that request, read `.env.local` credentials without printing or storing them in Git and limit changes to the requested scope.

Ask the owner to choose a substantially different font for typography tests, or distinct colors and site background values that expose missed components and contrast problems, when those controls are in scope. After the owner saves them, check the frontend, responsive reflow, saved-style precedence, per-block overrides, and WooCommerce controls in proportion to the change. Ask the owner to check native reset and report the result, then reapply the review choices so the preview remains visibly customized. Record an unreported or unavailable editor or reset check as unverified; frontend evidence alone does not prove it. The local preview is a development test fixture. Do not treat its saved styles or uploaded fonts as theme files.

## Handoff

Create a temporary report under `docs/frontend/sprints/` with scope, agreed control steps, owner-confirmed editor observations, agent-verified frontend results, gaps, and decisions. Report the preview URL, worktree commit and dirty state, saved choices, frontend effects, reset result, and gaps. Confirm the saved choices still appear before handoff. Keep the preview available for owner review.

After acceptance, add merchant steps to `docs/merchant/customization-guide.md` and verified technical mappings to the UI Implementation Guide. Update design-system guidance only if an approved visual rule or value changed. Confirm the permanent documents preserve every lasting decision, then remove the temporary report and its dedicated evidence. Commit the closeout to the same sprint PR. The Git workflow owns merge authorization and preview cleanup.
