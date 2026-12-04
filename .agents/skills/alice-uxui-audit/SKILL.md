---
name: alice-uxui-audit
description: Audit Alice's rendered localhost storefront across UX heuristics, responsive layouts, interaction states, and customer journeys. Use for frontend UX/UI reviews and self-review after authorized visual changes; use Alice's Material 3 skill for approved visual requirements.
---

# Alice UX/UI audit

Adapted from GuidanceStudio/uxui-audit-skill, commit 997ce6e1b288b4d556ed67b6cf9bb34f78f37087. Preserve [LICENSE](LICENSE).

## Project contract

Read the Project Tracker, relevant UI Registry entries, and User Journeys from the theme root before asking for scope or decisions already documented. Alice's foundations, component system, UI Tokens, and [Material 3 audit](../material-3/design-system/audit.md) define the expected appearance. Use http://localhost:8080/; Site Editor review remains deferred and AWS checks belong to the owner.

Use [workflow.md](workflow.md), [capture.md](capture.md), and all thirteen groups in [dimensions.md](dimensions.md). For each relevant group record observed evidence, not verified, or not applicable. Never mark an untested state clean. Generic checklist numbers are heuristics unless Alice or the applicable WCAG criterion requires them. Use WCAG 2.2 AA contrast, not APCA as a substitute.

Preserve approved fonts, palette, 44px control targets, native WooCommerce behavior, and reviewed menu decisions. Do not propose new assets, dark mode, rails, or business logic solely to satisfy generic patterns.

Audit-only requests report findings. During authorized implementation, verify findings, fix within the authorized scope, and self-review the rendered result before handoff. New enhancements follow the tracker approval workflow.

## Evidence and self-review

Capture the same surface, viewport, and state before and after corrections. Inspect screenshots yourself alongside DOM measurements and actual interactions. For spacing, compare visible glyph/artwork bounds as well as control boxes, internal asset whitespace, optical balance, flexible content, and real hit areas. Keep hit areas usable when artwork shrinks.

Challenge serious findings: rule out incomplete loading, capture artifacts, intentional scrollers, and approved exceptions. Confirm causes in source when available. Screenshots cannot prove keyboard order, gestures, exact contrast, or motion; verify live or mark unverified.

Use [report-template.md](report-template.md). Findings need viewport dimensions, orientation, state, screenshot, impact, evidence, and a specific proposed correction. Use Alice P1/P2/P3 and existing tracker statuses. Upstream S0-S4 may describe report impact but does not replace tracker priority. Accepted trade-offs and rejected findings belong in the existing tracker/registry with rationale; create no separate findings database.

Hand off verified results, coverage gaps, and unresolved choices needing owner judgment. Perform the first critique yourself instead of relying on the owner to discover routine defects. Regression tests are optional, only when requested; [regression-guards.md](regression-guards.md) is reference material for that case.
