# Cart item rows on small screens — temporary sprint record

**State:** Owner review
**Scope:** Populated Cart item listing on small screens, keeping WooCommerce block and classic Cart behavior native. No Mini-Cart changes.
**Problem:** The supplied Cart screenshot shows row heights growing when product text wraps. The supplied Mini-Cart screenshot demonstrates a compact portrait image, one-line product metadata, and clear separators.

## Focused refinement

Reproduce with multiple Cart items at phone, iPad portrait, iPad landscape, and 960px Surface Pro widths, including long product names and selected options. The expected result is a consistent portrait thumbnail size at each width, equal row heights with room between content and dividers, and clipped text that does not increase row height. Products without metadata may use two title lines; products with metadata use one title line and one metadata line. At 900–1359px, the unit price and line total share a horizontal text baseline. Recheck quantity/removal controls and native Cart updates.

The Component Design System's Cart row guidance currently allows product names to wrap and hides thumbnails below 375px. The owner's supplied screenshots and feedback establish a scoped Cart exception: keep the thumbnail visible, allow two title lines when metadata is absent, use one title line when metadata is present, and clip overflowing metadata. The drawer is a visual reference; its other rules do not transfer automatically.

## Rendered review

Dedicated preview: http://localhost:8084/
Draft PR: https://github.com/theneighbor73/woocommerce_fashion_theme/pull/242

Playwright waited for `.wc-block-components-product-name` in a populated Cart row before measuring. The earlier read happened before WooCommerce finished rendering, so its missing-element report was invalid. Two simple products, including Stretch Easy Ankle Pants with a long title, were checked. At 320px both rows measure 160px with 80×107px thumbnails and no document overflow; this compact size keeps the native 44px quantity/remove targets inside the viewport. At 390px both rows measure 172px with 104×139px thumbnails. Phone landscape at 844px and iPad portrait at 820px also have matching 172px rows and 104×139px thumbnails, with no document overflow. At 960px both rows measure 172px with a 1px divider; at 1180px they measure 180px. At both wider widths the thumbnail is 104×139px, and the visible unit-price and total text align within 1px after the final adjustment.

The long product title occupies a fixed two-line space; short titles reserve the same space so row heights match. A temporary browser-only metadata string confirmed that a row with metadata gives its title one line, clips the metadata to one line, and keeps the 172px row height at 390px. The temporary DOM change was discarded by navigation. Native Smart Pants attribute selection currently returns “Please select product attributes before adding to cart,” so a live variable-product Cart row remains unverified. Preview: `http://localhost:8084/cart/`.

## Outcome

The visible thumbnail below 375px follows the supplied Cart example. Issue #241 is assigned to the closed Alice Release Preparation milestone without reopening it.
