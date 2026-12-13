---
name: alice-dark-surface-design
description: Design and review Alice components on dark regions or image overlays; use actual backdrops and rendered states, not token inversion alone.
---

# Alice dark-surface design

Use this workflow when a button, link, card, field, navigation element, or other component sits on a dark section, dark media, or a dimmed image. It covers local dark surfaces in Alice's light storefront, not a site-wide dark theme. The [Component Design System](../../../docs/frontend/component-design-system.html), [Design Foundations](../../../docs/frontend/design-system-reference.html), and [UI Tokens](../../../docs/frontend/08.ui-tokens.md) remain the sources of truth for approved appearance and values. Follow the [Alice frontend sprint](../alice-frontend-sprint/SKILL.md) for owner decisions and implementation boundaries.

## Design from the rendered context

1. Identify the component's job and hierarchy in the shopper task. Inspect its real page, copy, image, crop, and surrounding content at the widths where it appears. A label can sit over a bright or detailed part of a photograph even when the section is broadly dark.
2. Decide how the component should separate from that backdrop. Use approved roles, shape, scale, spacing, placement, and boundaries together. Do not assume inverse foreground/background tokens, a passing contrast ratio, a shadow, or a light outline alone makes the component clear or visually coherent.
3. On image overlays, check the component over the actual crop and its brightest, darkest, and most detailed areas. Consider a restrained scrim or a stable backing surface when the image competes with the content; keep it limited to the affected region and verify that it preserves the image's focal point. Treat an undocumented shared treatment as a design decision, not an implicit permission to invent a permanent rule.
4. Define hierarchy for each action by role and context. Make the primary action easiest to find, keep supporting actions legible but quieter, and make tertiary links distinct from button controls. Use more than color alone to distinguish priority or state. Avoid overly bright fills, highly saturated accents, and effects that make controls glow without a clear reason.
5. Review every applicable state against its actual backdrop: rest, hover, pressed, keyboard focus, disabled, and loading or selected when supported. Focus must remain visible around the component and against the surrounding region. Preserve the control's semantics, target size, and keyboard behavior.

## Verify and report

- Use Alice's approved tokens and verify text, boundaries, and focus against their actual adjacent colors. For photographic backgrounds, evaluate the whole visible control area and crop; a single sampled pixel or palette-pair calculation is not sufficient evidence.
- Render the component with real Alice content at compact, medium, and expanded widths. Check crop changes, text wrapping, visible hierarchy, and each applicable state. Compare a genuinely different treatment when the current rule is unclear; show the options in the existing sprint discussion and obtain the owner's decision before making a new shared rule.
- Record the route, viewport, backdrop, component role, observed states, contrast evidence, and any unresolved rule. Separate measured accessibility results from aesthetic judgment. Refine a weak visual relationship against the rendered result rather than adding unrelated decoration.
- Use native WordPress and WooCommerce structures. Do not introduce a site-wide appearance switch, new theme palette, merchant control, or custom commerce behavior through this workflow.

This guidance is informed by [Material 3 color roles](https://m3.material.io/styles/color/the-color-system/), [Apple's Dark Mode guidance](https://developer.apple.com/design/human-interface-guidelines/dark-mode), and [NN/g's dark-mode review](https://www.nngroup.com/articles/dark-mode-users-issues/). These references inform evaluation; Alice's approved design system takes precedence.
