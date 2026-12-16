# Form field focus

Issue [#98](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/98) tracks this focused refinement.

## Scope

Text entry and select fields should retain native behavior and visible focus without an outer outline. Update the shared component guidance first. Use the existing field or container border for focus without a shadow or underline. Keep native choice controls and buttons visibly focused. Preserve validation and system high-contrast support.

## Review

Dedicated preview [My Account](http://localhost:8083/my-account/), [Shop](http://localhost:8083/shop/), [Product](http://localhost:8083/oxford-shirt/), and [Checkout](http://localhost:8083/checkout/). Checkout requires a cart item.

Chromium checks covered search, login and password keyboard navigation, catalog filter inputs, product quantity and review fields, and checkout fields. Compact account navigation and forced colors were checked at 390px. Checkout was opened with a session cart item without placing an order. Site Editor and physical devices remain unverified. Owner rendered review is pending.

## Search review feedback

The owner requested the same border-only focus treatment for all fields. Search and quantity use their container borders. The search button retains its pressed appearance on focus.
