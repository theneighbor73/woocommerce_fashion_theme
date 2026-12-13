# Product Search zero-results state

## Scope and intended result

Follow-up to the accepted Product Search slice (#56 / PR #58). On product searches with zero matches, give the shopper a clear, prominent message, a styled retry field, and a route back to Shop. Hide Filter & sort when there are no products to filter. Keep WooCommerce product matching and all non-empty search behavior intact.

## Reproduction

On the merged PR #58 preview, search for a term with no product matches. The “No products found” heading computed to 13px, the native search control looked like a default full-size field with a black square submit button, and Filter & sort remained visible despite there being no results.

## Implementation

- Scoped empty-state composition and search-form presentation to the Product Search no-results block in `assets/css/catalog.css`.
- Increased the no-results heading to Alice's 24px headline-small scale; centered the recovery content and constrained its width.
- Styled the retry search as a compact Alice field with a 44px icon-button target and a Shop recovery link.
- Hid the catalog toolbar only when the product-search page contains the zero-results pattern.
- Preserved the native product-only WordPress Search block and WooCommerce query behavior.
- Added an explicit keyboard-visible focus outline to the retry input because the native block suppresses the theme's global `:focus-visible` outline.
- No pattern markup change was needed.

## Rendered verification

Dedicated preview: [No-results search](http://localhost:8083/?s=unlikely-nonexistent-xyz&post_type=product)

Playwright checks on 2026-12-13:

- Empty product search at 320, 390, 768, and 1440 CSS px: heading is 24px, zero products, Filter & sort is hidden, and no horizontal overflow.
- Retry search for `shirt` at 390 and 1440 CSS px: URL retains `post_type=product`, 12 matching products render, and Filter & sort remains available.
- Keyboard traversal at 390px reaches the retry input; its `:focus-visible` state has the Alice focus outline (2px solid, 2px offset).
- Shop regression at 1440px: 26 products render, Filter & sort remains visible, and no horizontal overflow.
- Product-search pagination and applied-filter query retention were not re-run in this focused follow-up; they were covered by the accepted base sprint where applicable.
- Site Editor behavior is unverified because the authenticated owner session is unavailable to the Linux browser.

## Coordination and status

- Issue: [#59](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/59)
- Draft PR: [#61](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/61)
- Base: `origin/dev` at `caf89ac` (PR #58 merged and verified).
- Worktree: `/home/theneighbor73/.codex/worktrees/59-product-search-empty-state/alice`
- Branch: `codex/59-product-search-empty-state`
- Preview port: 8083; keep running for owner review.
- `assets/css/catalog.css` is also reserved by #55. The owner authorized this narrowly scoped overlap; preserve #55's selectors and reconcile if its branch changes the same file.
- Frontend owner review and merge authorization are pending.
