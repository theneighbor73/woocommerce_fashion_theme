# Agent Resources

Use these resources as the project sources of truth. Start with the [Project Tracker](docs/07.project-tracker.md) to identify active sprints and priorities. Use the [Alice frontend sprint](.agents/skills/alice-frontend-sprint/SKILL.md) for shopper-facing design, layout, and interaction outcomes. Use the [Alice merchant editing sprint](.agents/skills/alice-merchant-editing-sprint/SKILL.md) when the outcome is a merchant's saved WordPress setting appearing on the storefront. If a sprint reveals a different outcome, notify the owner and open a separate sequential issue and PR. Resolve storefront work before dependent merchant editing work. Read only relevant guidance and flag conflicts before implementation.

## Independent judgment

If the owner's current request conflicts with documented project constraints or requirements, flag the conflict before implementation. Identify the relevant guidance, explain the practical impact, and ask the owner to resolve any consequential conflict. Do not agree to a change without evaluating it against the project guidance.

When a better approach could achieve the owner's goal, propose it and explain why it would work better, including relevant tradeoffs. Challenge assumptions when evidence warrants it. Respect the owner's decision once the tradeoffs are clear, within applicable constraints.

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

- [UI Implementation Guide](docs/frontend/09.ui-implementation-guide.md) — verified WordPress/WooCommerce mappings, merchant editing controls, and integration workarounds.
- [Project Tracker](docs/07.project-tracker.md) — current slice and brief progress.

Use the table below as the source of truth for UI slice priority and status. Owner-selected independent slices may run in parallel after checking dependencies and file reservations. Update the table as work progresses.

| Order | UI slice                         | Status   |
| ----: | -------------------------------- | -------- |
|     1 | Shared shell — header and footer | Reviewed |
|     2 | Foundational WordPress templates | Reviewed |
|     3 | Homepage — full front page       | Reviewed |
|     4 | Shared product card presentation | Reviewed |
|     5 | Catalog and product archives     | Reviewed |
|     6 | Product detail                   | Reviewed |
|     7 | Product search                   | Reviewed |
|     8 | Cart                               | Reviewed |
|     9 | Checkout                           | Reviewed |
|    10 | My Account                         | Reviewed |
|    11 | Blog and post archives             | Reviewed |
|    12 | Single post                        | Reviewed |
|    13 | Standard content page              | Reviewed |
|    14 | General search and 404             | Reviewed |

The merchant editing phase follows the reviewed frontend build. Initial work covers merchant-assigned display and body fonts, colors, and site background color. Future merchant editing tasks use the same workflow as they arise. Other Styles controls retain their native WordPress behavior.

## Frontend work and review

Before creating sprint deliverables, clarify owner intent when missing context or an ambiguous request could materially change the result. Ask in small adaptive batches using plain language, examples, or meaningful choices; accept paragraph answers. Ask about ambiguous intent before reference inspection or research, then resolve technical facts through inspection. Clear requests need no mandatory questionnaire. Reopen clarification when consequential uncertainty appears later in a sprint.

Use [Alice frontend sprint](.agents/skills/alice-frontend-sprint/SKILL.md) for slice work, [Alice art direction](.agents/skills/alice-art-direction/SKILL.md) to develop visual directions in research-heavy sprints and critique their first rendered prototype or on explicit owner request, [UI Visual Composition](.agents/skills/ui-visual-composition/SKILL.md) for composition decisions, and [Alice UX/UI audit](.agents/skills/alice-uxui-audit/SKILL.md) for proportionate rendered verification. The localhost frontend is the working design draft. Research-heavy directions need an owner-approved brief before implementation; focused fixes within existing guidance do not.

Use [Alice merchant editing sprint](.agents/skills/alice-merchant-editing-sprint/SKILL.md) for native Site Editor customization work. Agree on the merchant control and expected effect first. The owner saves representative styles in an authenticated worktree preview with its own database and uploads; agents wire the theme and verify the saved storefront result. Agents operate Site Editor controls only on the owner's explicit request. Each accepted merchant sprint adds verified steps to the Merchant Customization Guide and implementation mappings to the UI Implementation Guide, then removes its temporary report. Use [Alice design-system documentation](.agents/skills/alice-design-system-documentation/SKILL.md) when approved visual rules or values change. Keep native block structure valid and report any editor behavior that could not be verified.

## Project skills

Read the applicable authored skill when coding in its area:

- [CSS](.agents/skills/css-writing/SKILL.md)
- [JavaScript](.agents/skills/js-writing/SKILL.md)
- [PHP and HTML](.agents/skills/php-html-writing/SKILL.md)
- [WordPress asset versioning and cache busting](.agents/skills/wordpress-asset-versioning-cache-busting/SKILL.md)

Installed WordPress skills under `.agents/skills/` provide technical guidance. Project documentation is authoritative if a skill conflicts with an agreed project decision.

## Agent Git workflow

Read [Alice Git workflow](.agents/skills/alice-git-workflow/SKILL.md) before opening or coordinating a sprint, committing or pushing its work, preparing a PR, or integrating a checkpoint.

Within agreed scope, agents may create issues, use isolated worktrees, commit and push task branches, and maintain draft PRs without repeated permission. Before opening a sprint PR, ask the owner which milestone the sprint belongs to. Link only the sprint issue to the milestone and link the PR to that issue, with sprint PRs targeting `dev`. An issue-only task may belong to a milestone. Maintenance PRs outside these sprint workflows do not need artificial issues. Agents may suggest a new milestone, but must obtain owner approval of its name and deadline before creating it. Parallel slices are owner-directed and use whole-file reservations; shared progress edits take turns. The owner reviews the rendered result and approves permanent documentation closeout.

Before final merge authorization, the same sprint PR removes its temporary report and commits the Project Tracker **exactly as it should read after a successful merge, verification, and cleanup**: accepted outcomes accurately marked Reviewed (including Site Editor behavior when applicable), the PR shown as merged and verified, the work shown as Complete, and the sprint reservation row removed. Do not put “ready for merge,” “pending integration,” “staged expectation,” or live-reservation caveats in that committed tracker row. Put the truthful pre-merge state and the provisional nature of the staged tracker in the PR description and live issue only. If acceptance or required checks are still pending, keep the sprint active and do not present it for final merge authorization. Inspect the final PR diff for these exact tracker conditions before asking the owner to authorize merge. The owner reviews that complete PR and separately authorizes the final merge after checks. No routine post-merge documentation PR is needed.

The issue and live reservation stay active until merge, checks, and cleanup are verified, even though the staged tracker reads as complete. If the actual outcome differs, correct the tracker through a follow-up PR. Preserve working commits with merge commits. After a successful merge to `dev` and verified checks, complete the Git workflow’s local worktree and local/remote branch cleanup before closing the sprint issue. Never force-push or push directly to `dev` or `main`; each merge needs explicit owner authorization. A `main` checkpoint needs approval of its entire batch.
