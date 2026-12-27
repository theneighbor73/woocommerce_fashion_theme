# Native product card collections — temporary sprint record

**State:** Owner review
**Scope:** Native WooCommerce product collection blocks on merchant-created pages and templates, including grid and carousel presentation. Preserve WooCommerce query, navigation, variation, price, availability, and cart behavior.
**Problem:** Alice's shared product card styles apply to the native Product Collection template markup and selected theme contexts. Merchants report other native collection blocks render inconsistently. The legacy `.wc-block-grid__products` markup was scoped to the empty Cart, leaving other legacy native collection blocks without the shared card treatment.

## Direction

Apply the Alice shared product-card anatomy and presentation to WooCommerce's reusable native product card markup across collection types. Preserve collection-specific layout and horizontal scrolling behavior. Reproduce using representative grid and carousel collections on a regular page and compare with homepage/catalog cards. Recheck responsive layout and single-product related products.

## Rendered review

Preview: http://localhost:8085/. [Dedicated 8085 native card review](http://localhost:8085/wp-content/themes/alice/docs/frontend/sprints/2026-12-27-native-product-card-review.html) fetches WooCommerce's rendered Product New block from this same preview and removes Alice-only grid classes. It is a temporary review fixture, not a saved storefront page. At 390px, it renders two 171px cards with 171px images. The first browser pass exposed WooCommerce's transparent 8px card borders, which the final shared-grid reset removes. Browser-only legacy grid reproduction screenshot: [phone viewport](2026-12-27-native-legacy-grid-preview.png). On `/cart/`, the native empty-Cart Product New block supplied a real legacy WooCommerce product grid. A browser-only clone of that grid with Alice-specific classes removed reproduced the markup used by merchant-placed legacy grids. At desktop width, the clone retained WooCommerce flex layout while its card became flex, its image wrapper used the approved 3:4 ratio, and its title used the shared card typeface. At 390px, the image box measured 171px wide and the selected responsive image reported 195 natural CSS pixels. The native Product Collection on `/home/sales/` remained present.

The first draft applied the shared grid gap to legacy flex grids, which could change WooCommerce column wrapping. The rule was narrowed to Product Collection and Alice grids; the legacy collection keeps WooCommerce layout spacing. No merchant-authored carousel page is available in this preview, so carousel layout behavior remains unverified. Shared card styling applies to legacy grids inside such a layout, but carousel controls and sizing remain owned by its block or plugin.

## Owner feedback and alignment

The owner asked for a direct comparison with the front page and product archive. At 390px, the [homepage reference](2026-12-27-home-card-reference.png) uses two 171px cards, 16px column gap, 32px row gap, 3:4 images, and no card CTA. The initial [legacy grid draft](2026-12-27-native-legacy-grid-preview.png) wrapped into one narrow column and exposed WooCommerce's Select options button. The product archive at desktop width used four 288px cards with the same 16px/32px gaps.

The revised legacy grid uses two columns below 840px, the block's selected column count above that width, and the shared gaps. It removes legacy card padding and omits the CTA and rating row to match the approved card anatomy; product links remain. The [revised phone capture](2026-12-27-legacy-card-aligned.png) shows two 171px cards with matching image, title, and price rhythm. At a 1280px viewport, the same legacy grid kept four columns with 16px/32px gaps; its first selected image reported 320 natural CSS pixels for a 178px slot in the narrow Cart content container. A browser clone was used because no merchant-authored legacy grid page exists in the preview.

## Outcome

Draft implementation is in PR #266. Owner rendered review and acceptance are pending. A merchant-authored legacy collection page and carousel remain unverified in this preview; the browser-only legacy grid reproduction verifies the shared card CSS independently of Alice-specific classes.
