# Account verification notice draft

Owner feedback for [#114](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/114): the email confirmation prompt on My Account Orders and Stock Notifications uses WooCommerce's blue information banner and a gray action, which do not fit Alice. The existing Component Design System documents a temporary add-to-cart success toast but has no persistent, actionable information notice. This is a proposed component for owner review, not permanent guidance yet.

## Proposed treatment

- Keep WooCommerce's native message, status semantics, confirmation URL, and rate-limited result behavior.
- Render the persistent notice in page flow on Alice's quiet surface, with a thin outline, a dark gold leading edge, and Alice's 24px information icon. Use body-medium text.
- Treat Confirm email address as a secondary action, with the existing transparent rest, dark hover, and light gold focus and pressed states. Let text and action wrap without clipping at narrow widths.
- Scope presentation to My Account; cover WooCommerce's block information banner and classic `.woocommerce-info` markup.

## Review

Preview routes: http://localhost:8083/my-account/orders/ and http://localhost:8083/my-account/stock-notifications/ . The agent browser is not authenticated, so the owner-supplied screenshot is the visual reference for the actual prompt. Synthetic native banner and classic notice markup was checked at 1280px and 390px: icon, message, and action align on one row when space allows; the action wraps below the message on narrow screens. The confirmation action's resting and keyboard-focus states were checked. The authenticated notice and Site Editor remain unverified. After the owner accepts the rendered component, file an illustrated example in `docs/frontend/component-design-system.html` and remove this temporary record.
