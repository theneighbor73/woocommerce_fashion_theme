# Product variation swatch shapes

## Goal

Preview square uploaded-image swatches for every attribute, including Material. Keep color circles and outlined text options. New attribute names should inherit the treatment automatically.

## Scope and decisions

- Single product variation selectors only.
- Use the existing 32px square image and 44px option target used for Size. Preserve image proportions with contain sizing.
- Use native WooCommerce selection, unavailable options and cart behavior.
- The existing component guidance specifies rectangular material textures. The owner requested a square preview before deciding whether to accept the change. Update permanent guidance after acceptance.

## Review

- Inspect Material and Size image swatches, color swatches and text options on desktop and mobile.
- Check selected, keyboard focus and unavailable states, and selection behavior.
- Smart Pants at 1280px and 390px: Material and Size images render at 32px square with 44px targets. Colors remain circular. Material selection updates the caption and leaves the purchase control enabled for a valid combination.
- Mobile keyboard focus reached the next available Material option, with no horizontal overflow.
- Oxford Shirt: Washable image options use square swatches and Shrinkable text options retain their outlined, content-sized appearance.
- Owner visual review pending. Physical devices and other browsers remain unverified.

## Integration

Issue #152. Branch `codex/152-product-variation-swatch-shapes`. Preview [Smart Pants](http://localhost:8081/smart-pants/) and [Oxford Shirt](http://localhost:8081/oxford-shirt/). [Draft PR #153](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/153) targets `dev`. Final merge requires separate authorization.

## Owner feedback on focus

The owner reported a duplicate outline on text options and requested a trial removal of the global focus-visible outline. Remove the global rule and retain component-specific focus styles. Text options use a border, tinted surface and underline for keyboard focus. Swatches retain their separate focus ring. Check the original Oxford Shirt text option and representative navigation and form controls.

Keyboard verification on Oxford Shirt confirmed a focused text option has no outer outline and retains a visible border, tint and underline. A homepage Tab walk checked the skip link, header links, search field and search button after removing the global rule. Other routes and physical devices have not been comprehensively checked.

## Follow-up on double outlines

The owner reported two outlines in the preview. The option button now suppresses its outer focus outline, and swatches share their selection boundary for keyboard focus. Text options retain a single border with a tint and underline for keyboard focus.

Browser checks confirmed the selected, keyboard-focused No option has one border and no outer outline or shadow. A selected Size image has one inner outline and no outer outline.
