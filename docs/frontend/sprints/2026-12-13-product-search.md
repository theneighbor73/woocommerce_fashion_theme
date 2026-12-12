# Product Search — temporary sprint record

**State:** Implemented and self-reviewed; owner review pending.
**Issue:** [#56](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/56).
**Branch:** `codex/56-product-search`.
**Worktree:** `/home/theneighbor73/.codex/worktrees/56-product-search/alice`.
**Preview:** http://localhost:8083/.
**Baseline:** current `origin/dev` at `a4f648f95dd56bd43f99d4c3952026629aae83a5`.

## Intent and bounds

Use Alice's accepted Catalog cards, grid, result count, pagination and native filter/sort presentation for product-only header searches. WooCommerce and WordPress keep control of matching, sorting, filtering and page state. Show the search term and a useful retry route when there are no matches. Generic WordPress search, ranking, and the known native numeric price-order issue remain outside this sprint.

## Baseline evidence

The shared header uses a native `core/search` block with `query.post_type=product`. Playwright submitted queries through that header at `http://localhost:8080/`:

- `shirt` routed to `/?s=shirt&post_type=product`, rendered the dynamic heading “Search results for: ‘shirt’”, and returned 12 products in WooCommerce's default product-search output.
- `sweater men` returned zero products and only the search heading, with no contextual retry action.
- `a` returned 29 products; WooCommerce reported 26 on the first page and 3 on the next page.
- Exact `sweater` redirects to the matching product permalink; this native exact-match behavior is preserved.

The rendered search route receives WooCommerce's `product-search-results` block template. Alice has no theme override, so the plugin's legacy-template fallback renders it. The same search request loads `catalog.css` and `catalog-drawer.js`, so Product Search can reuse the existing catalog asset condition without editing the `inc/assets.php` file reserved by #52.

## Coordination boundaries

- `patterns/catalog-filters.php` is reserved by #55; Product Search references it without edits.
- `inc/assets.php` is reserved by #52; baseline asset delivery is already correct for product-search requests.
- `docs/frontend/component-design-system.html` is reserved by #52 and #55, and `docs/frontend/09.ui-implementation-guide.md` by #52. Defer those permanent documentation edits until release.
- `docs/07.project-tracker.md` has an in-progress coordination update in #55's worktree. Update it after that claim is published.

## Implementation and verification

Implementation extracts the shared native product-card blocks into a theme pattern and uses them from Catalog and WooCommerce's product-search-results template. The query, Filter & sort, result count, and pagination remain native. The search empty state includes a native product search form and the configured Shop link.

## Rendered verification

Verified on the isolated preview at `http://localhost:8083/` with Playwright; port 8080 remained untouched.

- Matching `shirt` search: header submission returns `/?s=shirt&post_type=product`, shows the searched term, 12 products, shared catalog cards and toolbar.
- Empty `sweater men` search: shows the term, “No products found,” an editable product-search retry field and a Shop link. Submitting `shirt` from the retry form preserves `post_type=product`.
- Broad `a` search: first page shows 26 of 29 results; clicking Page 2 routes to `/page/2/?s=a&post_type=product`, shows results 27–29, and retains the term heading.
- Native stock filtering and date sorting both retained `s=a&post_type=product`; the stock facet reduced results to 24. Numeric price ordering was deliberately not evaluated.
- Responsive matching and empty states checked at 320, 390, 768, and 1440 CSS px. The product grid uses two columns at compact widths and four at desktop widths; no horizontal overflow was found. The native filter drawer opened at compact width.
- Shop regression: `/shop/` still shows 26 of 32 results, four columns at 1440 px, two at 390 px, pagination and the native Filter & sort trigger.
- Browser console reported no errors. Site Editor and physical-device behavior remain unverified.

The draft PR is ready for owner review. Permanent design-system/UI-guide updates and the Project Tracker coordination edit remain deferred while #52/#55 own the relevant file reservations.
