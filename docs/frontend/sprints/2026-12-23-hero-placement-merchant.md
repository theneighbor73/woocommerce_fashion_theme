# Hero typography placement

## Goal

Restore the six native style choices on the editorial hero's outer Group. Keep bottom left as the default and retain the existing saved class names.

## Agreed workflow

Select the outer hero Group in List View and open Styles. Choose Top right in the isolated preview, save, check Default/reset, then reapply Top right. Verify the saved storefront and responsive layout.

## Findings and verification

The original six CSS selectors and the pattern's bottom-left class remain. The original global Group registration was removed. Restore the choices contextually alongside the editorial chapter controls so unrelated Groups do not receive hero styles.

Editor save and reset await owner verification.

## Alignment correction

The owner confirmed placement works and reported that left-aligning the heading with Bottom right selected appeared ineffective. The saved heading had `has-text-align-left` and computed left text alignment. WordPress's constrained layout centered the narrower heading box with automatic inline margins.

The hero stylesheet now anchors the heading box according to its native left, center, or right alignment. At 1440px the saved left-aligned heading and overlay both start at x=785, previously the heading started at x=899. At 390px the heading starts with the overlay and the page has no horizontal overflow. Browser-only class checks confirmed left, center and right alignment and margins. Authenticated editor verification of this correction and a separately reported reset remain pending.

## Editor canvas correction

The owner reported that placement names did not match the editor canvas and the header obstructed hero editing. Read-only authenticated inspection found the overlay positioned relatively by the block editor, with the header at z-index 100. The narrow desktop canvas also made the full-width overlay's left and right positions nearly identical.

Editor-only CSS restores absolute overlay positioning, keeps the header in normal flow, and limits the overlay width in desktop preview. The storefront layout is unchanged. An isolated browser check used temporary offscreen copies of the rendered hero to measure all six positions. Top and bottom had a 33px edge inset, centered placements had equal vertical margins, and left and right had distinct 24px edge insets. The header computed to relative positioning with automatic stacking. The saved editor controls were left untouched. Owner review of the updated canvas remains pending.
