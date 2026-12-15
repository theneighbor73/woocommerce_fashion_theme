# Buttons and text links sweep

## Goal and boundary

Bring theme-authored and WooCommerce buttons and text links across storefront pages into line with the existing Component Design System. This is a focused refinement using approved button and text-link variants; it does not introduce design rules.

The owner explicitly excludes the header, footer, and mini-cart drawer. The rest of the storefront is in scope, including product detail, cart, catalog filters, checkout, search, editorial pages, and homepage actions.

Links with an underline at rest are prose links under the design system. Links outside prose use the standalone text-link treatment. “Shop all products →” and “Read all stories →” are standalone actions and should not be underlined at rest.

## Reproduction and intended result

- Open the homepage on the dedicated preview and inspect “Shop all products →” and “Read all stories →”: they currently inherit a default underline. They are inside action paragraphs and currently underline at rest, so treat them as prose text links: keep the underline by default and on touch, remove it on pointer hover/press, and retain a visible keyboard focus outline.
- Open a single product page and compare Add to cart and review submission controls with the documented light-surface primary/secondary hierarchy, sizes, focus, hover, and pressed states. Correct mismatched button appearance while retaining WooCommerce native behavior and states.
- Audit all other in-scope button and text-link variants, including empty/populated and no-result states where present. Inline prose links keep their default underline; card/title/section actions outside prose use the standalone variant. Buttons retain their documented hierarchy and native disabled/busy behavior.

## Scope and nearby behavior to protect

Do not change header, footer, or mini-cart drawer markup or styles. Preserve native WooCommerce form submission, filters, cart and checkout behavior, account destinations, pagination, and editor customization. Do not change button or link wording or destinations as part of this visual sweep.

Before CSS changes, compare every in-scope button family and text-link variant with the Component Design System, including surface, hover, pressed, focus, disabled/busy, and touch behavior. Check existing component selectors and stylesheet ownership first. Render and review the dedicated worktree preview at compact and expanded widths.

## Worktree and review

- Issue: [#79](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/79)
- Branch: `codex/79-buttons-text-links`
- Worktree: `/home/theneighbor73/.codex/worktrees/79-buttons-text-links/alice`
- Preview: http://localhost:8083/
- Base: `aa8550f3d72e7db2d54321a5b8bf48d46ce46113` (`origin/dev` at sprint start)

## Audit evidence

### Findings and changes

- `assets/css/front-page.css`: the three homepage section actions (including “Shop all products →” and “Read all stories →”) now use the prose link states because their anchors are contained in action paragraphs and were underlined at rest. Rendered preview confirms 44px target height, on-surface color, and underline at rest; pointer hover removes it. Touch retains the default underline by media rule.
- `assets/css/content.css`: prose links, WooCommerce breadcrumbs/notices, and WordPress query pagination links receive the 44px minimum target and consistent underline/focus states. This covers inline editorial text and checkout notice links.
- `assets/css/catalog.css`: catalog pagination links now use the prose underline state and minimum target already applied by catalog component sizing.
- `assets/css/buttons.css`: WordPress block buttons use square corners and the documented outline color for secondary/outline variants. In-page WooCommerce buttons follow the shared 48px primary/secondary hierarchy, state colors, focus ring, and disabled treatment. Password reveal controls receive a 44px target. The mini-cart drawer is outside `.site-main` and remains excluded.
- `assets/css/single-product.css`: Add to cart and review submission now match button typography, dimensions, variants, and interaction states. Product image zoom now has a 48px control target and matching hover/pressed states.
- `assets/css/editorial-hero-image-gallery.css`: removed the narrow-landscape override that reduced hero CTA labels and weakened the shared button appearance.

### Rendered review

Reviewed the dedicated preview at `http://localhost:8083/` on homepage, shop/catalog, product detail, product search, general search, blog archive, standard content page, 404, cart, checkout, and unauthenticated My Account. Verified the product detail at desktop and 390px mobile; no horizontal overflow at mobile width. Verified catalog filters/sort controls, search submit, account login/show-password, cart checkout CTA, PayPal checkout CTA, product Add to cart/review submission/gallery zoom, and homepage section actions. Hover state checks covered homepage text links, product buttons/zoom, account/cart/checkout primary actions. Product detail keyboard focus screenshot captured at `/tmp/alice-79-playwright/product-add-to-cart-focus.png`.

Cart empty and populated states were inspected. A product was added through the UI to verify the populated cart CTA; checkout was opened without submitting an order. The checkout route redirects to cart when the isolated preview has no populated cart session, so the coupon notice link could not be rechecked after its 44px rule was added. Single post, authenticated My Account, and order-received screens were not verified. Site Editor behavior remains unverified per project guidance. Header, footer, and mini-cart drawer were not changed.

`git diff --check` passes. No automated test suite was run.
