# Product swatches and variation selectors

**State:** Owner review

## Scope

The owner requested small, borderless rectangular color swatches on product cards and friendly native variation selectors on the product page, with selected-value subtext. Color uses configured colors, Material uses configured images, and Size uses text. Review on [Smart Pants](http://localhost:8084/smart-pants/) and the [Shop](http://localhost:8084/shop/).

## Implementation

Cards retain their existing visual-only hover previews. The product template uses WooCommerce's Product Gallery and Add to Cart + Options blocks. Native controls own selection, availability and cart behavior. A caption displays the selected term label using the Interactivity API. CSS alone cannot retrieve the selected term's label from WooCommerce's interactive context. Older installations without the new blocks retain the previous template blocks.

The owner requested a change to the card's previously circular swatches. Update the Component Design System after acceptance.

## Rendered review

Playwright checked desktop at 1440 × 900 and mobile at 390 × 844. The Shop swatches measure 16 × 10 px with no border or shadow. On Smart Pants, selecting Wool updates the caption and native selection. Changing Size updates its caption. Unavailable options remain disabled. Focus is visible and the mobile page has no horizontal overflow. The gallery uses the assigned preview host and the main image uses a source wide enough for the desktop display.

The store has only a subset of color and size combinations for this product. Additional combinations and other product types were not verified. Site Editor behavior remains unverified.
