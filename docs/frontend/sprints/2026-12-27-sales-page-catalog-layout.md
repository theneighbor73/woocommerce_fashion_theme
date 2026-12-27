# Sales catalog archive — temporary sprint record

**State:** Building; implementation and browser behavior verified, owner acceptance pending
**Scope:** Serve the existing Sales URL through WooCommerce's main product archive query and the existing Alice Product Catalog archive template.
**Problem:** The original regular Sales page used a custom Product Collection query. It showed sale products, but its filters did not constrain that custom collection on the installed WooCommerce 11.3.2, and the archive results-count and sorting blocks read the global WooCommerce loop. The user asked to preserve the full archive toolbar and chose a dedicated archive route.

## Direction

Resolve the existing `sales` page path to a product archive query, constrain that main query with WooCommerce's `wc_get_product_ids_on_sale()`, and let `archive-product.html` provide the shared catalog presentation. This keeps filters, result count, sorting, and pagination in WooCommerce's native archive context. Preserve filter and sorting query vars when routing. The page path remains `/home/sales/`; it is no longer a selectable Page template.

## Rendered verification

Dedicated worktree preview: `http://localhost:8084/home/sales/`.

- At 1280px, the page uses the existing four-column Product Catalog layout. At 390px, it uses two columns with no horizontal overflow.
- The initial archive query shows 11 products; all 11 are sale products. The native count reports “Showing all 11 results.” The heading and document title say “Sales.”
- Operated the toolbar: selecting Size → Medium updates the URL and returns three matching sale products; the count updates to three.
- Operated sorting: choosing price high-to-low updates the URL and displays the sale products in that order; the count remains 11.
- The shared archive template includes pagination. This local fixture has fewer products than the configured per-page limit, so a second page was not available to exercise.

## WooCommerce compatibility finding

The project's minimum remains WooCommerce 10.8.1. Version 11.4 adds support for nested Product Filters inside custom collections on regular pages, but its Product Results Count and Catalog Sorting blocks still use the global loop. The archive route uses the main product query, so the native toolbar works without depending on that newer custom-collection behavior.

## Outcome

Implementation is in draft PR #267. Await owner review of the rendered Sales route. After acceptance, update #262 / PR #263 so merchant guidance describes the archive route and its use, then complete permanent documentation closeout.
