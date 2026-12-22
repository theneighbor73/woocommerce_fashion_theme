# Global Styles typography wiring

## Goal and controls

Issue #209 implements saved Styles → Typography → Text metrics on ordinary body text, using Alice's body large token role. The test choice is 1.38rem, weight 600, line height 1.5 and letter spacing 0.04em. Default type metrics come from UI Tokens. Native block overrides and font family support remain in place.

## Implementation

Compare effective WordPress Global Styles with theme defaults. Emit sanitized CSS bridge variables only for changed Text metrics. The body large role consumes those variables. This keeps the default rendered metrics and gives saved Text settings effect on ordinary prose without changing compact label, price, control or editorial type roles.

## Review evidence

The isolated 8086 preview has its own database and uploads. Before saving, Contact rendered body text at 16px, weight 400, line height 24px and tracking 0.5px. After the authorized Site Editor save, WordPress generated 1.38rem, 600, 1.5 and 0.04em. Contact body and an ordinary paragraph computed at 22.08px, 600, 33.12px and 0.8832px. At 390px, Contact had no horizontal overflow and retained a distinct 57px heading. The saved choices remain active on 8086. The editor's native reset was confirmed in the #207 preview. Reset on 8086 is still unverified.

## Dependencies

This sprint owns assets/css/theme.css and inc/assets.php. The parent #203 issue retains theme.json and permanent guide reservations. Later typography heading and block mapping, layout and other supported styles should be sequenced after this CSS work is integrated into the parent branch. No merge authorization has been given.
