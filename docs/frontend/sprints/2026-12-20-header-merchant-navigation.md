# Header merchant navigation

## Goal and agreed controls

Keep automatic WooCommerce categories first and append the published WordPress Navigation menu named exactly **Header Navigation Menu**. Merchants create and edit it in Site Editor → Navigation. The default header finds it automatically without saving a Header template part.

## Implementation

The header-scoped Product Categories block in `inc/interactivity.php` looks up the published navigation post by title once per request. It renders the native Navigation block and adapts its list to Alice's existing dropdown styles and interaction. Other Navigation and Product Categories blocks remain unaffected.

A missing, unpublished, renamed or empty menu leaves the automatic categories alone. Restore the exact name to reconnect a renamed menu. Duplicate names are ambiguous to merchants; the oldest matching published menu is used. Avoid duplicates.

## Review

[Isolated Site Editor](http://localhost:8082/wp-admin/site-editor.php) · [Storefront](http://localhost:8082/) · [Draft PR #158](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/158) · [Milestone](https://github.com/theneighbor73/woocommerce_fashion_theme/milestone/12)

Branch `codex/157-header-merchant-navigation`. Owner published Header Navigation Menu with About, nested Contact, and Blog. The storefront now shows Men, Women, About, Blog without a saved header menu reference.

The isolated browser checked 1280px, 768px and 390px. Keyboard focus reveals Contact at desktop and tablet widths and Tab then Enter reaches the Contact page. At 390px the disclosure opens and the nested links are visible. About, Contact and Blog returned HTTP 200. A tablet focus/hover breakpoint was corrected during review. Physical touch and native editor reset remain unverified.

PHP and JavaScript syntax and whitespace checks passed. Owner rendered acceptance is pending. After acceptance, file the merchant steps and naming caveats in the merchant guide and the implementation mapping in the UI Implementation Guide.

## Owner visual feedback

The owner identified different alignment and missing submenu indicators on merchant links. The adapter now removes native Navigation presentation classes that overrode the shared header styles. Category and merchant links use the same alignment, typography, target height and submenu indicators.

Browser measurements at 1280px confirmed all four links share a 44px target and vertical position. Men, Women and About have matching submenu indicators. At 390px all links have matching 44px targets and the compact presentation. Keyboard focus still reveals Contact. Owner review of the correction is pending.
