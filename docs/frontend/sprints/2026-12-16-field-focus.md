# Form field focus

Issue [#98](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/98) tracks this focused refinement.

## Scope

Text entry and select fields should retain native behavior and visible focus without an outer outline. Update the shared component guidance first. Use an inset boundary for bordered fields and an inset underline for borderless search and quantity inputs. Keep native choice controls and buttons visibly focused. Preserve validation and system high-contrast support.

## Review

Dedicated preview [My Account](http://localhost:8083/my-account/), [Shop](http://localhost:8083/shop/), [Product](http://localhost:8083/oxford-shirt/), and [Checkout](http://localhost:8083/checkout/). Checkout requires a cart item.

Chromium checks covered search, login and password keyboard navigation, catalog filter inputs, product quantity and review fields, and checkout fields. Compact account navigation and forced colors were checked at 390px. Checkout was opened with a session cart item without placing an order. Site Editor and physical devices remain unverified. Owner rendered review is pending.

## Search review feedback

Remove the dark underline from search. Focus the existing container border and use the pressed appearance for the search button on focus. Verify header and general search with keyboard navigation, compact width and forced colors.
