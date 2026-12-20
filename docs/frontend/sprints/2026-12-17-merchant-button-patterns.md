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

## Button style selector revision

The owner requested four selectable styles in place of the previous Primary and Secondary registrations. The labels identify the surface. Use-case descriptions are in the merchant guide and pattern metadata. The native style picker has no documented description field.

The four styles use the existing palette, typography and interaction treatments. Legacy CSS remains for saved buttons. The previous 8083 walkthrough stays available. The revised [storefront](http://localhost:8084/) and [Site Editor](http://localhost:8084/wp-admin/site-editor.php) use a separate isolated database and uploads.

Owner review will cover selecting each style on a matching surface, saving, checking the storefront and resetting local overrides. Saved editor behavior remains unverified.

Playwright verified the hero link at 375px and computed the four styles’ default and focused colors using temporary frontend test elements. Native editor selection, save and reset remain unverified until the owner’s walkthrough.

Hover and focus were checked on all four styles in the frontend. The optional Node PostCSS parser was unavailable, so CSS behavior was checked in Chromium.

## Owner feedback on insertion and capitalization

The owner agreed to hide the standalone button patterns from the inserter and requested that typed capitalization be preserved. Native Button blocks require a Buttons parent. Merchants select one of the four styles on an existing Button. The patterns remain registered for internal references, including the hero CTA.

The theme’s Button typography now uses no text transformation. Verify the typed label in the editor and storefront, and verify style selection and the hero CTA after hiding the patterns. Owner editor observations remain pending.
