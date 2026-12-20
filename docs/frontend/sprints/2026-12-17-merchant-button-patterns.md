# Merchant button patterns

Issue [#126](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/126) · [Draft PR #127](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/127) · [Support theme portable components](https://github.com/theneighbor73/woocommerce_fashion_theme/milestone/8)

Four editable native button patterns cover Primary and Secondary on light and dark surfaces. Dark patterns include a dark Group using the existing inverse surface treatment. The editorial hero gallery references Primary Light and retains its shop link. A Group preserves the hero action spacing.

## Review

The [storefront](http://localhost:8083/) and [Site Editor](http://localhost:8083/wp-admin/site-editor.php) use an isolated database and uploads. The preview remains mounted to the review checkout at the same code revision for the pattern and hero files. Current dev is merged into this branch.

1. Open the Site Editor and create or edit a test page. Search the inserter’s Patterns tab for the four button patterns.
2. Insert each pattern and edit its label and link. Keep the surrounding Group for dark-surface patterns.
3. Save and open the page preview on port 8083. Check both surfaces.
4. Check native style and reset controls where available. Save, report the result, and reapply the desired review choices.

PHP lint and block markup checks passed. Owner insertion, save and reset observations remain pending. After the owner confirms the saved choices, verify storefront rendering, responsive layout, focus, hover and link behavior. Leave the saved choices available for review.

## Closeout

After acceptance, add verified merchant steps to the Merchant Customization Guide and technical mappings to the UI Implementation Guide. Remove this report after transferring lasting decisions. Merge to dev requires separate owner approval.
