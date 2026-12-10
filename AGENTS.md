# Agent Resources

Use these resources as the project sources of truth. Start with the [Project Tracker](docs/07.project-tracker.md) to identify the active slice, then use the [Alice frontend sprint](.agents/skills/alice-frontend-sprint/SKILL.md) workflow. Read only the guidance relevant to the change. Flag missing or conflicting guidance before implementation.

## Project-wide resources

- [Technical Constraints](docs/constraints/05.technical-constraints.md) — project scope, implementation boundaries, required WordPress/WooCommerce mechanisms, compatibility, and technical quality.
- [Agent Toolkit](toolkit.md) — approved tools, access, and approval limits.
- [Design Foundations](docs/frontend/design-system-reference.html) — universal visual foundations and shared design rules.
- [Component Design System](docs/frontend/component-design-system.html) — shared component appearance, anatomy, configuration, and states.
- [UI Tokens](docs/frontend/08.ui-tokens.md) — approved design values and token relationships.
- [Sitemap](docs/constraints/02-sitemap.md) — pages, relationships, and template mapping.
- [User Journeys](docs/constraints/03-user-journeys.md) — customer goals and experience needs.
- [Media Asset Inventory](docs/media-assets.md) — supplied media and source/license details.

## UI planning and progress

- [UI Implementation Guide](docs/frontend/09.ui-implementation-guide.md) — verified WordPress/WooCommerce mappings and integration workarounds; existing merchant controls are recorded there but new customization work is deferred.
- [Project Tracker](docs/07.project-tracker.md) — current slice and brief progress.

Use the table below as the source of truth for UI slice priority and status. Independent slices may run in parallel when they do not share active work or have unmet dependencies. Update the table as work progresses.

| Order | UI slice                         | Status   |
| ----: | -------------------------------- | -------- |
|     1 | Shared shell — header and footer | Reviewed |
|     2 | Foundational WordPress templates | Reviewed |
|     3 | Homepage — full front page       | Reviewed |
|     4 | Shared product card presentation | Reviewed |
|     5 | Catalog and product archives     | Planned  |
|     6 | Product detail                   | Deferred |
|     7 | Product search                   | Deferred |
|     8 | Cart                             | Deferred |
|     9 | Checkout                         | Deferred |
|    10 | My Account                       | Deferred |
|    11 | Blog and post archives           | Deferred |
|    12 | Single post                      | Deferred |
|    13 | Standard content page            | Deferred |
|    14 | General search and 404           | Deferred |

## Frontend work and review

Before creating sprint deliverables, clarify owner intent when missing context or an ambiguous request could materially change the result. Ask in small adaptive batches using plain language, examples, or meaningful choices; accept paragraph answers. Ask about ambiguous intent before reference inspection or research, then resolve technical facts through inspection. Clear requests need no mandatory questionnaire. Reopen clarification when consequential uncertainty appears later in a sprint.

Use [Alice frontend sprint](.agents/skills/alice-frontend-sprint/SKILL.md) for slice work, [Alice art direction](.agents/skills/alice-art-direction/SKILL.md) to develop visual directions in research-heavy sprints and critique their first rendered prototype or on explicit owner request, [UI Visual Composition](.agents/skills/ui-visual-composition/SKILL.md) for composition decisions, and [Alice UX/UI audit](.agents/skills/alice-uxui-audit/SKILL.md) for proportionate rendered verification. The localhost frontend is the working design draft. Research-heavy directions need an owner-approved brief before implementation; focused fixes within existing guidance do not.

Use [Alice design-system documentation](.agents/skills/alice-design-system-documentation/SKILL.md) to transfer owner-accepted decisions from temporary sprint records into permanent guidance. Site Editor checks are deferred because the agent's Linux browser cannot reliably access the owner's authenticated session. Keep native block structure valid; report editor behavior as unverified.

## Parallel sprints, CI, and `main` checkpoints

A GitHub **milestone** tracks a major UI slice (Homepage, Shop, Single Product). A GitHub **issue** tracks one sprint within that slice. A **main checkpoint** records the accepted work ready together; it can include sprints from several milestones, even if those milestones are still open.

