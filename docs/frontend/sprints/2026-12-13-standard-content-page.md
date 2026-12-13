# Standard content page

## Intent and scope

The owner directed ordinary WordPress pages to follow the existing Single post presentation. Keep the page title, featured image, and editable content; omit the published date, author, and “More stories” section.

## Implementation boundary

Use native block template markup and existing Single post styles. `assets/css/content.css` is reserved by issue #68, so this slice reuses its existing `.single-post` classes without editing that stylesheet.

## Review

- Preview: `http://localhost:8083/about/` (worktree `codex/69-standard-content-page`).
- About page with featured image reviewed at 1440, 768, and 320 pixels. The title, full-width feature image, and prose keep the Single post hierarchy; document width does not exceed the viewport.
- Contact page without a featured image reviewed at 1440 pixels. The title leads directly into readable page content; no empty image area appears.
- Confirmed no publication date, author, or discovery section in either page template output.
- Browser console showed two 404s for legacy `minimalistFashion` hero images; these are outside the changed template and do not appear in the page content.
- Site Editor behavior: unverified.
