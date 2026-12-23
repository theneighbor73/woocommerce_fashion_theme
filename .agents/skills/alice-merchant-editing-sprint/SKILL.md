---
name: alice-merchant-editing-sprint
description: Wire merchant-saved WordPress settings to Alice's storefront and document the native customization steps.
---

# Alice merchant editing sprint

Use the Project Tracker and Technical Constraints to frame the merchant task. Follow the Alice Git workflow for issue, file reservation, worktree, draft PR, acceptance, and merge steps. Assign the agreed milestone only to the sprint issue and link the PR to that issue, with the PR targeting `dev`. Keep issue and PR decisions separate. Use the UX/UI audit skill for affected storefront states. If the task reveals a shopper-facing design, layout, or interaction outcome, notify the owner and open a separate issue and PR. Resolve that frontend task first under the frontend sprint skill, then resume merchant wiring.

For a task that maps shared storefront appearances to Global Styles controls, use [Alice Global Styles wiring](../alice-global-styles-wiring/SKILL.md) alongside this workflow.

## Frame the task

Agree with the owner on the merchant action before implementation: the native WordPress control path, representative value to save, expected editor and storefront effects, affected routes and states, and native reset behavior. Check current `theme.json`, theme CSS, block styles, patterns, and the UI Implementation Guide to confirm the control is available. Preserve saved Global Styles and per-block overrides. Treat native controls outside the task as available unless WordPress or an approved project decision restricts them. Clarify consequential ambiguity before implementing.

At the start of every merchant editing sprint, create a temporary report under `docs/frontend/sprints/<date>-<slug>.md`. Record the goal, scope, agreed controls, expected effects, and initial decisions, then link it from the Project Tracker. Maintain it throughout the sprint with changes, feedback, saved choices, verification results, gaps, and decisions. Keep only evidence needed for review.

## Build and test

Start the worktree preview with `python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py start <worktree> --isolated-db`. This copies the development database into a database owned by the sprint preview. It also gives the preview separate uploads, including uploaded fonts. Give the owner the preview's Site Editor URL and agreed setup steps; use the same port for storefront review. Never ask the owner to use the port-8080 editor for a worktree-only preset.

The owner makes and saves the agreed Site Editor choices. If a new preset must be registered first, add it in a scoped code checkpoint and refresh the worktree preview before the owner configures it; finish the wiring after the owner saves. Wait for the owner to confirm the choices are saved before testing their frontend effect. Inspect the saved values through read-only WordPress or browser checks when needed, without changing them. Operate Site Editor controls only when the owner explicitly requests it. For that request, read `.env.local` credentials without printing or storing them in Git and limit changes to the requested scope.

Ask the owner to choose a substantially different font for typography tests, or distinct colors and site background values that expose missed components and contrast problems, when those controls are in scope. After the owner saves them, check the frontend, responsive reflow, saved-style precedence, per-block overrides, and WooCommerce controls in proportion to the change. Ask the owner to check native reset and report the result, then reapply the review choices so the preview remains visibly customized. Record an unreported or unavailable editor or reset check as unverified; frontend evidence alone does not prove it. The local preview is a development test fixture. Do not treat its saved styles or uploaded fonts as theme files.

## Handoff

Update the existing temporary report with agreed control steps, owner-confirmed editor observations, agent-verified frontend results, gaps, and decisions. Report the preview URL, worktree commit and dirty state, saved choices, frontend effects, reset result, and gaps. Confirm the saved choices still appear before handoff. Keep the preview available for owner review.

After owner acceptance, transfer lasting decisions from the temporary report into permanent guidance. Add merchant steps to `docs/merchant/customization-guide.md` and verified technical mappings to the UI Implementation Guide. Preserve the accepted frontend design and its design-system guidance during routine merchant wiring. If a visual rule or value needs to change, flag it and propose a separate frontend sprint for owner approval. Confirm the permanent documents preserve every lasting decision, then remove the temporary report and its dedicated evidence. Commit the closeout to the same sprint PR. The Git workflow owns merge authorization and preview cleanup. After verifying integration, complete the Git workflow’s worktree and branch cleanup, then check the issue state and close it explicitly if it remains open.