### 1. Plan and check for overlap
- When opening a slice, propose its initial sprint breakdown for owner approval. For an owner-requested ad hoc sprint, use the slice the owner names. Ask only if its slice or scope is unclear. Agents may create milestones and issues after scope is agreed, link PRs, and keep progress current.
- Before opening a new sprint issue or worktree, check the Project Tracker, in-progress issues, and open PRs (including drafts). Compare the intended outcome, affected component, and likely files, including shared templates, styles, and docs.
- If an active sprint already covers the request, link the request to that issue instead of duplicating the work. If the request is distinct but overlaps a component or files another sprint is changing, note the blocker and defer it. Don’t create its worktree until the blocking change lands in `dev`. Recheck whether the fix is still needed.
- Independent slices may run in parallel. Respect the slice priorities and actual dependencies and assign one owner to each shared change.

### 2. Implement and open a draft PR
- Use one worktree and temporary branch per sprint, including ad hoc sprints. Start from the latest committed `dev`. Use a branch such as `agent/42-shop-filters`. Keep revisions for that issue in the same worktree and PR.
- Follow the existing [Alice frontend sprint skill](.agents/skills/alice-frontend-sprint/SKILL.md): get the owner’s brief approval before research-heavy implementation; use the focused-refinement route for fixes within approved guidance. Don’t duplicate the UI review procedure here.
- Agents may commit and push their own task branch and open or update a draft PR into `dev`. Link the issue and report what changed, what was checked, and what still needs review. Don’t force-push, edit another agent’s worktree, or push directly to `dev` or `main`.

### 3. Check, review, and integrate into `dev`
- Run relevant local checks and use GitHub Actions checks when configured. The proposed starter CI checks are PHP syntax, `theme.json` validation, and existing relevant automated tests. Run them on PRs into `dev` and `main`, and after merges. Report missing or failed checks; don’t silently bypass them. No deployment or packaging job is needed for sprint PRs or `main` checkpoints.
- For visible UI changes, show the owner the rendered sprint before asking to merge into `dev`. Use the shared localhost preview one worktree at a time, following the [preview procedure in toolkit.md](toolkit.md#previewing-a-task-worktree). Name the branch, page, viewport, and shopper behavior to verify. For non-visual changes, report test evidence rather than asking for an unnecessary UI review.
- After the owner authorizes the merge and checks pass against current `dev`, integrate one sprint at a time. If `dev` moved, recheck the combined result; take material differences back to the owner. Follow the existing closeout process for accepted decisions. Verify the merged result before closing the issue. Close a milestone when the owner accepts the overall slice and each in-scope sprint is accepted or its deferral is recorded.

### 4. Propose a mixed checkpoint into `main`
- Codex proposes the batch; the owner approves what it contains and when it merges. List the **entire** `dev` → `main` diff by issue or PR, including accepted work from other slices and any changes not linked to an issue. Don’t assume the PR contains only the completed milestone. If any included work is not accepted, hold the checkpoint.
- Propose one short cross-slice shopper check on the combined result. Example: filter the Shop page on mobile, open a product, then check its gallery. This is a quick integration review, not a repeat of every sprint review.
- Merge `dev` into `main` only after the owner approves that batch and the required checks are green. Refresh the batch list and get approval again if the contents change. Main is a stable learning checkpoint, not a deployment trigger. No live-store deployment or release ZIP is needed for these checkpoints.
- Defer WordPress Theme Check and submission packaging until the end of the project. Package for submission only if the owner decides to submit Alice to the WordPress theme directory.

## Project skills

Read the applicable authored skill when coding in its area:

- [CSS](.agents/skills/css-writing/SKILL.md)
- [JavaScript](.agents/skills/js-writing/SKILL.md)
- [PHP and HTML](.agents/skills/php-html-writing/SKILL.md)
- [WordPress asset versioning and cache busting](.agents/skills/wordpress-asset-versioning-cache-busting/SKILL.md)

Installed WordPress skills under `.agents/skills/` provide technical guidance. Project documentation is authoritative if a skill conflicts with an agreed project decision.
