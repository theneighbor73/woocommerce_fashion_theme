# Sales page catalog presentation — temporary sprint record

**State:** Building
**Scope:** Reusable custom Page template for a Sales Catalog, assigned to regular pages through their native Template setting. Preserve the shared WooCommerce Product Catalog archive template and its existing behavior.
**Problem:** The owner enabled the WooCommerce sale-only Product Collection on the Sales page. The query returns sale products, but the page still renders through the generic single-page template with a basic three-column collection. The intended result is the existing Alice Product Catalog presentation with the collection limited to on-sale products.

## Direction

Copy the current Product Catalog block composition and reuse its catalog product-card pattern/styles in `templates/page-sales.html`. Register that template as **Sales Catalog** for Pages in `theme.json`; WordPress also applies it by slug to the existing `sales` page. Display the page title in the catalog introduction and set the collection query to custom/on-sale. Keep archive query inheritance and the shared archive template unchanged.

## Reproduction and expected outcome

1. Open `http://localhost:8080/home/sales/`.
2. The current route returns a generic page layout (`site-main--single`) and a three-column Product Collection. Its query includes `woocommerceOnSale: true`.
3. Expected: the route uses the Alice catalog layout, including its catalog introduction, toolbar, card treatment, four-column collection, and pagination, while listing sale products only.

## Rendered review

Dedicated worktree preview: `http://localhost:8084/home/sales/`.

Initial route evidence came from the owner-provided URL and a read-only HTML response. The template uses the catalog title treatment, product-card pattern, four-column grid, toolbar, and pagination with the sale-only query. **Sales Catalog** is registered as a reusable Page template and also applies automatically to the existing `sales` page by slug. In the rendered preview at 390px, the grid uses two columns and the loaded product images cover their rendered boxes. A merchant-saved assignment to a differently named page still needs isolated Site Editor verification.

**Needs owner decision:** The WooCommerce Product Filters block works visually inside the custom Product Collection, but selecting Size → Medium changes the filter URL without reducing the nine displayed products on this regular page. The Product Results Count block also has no count in this context. On the Shop archive, the same Medium filter reduces results to three. Clarify whether the Sales page needs functional filter/sort controls and a result count in addition to the catalog presentation before choosing how to handle these toolbar elements.

## Outcome

Pending implementation and owner review.
