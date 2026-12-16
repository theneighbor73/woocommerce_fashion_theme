# Catalog attribute filters

Issue [#110](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/110)

## Scope

Replace the availability control with Size, Color and Material. Allow multiple selections per attribute and combine different attributes. Catalog and product search results show only products with the in-stock status.

## Review

- [Shop preview](http://localhost:8083/shop/)
- Playwright verified Green with Small and Medium, three removable selections, the combined URL and updated results.
- At 390px, the drawer remained usable and Escape returned focus to its trigger.
- Updated against the accepted product variation design on dev. Native filter chips show circular colors, square size images and rectangular material textures when configured. Text-only terms remain readable.
- Selected values appear beside each attribute label. Multiple selections are listed in the caption.
- Playwright verified Green with Small and Medium, Cotton selection, readable Blue without a configured swatch, and all three groups on product search. The 390px drawer and Escape focus return were checked.
- Visual values come from the store’s configured terms. Missing attributes or terms remain hidden when no matching products exist.
- Authenticated Site Editor behavior remains unverified.

- The drawer uses the existing plus icon for collapsed sections and minus icon for expanded sections. Native disclosures retain keyboard operation and their initial expanded state.
- Playwright verified the icon change and keyboard focus on the 390px drawer.

Owner review pending.
