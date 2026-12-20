# Hero button merchant styles

## Scope

Issue [#155](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/155), milestone [Hero section refinement](https://github.com/theneighbor73/woocommerce_fashion_theme/milestone/11). Register optional native Button styles from the accepted Component Design System. Preserve the editorial hero’s Primary — Light and existing saved styles.

## Merchant controls

Owner confirmed the following control plan: select an individual Button inside Buttons, then choose Styles → Sub-primary or Sub-secondary. Sub-primary uses Primary at rest and Muted text with Canvas text on hover. Sub-secondary uses Muted text with Canvas text at rest and Primary on hover. Both use light gold on focus and press. Sub-secondary has a visible keyboard-focus outline. Save and inspect the storefront, then check native reset and reapply the review choices.

## Verification

#154 merged at 431f956 and post-merge CI passed. Shared WordPress services are stopped, with the original mount intact. No shared container changes are authorized. The isolated preview helper returned “The existing shared WordPress container must be running.” No shared container was changed. Owner save/reset checks and rendered verification remain pending.

## Implementation and checks

Registered Sub-primary and Sub-secondary on core/button with editable palette defaults. Interaction CSS supplies hover, focus and press treatments. Existing registrations and the hero markup remain unchanged.

PHP syntax and diff checks passed. The original site on port 8080 is unavailable. Start the isolated preview after the owner restores the shared services. Then verify selection, save, reset and rendered states before acceptance.
