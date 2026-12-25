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

Owner follow-up: clipped two-line titles must visibly end in `...`, and savings badges must be absent from Cart item rows only in phone portrait. CSS cannot detect whether a two-line title actually overflows, so a Cart-only presentation script marks the overflowing native link after WooCommerce renders and on content/size changes. The full link text remains intact for assistive technology; short titles get no marker. Native one-line ellipsis remains for titles with metadata and for overflowing metadata. The savings badge rule targets WooCommerce's native badge element within Cart rows at `max-width: 599px` in portrait orientation.

A real sale product, AIRism Cotton Oversized T-Shirt, was added through the product page. Its Cart row contains `.wc-block-components-product-badge.wc-block-components-sale-badge`; the badge computes to `display: none` at 320×568 and 390×844, while the 10 $ total remains visible. The same badge remains visible at 844×390 phone landscape, 820×1180 iPad portrait, 960×1440 Surface Pro portrait, and 1180×820 iPad landscape. All three populated rows have matching heights (160px at 320px, 172px at 390–960px, 180px at 1180px), loaded thumbnails of 80×107px or 104×139px, and no horizontal document overflow. The Stretch title shows `...` at 320px and 390px; short titles show no marker. At 390px, adding temporary metadata in the browser removes the two-line marker, gives the title one line and metadata one clipped line, and leaves the row at 172px. The browser-only metadata was discarded by navigation.

Image-source check: WooCommerce set `sizes="80px"` even when the theme rendered a 104×139px thumbnail. The Cart-only presentation script now sets a responsive 80px/104px slot on native Cart row images with `srcset`. At 390px, all three images select their supplied 225×300px source with `sizes` resolving to 104px; their reported intrinsic CSS size is 104×138px against the 104×139px box (one pixel of rounding). At 320px the slot resolves to 80px for the 80×107px box. The source has sufficient physical pixels for the displayed crops, and the browser check showed all images loaded. The script changes image presentation and title markers only; native Cart state and controls remain WooCommerce-owned.

Earlier iPad-price feedback was rechecked with the populated Cart. At 960px and 1180px the unit price and line-total text boxes align vertically within 1px. A browser-only long metadata value at 390px, 960px, and 1180px stayed on one clipped line, put the title on one line, and did not overlap the unit price or change row height. It was discarded by navigation. The real sale row remained 172px high with its badge hidden after the native quantity control changed the amount from 1 to 2; quantity was restored to 1.

## Outcome

The visible thumbnail below 375px follows the supplied Cart example. Issue #241 is assigned to the closed Alice Release Preparation milestone without reopening it.
