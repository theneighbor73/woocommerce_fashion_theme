# Cart empty-state recommendation cards — temporary sprint record

**State:** Owner review
**Scope:** The Cart page's empty state and “New in store” WooCommerce product grid at phone, tablet, and desktop widths. Preserve product links, native prices, ratings, availability, and the populated Cart.
**Problem:** The supplied screenshot shows recommendation cards whose product details and vertical rhythm do not match the standard Product card. Root cause is not yet confirmed in the rendered preview.

## Direction

Focused refinement against the approved Product card and responsive grid guidance in the Component Design System. The empty Cart section already calls for shared card anatomy, image treatment, typography, and states. Normal cards use a 3:4 image, 16px/500 title, 12px/400 price, reserved two-line title space, and 16px horizontal / 32px vertical grid gaps. Standard product grids use two columns below 840px and four at 840px and wider. The Cart section has separate grid rules and also participates in `assets/css/product-cards.css` shared card selectors.

Reproduce on the empty Cart page and inspect “New in store” at 360px and 800px. At 360px the cards use two columns, but at 800px they use four; the shared grid guidance requires two columns below 840px. WooCommerce’s server and client image-sizing hints still assume four columns above 699px, so the selected 225×300 source upscales in the new two-column slot. Smart Pants also renders a WooCommerce rating row that normal Shop cards omit. Because rating treatment is not documented for cards, the owner confirmed hiding rating rows in these recommendations to match Shop cards.

Expected result: recommendation cards match standard Product cards and approved grid rules; empty message and heading stay intact. Recheck normal catalog cards, sale price and badge, product links, keyboard focus/hover appearance, image crops, and populated Cart layout.

## Owner feedback

The owner confirmed that empty-Cart recommendations should use the same color swatches as homepage Product cards: 16×10px borderless, noninteractive chips at the lower left of the product image. Render them only for variable products with a merchant-configured, recognized global Color / image attribute value of type color. Do not infer colors from product or option names. A variation image may preview on swatch hover without selecting the variation. The owner also confirmed that cards with gallery images should reveal the first alternate gallery image on image hover, matching the homepage card.

Keep the observed sale-price order mismatch separate from this swatch change; the same mismatch also appears in the normal homepage cards.

## Rendered review

Preview: [Cart](http://localhost:8084/cart/) on `codex/243-cart-empty-recommendation-cards`; preview helper reports the worktree mounted and ready.

- At 360px and 800px, the grid uses two columns; at 840px, it uses four. At 360px, cards are 156px wide and swatch chips are 16×10px.
- Oxford Shirt and Smart Pants each show two configured swatches; only Smart Pants has two variation-image previews. Simple recommendation cards show no swatches.
- All four visible recommendations have an alternate gallery image; pointer hover fades the featured image and reveals the alternate. Smart Pants swatch hover continues to show its selected variation image.
- Verified direct empty-state markup and the client-rendered state after removing the last Cart item both display one swatch set. Smart Pants variation-image preview appears on pointer hover; card navigation remains the product page.
- Exercised the Store API client enhancement with server preview markup absent; it restored the alternate gallery image and configured swatches without duplication.
- Normal homepage cards retain their existing swatches and previews. Sale-price order mismatch was observed there too and remains separate from this sprint.
- Frontend owner acceptance is pending.

Reproduced both differences on the empty Cart: 360px showed two columns; 800px showed four, unlike the shared 2-column-under-840px rule. The 800px server-rendered images also used a 225px source for 368px-wide cards because the native server and client `sizes` hints still switched at 699px.

After the changes:

- At 360px, Cart recommendations use two 156px columns. The selected image reports 180×240 natural CSS pixels for a 156×208 rendered frame at DPR 1.
- At 800px, Cart recommendations use two 368px columns. The selected 600×800 source reports 400×533 natural CSS pixels for a 368×491 rendered frame at DPR 1.
- At 840px, the grid returns to four 182px columns; the selected source reports 210×280 natural CSS pixels for a 182×243 frame.
- Titles use 16px type in a 48px two-line slot; prices use 12px. Rating rows are hidden to match normal Shop cards; product links, sale badges, and sale prices remain.
- Reproduced the customer path by adding a product and removing the last item. The Cart returned to its empty message and recommendations, client-rendered image `sizes` matched the 839px breakpoint, and the card grid remained four columns at 840px.
- Hover produced the shared restrained shadow; keyboard Tab reached the first product link with `:focus-visible`. Normal Shop card styling remains outside the Cart-specific rating rule.

The browser reported no errors. WooCommerce logged PayPal Blocks dependency warnings unrelated to this change.

## Outcome

Pending owner review and acceptance.
