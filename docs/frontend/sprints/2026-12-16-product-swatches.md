# Product swatches and variation selectors

**State:** Owner review

## Scope

The owner requested small, borderless rectangular color swatches on product cards and friendly native variation selectors on the product page, with selected-value subtext. Color uses configured colors, Material uses configured images, and Size uses text. Review on [Smart Pants](http://localhost:8084/smart-pants/) and the [Shop](http://localhost:8084/shop/).

## Implementation

Cards retain their existing visual-only hover previews. The product template uses WooCommerce's Product Gallery and Add to Cart + Options blocks. Native controls own selection, availability and cart behavior. A caption displays the selected term label using the Interactivity API. CSS alone cannot retrieve the selected term's label from WooCommerce's interactive context. Older installations without the new blocks retain the previous template blocks.

The owner accepted the card swatches. Update the Component Design System after overall acceptance.

The owner requested transparent gallery controls using the supplied next and previous icons, a zoom button, no gallery sale badge, square size images, no caption dot, and closer 1 px selection outlines. Gallery thumbnails retain the existing portrait proportions and active opacity treatment.

## Rendered review

Playwright checked desktop at 1440 × 900 and mobile at 390 × 844. The Shop swatches measure 16 × 10 px with no border or shadow. On Smart Pants, selecting Wool updates the caption and native selection. Changing Size updates its caption. Unavailable options remain disabled. Focus is visible and the mobile page has no horizontal overflow. The gallery uses the assigned preview host and the main image uses a source wide enough for the desktop display.

The store has only a subset of color and size combinations for this product. Additional combinations and other product types were not verified. Site Editor behavior remains unverified.

## Feedback verification

The revised preview was checked at 1440 × 900 and 390 × 844. The next button changed the gallery image and the zoom button opened the native dialog. Gallery sale badges are absent. Size controls use the configured PNGs in 44 × 44 px squares and selecting Medium updates the caption. Mobile layout has no horizontal overflow. Keyboard focus remains visible.

## Button state and spacing follow-up

The owner requested more space between selected swatches and their outlines. The selection border remains 1px with approximately 4px of space around the visual.

WooCommerce's Add to Cart + Options uses a different button class from the previous form. The purchase button now follows Alice's primary states. The Mini-Cart footer also overrides WooCommerce's persistent outline-button focus fill so pointer focus does not leave the cart button in the wrong state.

Playwright verified the purchase button's hover and keyboard focus, the Cart button's hover and keyboard focus, and the Checkout hover state. The visible selection gaps were measured in the rendered page.

## Gallery spacing and selection outlines

Compared the read-only 8080 gallery with the sprint preview. The original main-image-to-thumbnail gap measured 8px; the new block had a 24px gap. The preview now measures 8px.

Selection outlines now sit 4px outside each swatch on every side. The Cart footer action applies its pressed fill immediately on pointer down. Playwright checked the gallery gap, swatch outline values and held Cart press.

## Quantity and fullscreen follow-up

Selection outline offsets are now 2px. Quantity buttons previously used :focus for the gold pressed fill, which persisted after pointer clicks. Product and Mini-Cart steppers now use :focus-visible for keyboard focus and release the pressed fill after pointer release. The component guidance explicitly distinguishes pointer focus from keyboard focus.

The fullscreen gallery dialog had a native 3px border. The preview removes the dialog border while retaining native gallery controls. Playwright verified pointer focus clears the gold fill in both steppers, keyboard focus retains it, and the open dialog has no border.

## Stepper appearance and Mini-Cart thumbnails

Compared the 8080 product stepper with the preview. Both measure 134 × 48px. The preview now matches the 13px number and lighter icons while preserving the native quantity limits and keyboard feedback.

The Mini-Cart image cell now provides a 3:4 crop container. Playwright verified equal container and image sizes for Smart Pants and Shirt – Green at 1440px, and checked the narrower 390px and 320px layouts.

## Duplicate quantity border

The owner's border feedback revealed that Add to Cart + Options wraps the stepper in another bordered block. The earlier review measured only the inner control and missed this extra border. Removed the wrapper border and verified that the visible stepper has the same single 1px #666 border as 8080. Future quantity comparisons must include the enclosing block.

## Definite Mini-Cart image dimensions

Replaced the image cell's preferred aspect ratio with a definite height and positioned its image inside that crop. Intrinsic media dimensions can no longer expand the container. Smart Pants and Shirt – Green have different source proportions; both measured 104 × 138.656px at desktop and 390px, and 80 × 106.656px at 320px. Their rendered images matched their containers.

## Compact Mini-Cart text

The owner identified wrapping product metadata as the cause of inconsistent item heights. Product names now use 14px type and truncate to one line with an ellipsis. Supporting descriptions and variation metadata also occupy one line with ellipsis overflow. Full text remains in the markup. Checked the real variation summary at 1440px, 390px and 320px, plus a temporary long product name in the browser.

## Checkout header cart count

The checkout header uses a direct Cart link because WooCommerce suppresses its Mini-Cart there. Added the current WooCommerce cart quantity to that link with the same dark badge treatment and an accessible item-count label. Verified a quantity of two carries from the product header to checkout at desktop and mobile widths.
