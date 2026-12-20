# Button style choices

Issue [#126](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/126) · [Draft PR #127](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/127) · [Support theme portable components](https://github.com/theneighbor73/woocommerce_fashion_theme/milestone/8)

## Scope

Provide four selectable Button styles for Primary and Secondary on light and dark surfaces. Merchants choose a style on an existing native Button and edit its label and link. WordPress requires the Button to be inside Buttons. Keep native Fill and Outline available.

The owner requested removal of the redundant standalone patterns. The editorial hero now uses native Buttons and Button markup with Primary — Light and the existing shop destination. Preserve CSS for saved blocks using the older style classes.

## Review

The [storefront](http://localhost:8084/) and [Site Editor](http://localhost:8084/wp-admin/site-editor.php) use an isolated database and uploads. Select a Button, open Styles and try the four Alice choices on matching surfaces. Save a mixed-case label and check the storefront. Check native reset and report the result. Owner editor save and reset observations remain pending.

Previous frontend checks covered default, hover and focus colors and the hero at 375px. The theme preserves typed capitalization. Verify the hero and style choices again after removing the patterns.

## Closeout

After acceptance, transfer lasting decisions to the merchant and implementation guides and remove this report. Merge to dev requires separate owner approval.
