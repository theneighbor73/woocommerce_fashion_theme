# Editorial chapter merchant controls

Issue #174 follows the owner-approved storefront in #173. The owner released the editorial file reservations to this sprint.

## Agreed controls

In the Page editor, select the outer Group of Portrait Chapter and open Styles. Show Image left and Image right. For Wide Opening, select its outer Group and open Styles. Show Heading left and Heading right. Keep native Default available for reset.

Save Image right and Heading right for review, then test switching back and native reset. Restore the right choices after testing. Desktop placement should change while mobile reading order stays intact.

## Verification

The owner operates the Site Editor in the isolated preview at http://localhost:8082/wp-admin/site-editor.php. Saved results and editor validity await owner testing. Storefront review uses http://localhost:8082/about/ and a Page containing the patterns.

## Implementation and checks

The opening now uses a native Group. The editor registers the relevant pair of native block styles while its chapter Group is selected. Existing saved placement classes remain supported. Other Groups retain their normal styles.

PHP lint, JavaScript syntax and diff checks passed. Browser checks on About at 320, 390, 768 and 1440 pixels found no horizontal overflow. At 320 pixels both chapter images loaded. At 1440 pixels the page had one H1.

Native parent selection, style switching, block validation, reset and saved storefront effects remain unverified until the owner tests and saves in the isolated editor. Draft PR #175 targets dev. Its diff includes #173 until the frontend PR is integrated.
