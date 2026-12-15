# Product and blog pagination — temporary sprint record

**State:** Updated three-page window preview ready for owner review; permanent component guidance remains pending.
**Scope:** Shop, product category/tag archives, product search, and the Blog posts index/archive Query Loop. Keep native WordPress and WooCommerce pagination behavior.

## Problem and reproduction

On the dedicated preview, open `/shop/` and inspect the pagination at the bottom. The first-page `1` is a 44px current-page span with a 1px underline spanning the full target; `2` and `Next Page` are 44px and 98px links with their separate default text underlines. The result feels visually inconsistent even though the targets meet the 44px minimum. On product search, `/?s=a&post_type=product` returns 29 products and reproduces the same first-page state. Its page-two route is `/page/2/?s=a&post_type=product`.

The Component Design System has no pagination component definition. Existing guidance does establish 44px minimum targets, standalone-link states, current navigation semantics, and tabs that mark selection with stronger text and an underline. It does not define the selected-page treatment, pagination spacing, or how previous/next links relate to page numbers. Do not treat the current catalog CSS or Blog appearance as approved shared rules.

On the Blog archive at `/blog/`, eight posts render per page across three pages. Before the change, page numbers and Next Page were spread across the 1120px content row; numeric links were only about 10px wide and 21px high, and Next Page was 82px by 24px. The native `space-between` layout also added automatic margin to the trailing link.

## Working direction for owner review

Use a compact, text-led pager that follows Alice's standalone-link treatment for clickable links. Keep each interactive target at least 44px. Mark only the current page with one underline, with regular text weight; it is a non-link. Clickable page numbers and previous/next links use the standalone-link default and interaction states. Show at most three consecutive page numbers centered on the current page, clamped to the start or end of the range. Use native left/right arrows with the Previous Page and Next Page labels. Center the Blog pager through its native Query Pagination layout and allow wrapping. Preserve visible keyboard focus, native `aria-current="page"` semantics, and Blog's query-string pagination workaround. This is still a rendered proposal; do not file it as permanent guidance until accepted.

The product and Blog instances share the new focused `assets/css/pagination.css`; the Blog pattern uses native centered, wrapping Query Pagination layout attributes rather than CSS overriding the native `space-between` alignment. A render filter retains only the three page-number links around the current page while preserving the original WordPress/WooCommerce link markup. Native `paginationArrow` settings provide the directional arrows.

## Nearby behavior to recheck

- Product pages 1 and 2, including Previous Page and Next Page visibility; confirm the selected page is announced with `aria-current="page"` and only available destinations are links.
- Shop archive, a product taxonomy archive, and multi-page product search; pagination must preserve native query and filter/sort behavior.
- Keyboard tab focus and activation, pointer hover/press, no-hover/touch default, and narrow-width wrapping.
- Review the Blog posts index at pages 1, 2, and 3; verify the query-string pagination route, selected-page state, available previous/next links, and narrow-width wrapping.

## Rendered review

- Preview: [Blog, page 1](http://localhost:8083/blog/), [page 2](http://localhost:8083/blog/?paged=2), [page 3](http://localhost:8083/blog/?paged=3), [Shop](http://localhost:8083/shop/), [product search, page 1](http://localhost:8083/?s=a&post_type=product), [product search, page 2](http://localhost:8083/page/2/?s=a&post_type=product).
- Blog has 8 posts per page, 3 pages total, and 5 posts on page 3. Direct page-two and page-three query-string routes work. Page 1 shows current page 1 and Next Page; page 2 shows Previous Page, page links 1–3, and Next Page; page 3 shows Previous Page and current page 3 with no Next Page.
- At 1440px, Blog page 1 is centered beneath the archive. At 320px and 390px, Blog page 2 wraps Next Page onto a second row without horizontal overflow; each page/previous/next target stays at least 44px. Blog page 3 fits on one row at 320px. Product Shop and search page 1/2 retain the same 44px targets and current-page treatment after the shared stylesheet move.
- Fine-pointer hover and keyboard focus were checked on Blog. Tab focus keeps the 2px global outline with 3px offset; Enter on Next Page navigates to `?paged=2`. Click on Next Page from page 2 navigates to `?paged=3`. Default links are quiet, current page uses 500 weight and one underline. A transient pressed underline and physical touch behavior were not separately verified.
- At 320px, 390px, and 1440px, no horizontal overflow appeared in the reviewed Blog/Product pagination routes. Site Editor behavior remains unverified.
- After the owner's direction, Blog page 2 now displays pages 1, 2, and 3 with `← Previous Page` and `Next Page →`. Product search page 1 retains its two available page links, query parameters, and WooCommerce navigation attributes. The available fixture has only three Blog pages and two product search pages, so a rendered current-page-6 state could not be checked; the window calculation handles middle and end pages from the available page-number range in code.

## Outcome

Pending owner review of the shared product and Blog treatment.
