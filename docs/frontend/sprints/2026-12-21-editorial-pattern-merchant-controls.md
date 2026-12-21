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

## Combined preview follow-up

The owner reported a misplaced right-aligned heading and an invalid Portrait Group on Contact. Browser inspection confirmed the saved Group's closing delimiter was misplaced in the registered pattern. The pattern now closes its wrapper before the delimiter. Both registered patterns validate in the authenticated editor. The owner authorized a delimiter-only repair of saved Contact Page 1995. The repaired content was saved and reloaded with no invalid blocks.

The Wide Opening heading now sits at the right edge of its grid column on desktop. At 1440px and 390px the heading and column right edges matched. At 390px the content stacked without horizontal overflow.

The native Align text control is present for the selected Heading in the authenticated editor after repair. Saved content and style choices were preserved.

## Portrait right alignment

Right-aligned blocks now share the copy column's right edge while retaining their width limits. Browser measurements confirmed matching edges for the label, heading and paragraphs at 1440, 768 and 390 pixels on the saved Contact preview, without horizontal overflow.
