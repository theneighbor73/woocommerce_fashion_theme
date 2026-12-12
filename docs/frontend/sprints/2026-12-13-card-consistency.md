# Ad hoc card consistency — focused sprint

**State:** Owner review. **Issue:** [#55](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/55). **Draft PR:** [#57](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/57); Theme checks passed.

## Goal and boundary

Make product cards and editorial post cards read consistently on reviewed routes while keeping their surrounding page compositions intact. Product-card routes: homepage collection, catalog archives, and product-detail related products. Editorial routes: homepage recent posts, Blog archive, and single-post “More stories.” Use the shared rules accepted for Product cards and the Blog and post archives card in the Component Design System. No slice status changes, merchant controls, or commerce behavior.

## Reproduced differences

- Product collections share `assets/css/product-cards.css`, but the related-products pattern requests WooCommerce `thumbnail` images while homepage and catalog request `single` images. The card styles force a common 3:4 crop and the implementation guide documents a single-size source, so this is an avoidable implementation divergence.
- Blog archive cards use the accepted `blog-post-card` structure and author/date metadata group. Homepage recent posts and single-post discovery each use separate post markup and duplicate card styling; neither presents the same paired metadata treatment.
- With an active stock filter, the catalog's native Clear filters button rendered at 44px with a 12px label, unlike the 48px shared primary/secondary buttons. Its native `is-style-outline` also uses a 3px corner instead of the square Alice secondary variant.
- Boxed-button guidance defined light-surface use and filled-primary/outlined-secondary hierarchy but did not document dark surfaces. The owner authorized overlap with active issue #52 and selected the inverse-role treatment before implementation.

## Expected result and nearby regressions

Use the same product image size request and the shared editorial card structure/style on the in-scope routes. Preserve each route's existing query, number of cards, responsive grid, section heading, and navigation. Recheck card crops, links, title/date spacing, touch and keyboard states, and responsive overflow at compact, medium, and expanded widths. Align the catalog's native clear action with the square 48px secondary button. Apply the approved inverse roles to buttons only inside an explicitly marked dark or dimmed surface; do not add a dark theme or palette tokens.

## Coordination and review

- Branch: `codex/55-card-consistency`; worktree: `/home/theneighbor73/.codex/worktrees/55-card-consistency/alice`.
- Baseline: `origin/dev` at `a4f648f`.
- Reserved files: `patterns/homepage-featured-products.php`; `patterns/single-product-related.php`; `patterns/homepage-recent-posts.php`; `patterns/single-post-discovery.php`; `patterns/editorial-hero-image-gallery.php`; `patterns/catalog-filters.php`; `assets/css/front-page.css`; `assets/css/content.css`; `assets/css/buttons.css`; `assets/css/catalog.css`; `docs/frontend/component-design-system.html`; this sprint record; tracker coordination entry only.
- The owner explicitly authorized overlap with #52 for `docs/frontend/component-design-system.html` on 2026-12-13 and selected inverse existing color roles for dark-surface button hierarchy. Preserve the rest of #52's work and reconcile both edits in the same file.
- Implementation commit: `0e4ea94`.
- Dedicated preview: [Homepage](http://localhost:8082/), [Shop](http://localhost:8082/shop/), [Sweater](http://localhost:8082/sweater/), [Blog](http://localhost:8082/blog/), [Single post](http://localhost:8082/three-outfit-formulas-early-days/), [Component Design System](http://localhost:8082/wp-content/themes/alice/docs/frontend/component-design-system.html).

## Rendered verification

Reviewed the homepage, Shop, Product detail, Blog, single-post discovery, and Component Design System on the dedicated worktree preview. At 320px, 768px, and 1440px, each route reflowed without page-level horizontal overflow. The homepage product cards and Shop cards used 3:4 frames; related products also rendered a 3:4 frame from WooCommerce's `single` image source. Home, Blog archive, and single-post discovery used 3:2 editorial images with author/date metadata and a 24px title-to-metadata gap.

The homepage's inverse-surface primary button measured 48px with a square shape and the approved light/dark role pairing. Hover swapped the fill/foreground; keyboard focus produced a light outline against the image overlay. The Product detail Add to Cart action measured 48px. With the native stock filter active at `/shop/?filter_stock_status=instock`, Clear filters was square, 48px high, and used the 14px label style; the native checkbox selection and drawer close behavior worked.

The Component Design System rendered its new hierarchy example at 320px, 768px, and 1440px without horizontal overflow. Playwright reported zero console errors and warnings across the reviewed routes. PHP lint passed for all six checked patterns; `git diff --check` passed. Authenticated Site Editor and physical-device behavior remain unverified.
