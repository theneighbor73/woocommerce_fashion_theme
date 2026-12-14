# Mini-Cart drawer — focused refinement

**Issue:** [#76](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/76)
**State:** Owner review; the owner approved the treatment on 2026-12-14.
**Boundary:** The native WooCommerce Mini-Cart drawer opened from the shared header, including filled and empty states, product rows, quantity/removal controls, subtotal, and footer links. WooCommerce retains cart data and all commerce behavior. Do not change the Cart page in issue #52.

## Observed problem and intended result

The owner identified the open Mini-Cart as default-styled and asked it to follow Alice's design system. The supplied screenshot shows the filled drawer with product image/name/price/description, native quantity stepper and remove action, subtotal, checkout note, and View Cart / Go to Checkout actions. The current Component Design System documents navigation and filter drawers but has no Mini-Cart treatment.

The owner approved this proposed treatment: retain WooCommerce's native drawer behavior and content; apply Alice's existing surface, typography, spacing, control, and button styles to the drawer surface, item rows, quantity controls, and footer. This does not add or change an interaction or establish a new token.

## Reproduction and regression boundary

Open the Mini-Cart from the header with a populated cart. Check the drawer at compact, medium, and expanded widths. Keep the native close button, focus and Escape handling, overlay, cart links, quantity changes, removal, loading state, empty state, and checkout route functional. Check that the overlay remains above the header and that styling does not leak into the Cart page or unrelated WooCommerce drawers.

## Design-system gap and proposal

No component-specific Mini-Cart visual/state guidance exists. Use the approved system surface and foreground tokens, Alice plain typography for product and utility text, the editorial headline family for the drawer heading, existing spacing rhythm, visible native control boundaries/focus, and the established primary/secondary button hierarchy. Scope CSS to WooCommerce Mini-Cart drawer markup and preserve native markup and behavior. Record rendered differences and gaps below; file permanent component guidance only after the owner accepts the rendered result.

## Implementation and review

- The native drawer now uses the Alice surface and divider, title hierarchy, product link and price styles, quantity/remove controls, and primary/secondary action states. On compact widths it fills the viewport; from 600px up it is capped at WooCommerce's 480px drawer width. Item content scrolls while the footer stays available. No custom commerce behavior or JavaScript was added.
- Draft PR: [#77](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/77).
- Dedicated preview: `http://localhost:8083/oxford-shirt/`; branch `codex/76-mini-cart-drawer`, commit `a4f6eb477a4e93e22639ac988932cde8a8dfe418`. Open the header Mini-Cart to review the filled state. The preview is mounted from this worktree and remains running.
- The filled state was reviewed at 320×812, 592×823, 768×1024, and 1440×900; the empty state was reviewed at 320×812. Document width matched the viewport at every filled-state size. Compact widths use a full-width drawer; 768px and 1440px use a 480px drawer. The title stays clear at 320px, product rows wrap without horizontal overflow, and the footer actions remain reachable.
- Quantity and remove controls meet the 44px minimum target. Native quantity changed 1→2 and returned to 1 with the subtotal updating; removing the item showed the empty state; a product was added again so the preview remains filled. Escape and backdrop dismissal close the drawer; keyboard focus returns to the Mini-Cart trigger. Keyboard focus on the close control and empty-state primary link showed Alice's dark outline. No checkout link was followed and no order was placed.
- Product thumbnail check at 592×823: selected `vngoods_62_485323_3x4-100x100.jpg`, density-corrected intrinsic size 64×64 CSS px, rendered at 64×64 CSS px, device-pixel ratio 1. No upscaling; the responsive source loaded from port 8083. The Mini-Cart stylesheet returned HTTP 200 and plus/minus SVG masks returned HTTP 304. Browser console reported zero errors or warnings.

Site Editor and physical-device behavior remain unverified. Permanent Mini-Cart component guidance is deferred until the owner accepts the rendered result.

Authenticated Site Editor and physical-device behavior are unverified.
