# Button focus

[Issue #101](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/101)

## Scope

Use each button's pressed appearance for pointer and keyboard focus, including primary, secondary, outline, inverse and icon controls. Keep links, fields, tabs and native disabled behavior distinct. Preserve a system focus outline in forced-colors mode.

## Review

[Homepage](http://localhost:8084/) · [Shop](http://localhost:8084/shop/) · [Product](http://localhost:8084/oxford-shirt/) · [Account](http://localhost:8084/my-account/)

Branch `codex/101-button-focus`, based on `b994e0d`. At 390px and 1024px, Playwright checked keyboard focus on visible homepage actions, header icons, catalog filter, product actions and quantity controls, and the login submit button. Focus uses the pressed fill without an outer outline or shadow. The preview remains running. Checkout and populated cart drawer require cart data and remain unverified. Site Editor and forced-colors rendering remain unverified.

Owner review is pending.

Follow-up: reproduced the WordPress outline after a pointer click. The pressed treatment now applies to all focus, including pointer focus.

Owner refinement: light-surface action buttons and cart drawer controls use soft gold on focus and press without a contrasting border. Dark-surface buttons retain brand gold.

Owner refinement: filled buttons have no contrasting border in any state. Transparent buttons retain their outline.

Follow-up: mini-cart hover rules could override focused footer buttons while the pointer remained over them. Hover now applies only outside active and focus states.

The owner requested a trial of the lightest gold tint. The shared pressed color now uses #F2E8D4.
