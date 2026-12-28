# Styled Product Collection — temporary sprint record

**State:** Building
**Scope:** One sitewide native WooCommerce Product Collection pattern, replacing the outdated Homepage Featured Products pattern in the front page and editorial landing page. Merchants can change the collection/query while retaining Alice's section and product-card composition.
**Problem:** The homepage's current Featured Products pattern is a good visual standard, but merchants changing to another collection type may encounter a different card structure or responsive presentation.

## Direction

Create a sitewide `Styled Product Collection` pattern that preserves editable section heading and action content plus the native Product Collection and Alice product-template blocks. Start with a New Arrivals query as the default; collection/query and pagination remain native merchant controls. Keep the structure unlocked and independently editable.

## Rendered review

Dedicated isolated preview: http://localhost:8086/.

The copied database retained a saved custom `wp_template` for `alice//front-page`, which overrode the theme's `templates/front-page.html` file. With owner authorization, I reset that template in the isolated preview's Site Editor. The frontend now resolves the theme template, renders the `Styled Product Collection` pattern, and shows four New Arrivals cards. Playwright confirmed two columns at 390px and 768px, and four at 1440px, with 16px column / 32px row gaps. The other preview database and port were left untouched.

In the isolated Site Editor, selecting Products by Category through the collection chooser replaced the pattern collection's Product Template children with WooCommerce's preset defaults and started with an empty category query. The frontend then hid the empty collection. This explains the reported editor/frontend behavior. The query-type control and category filters remain available; changing those settings on the existing pattern collection preserves its child blocks. The isolated preview was then configured with the Men category. The category preset rendered 9 cards, 2 columns at 390px, the shared 3:4 image, 16px title/24px line, and no product buttons. Its preset also inserts an internal “Products by Category” heading, so shared CSS now hides that nested preset heading inside this pattern, retaining the pattern's own “Selected for everyday” section heading. The saved isolated preview remains configured to Men for owner review.

Playwright compared the category collection with the 8080 homepage at 390px, 844px, 768px, 1024px, 1440px, and 1920px. Initially, changing collection type removed `homepage-products-grid`, which made the category collection shrink on wider screens. The collection now gets the same centered 1120px maximum width and responsive page gutters through the globally loaded `product-cards.css`. At every tested width, collection bounds, card widths, and columns now match 8080: respectively 171px/2 columns, 183px/4, 352px/2, 228px/4, and 268px/4 at both 1440px and 1920px. The 3:4 image frame and 16px title also match. Verified on `/cart/` that the shared stylesheet and sitewide pattern rule load outside the homepage. No collection product count was changed.

The selected collection includes an out-of-stock product whose WooCommerce preset template omitted the Product Stock Indicator block. The theme now supplies the WooCommerce availability text for preset cards missing that native block, while preserving existing indicators. Playwright verified one “Out of stock” badge at the 12px image inset, the Sale badge hidden for that product, and no visible badge for in-stock cards at all six widths. The native archive template was also checked for duplicate indicators. The Site Editor currently labels the selected preset “Hand-Picked Products.”

## Outcome

Theme pattern and front-page reference are implemented. Owner-approved saved template reset is completed in the isolated 8086 database. The current Hand-Picked Products preset renders the out-of-stock product with a single 12px-inset “Out of stock” badge and hides its Sale badge. In-stock cards do not show a stock indicator. The preset's missing stock block is handled by a scoped WooCommerce rendering fallback that reuses WooCommerce's availability text; existing native indicators remain single. Playwright verified this behavior at 390px, 844px, 768px, 1024px, 1440px, and 1920px, and checked catalog cards for duplicates. The collection layout comparison against 8080 remains exact at all six sizes. The collection width rule is in globally loaded `product-cards.css`; its rule was verified on `/cart/`. No product count was changed. Owner review is pending.
