# Global Styles typography wiring

## Goal and controls

Issue #209 implements saved Styles → Typography → Text metrics on ordinary body text, using Alice's body large token role. The test choice is 1.38rem, weight 600, line height 1.5 and letter spacing 0.04em. Default type metrics come from UI Tokens. Native block overrides and font family support remain in place.

## Implementation

Compare effective WordPress Global Styles with theme defaults. Emit sanitized CSS bridge variables only for changed Text metrics. The body large role consumes those variables. This keeps the default rendered metrics and gives saved Text settings effect on ordinary prose without changing compact label, price, control or editorial type roles.

## Review evidence

The isolated 8086 preview has its own database and uploads. Before saving, Contact rendered body text at 16px, weight 400, line height 24px and tracking 0.5px. After the authorized Site Editor save, WordPress generated 1.38rem, 600, 1.5 and 0.04em. Contact body and an ordinary paragraph computed at 22.08px, 600, 33.12px and 0.8832px. At 390px, Contact had no horizontal overflow and retained a distinct 57px heading. The saved choices remain active on 8086. The editor's native reset was confirmed in the #207 preview. Reset on 8086 is still unverified.

## Dependencies

This sprint owns assets/css/theme.css and inc/assets.php. The parent #203 issue retains theme.json and permanent guide reservations. Later typography heading and block mapping, layout and other supported styles should be sequenced after this CSS work is integrated into the parent branch. No merge authorization has been given.

## Card titles proof

The owner approved grouping product and blog card titles because their typography is shared. Registered a native core/post-title style named Card titles with style_data. It appears at Styles → Blocks & Elements → Title → Card titles. Alice's existing product and blog card CSS reads the saved style values while preserving the established 16px/500 defaults and saved template markup.

In the isolated 8086 preview, saved Medium (1.25rem) in Card titles. Shop and Blog card titles computed at 20px, while Contact's main title remained 57px. At 390px, Shop titles remained 20px and no horizontal page overflow occurred. Font family, style, weight, line height and tracking are bridged but have not each been exercised with distinct saved values. Native Size reset was saved in the 8086 editor; Shop card titles returned to 16px. Medium (1.25rem) was reapplied and saved for review. Local block overrides remain unverified for this group. The 1.25rem choice remains saved for review.

Further appearance groups in the approved plan require separate sequential wiring and verification. Theme switching has not yet been checked.

## Title variation list

The owner asked for all distinct Title appearances to be visible together in the native Styles panel. Under Blocks & Elements → Title, WordPress now lists Card titles, Page titles, Search result titles and Editorial titles. The panel presents registered styles as a list rather than a dropdown. The existing Card titles slug and saved choice were preserved.

Saved Page titles at 2.25rem: Cart's main title rendered at 36px, while Contact's editorial title stayed 57px and product cards retained their separate size. Saved Search result titles at 1.25rem: general search results rendered at 20px and had no horizontal overflow. Saved Editorial titles at 2.25rem: Contact's main title rendered at 36px without horizontal overflow. Card titles remains 1.25rem. All four choices now coexist in the isolated 8086 preview. Other typography attributes, resets for the three new controls, local block overrides, and theme switching remain unverified.
