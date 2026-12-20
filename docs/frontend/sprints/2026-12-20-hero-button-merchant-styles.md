# Hero button merchant styles

## Scope

Issue [#155](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/155), milestone [Hero section refinement](https://github.com/theneighbor73/woocommerce_fashion_theme/milestone/11). Register optional native Button styles from the accepted Component Design System. Preserve the editorial hero’s Primary — Light and existing saved styles.

## Merchant controls

Owner confirmed the following control plan: select an individual Button inside Buttons, then choose Styles → Sub-primary or Sub-secondary. Sub-primary uses Primary at rest and Muted text with Canvas text on hover. Sub-secondary uses Muted text with Canvas text at rest and Primary on hover. Both use light gold on focus and press. Sub-secondary has a visible keyboard-focus outline. Save and inspect the storefront, then check native reset and reapply the review choices.

## Verification

#154 merged at 431f956 and post-merge CI passed. Shared WordPress services are stopped, with the original mount intact. No shared container changes are authorized. The preview initially failed because the shared WordPress container was stopped. With owner authorization, the existing services were started without remounting. Port 8080 returned HTTP 200. The isolated preview is available at [localhost:8081](http://localhost:8081/) with its [Site Editor](http://localhost:8081/wp-admin/site-editor.php). Owner save/reset checks and rendered verification of the new styles remain pending.

## Implementation and checks

Registered Sub-primary and Sub-secondary on core/button with editable palette defaults. Interaction CSS supplies hover, focus and press treatments. Existing registrations and the hero markup remain unchanged.

PHP syntax and diff checks passed. The original site on port 8080 is unavailable. Start the isolated preview after the owner restores the shared services. Then verify selection, save, reset and rendered states before acceptance.

The isolated browser confirmed the homepage and the original Primary — Light hero button. The normal browser reported a profile already in use. New style states await saved review choices. [Alice CI](https://github.com/theneighbor73/woocommerce_fashion_theme/actions/runs/50656574644) passed for the implementation commit.

## Saved preview review

The owner confirmed selection, save and native reset worked, then reapplied both choices. The initial saved buttons retained the older `alice-secondary` class, which overrode the new defaults. CSS now excludes the new styles from those older rules.

The saved homepage at 1280px showed Primary and Muted text fills respectively, Canvas labels, the expected swapped hover fills, and light-gold focus. Tab reached Sub-secondary with a visible outline. At 390px both buttons retained 48px height. The original hero still used Primary — Light. Press uses the same CSS treatment as focus and has not been separately observed. Owner visual acceptance remains pending.
