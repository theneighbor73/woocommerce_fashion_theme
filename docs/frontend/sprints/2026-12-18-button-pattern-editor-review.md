# Merchant button pattern editor review

Issue #145, dependent on #126 / PR #127. Preview http://localhost:8083/ and Site Editor http://localhost:8083/wp-admin/site-editor.php.

## Scope

Review insertion and editing of Primary Button and Secondary Button on light and dark surfaces. Preserve the existing design and native block behavior. The isolated database and uploads belong to this preview. Current dev has been merged into the review branch.

## Owner walkthrough

1. Open the preview Site Editor and create or edit a test page. Open the block inserter and search Patterns for each of the four button patterns.
2. Insert each pattern. Edit the button label and link. Dark patterns include a surrounding Group; retain it when checking contrast.
3. Save the page. Open its preview or published URL in this same environment and check the buttons on both surfaces.
4. Check the button style and native reset controls where available. Save and report the result, then reapply the choices you want to review.

## Verification

Owner insertion, save and reset observations are pending. After the owner confirms, verify saved storefront rendering, responsive layout, focus, hover and link behavior. Record any differences and leave the saved choices active for review.

## Closeout

After acceptance, add verified merchant steps to the Merchant Customization Guide and any technical mappings to the UI Implementation Guide. Remove this report after transferring lasting decisions. Retarget to dev after #127 integrates and verify the diff before requesting merge authorization.
