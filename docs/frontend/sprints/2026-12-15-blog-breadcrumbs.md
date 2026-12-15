# Blog breadcrumb trails

## Goal and boundary

Add a breadcrumb trail to the Journal index, blog archives, and individual posts. Match the existing product breadcrumb typography, spacing, and link target sizing. Product routes, general WordPress pages, and merchant content remain outside the behavior change.

## Observed problem

Alice currently renders WooCommerce breadcrumbs for product archives and product detail pages. The Journal index, general archive template, single post, and fallback posts Query Loop have no equivalent trail.

## Route coverage

- Posts index (`home.html`): Home → Journal.
- Category archive: Home → Journal → category ancestors → current category.
- Tag archive: Home → Journal → current tag.
- Date archive: Home → Journal → year → month/day as applicable.
- Author and other post archives: Home → Journal → current archive label.
- Single post: Home → Journal → deepest assigned category and its ancestors, when available → current post.
- Fallback template: invoke the same composition; suppress output on non-blog contexts.

When a post has multiple categories at the same deepest level, choose the term with the lowest ID for a stable trail. Posts without a category still show the post after Journal.

## Implementation direction

WordPress core provides no general breadcrumb block, and its Shortcode block does not execute shortcodes during server rendering. Use a native Group block in a reusable theme pattern as a presentation slot, and a focused `render_block` filter to replace only that marked Group with escaped, translated links and current-location text from WordPress query context. Do not add a custom block, plugin, or business behavior.

The component gap is resolved by the owner's instruction to match Alice's existing product breadcrumb styling. Match its compact type and 24px bottom spacing; use the system minimum 44px link target and retain visible keyboard focus and native link behavior. The native Shortcode block only applies `wpautop()` on the server, so the reusable pattern uses a marked core Group placeholder replaced by a focused `render_block` filter.

## Review plan

## Rendered review

Dedicated preview: [http://localhost:8084](http://localhost:8084) on branch `codex/83-blog-breadcrumbs`, based on `aa8550f`. Verified at 1440px and 390px.

- Journal index: Home → Journal; posts page link resolves to `/blog/`.
- Category archive: Home → Journal → summer.
- Tag archive: Home → Journal → Things to do.
- Monthly archive: Home → Journal → 2026 → December, with the year link resolving to `/2026/`.
- Daily archive: Home → Journal → 2026 → December → 11, with year and month links resolving correctly.
- Author archive: Home → Journal → wooadmin.
- Single post: Home → Journal → summer → post title.
- Keyboard: breadcrumb links receive the theme's visible 2px focus outline.
- At 390px, the long post title wraps within the breadcrumb and the document has no horizontal overflow; link targets measure 44px. At 1440px, the trail fits on one line.
- About page: no blog breadcrumb. Product detail: only the existing WooCommerce breadcrumb appears.
- No uncategorized-free posts or nested categories were present in the available fixture, so those cases remain unverified. Site Editor behavior remains unverified.
