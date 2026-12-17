---
name: alice-design-system-documentation
description: File owner-accepted Alice frontend sprint decisions into permanent guidance, then close temporary evidence and progress entries.
---

# Alice design-system documentation

Use this skill after the owner accepts a rendered sprint result. File decisions that another slice or future agent will need, including intentional exceptions limited to one accepted page, section, or component. Leave discussion, rejected options, and transient findings in the temporary sprint record until closeout. Do not treat a brief approval as approval of the rendered result.

## Writing design-system guidance

These standards apply when adding or revising content in Design Foundations, the Component Design System, or UI Tokens:

- Organize Component Design System sections around conventional, general component names and principles, not a particular page or use case. Examples include buttons, icon buttons, navigation drawers, and search fields. Use context-specific controls only to clarify how a general component appears in Alice’s UI; present them as illustrations, not separate component definitions or prescriptive implementation mappings.
- Give each rule an explicit scope. A “Shared visual principles” group applies within the section that contains it; do not imply that a local principle governs other sections or component families.
- Record an owner-accepted aesthetic exception beside the rule it qualifies. State where it applies, what differs, and why that variation serves the intended aesthetic or shopper experience. Keep its scope as narrow as the accepted result; do not turn a local exception into a new default.
- Keep shared rules in one appropriate place and have related component sections refer to them. Avoid redundant sections, vague labels, and duplicated guidance.
- Before moving or revising a rule, compare the accepted implementation with current markup and styles and check relevant permanent guidance. Accepted implementation changes may supersede older decisions. Preserve old guidance only when it remains accurate; if the evidence or approval is unclear, keep the decision in the temporary sprint record and flag the conflict.
- Visual and interaction guidance in the HTML design-system documents must be illustrated, not left as a wall of text. Use relevant project assets and accurate states, measurements, and alignment; label simulated states. Keep examples responsive, semantic, and consistent with approved tokens. Source lists and other nonvisual reference material do not need a specimen.
- Render every changed HTML guide with Playwright MCP at 320px and representative medium and expanded widths. Inspect the changed section and interactive states, and verify assets load and no horizontal overflow appears. Compare the illustration with the accepted implementation and the relevant design-system guidance.

## Permanent-document placement

Use this placement guide when filing lasting decisions across project documents; it is separate from the section-writing standards above:

- **Design Foundations:** universal visual principles, shared design rules, and accepted page- or section-level exceptions beside the applicable rule.
- **Component Design System:** component appearance, anatomy, behavior, states, component-scoped shared principles, and accepted component variations beside the applicable rule.
- **UI Tokens:** approved design values and token relationships.
- **UI Implementation Guide:** verified WordPress/WooCommerce mappings, merchant editing controls, and implementation workarounds. Record only tested customization behavior as verified.

Treat older UI Registry visual or UX notes as potentially outdated. Retain its implementation mappings only after verifying that they are still accurate in the current theme and supported platform behavior. Do not move duplicate visual or UX/UI notes into the UI Implementation Guide.

Reuse existing tokens. Keep any proposed new token in the temporary sprint record until the rendered implementation is accepted; then move its definition and relationship into UI Tokens.

## Closeout

Before editing permanent guidance, confirm its file reservations through [Alice Git workflow](../alice-git-workflow/SKILL.md). After filing accepted decisions, remove the obsolete sprint record and its dedicated evidence, then mark frontend acceptance **Reviewed** in the Project Tracker while keeping merge status explicit. Keep unresolved issues linked and open. Review the resulting diff and run relevant checks. Stage only the sprint’s closeout changes, commit and push them to its existing task branch and PR, and preserve earlier working commits and unrelated changes. Report failed Git operations accurately. Present the final PR and check evidence for separate owner merge authorization; rendered acceptance alone does not authorize merging. Keep the sprint issue and reservations active until verified integration. Do not change production implementation as part of this documentation closeout.

Read the Project Tracker, temporary sprint record, UI Implementation Guide, UI Tokens, Design Foundations, and Component Design System as relevant to the accepted decisions. Inspect current implementation sources when verifying an existing rule or example.
