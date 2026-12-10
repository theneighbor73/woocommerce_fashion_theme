# Agent Resources

Use these resources as the project sources of truth. Start with the [Project Tracker](docs/07.project-tracker.md) to identify active sprints and priorities, then use the [Alice frontend sprint](.agents/skills/alice-frontend-sprint/SKILL.md) workflow. Read only the guidance relevant to the change. Flag missing or conflicting guidance before implementation.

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

Use the table below as the source of truth for UI slice priority and status. Owner-selected independent slices may run in parallel after checking dependencies and file reservations. Update the table as work progresses.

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
|    12 | Single post                      | Owner review — direction brief |
|    13 | Standard content page            | Deferred |
|    14 | General search and 404           | Deferred |

## Frontend work and review

Before creating sprint deliverables, clarify owner intent when missing context or an ambiguous request could materially change the result. Ask in small adaptive batches using plain language, examples, or meaningful choices; accept paragraph answers. Ask about ambiguous intent before reference inspection or research, then resolve technical facts through inspection. Clear requests need no mandatory questionnaire. Reopen clarification when consequential uncertainty appears later in a sprint.

Use [Alice frontend sprint](.agents/skills/alice-frontend-sprint/SKILL.md) for slice work, [Alice art direction](.agents/skills/alice-art-direction/SKILL.md) to develop visual directions in research-heavy sprints and critique their first rendered prototype or on explicit owner request, [UI Visual Composition](.agents/skills/ui-visual-composition/SKILL.md) for composition decisions, and [Alice UX/UI audit](.agents/skills/alice-uxui-audit/SKILL.md) for proportionate rendered verification. The localhost frontend is the working design draft. Research-heavy directions need an owner-approved brief before implementation; focused fixes within existing guidance do not.

Use [Alice design-system documentation](.agents/skills/alice-design-system-documentation/SKILL.md) to transfer owner-accepted decisions from temporary sprint records into permanent guidance. Site Editor checks are deferred because the agent's Linux browser cannot reliably access the owner's authenticated session. Keep native block structure valid; report editor behavior as unverified.

## Project skills

Read the applicable authored skill when coding in its area:

- [CSS](.agents/skills/css-writing/SKILL.md)
- [JavaScript](.agents/skills/js-writing/SKILL.md)
- [PHP and HTML](.agents/skills/php-html-writing/SKILL.md)
- [WordPress asset versioning and cache busting](.agents/skills/wordpress-asset-versioning-cache-busting/SKILL.md)

Installed WordPress skills under `.agents/skills/` provide technical guidance. Project documentation is authoritative if a skill conflicts with an agreed project decision.

## Agent Git workflow

Read [Alice Git workflow](.agents/skills/alice-git-workflow/SKILL.md) before opening or coordinating a sprint, committing or pushing its work, preparing a PR, or integrating a checkpoint.

Within agreed scope, agents may create issues and milestones, use isolated worktrees, commit and push task branches, and maintain draft PRs without repeated permission. Parallel slices are owner-directed and use whole-file reservations; shared progress edits take turns. The owner reviews the rendered result, then separately authorizes the final PR after documentation closeout and checks. Preserve working commits with merge commits. Never force-push or push directly to `dev` or `main`; each merge needs explicit owner authorization. A `main` checkpoint needs approval of its entire batch.
