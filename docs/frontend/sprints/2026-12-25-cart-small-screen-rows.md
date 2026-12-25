# Cart item rows on small screens — temporary sprint record

**State:** Building
**Scope:** Populated Cart item listing on small screens, keeping WooCommerce block and classic Cart behavior native. No Mini-Cart changes.
**Problem:** The supplied Cart screenshot shows row heights growing when product text wraps. The supplied Mini-Cart screenshot demonstrates a compact portrait image, one-line product metadata, and clear separators.

## Focused refinement

Reproduce with multiple Cart items at phone widths, including long product names and selected options. The expected result is a consistent portrait thumbnail size, equal row heights slightly taller than the thumbnail, a visible divider between rows, and truncated product text that does not increase row height. Recheck quantity/removal controls, prices, Cart updates, and the classic Cart fallback where available.

The Component Design System's Cart row guidance currently allows product names to wrap and hides thumbnails below 375px. This request proposes a scoped Cart small-screen exception: keep a compact thumbnail visible, truncate the name and metadata to one line with ellipsis, and retain the complete text in the accessible content. Owner decision is required before implementation. The drawer is a visual reference; its other rules do not transfer automatically.

## Rendered review

Dedicated preview: http://localhost:8084/
Draft PR: https://github.com/theneighbor73/woocommerce_fashion_theme/pull/242

At 366px, two populated block Cart rows have matching 109px heights with 60×80px portrait thumbnails. A long product name stays on one line and clips with ellipsis while its complete DOM text remains present. At 390px, both rows measure 105px with identical 64×85px thumbnails. At 320px, the document has no horizontal overflow and the quantity/removal controls remain within the row. The thumbnail source is the supplied 225×300px image asset; the browser reports 80×106 CSS-pixel intrinsic dimensions at DPR 1, covering the 60×80 rendered box without upscaling.

The populated fixture uses two simple products, so selected-option metadata overflow has not yet been observed with live variable-product data. Its CSS uses the same single-line treatment already used in the Mini-Cart drawer. Preview is at `http://localhost:8084/cart/`.

## Outcome

The visible thumbnail below 375px follows the supplied Cart example. Milestone assignment is pending because Alice Release Preparation is closed on GitHub.
