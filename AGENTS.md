# Agent Resources

Use these resources as the project sources of truth. Start with the [Project Tracker](docs/07.project-tracker.md) to identify the active and next UI slices, then read the relevant [UI Implementation Guide](docs/frontend/09.ui-implementation-guide.md) implementation notes and the applicable foundations before changing a slice. Flag missing or conflicting guidance before implementation.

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

- [UI Implementation Guide](docs/frontend/09.ui-implementation-guide.md) — verified WordPress/WooCommerce implementation mappings, constraints, merchant editing controls, and integration workarounds.
- [Project Tracker](docs/07.project-tracker.md) — at-a-glance status across all slices, with completed and next work for the active slice.

## Frontend review

Use [Alice UX/UI audit](.agents/skills/alice-uxui-audit/SKILL.md) for rendered frontend reviews and self-review after authorized UI changes, alongside the applicable Material 3 guidance. Detailed findings and outcomes live in tracked reports under docs/frontend/audits/; the Project Tracker links active reports and summarizes progress.

Use [UI Visual Composition](.agents/skills/ui-visual-composition/SKILL.md) when creating, critiquing, or refining page-level visual hierarchy, spacing, media scale, or layout. Compare adjacent sections as a whole; propose changes to approved design rules for owner review before replacing them.

Use [Alice design-system documentation](.agents/skills/alice-design-system-documentation/SKILL.md) when transferring owner-approved decisions from interim audits into permanent guidance and closing out their tracker entries.

## Project skills

Read the applicable authored skill when coding in its area:

- [CSS](.agents/skills/css-writing/SKILL.md)
- [JavaScript](.agents/skills/js-writing/SKILL.md)
- [PHP and HTML](.agents/skills/php-html-writing/SKILL.md)
- [WordPress asset versioning and cache busting](.agents/skills/wordpress-asset-versioning-cache-busting/SKILL.md)

Installed WordPress skills under `.agents/skills/` provide technical guidance. Project documentation is authoritative if a skill conflicts with an agreed project decision.
