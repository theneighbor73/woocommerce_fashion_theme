# Styled Product Collection — temporary sprint record

**State:** Building
**Scope:** A sitewide native WooCommerce Product Collection pattern, replacing the homepage's existing Homepage Featured Products pattern reference. Merchants can change the collection/query while retaining Alice's section and product-card composition.
**Problem:** The homepage's current Featured Products pattern is a good visual standard, but merchants changing to another collection type may encounter a different card structure or responsive presentation.

## Direction

Create a sitewide `Styled Product Collection` pattern that preserves editable section heading and action content plus the native Product Collection and Alice product-template blocks. Start with a New Arrivals query as the default; collection/query and pagination remain native merchant controls. Keep the structure unlocked and independently editable.

## Rendered review

Dedicated isolated preview: http://localhost:8086/.

The copied database retained a saved custom `wp_template` for `alice//front-page`, which overrode the theme's `templates/front-page.html` file. With owner authorization, I reset that template in the isolated preview's Site Editor. The frontend now resolves the theme template, renders the `Styled Product Collection` pattern, and shows four New Arrivals cards. Playwright confirmed two columns at 390px and 768px, and four at 1440px, with 16px column / 32px row gaps. The other preview database and port were left untouched.

In the isolated Site Editor, selecting Products by Category through the collection chooser replaced the pattern collection's Product Template children with WooCommerce's preset defaults and started with an empty category query. The frontend then hid the empty collection. This explains the reported editor/frontend behavior. The query-type control and category filters remain available; changing those settings on the existing pattern collection preserves its child blocks. Product-by-category preset behavior still needs a configured category before products render. This distinction will be documented for merchants: prefer changing the existing collection's query settings to preserve the Styled Product Collection card composition; the collection chooser applies the selected preset's default Product Template and query choices.

## Outcome

Theme pattern and front-page reference are implemented. Owner-approved saved template reset is completed in the isolated 8086 database. Playwright confirms four New Arrivals cards, 2 columns at 390px and 768px, and 4 columns at 1440px, with 16px/32px gaps. Product by Category preset selection was reproduced in Site Editor; it replaces template children and its default empty query renders no cards until categories are selected. The next iteration should clarify and verify query-setting edits that preserve the pattern's card composition and communicate the preset behavior before owner review.
