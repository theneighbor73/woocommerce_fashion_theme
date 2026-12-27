# Sale-only catalog routes — temporary sprint record

**State:** Owner accepted the route family; permanent documentation closeout is ready for review
**Scope:** Reuse WooCommerce's existing product archive query and Alice Product Catalog template for the shop, product category, and product tag sale routes.

## Direction

Use `/shop/sales/`, `/product-category/{category}/sales/`, and `/product-tag/{tag}/sales/`. Each route keeps its archive context and constrains the main WooCommerce product query to current sale product IDs. The existing archive template supplies the layout and native toolbar.

## Rendered verification

Dedicated worktree preview: `http://localhost:8084/`.

- `/shop/sales/` shows 11 sale products and a matching count. The toolbar works, and the page uses the existing four-column desktop and two-column mobile catalog layout.
- `/product-category/men/sales/` shows 7 sale products and the category heading/breadcrumb. Size → Medium narrows this route to 2 sale products and updates the count.
- `/product-tag/summer/sales/` shows 2 sale products and the tag heading/breadcrumb. Price high-to-low sorting keeps those 2 sale products and updates the selected sort label.
- `/shop/sales/` paginates 28 sale products at 26 per page: page 1 shows 1–26 and links to page 2; `/shop/sales/page/2/` shows 27–28 and its Previous and page 1 links return to the first page.

## WooCommerce compatibility finding

The project's minimum remains WooCommerce 10.8.1. The route family uses the main product archive query, so filters, result count, sorting, and pagination stay in the native archive context without relying on newer custom-collection behavior.

## Outcome

Implementation and the merchant route guide are in draft PR #267. The owner accepted the route family and requested removal of the temporary `/home/sales/` placeholder alias. This report will be removed when the permanent documentation closeout is approved.
