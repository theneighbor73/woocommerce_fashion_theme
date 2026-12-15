# Product breadcrumb spacing

## Scope
Fix the uneven visual gaps between product breadcrumb labels and WooCommerce slash separators on the product detail page. Preserve the native breadcrumb, 13px/24px typography, prose-link behavior, and 44px × 44px minimum target size. Review on the owner's original 8080 site as requested; do not change its container mount.

## Reproduction
At `http://localhost:8080/stretch-easy-ankle-pants/`, WooCommerce renders links with nonbreaking-space slash delimiters. The shared breadcrumb CSS gives each linked crumb a 44px minimum width, leaving different amounts of blank space after short labels such as “Home” and “Men”. The “Trousers” link exceeds that minimum, so the visual gaps vary.

The active Design System page documents the 44px × 44px target rule. Sprint #85 reserves that document for pagination work, so this focused styling correction will not edit it.

## Initial implementation and review
Center breadcrumb labels after the first link inside their existing minimum-width target boxes. Keep “Home” start-aligned with the content edge. This keeps link targets at least 44px × 44px while reducing the uneven trailing space from short labels.

At `http://localhost:8080/stretch-easy-ankle-pants/`:
- 320px: breadcrumb x=16, width=273, height=68; H1 x=16, width=273, height=120. `Home` and `Men` targets are 44px × 44px; `Trousers` is 55.86px × 44px. Document scroll width equals its 305px client width.
- 462px: breadcrumb x=16, width=415, height=68; H1 x=16, width=415, height=80. Document scroll width equals its 447px client width.
- 1440px: breadcrumb x=32.5, width=1360, height=44; all targets remain at least 44px × 44px. Document scroll width equals its 1425px client width.
- Keyboard focus on “Men” retains its underline and visible 2px outline.

The visual result is a focused implementation draft on the original site; owner acceptance is pending. Authenticated Site Editor behavior remains unverified.

## Nearby behavior to recheck
- Product breadcrumb destinations and current location text.
- Underline, hover, active, and keyboard-focus states.
- 44px × 44px targets.
- Narrow viewport wrapping and product title fit.

## Review record
- Issue: #87
- Branch: `codex/87-product-breadcrumb-spacing`
- Base: `dev` at `d6d7ce5`
- Preview: original site at `http://localhost:8080/`, retained on its existing root theme mount by owner request.
- Baseline DOM: `.woocommerce-breadcrumb` is 13px / 24px; linked crumb boxes for Home and Men are each 44px wide while Trousers is 55.86px, producing visibly uneven text-to-separator gaps.
