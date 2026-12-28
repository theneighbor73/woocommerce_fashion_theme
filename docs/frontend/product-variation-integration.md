# Product variation and header Cart integration

This note supplements the UI Implementation Guide's earlier product detail and Mini-Cart entries with the integration accepted in sprint #112.

## Native blocks

The single-product template uses WooCommerce Product Gallery and Add to Cart + Options. The gallery Viewer contains a Product Image block with an explicit 4:5 ratio, no product link and no sale badge. Its native previous/next controls and added zoom button invoke WooCommerce's gallery actions. WooCommerce owns the full-screen feed and variation-image updates.

The default variable-product part renders native chips. Global Color / image attribute terms supply colors or material textures. Size can use merchant-configured image terms or text options. Visual attributes require WooCommerce 10.9+ and the opt-in Color swatches for attributes feature.

inc/product-swatches.php adds selected-term captions and loads their Interactivity API binding. The binding reads WooCommerce's attribute context and changes no commerce state. Gallery images are excluded from the existing product-card preview filter. Missing registered gallery or purchase blocks fall back to the former blocks. The older-version fallback remains unverified.

## Presentation compatibility

The quantity block adds an outer border around the shared stepper. quantity-stepper.css removes it, retaining the single shared control border. Quantity buttons use :active and :focus-visible for pressed and keyboard feedback. Pointer focus alone does not retain the pressed fill.

The newer purchase button and Mini-Cart outline button require scoped state rules to preserve Linciel's primary and secondary treatments over WooCommerce defaults.

Mini-Cart image cells use definite crop dimensions and absolutely positioned images. Intrinsic source proportions cannot expand them. Names and supporting metadata truncate visually to one line while preserving the full text in markup. The existing responsive image hint remains 88px, or 80px below 340px. The normal rendered crop is 104px wide.

## Checkout Cart badge

WooCommerce suppresses its Mini-Cart on checkout. The existing direct Cart link remains the checkout destination control. inc/mini-cart.php adds the current native cart quantity and accessible label when that link renders. checkout.css matches the header badge. Empty carts omit the badge.

## Verification

The accepted preview used WooCommerce 11.3.2. Desktop and mobile checks covered configured color, material and size choices, selected captions, native unavailable options, gallery navigation and zoom, quantity pointer release and keyboard focus, Mini-Cart text overflow and uniform image crops, and checkout count consistency. Site Editor, older-version fallback and physical-device checks remain unverified.
