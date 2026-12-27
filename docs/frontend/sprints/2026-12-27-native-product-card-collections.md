# Native product card collections — temporary sprint record

**State:** Building
**Scope:** Native WooCommerce product collection blocks on merchant-created pages and templates, including grid and carousel presentation. Preserve WooCommerce query, navigation, variation, price, availability, and cart behavior.
**Problem:** Alice's shared product card styles apply to the native Product Collection template markup and selected theme contexts. Merchants report other native collection blocks render inconsistently. The legacy `.wc-block-grid__products` markup was scoped to the empty Cart, leaving other legacy native collection blocks without the shared card treatment.

## Direction

Apply the Alice shared product-card anatomy and presentation to WooCommerce's reusable native product card markup across collection types. Preserve collection-specific layout and horizontal scrolling behavior. Reproduce using representative grid and carousel collections on a regular page and compare with homepage/catalog cards. Recheck responsive layout and single-product related products.

## Rendered review

Preview: http://localhost:8085/. On `/cart/`, the native empty-Cart Product New block supplied a real legacy WooCommerce product grid. A browser-only clone of that grid with Alice-specific classes removed reproduced the markup used by merchant-placed legacy grids. At desktop width, the clone retained WooCommerce flex layout while its card became flex, its image wrapper used the approved 3:4 ratio, and its title used the shared card typeface. At 390px, the image box measured 171px wide and the selected responsive image reported 195 natural CSS pixels. The native Product Collection on `/home/sales/` remained present.

The first draft applied the shared grid gap to legacy flex grids, which could change WooCommerce column wrapping. The rule was narrowed to Product Collection and Alice grids; the legacy collection keeps WooCommerce layout spacing. No merchant-authored carousel page is available in this preview, so carousel layout behavior remains unverified. Shared card styling applies to legacy grids inside such a layout, but carousel controls and sizing remain owned by its block or plugin.

## Outcome

Pending implementation and owner review.
