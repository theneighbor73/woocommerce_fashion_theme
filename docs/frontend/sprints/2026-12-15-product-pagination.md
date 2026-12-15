# Product and blog pagination — temporary sprint record

**State:** Building product pagination; blog rollout awaits product acceptance.
**Scope:** Shop, product category/tag archives, and product search pagination first. Blog posts index and applicable archive Query Loops follow only after the owner accepts product pagination. Keep native WordPress and WooCommerce pagination behavior.

## Problem and reproduction

On the dedicated preview, open `/shop/` and inspect the pagination at the bottom. The first-page `1` is a 44px current-page span with a 1px underline spanning the full target; `2` and `Next Page` are 44px and 98px links with their separate default text underlines. The result feels visually inconsistent even though the targets meet the 44px minimum. On product search, `/?s=a&post_type=product` returns 29 products and reproduces the same first-page state. Its page-two route is `/page/2/?s=a&post_type=product`.

The Component Design System has no pagination component definition. Existing guidance does establish 44px minimum targets, standalone-link states, current navigation semantics, and tabs that mark selection with stronger text and an underline. It does not define the selected-page treatment, pagination spacing, or how previous/next links relate to page numbers. Do not treat the current catalog CSS or Blog appearance as approved shared rules.

## Working direction for owner review

Try a compact, text-led pager that uses Alice's standalone-link treatment for all links. Keep each interactive target at least 44px. Mark only the current page with stronger text and one underline beneath the label, using the selected-text pattern from tabs. Keep the existing centered product pager, allow wrapping, and avoid boxes, fills, or added icons. Preserve visible keyboard focus and native `aria-current="page"` semantics. The exact selected-page and spacing treatment remains a design decision for owner review; do not file it as permanent guidance until accepted.

## Nearby behavior to recheck

- Product pages 1 and 2, including Previous Page and Next Page visibility; confirm the selected page is announced with `aria-current="page"` and only available destinations are links.
- Shop archive, a product taxonomy archive, and multi-page product search; pagination must preserve native query and filter/sort behavior.
- Keyboard tab focus and activation, pointer hover/press, no-hover/touch default, and narrow-width wrapping.
- On product acceptance, apply the same accepted treatment to the Blog posts index and its query-string pagination workaround, then verify its first and later pages.

## Rendered review

- Baseline preview: [Shop](http://localhost:8083/shop/), [multi-page product search, page 1](http://localhost:8083/?s=a&post_type=product), [page 2](http://localhost:8083/page/2/?s=a&post_type=product).
- Baseline viewport: 800px. Shop had 32 products and two pages. Search `a` had 29 results, with 26 on page 1 and three on page 2. Before the change, page-number links and Next Page were underlined at rest, while current page 1 had a separate line across its full target.
- Draft rechecked at 320px, 390px, and 1440px. Every visible page and previous/next link retained at least a 44px target; the pager stayed within the viewport. Default links have no underline, the current page has one label underline and 500 weight, fine-pointer hover underlines links, and keyboard focus keeps the global 2px focus ring with 3px offset. A pressed underline is defined in CSS but its transient rendered state was not separately verified.
- Keyboard-focused Next Page and activated it with Enter; it reached product-search page 2 with the `s=a&post_type=product` query preserved. Clicked Previous Page to return to page 1. Native `aria-current="page"` remains on the selected page; unavailable Previous/Next controls are omitted at the first and last pages.
- The `women` archive has 14 results and no pagination in the available fixture, so its paginated state is unavailable. It uses the same native catalog template as Shop. Physical touch-device behavior and Site Editor behavior remain unverified.
- Product acceptance is a gate for blog implementation. Record owner feedback and updated routes here before proceeding to Blog.

## Outcome

Pending product draft and owner review.
