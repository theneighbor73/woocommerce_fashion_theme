# Product breadcrumb spacing

## Scope
Fix the uneven visual gaps between product breadcrumb labels and WooCommerce slash separators on the product detail page. Preserve the native breadcrumb, 13px/24px typography, prose-link behavior, and 44px × 44px minimum target size. Review on the owner's original 8080 site as requested; do not change its container mount.

## Reproduction
At `http://localhost:8080/stretch-easy-ankle-pants/`, WooCommerce renders links with nonbreaking-space slash delimiters. The shared breadcrumb CSS gives each linked crumb a 44px minimum width, leaving different amounts of blank space after short labels such as “Home” and “Men”. The “Trousers” link exceeds that minimum, so the visual gaps vary.

The active Design System page documents the 44px × 44px target rule. Sprint #85 reserves that document for pagination work, so this focused styling correction will not edit it.

## Initial implementation and owner feedback
The initial draft centered labels after the first link inside their minimum-width target boxes. The owner said this still left unnecessary space and supplied a reference showing natural-width inline links. The accepted refinement removes the horizontal minimum width on product-detail crumbs while keeping their 44px minimum height. This is a product-detail-only exception to the system's 44px minimum target width, explicitly requested by the owner. The permanent component guide is reserved by sprint #85, so it will not be edited here.

## First draft review
At `http://localhost:8080/stretch-easy-ankle-pants/`, the centered draft was checked at 320px, 462px, and 1440px. Breadcrumb/H1 start edges aligned at 320px and 462px, each linked crumb was at least 44px × 44px, keyboard focus remained visible, and there was no horizontal overflow. Owner feedback replaced this direction with compact natural-width links.

## Revised review
Checked `http://localhost:8080/oxford-shirt/` against the supplied “Home / Men / Shirts / Oxford Shirt” reference:
- 320px: breadcrumb x=16, width=273, height=44; H1 x=16, width=273, height=40; document scroll width equals its 305px client width.
- 462px: breadcrumb and H1 both start at x=16 with width=415 and height=44/40; document scroll width equals its 447px client width.
- 1440px: breadcrumb x=32.5, width=1360, height=44; document scroll width equals its 1425px client width.
- Link widths follow natural text widths (Home 39.89px, Men 27.81px, Shirts 37.89px); all links remain 44px high. This compact inline treatment is the owner's explicitly requested exception to the 44px minimum width.
- Keyboard focus on Men retains its underline and visible 2px outline; destinations remain Home, Men, and Shirts.

The 320px screenshot and 462px rendered breadcrumb match the compact reference. Authenticated Site Editor behavior remains unverified; owner acceptance of the final render is pending.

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
