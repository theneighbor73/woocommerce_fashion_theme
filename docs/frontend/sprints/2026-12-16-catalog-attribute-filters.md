# Catalog attribute filters

Issue [#110](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/110)

## Scope

Replace the availability control with Size, Color and Material. Allow multiple selections per attribute and combine different attributes. Catalog and product search results show only products with the in-stock status.

## Review

- [Shop preview](http://localhost:8083/shop/)
- Playwright verified Green with Small and Medium, three removable selections, the combined URL and updated results.
- At 390px, the drawer remained usable and Escape returned focus to its trigger.
- The store has Color and Size global attributes. Material is omitted until the merchant creates the global attribute and assigns terms to products. Its populated state remains unverified.
- Authenticated Site Editor behavior remains unverified.

Owner review pending.
