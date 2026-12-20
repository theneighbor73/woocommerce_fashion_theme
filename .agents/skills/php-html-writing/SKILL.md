---
name: php-html-writing
description: PHP and block markup conventions for the Alice WordPress Block Theme.
---

# PHP and HTML Writing

## When to use

Use this skill for theme setup, guarded presentation hooks, block patterns, and native block template markup.

## Guidance sources

- Before changing a UI slice, check the [Project Tracker](../../../docs/07.project-tracker.md) for current work and the relevant [UI Implementation Guide](../../../docs/frontend/09.ui-implementation-guide.md) entry for implementation constraints or workarounds.
- [Technical Constraints](../../../docs/constraints/05.technical-constraints.md) defines project boundaries and WordPress/WooCommerce requirements; [Design Foundations](../../../docs/frontend/design-system-reference.html) defines shared visual, component, and accessibility rules; [UI Tokens](../../../docs/frontend/08.ui-tokens.md) defines approved values.
- These project documents are authoritative. Follow them if this skill conflicts with them and flag the conflict for correction.

## PHP, HTML, and block rules
- Check WooCommerce APIs and hooks before use. When WooCommerce is inactive, do not fatal; keep general WordPress pages usable.
- Follow WordPress APIs; use `alice-theme` for WordPress slugs/handles and `alice_theme_` for PHP identifiers.

### Block markup

- Keep `templates/*.html` and `parts/*.html` as serialized WordPress block markup; do not include PHP.
- Use native core and WooCommerce blocks. Keep block comment attributes consistent with the saved HTML markup.
- Use template parts for recurring structural regions and patterns for reusable native block compositions.
- Use semantic landmarks and native controls. Keep nesting purposeful and manageable; follow the accessibility guidance in `docs/frontend/design-system-reference.html`.
- Follow the shared composition and locking policy; use the UI Implementation Guide only for verified implementation constraints or workarounds.

### PHP safety

- Guard direct access where appropriate and check optional files, functions, classes, and return values before use.
- Escape output for its context (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`) and sanitize applicable input.
- Keep functions focused. Avoid direct database operations, custom persistence, raw debug output, and logging personal or payment data.
- Use the project text domain `alice-theme` for translatable theme strings.

### Patterns

Use a PHP pattern only when needed for a reusable native block composition. Include WordPress pattern metadata and translate/escape PHP-rendered text and attributes. Patterns must not provide runtime data or business behavior.

## Before finishing

Review block markup, escaping, sanitization, translation, identifier prefixes, WooCommerce guards, and alignment with the theme's presentation boundary. Run applicable existing checks and use [Alice UX/UI audit](../alice-uxui-audit/SKILL.md) for affected frontend behavior. For merchant editing work, verify applicable editor behavior in the isolated preview.
