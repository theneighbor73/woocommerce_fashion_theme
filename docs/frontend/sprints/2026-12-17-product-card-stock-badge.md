# Product card stock badge · issue #124

## Goal and scope

The owner chose a small grey badge directly below the price, aligned with the product title and price. Apply this to the shared native WooCommerce card's out-of-stock state. Keep the native stock text and behavior; preserve the image Sale badge and in-stock appearance. The Shop catalog is the primary review route.

## Design decision awaiting rendered acceptance

Use Alice's existing neutral secondary-container background and on-secondary-container text, with the small label typography. Keep the badge's width to its text and its left edge aligned to the price. This replaces the centered loose text presentation without changing WooCommerce inventory data.

## Preview and self-review

- Branch: `codex/124-product-card-stock-badge`; dedicated preview: <http://localhost:8083/shop/>.
- Shop at desktop, 390px, and 320px: the Socks card displays “Out of stock” in a 24px-high grey badge beneath the price; sale badge remains in the image. At 320px the badge fits within the 128.5px card and the page has no horizontal overflow.
- In-stock cards keep their native hidden indicator treatment. Native stock text and `aria-live` markup remain WooCommerce-owned.
- The Socks image lazy-loads when scrolled into view. At 320px its selected source is the existing 300×200 JPEG, reported by the browser as 129×86 density-corrected CSS pixels against a 128.5×171.3px crop. This pre-existing source is soft; image selection is outside this badge refinement.
- Exact-match product search redirects natively to the product page. The Shop result and CSS asset stayed on preview port 8083.
- Authenticated Site Editor behavior remains unverified by project policy.

## Next step

Owner reviews the rendered card. On acceptance, file the stock badge state in the Component Design System and close this temporary record before final merge approval.
