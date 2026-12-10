---
name: material-3
description: >
  Consult baseline Material Design 3 to define new or underspecified Alice
  components and answer specific questions about foundations or token roles.
---

# Material Design 3 for Alice

Before building a new or underspecified component, start with the approved [Component Design System](../../../docs/frontend/component-design-system.html), [Design Foundations](../../../docs/frontend/design-system-reference.html), and [UI Tokens](../../../docs/frontend/08.ui-tokens.md). Reuse the approved definition when it covers the need. Consult baseline Material 3 for the details Alice still needs to define.

Capture the proposed details in the existing [sprint brief](../alice-frontend-sprint/report-template.md) before building. Consider the component's purpose, anatomy, action hierarchy, shape, token roles, and the states its native control supports. For example, if a native filter control has a selected state that Alice has yet to define, specify how it will communicate selection using approved tokens and a cue beyond color. Bring proposed changes to approved design rules to the owner. Implement presentation with native WordPress and WooCommerce structures and styles.

Use [UI Visual Composition](../ui-visual-composition/SKILL.md) to place the defined component in the page. Use [Alice UX/UI audit](../alice-uxui-audit/SKILL.md) to verify it in the browser.

## Project decisions

- Use Alice’s approved palette values, role mappings, and font families in `docs/frontend/08.ui-tokens.md`. Bring any proposed change to an approved value or role mapping to the owner before implementing it.
- Use baseline Material 3 guidance. Do not apply M3 Expressive components, shape morphing, or spring-based expressive motion.
- Use the standard contrast scheme and keep the project’s WCAG 2.2 AA accessibility target.
- Keep the light theme active. Structure light tokens so a dark theme can be added later, but do not add dark values, theme detection, or a user-facing switch now.
- Use Alice’s single-density, LTR-only Space and Layout foundation. The project’s three width classes, reflow guardrails, and spatial tokens are defined in the UI Tokens and Responsive Layout references.
- Keep the theme a presentation layer. Do not add custom blocks, commerce or business logic, persistent data, external services, or Material component libraries.
- Build reusable merchant-facing sections as native block patterns. Use template parts for recurring site structure and compose templates from the same patterns where applicable.

## Use the references

- [Foundations](design-system/foundations.md): map Material roles to project tokens; shape, depth, and motion.
- [Material token model](design-system/tokens.md): reference, system, and component token layers with CSS examples.
- [Color system](design-system/color-system.md): color roles, `on-*` pairings, surfaces, and mapping the fixed project palette.
- [Responsive layout](design-system/layout-and-responsive.md): web layout and responsive behavior.
- [Native components](design-system/components.md): WordPress and WooCommerce presentation patterns.
- [Token organization](design-system/organize-token.md): where project values live and how styles consume them.

Follow the project’s authored coding guidance when making changes.
