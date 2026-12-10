---
name: css-writing
description: Project CSS conventions for the Alice WordPress Block Theme.
---

# CSS Writing

## When to use

Use this skill for theme stylesheets, `theme.json` styles, responsive presentation, and design tokens.

## Guidance sources

- Before changing a UI slice, check the [Project Tracker](../../../docs/07.project-tracker.md) for current work and the relevant [UI Implementation Guide](../../../docs/frontend/09.ui-implementation-guide.md) entry for implementation constraints or workarounds.
- [Technical Constraints](../../../docs/constraints/05.technical-constraints.md) defines project boundaries; [Design Foundations](../../../docs/frontend/design-system-reference.html) defines shared visual and component rules; [UI Tokens](../../../docs/frontend/08.ui-tokens.md) defines approved values and relationships.
- These project documents are authoritative. Follow them if this skill conflicts with them and flag the conflict for correction.

## CSS rules

- Prefer `theme.json` for global presets and block defaults. Use CSS for visual details that are not practical in `theme.json`.

### Tokens and custom properties

- Treat `assets/css/variables.css` as the single source of truth for concrete reference values. Define raw/base reference tokens there, including palette, typeface, and any underlying primitive required by an Alice system extension.
- Define semantic system tokens and downstream system/component aliases in `assets/css/theme.css` or the appropriate token layer by referencing `--md-ref-*` tokens from `variables.css`; do not duplicate raw reference values in those layers.
- Use the canonical `--md-ref-*` and `--md-sys-*` names in CSS and in JavaScript/PHP that read, pass, or consume CSS custom properties. Keep the names and roles aligned with `docs/frontend/08.ui-tokens.md`.
- Prefer approved tokens and WordPress presets for recurring visual roles. One-off values are appropriate for optical alignment, asset-specific ratios, viewport/safe-area units, calculations, or integration overrides when tokens are unavailable or ineffective; explain non-obvious values inline.

#### Promoting recurring values

When the same non-token visual role appears at least three times across components or patterns, consider promoting it to a reference token, aliasing it in the appropriate system layer, and updating its consumers and documentation. Do not promote asset-specific values or isolated optical nudges.

### Conventions

- Read `assets/css/variables.css`, `assets/css/theme.css`, and the stylesheet for the component being changed.
- Keep semantic tokens and global foundations in `assets/css/theme.css`. Group component styles, responsive rules, and interaction states in the relevant responsibility-focused stylesheet; keep editor-only overrides in `assets/css/editor.css`.
- Add a stylesheet only when it gives a cohesive responsibility a useful home. Keep frontend and editor styles clearly distinguishable while maintaining consistent presentation where the same blocks appear.
- Reuse approved WordPress presets and semantic tokens. Preserve merchant overrides and use explicit block attributes for intentional merchant-editable choices.
- Check for an existing token before introducing one. Add tokens for meaningful design choices that need consistent control; keep one-off adjustments, resets, and positioning values in CSS.
- Scope component styles to their block or theme component. Avoid broad selectors that alter unrelated WordPress or WooCommerce controls.
- Inspect the component stylesheet and native block behavior before changing a component. Scope selectors narrowly, keep specificity low, and preserve native WordPress/WooCommerce controls and merchant styles.
- Follow shared responsive, LTR, accessibility, and motion requirements in Design Foundations and UI Tokens rather than restating their values here.
- Keep frontend and editor styles consistent where the same blocks appear.

## Before finishing

Review token reuse, responsive and interaction states, keyboard focus, reduced motion, existing merchant overrides, and effects on native WooCommerce controls. Update UI Tokens and Design Foundations only when an approved token is added or changed. Report applicable frontend checks and label authenticated Site Editor behavior unverified until access is available.
