# Mini-Cart landscape scrolling

## Scope

Restore smooth scrolling for the product list in the native WooCommerce Mini-Cart drawer when a shopper has several products in the cart, with phone landscape as the primary case. Keep the drawer heading and footer actions available. No change to cart content, actions, or product archive layouts.

## Existing guidance

The Component Design System's Mini-Cart drawer section already says to keep the product content scrollable above the footer and follow the fixed-header/fixed-footer drawer pattern. The UI Implementation Guide maps the native WooCommerce Mini-Cart to `assets/css/site-header.css` and describes the item area scrolling above the footer. No permanent rule change is needed.

## Reproduction and cause

- Worktree preview: `http://localhost:8085/`
- Route used: `/airism-relaxed-v-neck-t-shirt/`
- Cart: four distinct simple products added through the storefront.
- Primary viewport: 667×375 CSS pixels, drawer open.
- Before the fix, the drawer had `scrollHeight: 891` and `clientHeight: 375`; the item list's `scrollHeight` equaled its unconstrained `clientHeight` of 709. The item list was not the effective scroll container, leaving the footer below the visible viewport.
- Cause: `.wp-block-woocommerce-mini-cart-contents` did not establish the bounded flex column needed to constrain `.wc-block-mini-cart__items`.

## Change

In `assets/css/site-header.css`, make the drawer contents a border-box, full-height flex column with hidden overflow and zero minimum height. This gives the existing item-list flex and overflow rules a bounded region to scroll within.

## Rendered verification

- At 667×375 with four products, the drawer stayed at `scrollHeight/clientHeight: 375/375`. The items region was `709/192` and its `scrollTop` advanced from 0 to 168 on PageDown. The footer remained at y=234 through y=375, the page behind the drawer remained at scroll position 0, and the focused quantity remained 1. Escape closed the drawer and returned focus to the Mini-Cart opener.
- At 390×844, the drawer filled the viewport, the footer remained at the bottom (y=703 through 844), and the item region was scrollable (`709/661`). Document width matched the viewport.
- At 1280×800, the drawer retained its 480px panel width and viewport height; the footer remained at the bottom (y=659 through 800), and the item region was scrollable (`709/617`). Document width matched the viewport.

## Review status

Awaiting owner review of the rendered preview. No product archive files were changed.
