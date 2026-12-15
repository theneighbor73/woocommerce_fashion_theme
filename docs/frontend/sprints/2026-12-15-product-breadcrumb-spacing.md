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

The 320px screenshot and 462px rendered breadcrumb match the compact reference. The owner accepted the product treatment and asked for the blog trail to match.

## Blog extension
On the 8080 single-post route, `.blog-breadcrumbs` also used 44px minimum link widths and 8px margins on both sides of slash separators. Remove the link width minimum and reduce separator margins to `0.2em` each (2.6px at the shared 13px type size). Combined with the 6.08px slash, this gives an 11.28px separator span, matching WooCommerce's 11.5px `&nbsp;/&nbsp;` delimiter.

At `http://localhost:8080/three-outfit-formulas-early-days/`:
- 320px: breadcrumb x=16, width=273, height=92; document scroll width equals its 305px client width.
- 462px: breadcrumb x=16, width=415, height=68; document scroll width equals its 447px client width.
- 670px: breadcrumb x=24, width=607, height=44; the full trail fits on one line.
- 1440px: breadcrumb x=314.30, width=796.41, height=44.
- Home, Journal, and summer links are natural width and 44px high; focus on Journal retains its underline and 2px outline.

The 670px rendered trail visually matches the compact product treatment. Owner acceptance of the blog extension is pending. The Component Design System remains reserved by sprint #85; no shared design-system page is edited here. Authenticated Site Editor behavior remains unverified.

## Closeout status
Owner accepted both product and blog breadcrumb spacing on 2026-12-15. The remaining permanent guidance update must place the scoped 44px-width exception beside the breadcrumb rule in `docs/frontend/component-design-system.html`. Sprint #85 still holds a whole-file reservation for that document, so this closeout is waiting for that reservation to be released. Keep this record, issue #87, and PR #88 open until the guidance is filed and integration is verified.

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
