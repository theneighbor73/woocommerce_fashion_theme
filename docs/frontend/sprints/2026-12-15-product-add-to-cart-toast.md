# Single-product add-to-cart success toast

**State:** Owner review
**Scope:** Successful native WooCommerce add-to-cart feedback on single product pages. Keep WooCommerce's message and announcement, remove its View cart link, and prevent the notice from shifting the page. Other notices and routes are excluded.
**Problem:** On `/oxford-shirt/`, adding the product inserts the success notice in normal flow above the product intro. At a 930px viewport it occupies 82px and moves the content; it also includes a View cart link. The native banner has `role="alert"`.

## Direction

Use the existing native WooCommerce success banner as Alice's toast surface. Anchor its store-notices wrapper below the sticky header, above the pane layer, and outside document flow. Preserve its native success colors, icon, text, and live announcement. Hide only the View cart action. Keep the toast visible for five seconds, then fade and hide it; honor reduced-motion preferences with an immediate hide at the same timeout. Use the safe-area insets and layout margins at all viewport widths. Do not add commerce behavior or a custom notice implementation.

## Rendered review

- Dedicated preview: http://localhost:8084/
- Route: [Oxford Shirt](http://localhost:8084/oxford-shirt/)
- Reproduction: submit the native Add to cart form.
- Baseline: success banner is before the product intro, occupies 82px, and includes View cart.
- Expected: success banner overlays the page under the sticky header without changing product content geometry; message remains readable; View cart is absent from visual and keyboard navigation.
- Nearby behavior: product add-to-cart continues to produce WooCommerce's role=alert success message and update native cart state.
- At 1440×900, the success toast is centered below the 88px sticky header at 96px from the viewport top. Its wrapper is fixed at z-index 400; the product intro remains at y=205px, matching the no-notice layout.
- At 320×800, the toast is 288px wide, wraps the message to two lines, and stays below the compact sticky header. The page has no horizontal overflow; the product intro remains at y=193px.
- At both widths, the WooCommerce success message retains `role="alert"`; the View cart link has `display:none` and no rendered box.
- The native mini-cart count updates to 1 after adding the product. A second add reloads the native notice and restarts the toast timer.
- The notice is hidden after five seconds. With reduced motion enabled, it remains visible for the same interval and hides without the opacity fade.
- Owner feedback: remove the redundant black focus outline from the non-interactive toast. A scoped `:focus-visible` override keeps WooCommerce's programmatic focus and `role="alert"` while restoring the default success-banner appearance. The focused alert was rechecked at 1000×650; computed outline is `none` and the screenshot shows no black ring.
- Site Editor behavior remains unverified.

## Outcome

Owner review and acceptance pending. No permanent component-system rule is changed; the existing system defines toast placement layer and safe-area treatment, while this sprint only applies those existing roles to WooCommerce's native product success notice. No automated tests were added or run.
