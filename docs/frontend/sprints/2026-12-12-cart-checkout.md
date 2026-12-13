# Cart — temporary sprint record

**State:** Cart implementation is awaiting owner review. Checkout is deferred in [issue #66](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/66).
**Scope:** Cart only: empty and filled cart states, item removal, native quantity controls, totals/shipping information, coupons, and the route to Checkout. Support the store's current classic shortcode markup and native Cart block behavior. WooCommerce owns cart updates and data. No custom commerce behavior, custom blocks, merchant controls, or new media.
**Decision:** The owner split the former combined Cart & Checkout slice on 2026-12-13. Work in this record is now Cart-only; Checkout form, payment/shipping selection, order summary, validation, and confirmation are deferred. The owner accepted and authorized switching the saved Cart page content to WooCommerce's native Cart block. The theme template continues to render that saved page content through `post-content`.
**Problem:** The owner wants recognizable icons to carry more visual information and reduce dependence on explanatory text. This is an intended direction, not a claim that icons can replace every label or value.

## Direction

### Evidence and feasibility

- Alice’s supplied SVG set includes truck, package, return, gift, shield-check, globe, alert, and check icons. It has no dedicated payment-card icon. Use existing supplied assets only; do not assume an icon communicates specific prices, dates, shipping promises, field requirements, or order status without a clear text equivalent.
- Alice’s Component Design System currently specifies icon buttons as named actions and describes icons as optional leading/trailing adornments for controls. It does not yet specify icons as informational cues in commerce summaries. That is a design-system gap; the file is reserved by Blog sprint #50 until verified integration or explicit release. Recheck before implementation and request an owner decision before adding a shared rule.
- Native WooCommerce Cart and Checkout blocks provide filled/empty cart states, line-item quantity and removal controls, totals, coupon areas, checkout fields, shipping/payment choices, order summary, and confirmation behavior. Styling must preserve these native structures and state changes. Cart and Checkout each use a two-column layout with a 360px order-summary sidebar at a block container width of 920px or more, then stack below that width; this breakpoint is container-based.
- W3C guidance says informative images need text alternatives that communicate their meaning; form controls need visible labels/instructions, and detected errors need a text description. Therefore icons can make information quicker to scan, while numbers, amounts, dates, field labels, delivery promises, and error explanations remain textual. Pair ambiguous icons with concise visible labels and ensure meaningful icons have appropriate text alternatives.
- Independent cart/checkout research identifies clear cost visibility as part of cart confidence. Baymard’s 2026 benchmark also reports recurring cart quantity-update problems. Treat these as research findings, not assumptions about Alice’s shoppers; preserve native quantity controls and keep line prices and totals readable.

### Visual options

**A — Icon-led purchase map (recommended to prototype first).** Use a restrained, labeled sequence of supplied icons to orient the shopper across Cart, delivery/payment details, and confirmation. Within the cart and checkout summaries, use a small icon beside concise information labels (for example, truck + shipping, package + order contents, shield-check only for a truthful security statement). Amounts, dates, and editable form fields remain plain text. Alice’s typography, open spacing, neutral surfaces, and quiet rules keep the transaction legible; icons provide the first scan cue. On compact layouts, the sequence wraps or condenses without hiding labels. Tradeoff: the additional orientation row consumes vertical space and each icon must match WooCommerce’s actual state.

**B — Editorial receipt with icon-indexed details.** Keep the item list and checkout form as the main vertical reading flow. Give the order summary a quieter, receipt-like surface, with small supplied icons acting as section markers for delivery, returns, and order details. Use generous whitespace and serif section headings rather than a persistent progress map. Compact layouts follow the same sequence with summary content placed where WooCommerce renders it. Tradeoff: it preserves Alice’s editorial character and avoids extra chrome, but gives less at-a-glance progress orientation and icons are less prominent as information.

**Recommendation:** Direction A, approved by the owner on 2026-12-12. Prototype it because it makes iconography an intentional wayfinding and scanning aid across the unified journey while leaving transaction-critical content explicit. Keep the sequence informational rather than changing WooCommerce behavior. If native block structure cannot support the sequence cleanly, fall back to the icon-indexed receipt treatment in B without custom commerce logic.

**Assets:** No new media requested. Use supplied `shopping-cart.svg`, `truck.svg`, and `circle-check-light.svg` for the three journey stages, pending contrast/render checks in context.

### Initial implementation facts discovered

- At the start of the sprint, Cart and Checkout both used classic WooCommerce shortcode content inside WooCommerce's block-theme page wrappers. On 2026-12-13, after owner authorization, Cart content was changed to WooCommerce's native Cart block. Checkout remains classic and is deferred in issue #66. Styling preserves classic compatibility while the active Cart route uses its native block.
- The preview checkout currently reports that no payment methods are available. This is store configuration surfaced by WooCommerce; do not replace or hide it. This prevents a safe end-to-end order-confirmation render without changing store settings or submitting an order.
- The current fixture cart is empty. A temporary preview-only session with the sample Oxford Shirt is used for the filled-cart and checkout presentation review; no order is submitted.

### Planned shopper review

Use the dedicated preview at compact, medium, and expanded widths to check:

1. Empty cart: identify the empty state and a clear path back to shopping; icons do not obscure the message or action.
2. Filled cart: identify each item/variation, change quantity, remove an item, understand subtotal/total and any shipping-cost uncertainty, and proceed to checkout.
3. Checkout: find and complete visible labeled fields, distinguish shipping and payment choices, review the order summary, and understand required/invalid field feedback.
4. Confirmation: recognize that the order completed and locate the order summary/details.
5. Keyboard and assistive review: all controls keep native names/focus behavior; informative icons have useful text alternatives, decorative icons are hidden from assistive technology, and no essential meaning depends on icon shape or color alone.

The Site Editor and physical-device behavior remain unverified unless access becomes available. Order confirmation cannot be reached in the preview without resolving the missing payment-method configuration; inspect the native template and keep rendered confirmation behavior explicitly unverified. The isolated Playwright bridge fallback was used after the shared browser remained locked.

## Rendered review

The initial rendered review was not adequate: it missed a different, stripped-down WooCommerce header on Checkout, cramped desktop field columns, and a large gap between the order-summary heading and its card. Some screenshots were also captured while the category menu was transitioning or after automation had scrolled the page. The earlier “ready for owner review” assessment should not be relied upon.

Those layout defects are corrected. Both pages now use Alice's standard header; at 320px the search control moves to a full-width second row; checkout fields use the full form column; and the order summary aligns directly below its heading. The corrected prototype was reviewed on the dedicated preview through the isolated Playwright bridge at 1440px, 768px, and 320px.

- Empty Cart: checked at desktop and compact widths. Empty-state message and return-to-shop action remain apparent; the icon journey labels fit and “Order received” wraps onto two lines at 320px without clipping.
- Filled Cart: added the sample Oxford Shirt in a temporary browser session and inspected at all three widths with the page at scroll top and animations settled. Product, quantity, subtotal, shipment information, total, and checkout action remain readable. WooCommerce changes the cart table into labeled stacked rows at narrow width; coupon and update controls remain usable.
- Checkout: inspected at all three widths with the page at scroll top and animations settled. Billing fields, shipping-address toggle, notes, order summary, and the native payment-availability notice remain readable. The desktop summary now aligns under its heading; at compact widths the form and summary follow a single-column reading order.
- Direction A critique: the journey strip gives a clear shared orientation cue across both pages, and truck/package icons help scan shipment and order contents. Labels and values remain explicit. The corrected header is consistent with Alice's storefront.
- WooCommerce displays its native “no available payment methods” notice in checkout. No order was submitted. Order confirmation, checkout validation errors, keyboard/focus states, and Site Editor behavior remain unverified.
- The category-navigation panel was hidden after transitions settled; earlier overlay captures were automation state, not a persistent page defect.

The rendered prototype is ready for owner review. The preview remains running at `http://localhost:8081/cart/` and `http://localhost:8081/checkout/`.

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

Quantity-stepper definition and styling are ready for owner review on the existing Cart & Checkout preview. The existing journey flow and order-confirmation constraints remain as documented above.

## Follow-up rendered review — 2026-12-13

The owner correctly flagged that the prior review looked incomplete, particularly on Cart and in the footer, and requested checks across every affected page. I repeated the filled-cart review after restoring Oxford Shirt through the storefront in the isolated browser session; no order was submitted.

- Cart and Checkout were both rendered at 1440px, 768px, and 320px. Each page remained on its expected route and `documentElement.scrollWidth` matched the viewport at all six sizes.
- Cart's classic shortcode quantity field measured 134×48px at each width. The arrows shown in the owner's screenshot are the browser's native number-field spinner; this shortcode markup does not provide +/- buttons. The finished native Cart block stepper CSS remains in place, but switching shared preview page content is prohibited by the Toolkit. Matching the Single Product +/- control therefore requires the Cart page content to use WooCommerce's native Cart block; custom quantity behavior is outside project constraints.
- Checkout now loads `cart-checkout.css` at all three widths. Its journey layout CSS is active, while the form and order summary follow the single-column flow at 320px.
- The footer's shared surface now owns the root layout selectors, since runtime Cart/Checkout footer wrappers do not consistently carry the `site-footer` class. Both routes show the dark footer with three columns at 1440/768px and one stacked column at 320px, including separator and bottom links.
- The populated Checkout still shows WooCommerce's native no-payment-methods notice. No order was submitted; confirmation, invalid-field behavior, keyboard/focus traversal, and Site Editor behavior remain unverified.

This review found two implementation gaps: Checkout's `cart-checkout.css` dependency was not enqueued there, and footer layout selectors did not match the wrapper actually rendered on both commerce routes. The stylesheet dependency now includes Checkout, and footer root rules target `.site-footer__surface`. The Checkout template also declares the shared footer class for theme-template rendering.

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
- Previously checked quantity increase/decrease, neutral hover, gold pressed feedback, released pointer state, keyboard focus, and coupon disclosure. Footer stacking and wider three-column layout were reviewed at 320/768/1440px. Checkout-specific states are deferred with Checkout.
- Unverified: Site Editor behavior and physical touch devices. No order was submitted.

The page-content update changes the saved Cart page used by the preview/storefront as authorized by the owner. Checkout remains deferred in issue #66.

## Cart item-row refinement — 2026-12-13

The owner asked for a full correction of the Cart item row: use the available row width for product information, show the full product image, use the documented Standalone text link, keep Remove visually connected to quantity, center the line total against the row, and correct the shared plus/minus icon alignment.

- Kept the native Cart block and WooCommerce-owned cart behavior. The product name and unit price remain clear, available metadata remains in the product information flow when present, and the unit price uses the open space between the name and the right-side controls. Quantity and Remove share one compact group. The line total is vertically centered within the row.
- Applied the Component Design System's Standalone text link treatment to the product name: quiet default, underline on hover/press, and a visible keyboard focus ring. Remove uses a 44×44px target, with the existing neutral hover and gold pressed surface states.
- Cart imagery now uses the full-aspect Store API source set in a 3:4 frame. The Smart Pants render uses the uncropped portrait image, with the model's head visible. Compact widths through 374px hide the thumbnail to preserve the product/total columns and prevent the previously observed 360–370px horizontal overflow; the image returns at 375px and above.
- Replaced the shared quantity-control plus/minus text glyphs with the existing 24×24px SVG icon masks, explicitly centered at 50%/50% inside each button. Product Detail retains WooCommerce's native 134×48px control, with 44×46px button targets and the matching neutral hover/gold pressed states; its plus action increments quantity.
- After merging current `dev`, reviewed the filled Cart at 320, 359, 360, 374, 375, 420, 599, 600, 768, 838, 900, 1024, 1200, and 1440px; document width stayed within viewport at each. At 1440px the portrait image renders at 67×90px from the uncropped responsive 3:4 source, the quantity control is 134×48px, Remove is 44×44px, and the line total center matches the item-row center. Quantity changed 1→2 with line total 784,000 ₫→1,568,000 ₫, then returned to 1 and 784,000 ₫. Remove returned the page to the native empty state. Product name is undecorated by default and underlined on hover.
- Rechecked Product Detail at 320, 768, and 1440px after the dev merge. Its quantity control remains 134×48px with no viewport overflow; plus hover is neutral gray, held press is gold, and clicking increments quantity. The Cart run had no console errors; WooCommerce dependency detection logged three warnings from the PayPal script and an inline/unknown script. No order was submitted. Keyboard focus was reviewed in the prior stepper follow-up; touch-device behavior and Site Editor behavior remain unverified. Variation metadata was not available on Smart Pants, so nonempty metadata remains a native WooCommerce pass-through rather than a directly rendered test case.

The focused Cart correction is ready for owner review at `http://localhost:8081/cart/`; the adjacent Product Detail check is at `http://localhost:8081/smart-pants/`. Checkout work remains deferred in issue #66.

### Owner correction — 2026-12-13

The owner clarified that the +/- artwork itself must sit on the same vertical centerline as the quantity number. The shared spec fixes the button target but leaves icon artwork size and positioning unspecified. For this refinement, use the existing plus/minus outline assets at 24×24px, explicitly center each glyph with 50% positioning/translation, and retain the 44×46px button targets. On Cart, remove the 16px inset before the thumbnail so it begins at the table's leading edge; add an 8px gap between the stepper and its 44px Remove target to use the available row width while preserving their visual grouping. These are focused visual refinements for owner review, not permanent design-system rules until accepted.

The rendered correction was checked at 320, 359, 360, 374, 375, 420, 599, 600, 768, 838, 900, 1024, 1200, and 1440px; there was no horizontal overflow. At 1440px the image begins flush with the Product header's leading edge, the 134px stepper and 44px Remove target have an 8px gap, and the total remains centered against the row. Plus/minus artwork has an explicit 24×24px box positioned at the exact center of its button. Product Detail still increments quantity with the same centered icons; no order was submitted.

## Sources

- [WooCommerce Cart block](https://woocommerce.com/document/woocommerce-store-editing/customizing-cart-and-checkout/cart-block/)
- [WooCommerce block theme Cart content and template guidance](https://developer.woocommerce.com/docs/theming/block-theme-development/cart-and-checkout/)
- [WooCommerce native Cart page content](https://woocommerce.github.io/code-reference/files/woocommerce-includes-class-wc-install.html)
- [WooCommerce Checkout block](https://woocommerce.com/document/woocommerce-store-editing/customizing-cart-and-checkout/checkout-block/)
- [W3C WAI: Informative Images](https://www.w3.org/WAI/tutorials/images/informative/)
- [W3C WAI: Form Instructions](https://www.w3.org/WAI/tutorials/forms/instructions/)
- [W3C WAI: Form Validation](https://www.w3.org/WAI/tutorials/forms/validation/)
- [Baymard: Cart & Checkout UX Research](https://baymard.com/research/checkout-usability?content_language=English)
