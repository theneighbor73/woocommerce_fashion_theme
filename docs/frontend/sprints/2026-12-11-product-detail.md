# Product detail — temporary sprint brief

**State:** Owner review  
**Scope:** The shared WooCommerce Single Product template and its responsive states. Support the primary evaluate-and-add-to-cart journey for standard WooCommerce product types. Keep catalog/search/cart/checkout/account, shared shell, product-card styling, product data, and merchant settings outside scope.  
**Problem:** Magenta Vintage pairs a product gallery with a purchase panel and gives useful color, size, care, and material information. In the supplied expanded-description screenshot, long copy occupies the narrow purchase column and makes that side feel dense. The owner wants the gallery and purchase panel to have more room and product details to live in an independent row beneath them.

## Direction

### Reference observations and transfer

- [Magenta Vintage — Áo dài Bảo Diên](https://magentavintage.vn/product/ao-dai-bao-dien/): At expanded width, a large gallery sits beside title, price, short summary, color/size selectors, quantity, and add-to-cart. Description and additional information expand in the same right-hand column. The supplied screenshot and live page show useful Vietnamese product information and a familiar shopping sequence. At compact width, the gallery and thumbnails precede the product information. Transfer the clear side-by-side shopping intro, available color/size choice, and informative material/care content; move long details out of the narrow purchase panel.
- [adidas Vietnam — Áo đấu OG](https://www.adidas.com.vn/vi/ao-dau-og/LD3865.html): The owner likes the page layout and composition but not its sporty visual aesthetic. Three browser attempts returned HTTP 403. The indexed page exposes product images, price, size, and add-to-cart content, but it is not sufficient evidence for independently describing its rendered layout. Treat the owner's supplied interpretation as the reference and avoid adopting its sport-specific look.

Alice's foundations describe a restrained lifestyle-editorial theme: product imagery and useful information lead, restrained framing, asymmetry used selectively, standard content capped at 85rem, and prose kept around 60–72ch. The Product detail page should use those existing foundations and tokens; no design-rule exception is proposed. The Component Design System currently documents product cards, but not a Single Product gallery, purchase panel, variation controls, or product-information section. Those component families and WooCommerce availability/interaction states are a guidance gap; this brief proposes only a page-specific arrangement and retains native control behavior.

### Direction A — Roomy editorial gallery with clear purchase panel (selected)

Use a centered, expanded 85rem content frame. At widths of 1024px and above, let a generous product gallery occupy about 7 of 12 columns and the purchase panel the remaining 5, with the shared 32px gutter. At 1440px this gives both regions more room than the reference's near-equal, narrower columns. Below 1024px, stack the gallery and purchase panel so the native controls retain a comfortable measure. Keep a featured image visually dominant and a compact, accessible thumbnail strip nearby. The right panel carries breadcrumb context, title, price, concise product summary, native option/quantity controls, stock feedback, and add-to-cart. Let generous column space and whitespace carry the editorial feel; avoid a boxed card or sticky rail.

After the intro, place a distinct product-information section across the full content row. Keep long description in a readable 60–72ch measure within that row; organize available specifications and reviews as separate, clearly labeled native WooCommerce content. This keeps long copy out of the purchase panel without making prose span the full 85rem width. Follow with the existing native related-products composition if available.

At the stack widths, keep thumbnails within the gallery width and place the purchase panel next in document order; put the product-information section after the complete intro. Preserve native controls' keyboard order and do not hide product information behind a narrow right-side disclosure.

### Direction B — Product-image mosaic with matching full-width information

Keep the same 7/5 expanded split and details section below, but make several product images visible together in an editorial gallery mosaic. The mosaic would create a more image-rich first impression and draw from the owner's Adidas composition reference. It risks reducing the prominence of one hero image and requires enough useful merchant-supplied product photographs. At compact widths it would become a single image sequence before the purchase information.

**Recommendation:** Direction A. It preserves the familiar Vietnamese gallery-and-buy flow the owner prefers, provides the added room requested for both gallery and purchase panel, and avoids depending on a large product-photo set. Direction A is selected by the owner.

### Proposed structure and behavior

1. Breadcrumbs and WooCommerce notices.
2. Expanded gallery and purchase panel as described in Direction A.
3. Independent full-width product-information section. Proposed presentation: a visible description in a readable prose measure, then clear native information/reviews sections when those data are available.
4. Native related products, if the current composition supports them without custom recommendation behavior.

Keep variation selection, quantities, stock, validation, notices, and add-to-cart fully WooCommerce-owned. Use supplied product media only; no media edits or new media are authorized. Existing store content and product data are shared and must not be changed.

### Native feasibility

WooCommerce's block-theme Single Product template supports a theme-owned templates/single-product.html composed from native blocks. Its current Product Details block can render description, specifications, and reviews; WooCommerce product blocks use the template's product context, so placement after the intro can still resolve the current product. Confirm exact block markup and gallery behavior against the deployed frontend after this brief is approved. See [WooCommerce Product page theming](https://developer.woocommerce.com/docs/theming/block-theme-development/product-page-theming/) and [block theme template hierarchy](https://developer.woocommerce.com/docs/theming/block-theme-development/template-hierarchy/).

## Shopper checks after brief approval and implementation

- Expanded (1440px): open a product with multiple gallery images and useful option controls; confirm the gallery and purchase panel both have more usable width than the Magenta reference, the purchase sequence is easy to scan, and long description sits in its own row below the complete intro.
- Medium (768px) and just below the split threshold (900px): confirm the gallery and purchase panel stack in reading order, controls wrap without clipping, and the full-width details section follows the intro. At 1024px, verify the 7:5 split begins without crowding.
- Compact (390px): review gallery image and thumbnail access, available variations, quantity and add-to-cart states, description, and notices without horizontal overflow.
- Exercise a variable product with selectable and unavailable options if the shared catalog fixture provides one; confirm selected, unavailable, focus, validation, and added-to-cart feedback remain perceivable and functional.
- Confirm navigation, canonical links, and assets stay on the dedicated preview port. Inspect a related product route when one is available.
- Review keyboard operation, visible focus, WCAG 2.2 AA presentation, and responsive behavior. Authenticated Site Editor behavior remains unverified.

## Approval and outcome

**Direction approval:** Owner selected A in chat on 2026-12-11 and asked for more width for both gallery and purchase panel.  
**Brief approval:** Owner approved implementation in chat on 2026-12-11.  
**Rendered review:** First draft self-reviewed. Owner review pending.  
**Outcome:** Pending owner review and accepted-design closeout.


## Rendered review

Dedicated preview for codex/48-product-detail at http://localhost:8082. The [variable hat](http://localhost:8082/hat/) is the main review route. Additional fixtures are the [sale shirt](http://localhost:8082/shirt-green/), [out-of-stock socks](http://localhost:8082/socks/), and [external product](http://localhost:8082/amazing-blue-shirt/).

- Layout at 1440px gives the gallery 775px and purchase panel 553px. The 7:5 split starts at 1024px. At 900, 768, 390 and 320px the gallery precedes the purchase panel. There was no horizontal page overflow and details followed both regions at every width. A viewport height cap keeps portrait images intact. The hat fixture exercises ordinary description copy. An equivalent long care guide or merchant size table was unavailable.
- Gallery thumbnails changed the hero on click. WooCommerce's thumbnail images have no keyboard focus. The named full-screen control opened from the keyboard, advanced to image 2 of 4 with Arrow Right, closed on Escape and restored focus. The thumbnail strip and related-card button order were corrected and rechecked at 390, 768 and 1440px.
- Purchase checks covered regular and sale prices, selected and cleared variation, visible select focus, stock text, the unavailable product message and external action. The quantity stepper advanced to 2 and WooCommerce confirmed that two hats were added to the preview cart. No mixed-stock variation fixture or grouped product was observed.
- Description, Additional information and Reviews tabs rendered beneath the intro. Click selection displayed each panel, including the empty review state. Related product navigation, product canonical URL, and the versioned stylesheet remained on port 8082.
- Shared action, link, field and card guidance informed the review. The gallery, tabs, quantity stepper, native notice and availability states have no accepted Product detail specimen yet. The draft uses their native treatment. Hover, pressed, touch and review submission did not receive a full state audit. Authenticated Site Editor and physical-device coverage remain unverified.

### Owner feedback and revision

The owner accepted the overall layout and requested a revision to the gallery and use of Alice's product card and grid for Related products. The gallery now uses a consistent 4:5 portrait crop, a thumbnail strip with an outline for the active image, and the existing Alice plus icon on a square full-screen control. The full-screen gallery retains the original image framing. The related collection uses the shared card image, sale badge, linked title, and price blocks with the existing card styles and touch marker. The native recommendation query stays category and tag based. The grid uses two columns below 600px and four from 600px.

Playwright confirmed thumbnail switching and keyboard activation, dismissal, and focus return for the full-screen control. At 390, 768, 1024, and 1440px, review covered reflow and column count, card structure and same-port links. The related pattern intermittently failed to render during local development. After restarting the dedicated preview it appeared on eight consecutive requests at 390, 768 and 1440px.

### Zoom control and empty recommendations

Owner reported a blank zoom control and a missing Related products section. WooCommerce visually hides the gallery trigger's inner span at 1px. The Alice icon now renders on the trigger itself. WooCommerce omits its collection markup when no products qualify, as on Black Cotton Beanie. The heading and shop link now render outside that collection, and the empty message is hidden when cards exist.

At 390px and 1440px, Playwright confirmed the 24px icon loads inside the 44px control, Enter opens the gallery, Arrow Right advances to the second image, and Escape restores focus. The hat showed three cards without the empty message. The beanie showed the empty message and a shop link on port 8082. Both pages can jump directly to the section using #related-products.

### Sweater image quality and purchase panel

The Sweater served 600px gallery images into a 775px desktop slot even though WordPress offered wider candidates. WooCommerce's gallery image attributes now describe Alice's actual layout, including the stacked widths. Variation image data uses the same sizes hint for the current product. The browser switched to the available 1125px Sweater image at 1440px. The gallery sale badge is hidden. Sale pricing remains visible in the purchase panel.

The panel emphasizes the current price, uses a quieter original price and summary, and separates shopping controls from the product introduction with a divider. The stock message uses Alice's status colors. The quantity stepper and primary action align at 48px and reflow when space is limited. Checked Sweater at 320, 390, 1024, and 1440px, including quantity increment and no page overflow. The Hat retained responsive image sizing when changing color. Also checked the unavailable Socks and external product action. No media files or product records were edited.

### Compact purchase action and preview pattern cache

The owner asked for a more proportionate Add to cart button and reported the Related products section missing again. The control now sizes to its label. At 320, 390, 1024 and 1440px on Sweater, it measured 137 × 48px beside the 134 × 48px quantity control, with no horizontal overflow.

The complete Related products pattern was absent on one Sweater request and present with one card on another. The dedicated preview now uses WordPress theme development mode so it reads patterns from the mounted checkout instead of relying on the shared theme pattern cache. After restarting port 8082, nine requests interleaved with Catalog preview loads all rendered the heading. Sweater showed one card, Hat three, and Black Cotton Beanie the shop fallback.

### Thumbnail selection and information tabs

The owner asked for larger, spaced thumbnails with dimming as the sole selection cue, and a clearer treatment for the information tabs. Thumbnails have an 8px gap and cap at 128px on wide screens. The active image stays at full opacity, with inactive photos at 55% and no selection outline.

The tab bar now uses a high contrast filled selection, outlined inactive tabs and visible keyboard focus. Tabs wrap at narrow widths instead of splitting short labels across lines. Panel content shares a readable width. Specifications use aligned label and value rows, and spacing separates the reviews form from the review list.

Playwright checked all three Sweater panels at 320, 390, 768 and 1440px with Arrow Right and Enter, along with click activation, thumbnail selection, and page overflow. All tab targets measured at least 44px high. No review was submitted.

### Reviews and resting tab styles

The owner requested borderless tabs at rest and a clearer Reviews panel. Inactive tabs are plain, hover uses a tonal fill, and the selected tab remains filled. The outline marks keyboard focus. The Reviews panel separates existing feedback from the review form. It uses consistently sized fields and rating targets, full width review text, and paired name and email fields that stack on phones.

Browser checks at 320, 390, 768 and 1440px covered the resting tab state, keyboard navigation, rating selection, field layout, and reflow. A draft was typed and cleared in the preview without submitting a review.

### Text tabs restored

The owner preferred the original text only tab bar. The selected tab now has an underline and stronger text, with no surrounding box or fill. Playwright confirmed the selected underline, visible keyboard focus, 44px targets, and panel switching at 320px and 1440px.

The owner requested more space below the tabs. The tab row now supplies a 24px gap to the active content. Confirmed on all three Sweater tabs at 320px and 1440px.

### Review typography and Submit states

The owner requested different type for the review invitation, square corners, and a Submit button that remains distinct on hover. The invitation uses the Design Foundations' small brand headline (Cormorant Garamond, 24px, regular). The fields and Submit use Alice's square shape. Submit follows the Component Design System's filled primary example, which remains dark with light text on hover and press.

At 390 and 1440px Playwright checked rest, hover, pointer press, visible keyboard focus, and native disabled styling (using a temporary DOM attribute). The 50px tall Submit button remained dark on the white form. Press motion was suppressed under reduced motion. A touch emulation tap on the empty form triggered native required-field validation. The native form has no separate loading treatment. No review was posted.
