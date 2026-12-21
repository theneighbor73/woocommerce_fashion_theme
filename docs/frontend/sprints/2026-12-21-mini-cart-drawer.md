# Mini-Cart drawer visibility

Issue [#196](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/196)

## Goal

Keep the WooCommerce cart drawer out of page flow until the shopper opens it. Preserve the header navigation and checkout cart link.

## Investigation

The screenshot shows Mini-Cart content below the footer. The browser preview contains WooCommerce's drawer portal after the footer, where it is normally hidden and positioned by WooCommerce styles. The issue did not reproduce in the initial browser session. Missing or delayed drawer styles could explain the screenshot. A direct link to the header pattern change remains unconfirmed.

## Change and review

The theme keeps the Mini-Cart overlay fixed and hides it while WooCommerce marks it closed. The rules apply only to the Mini-Cart overlay.

[Preview](http://localhost:8083/) uses the sprint worktree. Review the closed drawer below the footer, open and close the cart, and check the mobile layout. Browser review confirmed the drawer is fixed and hidden on the homepage at desktop width and on Shop at 390px. Opening the cart at desktop width makes it visible. The original screenshot condition and its cause remain unverified.
