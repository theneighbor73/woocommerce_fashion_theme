# Buttons and text links sweep

## Goal and boundary

Align storefront buttons and selected prose links with the existing Component Design System, and make blog post cards consistent across the homepage, archive, and single-post discovery sections.

The owner explicitly excludes the header, footer, and mini-cart drawer. Button families throughout the storefront are in scope, including product detail, cart, catalog filters, checkout, search, and editorial pages. For text links, scope includes the three homepage section actions, the empty related-products “Browse the shop” link on product detail, product/catalog breadcrumb ancestors, and “All stories” below single-post discovery cards. Breadcrumbs use the prose treatment because their linked segments are underlined at rest; the current page label stays plain.

All selected prose links use prose text-link states: underline at rest and on touch, no underline on pointer hover/press, with visible keyboard focus. Blog post cards share their linked image, linked title, author/date metadata, and 22-word excerpt across the homepage, archive, and single-post discovery.

## Reproduction and intended result

- Open the homepage on the dedicated preview and inspect all three homepage section actions (“Shop all collections →”, “Shop all products →”, and “Read all stories →”): they currently inherit a default underline. They are inside action paragraphs and currently underline at rest, so treat them as prose text links: keep the underline by default and on touch, remove it on pointer hover/press, and retain a visible keyboard focus outline.
- Open a single product page and compare Add to cart and review submission controls with the documented light-surface primary/secondary hierarchy, sizes, focus, hover, and pressed states. Correct mismatched button appearance while retaining WooCommerce native behavior and states.
- Audit in-scope button variants, including empty/populated and no-result states where present. Keep unrelated links unchanged. Buttons retain their documented hierarchy and native disabled/busy behavior.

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

- `assets/css/front-page.css`, `assets/css/single-product.css`, and `assets/css/catalog.css`: the three homepage actions, the empty related-products “Browse the shop” link, and linked product/catalog breadcrumb ancestors use prose text-link states. These links have 44px minimum targets, on-surface color, underline at rest, underline on touch, no underline on pointer hover/press, and visible keyboard focus. The current breadcrumb page label stays plain; unrelated text links retain their prior styling.
- `patterns/blog-post-archive.php` already supplied the 22-word excerpt. Added the same native `core/post-excerpt` block with the shared `.blog-post-card__excerpt` class to `patterns/homepage-recent-posts.php` and `patterns/single-post-discovery.php`, making all `.blog-post-card` instances consistent.
- `assets/css/content.css`: “All stories” was already a native text hyperlink to `/blog/`, but used primary color and lacked the full prose-link interaction treatment. It now uses on-surface color, underline at rest/touch, no underline on pointer hover/press, a 44px target, and visible keyboard focus.
- The permanent Component Design System currently limits the excerpt treatment to archives and says discovery cards keep existing content. The owner clarified that excerpts should apply to blog cards throughout the project. Permanent guidance update is reserved and pending rendered acceptance.
- `assets/css/buttons.css`: WordPress block buttons use square corners and the documented outline color for secondary/outline variants. In-page WooCommerce buttons follow the shared 48px primary/secondary hierarchy, state colors, focus ring, and disabled treatment. Password reveal controls receive a 44px target. The mini-cart drawer is outside `.site-main` and remains excluded.
- `assets/css/single-product.css`: Add to cart and review submission now match button typography, dimensions, variants, and interaction states. Product image zoom now has a 48px control target and matching hover/pressed states.
- `assets/css/editorial-hero-image-gallery.css`: removed the narrow-landscape override that reduced hero CTA labels and weakened the shared button appearance.

### Rendered review

Reviewed the dedicated preview at `http://localhost:8083/` on homepage, shop/catalog, product detail, product search, general search, blog archive, standard content page, 404, cart, checkout, and unauthenticated My Account. Verified product detail at desktop and 390px mobile; no horizontal overflow at mobile width. Also verified blog card excerpt counts: 3/3 homepage cards, 8/8 archive cards, and 2/2 single-post discovery cards render excerpts. Reviewed homepage recent posts at 1440px and single-post discovery at 390px. “All stories” points to `/blog/`, has a 44px target, and removes its underline on pointer hover. Verified catalog filters/sort controls, search submit, account login/show-password, cart checkout CTA, PayPal checkout CTA, product Add to cart/review submission/gallery zoom, and homepage section actions. Hover state checks covered the two selected homepage links, product buttons/zoom, account/cart/checkout primary actions. Product detail keyboard focus screenshot captured at `/tmp/alice-79-playwright/product-add-to-cart-focus.png`.

Cart empty and populated states were inspected. A product was added through the UI to verify the populated cart CTA; checkout was opened without submitting an order. The checkout route redirects to cart when the isolated preview has no populated cart session. No checkout link styles were changed in the final scope. Authenticated My Account and order-received screens were not verified. Single post was reviewed at `/three-outfit-formulas-early-days/`. Site Editor behavior remains unverified per project guidance. Header, footer, and mini-cart drawer were not changed.

The initial broad text-link refinements to unrelated prose, notice, and pagination links were reverted after owner direction. `git diff --check` passes. No automated test suite was run.
