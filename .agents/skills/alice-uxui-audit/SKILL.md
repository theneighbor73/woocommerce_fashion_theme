---
name: alice-uxui-audit
description: Audit Alice's rendered localhost storefront across UX heuristics, responsive layouts, interaction states, and customer journeys. Use for frontend UX/UI reviews and self-review after authorized visual changes; use Alice's Material 3 skill for approved visual requirements.
---

# Alice UX/UI audit

Adapted from GuidanceStudio/uxui-audit-skill, commit 997ce6e1b288b4d556ed67b6cf9bb34f78f37087. Preserve [LICENSE](LICENSE).

## Project contract

Read the Project Tracker, relevant UI Implementation Guide entries, and User Journeys from the theme root before asking about scope or implementation constraints already documented. Alice's foundations, component system, UI Tokens, and [Material 3 audit](../material-3/design-system/audit.md) define the expected appearance. Use http://localhost:8080/; Site Editor review remains deferred and AWS checks belong to the owner.

Use [workflow.md](workflow.md), [capture.md](capture.md), and all thirteen groups in [dimensions.md](dimensions.md). For each relevant group record observed evidence, not verified, or not applicable. Never mark an untested state clean. Generic checklist numbers are heuristics unless Alice or the applicable WCAG criterion requires them. Use WCAG 2.2 AA contrast, not APCA as a substitute.

Preserve approved fonts, palette, 44px control targets, native WooCommerce behavior, and reviewed menu decisions during audit-only work. Reassess owner-reviewed components against their intended results; retain manual approval as history and give new defects or proposed visual refinements separate findings. Do not propose new assets, dark mode, rails, or business logic solely to satisfy generic patterns.

Audit-only requests report findings. During authorized implementation, verify findings, fix within the authorized scope, and self-review the rendered result before handoff. New enhancements follow the finding approval workflow documented in the Project Tracker and their audit report.

## Evidence and self-review

For state-focused work, first list every customer-visible control, its actual native or theme-owned states, and the transitions between them. Compare each control's rest, hover, pressed, and keyboard-focus rendering against its Component Design System specification at the same viewport; capture the states and inspect them, not just the existence of CSS selectors. Check pointer, keyboard, and touch paths separately; verify that feedback appears at the control being operated and that focus remains visible over imagery. Test loading, disabled, error, and empty states only where the underlying WordPress or WooCommerce control supports them. Record unobservable or unavailable states as unverified. This review lens adapts ideas from [Make Interfaces Feel Better](https://www.skills.sh/affaan-m/ecc/make-interfaces-feel-better), [Fixing Accessibility](https://www.skills.sh/ibelick/ui-skills/fixing-accessibility), and [Button States](https://www.skills.sh/dembrandt/dembrandt-skills/button-states), all MIT licensed; Alice's approved requirements and tokens remain authoritative.

Capture the same surface, viewport, and state before and after corrections. Inspect screenshots yourself alongside DOM measurements and actual interactions. For spacing, compare visible glyph/artwork bounds as well as control boxes, internal asset whitespace, optical balance, flexible content, and real hit areas. Keep hit areas usable when artwork shrinks. For repeated card grids, inspect the actual item count at every breakpoint and check the final row. On phones, odd item counts should use one column; even counts may use two. At wider widths, select a column count that fills rows or deliberately stack the group rather than strand a lone card beside an empty track.

Challenge serious findings: rule out incomplete loading, capture artifacts, intentional scrollers, and approved exceptions. Confirm causes in source when available. Screenshots cannot prove keyboard order, gestures, exact contrast, or motion; verify live or mark unverified.

Use [report-template.md](report-template.md). Findings need viewport dimensions, orientation, state, screenshot, impact, evidence, and a specific proposed correction. Track Markdown reports under docs/frontend/audits/; commit screenshots under docs/frontend/audits/screenshots/ and raw measurement/verification logs under docs/frontend/audits/logs/, grouped by report, and link them with repository-relative Markdown paths. Keep all evidence in the Linux checkout so it remains readable and shareable. Never commit browser profiles, authentication state, or secrets. Reports are the authoritative finding records. Use stable IDs, Alice P1/P2/P3 and the finding statuses documented in the Project Tracker. Preserve observations and append implementation/recheck outcomes. Reuse IDs for persistent findings and link their originating record. Accepted trade-offs and rejections stay with findings; lasting approved visual decisions belong in Design Foundations, the Component Design System, or UI Tokens. The Project Tracker contains only progress, remaining coverage and report links.

Hand off verified results, coverage gaps, and unresolved choices needing owner judgment. Perform the first critique yourself instead of relying on the owner to discover routine defects. Regression tests are optional, only when requested; [regression-guards.md](regression-guards.md) is reference material for that case.
