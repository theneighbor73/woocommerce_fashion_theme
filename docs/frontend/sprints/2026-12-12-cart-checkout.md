# Cart — temporary sprint record

**State:** Cart implementation is awaiting owner review. Checkout has been extracted into independent issue [#66](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/66); its foundation PR [#74](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/74) is merged, and the Checkout slice remains Building.
**Scope:** Cart only: empty and filled cart states, item removal, native quantity controls, totals/shipping information, coupons, and the route to Checkout. Support the store's current classic shortcode markup and native Cart block behavior. WooCommerce owns cart updates and data. No custom commerce behavior, custom blocks, merchant controls, or new media.
**Decision:** The owner split the former combined Cart & Checkout slice on 2026-12-13. This record and PR #73 now cover Cart only. Checkout templates, styling, journey presentation, and route asset loading were extracted to issue #66 and merged in PR #74; further Checkout work is tracked in `2026-12-13-checkout.md`. The owner accepted and authorized switching the saved Cart page content to WooCommerce's native Cart block. The theme template continues to render that saved page content through `post-content`.
**Problem:** The owner wants recognizable icons to carry more visual information and reduce dependence on explanatory text. This is an intended direction, not a claim that icons can replace every label or value.

## Direction

### Evidence and feasibility

- Alice’s supplied SVG set includes truck, package, return, gift, shield-check, globe, alert, and check icons. It has no dedicated payment-card icon. Use existing supplied assets only; do not assume an icon communicates specific prices, dates, shipping promises, field requirements, or order status without a clear text equivalent.
- Alice’s Component Design System currently specifies icon buttons as named actions and describes icons as optional leading/trailing adornments for controls. It does not yet specify icons as informational cues in commerce summaries. That is a design-system gap; the file is reserved by Blog sprint #50 until verified integration or explicit release. Recheck before implementation and request an owner decision before adding a shared rule.
- Native WooCommerce Cart blocks provide filled/empty states, line-item quantity and removal controls, totals, coupon areas, and checkout navigation. Styling must preserve these native structures and state changes. The independent Checkout issue owns its route presentation and behavior review.
- W3C guidance says informative images need text alternatives that communicate their meaning; form controls need visible labels/instructions, and detected errors need a text description. Therefore icons can make information quicker to scan, while numbers, amounts, dates, field labels, delivery promises, and error explanations remain textual. Pair ambiguous icons with concise visible labels and ensure meaningful icons have appropriate text alternatives.
- Independent cart research identifies clear cost visibility as part of cart confidence. Baymard’s 2026 benchmark also reports recurring cart quantity-update problems. Treat these as research findings, not assumptions about Alice’s shoppers; preserve native quantity controls and keep line prices and totals readable.

### Visual options

**A — Icon-led purchase map (recommended to prototype first).** Use a restrained, labeled sequence of supplied icons to orient the shopper across the purchase journey. Within Cart, use small icon cues beside concise information labels (for example, truck + shipping and package + item contents). Amounts and item details remain plain text. Alice’s typography, open spacing, neutral surfaces, and quiet rules keep the transaction legible; icons provide the first scan cue. Tradeoff: the additional orientation row consumes vertical space and each icon must match WooCommerce’s actual state. Checkout application continues in issue #66.

**B — Editorial receipt with icon-indexed details.** Keep the item list as the main reading flow and give the totals a quieter, receipt-like surface, with small supplied icons acting as section markers for delivery, returns, and order details. Use generous whitespace and serif section headings. Tradeoff: it preserves Alice’s editorial character and avoids extra chrome, but gives less at-a-glance purchase progress orientation.

**Recommendation:** Direction A, approved by the owner on 2026-12-12. Prototype it because it makes iconography an intentional wayfinding and scanning aid across the unified journey while leaving transaction-critical content explicit. Keep the sequence informational rather than changing WooCommerce behavior. If native block structure cannot support the sequence cleanly, fall back to the icon-indexed receipt treatment in B without custom commerce logic.

**Assets:** No new media requested. Use supplied `shopping-cart.svg`, `truck.svg`, and `circle-check-light.svg` for the three journey stages, pending contrast/render checks in context.

### Initial implementation facts discovered

- At the start of the sprint, Cart used classic WooCommerce shortcode content. On 2026-12-13, after owner authorization, Cart content was changed to WooCommerce's native Cart block. Styling preserves classic compatibility while the active Cart route uses its native block.
- The current fixture cart is empty. A temporary preview-only session with the sample Oxford Shirt is used for the filled-cart review.

### Planned shopper review

Use the dedicated preview at compact, medium, and expanded widths to check:

1. Empty cart: identify the empty state and a clear path back to shopping; icons do not obscure the message or action.
2. Filled cart: identify each item/variation, change quantity, remove an item, understand subtotal/total and any shipping-cost uncertainty, and proceed to checkout.
3. Keyboard and assistive review: Cart controls keep native names/focus behavior; informative icons have useful text alternatives, decorative icons are hidden from assistive technology, and no essential meaning depends on icon shape or color alone.

The Site Editor and physical-device behavior remain unverified unless access becomes available. The isolated Playwright bridge fallback was used after the shared browser remained locked.

## Rendered review

The combined-slice review previously included Checkout. Checkout-specific findings and verification now live in `docs/frontend/sprints/2026-12-13-checkout.md`; the Cart review below is the active scope.

- Empty Cart: checked at desktop and compact widths. Empty-state message and return-to-shop action remain apparent; the icon journey labels fit and “Order received” wraps onto two lines at 320px without clipping.
- Filled Cart: added the sample Oxford Shirt in a temporary browser session and inspected across compact, medium, and expanded widths with the page at scroll top and animations settled. Product, quantity, subtotal, shipment information, total, and checkout action remain readable. WooCommerce changes the Cart table into labeled stacked rows at narrow width; coupon and update controls remain usable.
- Direction A critique: supplied icons help scan shipment and item information while labels and values remain explicit.
- The category-navigation panel was hidden after transitions settled; earlier overlay captures were automation state, not a persistent page defect.

The Cart prototype is ready for owner review at `http://localhost:8081/cart/`.

## Quantity stepper follow-up — owner authorized 2026-12-13

The owner approved fully defining the quantity stepper and applying it to both the Cart and single-product page, after identifying the existing design-system example as incomplete. The shared definition is now added to the Component Design System.

- **Purpose:** choose a purchasable unit count while preserving WooCommerce quantity rules.
- **Parts:** decrease button, quantity field (editable or read-only per WooCommerce), increase button, with product-specific accessible names and native `min`, `max`, and `step` values.
- **Visuals:** 134px wide by 48px high; three 44px minimum interaction areas; 1px outline; square corners; surface background; centered quantity; adjacent product purchase action can wrap on narrow screens.
- **States:** default, neutral gray hover using secondary-container, gold pressed using primary-container (matching Product Search search-icon states), pointer release clears the focus halo, keyboard focus-visible (2px focus ring, 3px offset), native disabled at Cart bounds, product boundary no-op, read-only and hidden states, WooCommerce busy/disabled row, and native validation feedback. Hover/pressed feedback ends on pointer exit/release; focus remains until it moves. Preserve semantics and only style states WooCommerce exposes, without added animation.
- **Behavior:** native WooCommerce controls own keyboard input, limits, Cart updates, and visibility. No custom commerce JavaScript.
- **Classic Cart:** shortcode markup exposes only a number input; style that field to match the control's shell dimensions. Do not fabricate plus/minus controls. Native Cart block markup receives the full stepper style.
- **Preview constraint:** Toolkit prohibits changing shared preview page content or settings. The current Cart preview is shortcode-based, so its number-field fallback can be rendered and reviewed; the native Cart block CSS is mapped to WooCommerce markup but its runtime interaction cannot be exercised in the preview until the page is changed by its owner.

The Component Design System file has an explicit owner-authorized overlap with active card-consistency work; preserve that work while editing. The prior instruction to defer permanent documentation is superseded by the owner's explicit request to define and reuse this component.

## Quantity stepper rendered review

The shared stylesheet is enqueued on product detail and Cart routes. Product detail retains WooCommerce's native three-part stepper; classic shortcode Cart keeps WooCommerce's native number input styled to the same 134px by 48px shell size. The native Cart block selector is covered by the same styles, but the live preview Cart page still uses shortcode markup under the Toolkit restriction described above.

- Product page checked at 1440px, 768px, and 320px. The stepper measured 134px wide by 48px high, its +/- buttons each measured 44px wide by 46px high, and the Add to cart action stayed adjacent at wider sizes and wrapped below the control at 320px.
- Clicked the native product increase action and confirmed the quantity changed from 1 to 2; added it and confirmed the classic Cart number field retained quantity 2.
- Filled shortcode Cart checked at 930px and 320px. The fallback field measured 134px by 48px. At 320px the line item labels and values stacked, quantity remained readable/editable, and document scroll width stayed within the viewport.
- Visual capture confirms the product stepper and Cart fallback align with the documented outline, neutral surface, typography, square shape, and compact sizing. Native Cart block interaction is unverified because the shared preview's page content cannot be altered under Toolkit rules.
- Product +/- pointer hover resolves to neutral `secondary-container` gray; a held press resolves to gold `primary-container`, matching the Product Search icon control. After pointer click/release, quantity changes and the button retains focus without WooCommerce’s inset halo; keyboard-modality focus still shows the 2px outline with a 3px gap. The shared native-stepper rule covers the Cart block selectors too; the preview remains classic shortcode, so its rendered fallback is only a number field. Full keyboard traversal, Site Editor behavior, and physical-device behavior remain unverified. No order was submitted.

## Outcome

Quantity-stepper definition and styling are ready for owner review on the Cart and Product Detail previews. The shared journey styles now live in `purchase-journey.css`; Checkout and order-confirmation constraints are documented in the independent Checkout record.

## Follow-up rendered review — 2026-12-13

The owner correctly flagged that the prior review looked incomplete, particularly on Cart and in the footer, and requested checks across every affected page. I repeated the filled-cart review after restoring Oxford Shirt through the storefront in the isolated browser session; no order was submitted.

- The Cart was rendered at 1440px, 768px, and 320px. It remained on its expected route and `documentElement.scrollWidth` matched the viewport at each size.
- Cart's classic shortcode quantity field measured 134×48px at each width. The arrows shown in the owner's screenshot are the browser's native number-field spinner; this shortcode markup does not provide +/- buttons. The finished native Cart block stepper CSS remains in place, but switching shared preview page content is prohibited by the Toolkit. Matching the Single Product +/- control therefore requires the Cart page content to use WooCommerce's native Cart block; custom quantity behavior is outside project constraints.
- The footer's shared surface owns the root layout selectors because WooCommerce route wrappers do not consistently carry the `site-footer` class. Cart shows the dark footer with three columns at 1440/768px and one stacked column at 320px, including its separator and bottom links.

The earlier combined review found that the footer root selectors did not match WooCommerce's runtime wrapper. The shared selector correction is now in `site-footer.css` through Checkout PR #74. Checkout route findings are tracked separately in issue #66 and its active sprint record.

## Native Cart block reset and review

After the owner authorized the content change, Cart page 1997 was updated to WooCommerce's generated native Cart block content. The theme template remains the source of the page frame and renders the Cart block from saved content. The Cart page now renders `.wp-block-woocommerce-cart` and native decrease/increase buttons; no custom commerce behavior was added.

- Confirmed Oxford Shirt's native quantity control changes from 1 to 2 with Increase and back to 1 with Decrease. The control measures 134×48px; each button has a 44×46px target and retains WooCommerce's accessible product-specific label.
- Normalized WooCommerce's fullwidth plus glyph to a visible `+` with CSS because it appeared as horizontal bars in the site font.
- At 320px the native line-item table exceeded the viewport. The compact Cart layout now hides the thumbnail and reallocates its columns; the product details, 134px stepper, line total, order totals, coupon control, and checkout action fit without horizontal overflow.
- Verified the populated Cart at 1440px, 768px, and 320px. Document width matched the viewport at all three sizes. At 320px the footer stacks into one column; wider sizes keep three columns. No order was submitted.

## UX/UI self-critique — 2026-12-13

Applied the Alice art-direction, UI Visual Composition, and UX/UI audit guidance to the rendered Cart. The first compact-width critique caught two related defects: hiding all table headings removed the meaning of the displayed prices, and restoring headings exposed an intrinsic table width that overlapped the Remove target at 320px. The compact table now has visible Details/Total headings, fixed column allocation, and a viewport-constrained width.

- Verified the filled Cart at 320, 359, 360, 375, 599, 600, 768, and 1440px; document scroll width matched the viewport at every size. At 320px, the line-item row is 284px wide and its product/total columns are 204px/80px; the Total heading aligns with the total column.
- Rechecked removal at 320px: the Remove button activates, the empty-cart message and recommendations appear, and the empty state has no horizontal overflow. Restored Oxford Shirt through the product page; the native cart quantity is 1.
- Previously checked quantity increase/decrease, neutral hover, gold pressed feedback, released pointer state, keyboard focus, and coupon disclosure. Footer stacking and wider three-column layout were reviewed at 320/768/1440px. Checkout-specific states are tracked in issue #66.
- Unverified: Site Editor behavior and physical touch devices. No order was submitted.

The page-content update changes the saved Cart page used by the preview/storefront as authorized by the owner. Checkout continues independently in issue #66.

## Cart item-row refinement — 2026-12-13

The owner asked for a full correction of the Cart item row: use the available row width for product information, show the full product image, use the documented Standalone text link, keep Remove visually connected to quantity, center the line total against the row, and correct the shared plus/minus icon alignment.

- Kept the native Cart block and WooCommerce-owned cart behavior. The product name and unit price remain clear, available metadata remains in the product information flow when present, and the unit price uses the open space between the name and the right-side controls. Quantity and Remove share one compact group. The line total is vertically centered within the row.
- Applied the Component Design System's Standalone text link treatment to the product name: quiet default, underline on hover/press, and a visible keyboard focus ring. Remove uses a 44×44px target, with the existing neutral hover and gold pressed surface states.
- Cart imagery now uses the full-aspect Store API source set in a 3:4 frame. The Smart Pants render uses the uncropped portrait image, with the model's head visible. Compact widths through 374px hide the thumbnail to preserve the product/total columns and prevent the previously observed 360–370px horizontal overflow; the image returns at 375px and above.
- Replaced the shared quantity-control plus/minus text glyphs with the existing 24×24px SVG icon masks, explicitly centered at 50%/50% inside each button. Product Detail retains WooCommerce's native 134×48px control, with 44×46px button targets and the matching neutral hover/gold pressed states; its plus action increments quantity.
- After merging current `dev`, reviewed the filled Cart at 320, 359, 360, 374, 375, 420, 599, 600, 768, 838, 900, 1024, 1200, and 1440px; document width stayed within viewport at each. At 1440px the portrait image renders at 67×90px from the uncropped responsive 3:4 source, the quantity control is 134×48px, Remove is 44×44px, and the line total center matches the item-row center. Quantity changed 1→2 with line total 784,000 ₫→1,568,000 ₫, then returned to 1 and 784,000 ₫. Remove returned the page to the native empty state. Product name is undecorated by default and underlined on hover.
- Rechecked Product Detail at 320, 768, and 1440px after the dev merge. Its quantity control remains 134×48px with no viewport overflow; plus hover is neutral gray, held press is gold, and clicking increments quantity. The Cart run had no console errors; WooCommerce dependency detection logged three warnings from the PayPal script and an inline/unknown script. No order was submitted. Keyboard focus was reviewed in the prior stepper follow-up; touch-device behavior and Site Editor behavior remain unverified. Variation metadata was not available on Smart Pants, so nonempty metadata remains a native WooCommerce pass-through rather than a directly rendered test case.

The focused Cart correction is ready for owner review at `http://localhost:8081/cart/`; the adjacent Product Detail check is at `http://localhost:8081/smart-pants/`. Checkout work continues independently in issue #66.

### Owner correction — 2026-12-13

The owner clarified that the +/- artwork itself must sit on the same vertical centerline as the quantity number. The shared spec fixes the button target but leaves icon artwork size and positioning unspecified. For this refinement, use the existing plus/minus outline assets at 24×24px, explicitly center each glyph with 50% positioning/translation, and retain the 44×46px button targets. On Cart, remove the 16px inset before the thumbnail so it begins at the table's leading edge; add an 8px gap between the stepper and its 44px Remove target to use the available row width while preserving their visual grouping. These are focused visual refinements for owner review, not permanent design-system rules until accepted.

The rendered correction was checked at 320, 359, 360, 374, 375, 420, 599, 600, 768, 838, 900, 1024, 1200, and 1440px; there was no horizontal overflow. At 1440px the image begins flush with the Product header's leading edge, the 134px stepper and 44px Remove target have an 8px gap, and the total remains centered against the row. Plus/minus artwork has an explicit 24×24px box positioned at the exact center of its button. Product Detail still increments quantity with the same centered icons; no order was submitted.

### Owner refinement — compact signs and row spacing

The owner asked to restore the compact minus/plus appearance and distribute the Cart row controls more evenly. The shared icon artwork is now 12×12px while the stepper remains 134×48px with 44×46px button targets. On Cart, the Remove target now sits 16px after the stepper, and the control group has 24px of breathing room before the line-total column. The narrow single-column row below 375px keeps its tighter 8px control gap and removes the trailing space.

The filled native Cart preview was reviewed at 1440px and 840px, plus 375px and 320px; document width matched the viewport at each. At desktop widths, the group is separated from the line total; at 840px it remains inside the product cell. At 375px, clicking plus changed quantity 1→2 and line total 690,000 ₫→1,380,000 ₫, then minus restored quantity 1. Product Detail still measures 134×48px with 44×46px targets and the compact 12px icon artwork. Site Editor behavior and physical touch behavior remain unverified. No order was submitted.

### Owner refinement — Cart row columns and totals — 2026-12-14

The owner asked for stronger emphasis on Cart's Product and Total column headings, consistent start lines for row content, wrapping for long product names, and a clearer coupon control. The owner initially preferred the coupon open by default; after confirming WooCommerce does not provide a native default-open setting and the panel mounts its form only after activation, they chose to retain the native collapsed disclosure and make its control clearer. Auto-opening would need custom behavior outside this theme's current commerce constraints. The related native feature request remains open: https://woocommerce.com/feature-request/allow-the-cart-and-checkout-blocks-coupon-field-to-be-displayed-by-default/.

- Rebuilt each native item detail wrapper as a responsive grid. At wide widths, product name/metadata, unit price, and quantity/remove occupy aligned columns; between 900px and 1359px, quantity/remove moves below while name and price keep stable columns; below 900px, content stacks in one column. Long names wrap within their assigned track.
- Product and Total table headings and the Cart Totals heading now share 16px emphasized title typography. The native Add coupons control uses the same emphasis and a 48px minimum target, while its native collapsed/open interaction and aria state remain intact.
- With three products in Cart, reviewed 1440, 1360, 1359, 1200, 1040, 900, 899, 840, 768, 599, 375, and 320px. Product names wrap at the narrower two-column breakpoint; column starts stay aligned, and document width remains within the viewport. At 900px the longest item name wraps cleanly while the unit price remains in its aligned second column.
- Verified coupon starts collapsed (`aria-expanded=false`), opens with the native activation to reveal its actual input (`aria-expanded=true`), and collapses again. No coupon was applied and no order was submitted. Site Editor and physical touch behavior remain unverified.

### Owner correction — summary height follows its content — 2026-12-14

The owner noticed that the Cart Totals card grew vertically with the product list, leaving a large empty bordered area below its own content. Reproduced this with four products at 1400px: WooCommerce's `.wc-block-components-sidebar-layout` is a flex row, and its default cross-axis stretch made the sidebar grow with the item list. At 900px the same row layout remained active; at 599px WooCommerce switched to a column layout, where the sidebar naturally follows its content and remains full width.

- Scoped `align-self:flex-start` to the Cart sidebar within WooCommerce's existing 700px container query. This lets the summary card end after its own content while preserving full-width stacking below the native breakpoint.
- After adding four distinct products through the storefront, verified at 1400px that the item list is 736px tall while the summary stays at its content height of 378px. At 900px the row layout remains side-by-side and the summary follows its content. At 599px and 375px, the native layout stacks; the summary stays full width at 252px, and document width remains within the viewport.
- The prior responsive review varied viewport width but did not vary item count while measuring the summary's height. Include one-item and multi-item carts when reviewing this flex layout in future; no order or coupon submission was part of this check.

### Owner refinement — empty Cart recommendations — 2026-12-14

The owner asked to replace WooCommerce's sad-face empty-cart icon with Alice's shopping cart icon, align “New in store” to the left, and restyle the recommendation product cards to match the Product card design system.

- Replaced only the native empty-state pseudo-icon artwork with the existing Alice `shopping-cart.svg`; the empty-state message remains centered. The “New in store” heading is left aligned with the recommendations.
- Styled the native Product New grid as Alice product cards: four columns at wide container widths and two columns below 700px, 3:4 portrait imagery, left-aligned 16px product titles and 12px prices, sale badge and current-before-former sale price order, left-aligned native Add to Cart action, restrained hover shadow, title underline on hover/touch scroll, visible keyboard focus, and neutral pressed feedback. Card and image content align to the same leading edge. WooCommerce retains product links and Add to Cart behavior.
- Review found that WooCommerce's legacy Product New block always requests square catalog thumbnails, cropping the supplied portrait photos. For this block on the empty Cart only, the native product image filter now provides the uncropped `woocommerce_single` responsive source set; no product markup or commerce behavior is replaced. The existing `alice-scroll-card-list` touch interaction marker is added only to this empty-cart recommendation list.
- Checked the rendered grid and image sources at 1400px, 900px, 599px, 375px, and 320px. Wide cards render around 318×424px from 350×466px sources; at 900px they render 193×257px from 225×300px sources. The grid changes to two columns at narrow widths (268px cards at 599px, 156px at 375px, and 128.5px at 320px); no horizontal overflow was observed. Product titles, sale prices, and actions remain within their card.
- Rechecked touch feedback in the isolated Playwright context: touch start shows the neutral pressed outline, a scroll gesture changes to the documented hover shadow and underline, and touch end clears both state classes. Keyboard focus and pointer hover were checked in the earlier pass. Before the project-wide card correction, a native Add to Cart action transitioned the Cart to filled; that button is now hidden to match shared card anatomy, with product detail available through the native card link. No order was submitted. Browser console reported no errors; three existing script warnings remain. Site Editor and physical touch-device behavior remain unverified.

### Owner correction — project-wide Product card consistency — 2026-12-14

The owner asked for the empty Cart recommendation card to match the cards used on the homepage and Shop archive. The discrepancy came from WooCommerce rendering the recommendation through the legacy Product New markup instead of the shared Product Collection blocks.

- Extended `product-cards.css` to style this legacy card markup through an `alice-product-card-grid` list marker, so both card families share the same card surface and hover/focus/pressed/touch states, image ratio and crop, sale badge, title, price, and sale-price order. Cart retains only the grid layout and native legacy markup compatibility resets in `cart.css`.
- Hid Product New's Add to Cart button to match the shared homepage/Shop card anatomy. The native card link remains and opens the product page; no product or cart behavior was replaced.
- Compared Cart and Shop in the rendered preview: at 375px both cards measure 156×292px, with a 156×208px 3:4 image, 16px/24px medium title in a 44px area, and 12px/16px price. At 1440px the Cart card measures 328×541px versus Shop's 328.25×541.66px. At 1400px the selected image is the uncropped 600×800 source (350×466 CSS intrinsic size) rendered at 318×424px; no upscaling or horizontal overflow. The homepage product grid also remains overflow-free at 375 and 1440px.
- Checked shared states on Cart: pointer hover underlines the product name and shows the shared card shadow; keyboard focus shows the shared one-pixel outline; touch start applies the shared pressed outline, scrolling switches to the shared shadow and title underline, and touch end clears the states. Sale badge and the old-price-before-current-price order match the Shop archive. The native card link targets the product detail page. Browser console reported no errors and three existing script warnings. Site Editor and physical-device behavior remain unverified.

### Owner correction — recommendation price alignment — 2026-12-14

The owner noticed the recommendation price was misplaced. The legacy WooCommerce Product New price wrapper retained centered text alignment, unlike Shop's shared product cards. Added a left-alignment rule through the shared `alice-product-card-grid` style path.

- At 900px, the image, title, price wrapper, and old-price amount all begin at x=32px; no horizontal overflow.
- At 375px, the Cart price begins at x=16px with the product title and image. The old-price amount also begins at x=16px, and the current price follows it inline. Compared with Shop at 375px, the title and both sale-price amounts occupy the same horizontal starts. No horizontal overflow.

### Owner correction — empty state after removing the last item — 2026-12-14

The owner reported that recommendation cards appeared with WooCommerce's default layout immediately after deleting every Cart item, then corrected after a full refresh. The recommendations use the legacy Product New block. The theme's first pass depended on server-added card/list markers and a server-rendered empty-block wrapper; WooCommerce can insert that block client-side when the last item is removed, without those markers.

- The shared card rules now also match the empty Cart's native Product New markup directly under `.site-main--cart`, and Cart's grid/reset rules no longer require the server-only empty-block wrapper. The existing `alice-product-card-grid` and `alice-scroll-card-list` markers remain on server output but are not required for the client-rendered card styles.
- Extended the existing touch feedback selector to recognize the Cart-scoped native Product New cards when WooCommerce inserts them client-side. This adds only visual pressed/scroll-hover classes; it does not change Cart behavior.
- Simulated the client-rendered structure by removing both server-added list markers and the empty-block wrapper class. At 900px the four cards retained the 3:4 image, shared title/price styles, left-aligned sale prices and badge, and hidden Add to Cart control, with no overflow. At 375px the grid had two 156×292px cards with 156×208px images, and price/name/image starts aligned at x=16px. Touch start, scroll-hover, and end states continued to work without the marker.
- Replayed the owner's exact flow in the isolated preview: add Smart Pants, open Cart, remove the item, wait five seconds, and inspect the recommendations before and after refresh. Before the fix, WooCommerce inserted 300×300 square thumbnails into the 3:4 card frame after removal, visibly cropping/enlarging the product. The scoped `cart-recommendation-images.js` enhancement now switches those square sources to the 600×800 portrait source, matching the source used after refresh. At 1400px, all four images rendered at 318×424px from 600×800 sources; after refresh they rendered at the same size and composition. At 375px, the two-column cards used 156×208px portrait images, with no horizontal overflow. Original image alt text is preserved. Browser console reported no errors during the normal flow and three existing warnings. Site Editor and physical touch-device behavior remain unverified.
- Cause: the current `woocommerce_product_get_image` presentation filter supplies portrait images during server rendering, but the empty Cart's client-rendered Product New block gets product images from WooCommerce's Store API and uses its square `thumbnail` field. The installed WooCommerce Product Store API schema has no product-image filter comparable to `woocommerce_store_api_cart_item_images`, so the portrait substitution does not reach this client-rendered recommendation block. The owner approved a narrowly scoped client-side image-source enhancement on 2026-12-15; it leaves WooCommerce's cart and recommendation behavior intact. If the expected 600×800 image is unavailable, the script falls back to the original full-size source. This fallback was verified by intentionally blocking 600×800 image requests; all four original images loaded. The four resulting browser errors were the intentionally aborted test requests.

## Sources

- [WooCommerce Cart block](https://woocommerce.com/document/woocommerce-store-editing/customizing-cart-and-checkout/cart-block/)
- [WooCommerce block theme Cart content and template guidance](https://developer.woocommerce.com/docs/theming/block-theme-development/cart-and-checkout/)
- [WooCommerce native Cart page content](https://woocommerce.github.io/code-reference/files/woocommerce-includes-class-wc-install.html)
- [WooCommerce Checkout block](https://woocommerce.com/document/woocommerce-store-editing/customizing-cart-and-checkout/checkout-block/)
- [W3C WAI: Informative Images](https://www.w3.org/WAI/tutorials/images/informative/)
- [W3C WAI: Form Instructions](https://www.w3.org/WAI/tutorials/forms/instructions/)
- [W3C WAI: Form Validation](https://www.w3.org/WAI/tutorials/forms/validation/)
- [Baymard: Cart & Checkout UX Research](https://baymard.com/research/checkout-usability?content_language=English)
