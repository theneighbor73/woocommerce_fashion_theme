---
name: js-writing
description: Project JavaScript constraints for the Alice WordPress Block Theme.
---

# JavaScript Writing

## When to use

Use this skill when adding or changing theme JavaScript.

## Guidance sources

Before changing a UI slice, check the [Project Tracker](../../../docs/07.project-tracker.md) for current work and the relevant [UI Implementation Guide](../../../docs/frontend/09.ui-implementation-guide.md) entry for implementation constraints or workarounds. [Technical Constraints](../../../docs/constraints/05.technical-constraints.md) defines project boundaries; [Design Foundations](../../../docs/frontend/design-system-reference.html) defines shared interaction rules; [UI Tokens](../../../docs/frontend/08.ui-tokens.md) defines approved values.

These project documents are authoritative. Follow them if this skill conflicts with them and flag the conflict for correction.

## JavaScript rules

1. Use native WordPress/WooCommerce blocks and controls.
2. Use HTML and CSS when they provide the required presentation and state.
3. Use the WordPress Interactivity API only for a visual/interface interaction that cannot be achieved with the first two options.
4. Do not add custom blocks, React, jQuery, REST/Store API calls, or a client-side storefront.

If a requirement cannot be achieved within these limits, stop and follow the escalation process in Technical Constraints.

### Progressive enhancement

- Preserve native links, forms, and controls. The interface should remain understandable if enhancement code does not run.
- Keep scripts small, scoped to the affected interface, and loaded only where needed.
- Use semantic HTML and native keyboard behavior. Manage focus only when the interaction requires it.
- Apply the accessibility target in `docs/frontend/design-system-reference.html`; verify keyboard access, focus visibility, names/state exposure, and reduced motion.
- Avoid unnecessary DOM changes, dependencies, global state, and event handlers.
- Handle reduced motion in CSS; JavaScript should not create essential motion or hide essential content.
- Do not send network requests or change commerce state from theme scripts.

## Before finishing

Explain why native behavior and CSS alone do not meet the requirement. Confirm fallback behavior, keyboard and focus usability, reduced-motion behavior, and that no commerce behavior was added. Report applicable existing checks and any manual browser review needed for runtime behavior.
