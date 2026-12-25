# Related product grid columns

## Owner intent
Keep the Single Product related-products section to two or four columns depending on viewport width. The owner confirmed this sprint applies only to related products; leave catalog and other product grids unchanged.

## Existing guidance
The Component Design System specifies product-card gaps and leaves column selection to each page. It does not state the related-products column count. The current Catalog grid uses two columns below 840px and four at 840px and above; use the same width threshold for related products.

## Reproduction
- Route: `/smart-pants/` on the dedicated worktree preview `http://localhost:8084/`.
- Viewport: 667×375 CSS pixels.
- Result before the fix: four related products rendered as three columns, with the fourth product wrapping alone.
- Rendered Product Template classes: `wc-block-product-template__responsive columns-4`; no `is-flex-container` class.
- Cause: the related-products CSS targeted `.wc-block-product-template.is-flex-container`, so its declared two/four-column rules did not match the current WooCommerce markup.

## Implementation
Update the related-products selectors to target `.wc-block-product-template` within `.alice-product-detail__related`. Set two columns by default and four columns from 840px. Keep the list items at automatic width.

## Rendered review
Dedicated preview: `http://localhost:8084/smart-pants/`.

| Viewport | Columns | Related cards | Document overflow |
| --- | ---: | ---: | --- |
| 375×812 | 2 | 4 | None |
| 599×375 | 2 | 4 | None |
| 667×375 | 2 | 4 | None |
| 839×375 | 2 | 4 | None |
| 840×375 | 4 | 4 | None |
| 1024×768 | 4 | 4 | None |

At 667×375, all four related cards now form two complete rows. The Product Template selector matches the rendered WooCommerce markup. At 375×812, 667×375, and 840×375, all five observed card/variation images loaded. Their selected responsive sources had natural widths equal to their rendered box widths at DPR 1 (164px, 302px, and 182px respectively); the portrait source crop uses `object-fit: cover`. The page retained its viewport width with no horizontal overflow. Browser console error count: zero.

## Documentation status
The Component Design System does not yet contain the related-products two/four-column rule. Add the page-specific rule and implementation mapping after the owner accepts the rendered result, then remove this temporary report at closeout.
