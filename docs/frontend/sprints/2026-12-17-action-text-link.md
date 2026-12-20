# Merchant action text link

The frontend draft has moved to [merchant editing review](2026-12-20-action-link-merchant.md). Use the [isolated preview](http://localhost:8081/) for current review. Port 8085 is no longer assigned to this sprint.

## Scope

[Issue #130](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/130) covers an editable native paragraph link pattern and the existing homepage and article discovery actions. The owner requested the quiet underlined links with arrows already used in the storefront. Navigation retains native link semantics.

The component guide describes standalone links without a default underline. The owner requested the existing action appearance, so the underline is scoped to this action pattern. The label and destination remain editable after insertion.

## Review

[Draft PR #131](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/131)

[Homepage preview](http://localhost:8085/) and [article preview](http://localhost:8085/sit-aliquam-nesciunt-aut-et-tempore/)

Branch `codex/130-action-text-link`, based on `e5335e0`. The preview serves the dedicated worktree.

Playwright verified the homepage links at 1440px and 375px, their destinations on port 8085, 44px target height, underline at rest and removal on hover. The article link retains its destination and shows an outline on focus. PHP lint and whitespace checks passed.

The shared browser profile was occupied, so verification used the isolated Playwright bridge. Site Editor insertion and editing remain unverified. Owner review is pending.
