# Gallery thumbnails and blog archive excerpts

## Goal and boundary

Focused follow-up to the reviewed Product Detail and Blog archive slices. Product gallery previews should retain visible detail at their portrait display size, and blog archive cards should include a short content preview after the author/date metadata. Scope is the native WooCommerce gallery image-size filter and the native Query Loop archive card.

## Observed issues and intended behavior

- Product gallery previews appear blurry despite high-quality source images. WooCommerce's gallery thumbnail defaults to a small square image (typically 100px); Alice displays previews up to 128px wide in a portrait ratio. Use a larger registered source while keeping native gallery selection and viewer behavior.
- Blog archive cards currently render featured image, title, and author/date metadata without an excerpt. Render a concise 22-word native post excerpt after the author/date metadata.
- The preview returns a 404 for the pretty `/blog/page/N/` pagination route while `/blog/?paged=N` works. Keep native pagination blocks and generate query-string links for the configured posts index.
- The owner requested eight posts per Blog page; the inherited Query Loop uses the main query, so set the posts-index main query count rather than relying on its `perPage` attribute alone.

## Nearby behavior to recheck

- Product gallery selection, active-preview state, and native full-screen viewer.
- Blog archive pagination and card layout at narrow and wide viewports.
- Homepage recent-post cards and single-post discovery cards do not share this archive-only excerpt change.

## Implementation and review

- `woocommerce_gallery_thumbnail_size` now selects `woocommerce_single` for the inline gallery previews. On `/sweater/`, the browser loaded 600×900 images for previews rendered at about 85×113px; WooCommerce's native active state and viewer remain in place.
- The Blog archive Query Loop renders a 22-word native excerpt after the author/date row. On `/blog/`, DOM order and computed spacing place metadata above the excerpt at desktop widths and at 390px; pagination remained present and the compact viewport had no horizontal overflow.
- Native Blog pagination now uses the working `?paged=N` URLs for the configured posts page. At `/blog/`, numbered and next links use query-string URLs; at `/blog/?paged=2`, page 2 rendered its expected first post, the previous link returned to `/blog/`, and next/numbered links stayed on query-string routes.
- The inherited posts-index query is limited to eight posts per page. Rendered checks show 8 cards on both `/blog/` and `/blog/?paged=2`, with pagination links still present.
- The homepage's separate recent-posts Query Loop still renders its configured 3 cards.
- Preview: `http://localhost:8082/`.
- `php -l` passed for `inc/woocommerce.php` and `patterns/blog-post-archive.php`; `git diff --check` passed.
- The default shared Playwright profile was occupied by another session, so the project-approved isolated Playwright bridge was used for the rendered check.
- Follow-up guidance: the Alice frontend sprint review checklist now requires source and intrinsic-size verification for consequential in-scope images at relevant viewport states, including responsive source selection.

## Decisions to close after owner review

- Confirm the larger gallery source improves detail on existing images.
- Confirm excerpt length and its placement below metadata read well in archive cards.
- If accepted, update the Component Design System's blog archive card example to document the excerpt and its spacing; then remove this temporary record.

## Unverified

- Authenticated Site Editor behavior is unverified per project policy.
