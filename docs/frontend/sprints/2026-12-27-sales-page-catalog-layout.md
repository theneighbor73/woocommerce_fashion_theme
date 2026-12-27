# Sale-only catalog routes — temporary sprint record

**State:** Building; route family implemented and browser checked, owner acceptance pending
**Scope:** Reuse WooCommerce's existing product archive query and Alice Product Catalog template for the shop, product category, and product tag sale routes.

## Direction

Use `/shop/sales/`, `/product-category/{category}/sales/`, and `/product-tag/{tag}/sales/`. Each route keeps its archive context and constrains the main WooCommerce product query to current sale product IDs. The existing archive template supplies the layout and native toolbar. Preserve `/home/sales/` as an alias for the shop-wide sale route.

## Rendered verification

Dedicated worktree preview: `http://localhost:8084/`.

- `/shop/sales/` shows 11 sale products and a matching count. The toolbar works, and the page uses the existing four-column desktop and two-column mobile catalog layout.
- `/product-category/men/sales/` shows 7 sale products and the category heading/breadcrumb. Size → Medium narrows this route to 2 sale products and updates the count.
- `/product-tag/summer/sales/` shows 2 sale products and the tag heading/breadcrumb. Price high-to-low sorting keeps those 2 sale products and updates the selected sort label.
- The existing `/home/sales/` route remains an alias for the shop-wide sale archive.
- The archive template includes pagination. The local fixture has fewer products than the configured per-page limit, so a second page was not available to exercise.

## WooCommerce compatibility finding

The project's minimum remains WooCommerce 10.8.1. The route family uses the main product archive query, so filters, result count, sorting, and pagination stay in the native archive context without relying on newer custom-collection behavior.

## Outcome

Implementation is in draft PR #267. Await owner review of the route family. After acceptance, update #262 / PR #263 so merchant guidance describes the final route pattern and use, then complete permanent documentation closeout.
