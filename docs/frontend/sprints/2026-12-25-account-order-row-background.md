# Phone account order row background — temporary sprint record

**State:** Owner review
**Scope:** My Account → Orders list at phone portrait and landscape widths. Preserve order information, View actions, row separation, and desktop table presentation.
**Problem:** With several orders, alternating gray native cell backgrounds stop short of the stacked row width, leaving uneven white strips. The owner supplied a populated phone screenshot.

## Focused refinement

Reproduce on the logged-in Orders tab using the existing customer data. Inspect computed backgrounds on the table row and cells at phone widths. Remove the partial gray fill while retaining the established thin separators. Recheck portrait, landscape, and desktop table, including View actions and horizontal overflow.

## Rendered review

**Preview:** http://localhost:8084/my-account/orders/ — branch `codex/253-account-order-row-background` on a dedicated worktree preview sharing the test customer's existing orders.

- Before the fix at 375 × 812, four orders were present. In every even row, the Order cell was transparent while Date, Status, Total, and View cells had WooCommerce's `rgba(0, 0, 0, 0.024)` background. WooCommerce's small-screen stylesheet applies that tint to `tr:nth-child(2n) td`; the theme had cleared only the `tr` background.
- The correction clears the even-row cell background within the account's responsive table rule. At 375 × 812 and 667 × 375, all five cells in each of the four orders are transparent; the fine row borders, labels, totals, and View buttons remain. Document scroll width equals viewport width at both sizes.
- At 844 × 390 and 1280 × 800 the table stays in its applicable layout, with no horizontal overflow. The desktop header and four View buttons remain visible. Selecting View on the first phone order opens its detail page, which retains the order-details table without horizontal overflow.
- The Payment methods tab was sampled at 375 × 812: its one saved method remains in a responsive table with no horizontal overflow. A second payment-method row is unavailable in the current customer data.

## Outcome

Awaiting owner review of the rendered Orders list. No permanent design rule has changed; the correction makes the existing mobile no-stripe rule effective for WooCommerce's cell-level tint.
