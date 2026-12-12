# Blog and post archives — temporary sprint record

**State:** Building — Direction A approved
**Issue:** [#50](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/50)
**Branch/worktree:** `codex/50-blog-post-archives` · `/home/theneighbor73/.codex/worktrees/50-blog-post-archives/alice`
**Preview:** [Blog index](http://localhost:8082/blog/) · [Category archive](http://localhost:8082/blog/summer/) · [Tag archive](http://localhost:8082/tag/things-to-do/) · [Author archive](http://localhost:8082/author/wooadmin/) · [Date archive](http://localhost:8082/2026/) · [Empty category](http://localhost:8082/blog/uncategorized/)

## Goal and boundary

Help readers browse recent journal posts through a clear, image-led grid, then continue into older posts. Cover the blog posts index and WordPress post archives for category, tag, author, and date routes. Keep the current WordPress query, latest-first order, native pagination, and empty state. Exclude the homepage and its recent-post section, single posts, search, product catalog, shared shell, merchant customization, and new media.

The owner selected “Blog index + all archives; latest posts” and approved the sprint sequence: prepare a direction brief; implement after direction approval; then review the rendered result and close out accepted guidance. The owner requested a card-grid redesign inspired by [Minimalissimo Spaces](https://minimalissimo.com/spaces), with a user icon for the author and a calendar icon for the published date, and approved Direction A on 2026-12-12.

## Observed current state

- `templates/home.html` and `templates/archive.html` are absent; the generic `templates/index.html` handles these routes.
- On `/blog/`, the fallback renders one centered column with an image, title, and long excerpt. It has no page heading or post dates. Pagination shows five pages.
- `/blog/summer/` returns three posts, `/tag/things-to-do/` returns five, `/author/wooadmin/` returns five pages, and `/2026/` returns two pages of posts. Their current presentation has no archive heading. `/blog/uncategorized/` shows the generic “No content is available yet” message.
- The newest post has a featured image and a usable excerpt. Several older fixtures contain placeholder copy, which supports keeping excerpts off repeated archive cards.
- The accepted post-card guidance specifies a linked 3:2 featured image, linked title, and date aligned to the image edge; title is 16px/500 and date is 12px/400. Author metadata and the requested paired icons are not documented in that card example.
- The light `user.svg` already exists. The owner supplied `assets/svg/icons/light/calendar.svg` in the shared checkout after this worktree was created; it is untracked there and must be copied unchanged into this sprint worktree before it can render in the dedicated preview.

## Reference and evidence

### Minimalissimo Spaces — observed pattern

At 1440 and 800 pixels wide, the reference uses a consistent two-column gallery of large landscape images with even gutters and open white space. A short title and secondary byline sit directly below each image; cards have no border or shadow. At 390 pixels wide, the cards stack into one column while keeping the same image-first order and caption treatment. The design makes each project image the main entry point and keeps the captions easy to scan. Its tradeoff is that large images mean fewer stories appear at once.

Alice can adapt the repeated image-first rhythm, whitespace, and simple caption to fashion posts. The post cards will retain their existing 3:2 image crop and approved typography; the author/date row adds Alice’s requested metadata. The reference does not display publication dates or use metadata icons, so those are Alice-specific additions rather than copied details.

These are observations of the reference site, not measured evidence of shopper preference or Alice design rules.

### WordPress mapping

The [WordPress template hierarchy](https://developer.wordpress.org/themes/templates/template-hierarchy/) assigns `home.html` to the blog posts index. Category, tag, author, and date archives fall through their more-specific hierarchies to `archive.html` when no dedicated template exists. The core `post` type uses the Home hierarchy; search uses a separate `search.html` hierarchy. On the current preview, the category, tag, author, and year routes resolve and retain their own post sets. Use `core/query` in inherited mode and native Query Pagination to preserve each route’s archive filter and page state.

### Component gap and icon treatment

The Component Design System shows a linked image, linked title, and date for the editorial card. It does not show author metadata or a two-icon metadata row. The owner’s request supplies the decision for this page scope: display the author with `assets/svg/icons/light/user.svg` and the published date with `assets/svg/icons/light/calendar.svg`, alongside readable author/date text. Keep the SVGs decorative; the text carries the information for assistive technology. Do not edit either supplied icon.

The shared Component Design System is listed as a possible future file for active Catalog issue #40, so this sprint does not claim or edit it yet. Recheck its ownership before documentation closeout; record the accepted blog-card example there only after the file is available.

## Two directions

### A. Spacious Spaces-inspired grid — recommended

- Use a two-column grid at medium and expanded widths and one column at compact width.
- Give each card a large 3:2 featured image, followed by its linked title and a compact metadata row: user icon plus author name, then calendar icon plus published date.
- Keep card surfaces unboxed, with generous spacing between images and captions and between grid items. Use no excerpts so post imagery, title, and requested metadata stay clear and consistent.
- Keep the same card structure on `/blog/` and every archive route; let the page or archive heading provide context. Preserve latest-first order and native pagination.

This most closely adapts the owner’s reference while preserving Alice’s existing image crop and card typography. The tradeoff is fewer cards visible at once than a denser layout.

### B. Denser editorial grid

- Use three columns at expanded widths, two at medium, and one at compact width.
- Keep the same 3:2 images, title, author icon/name, and calendar icon/date, while using tighter gutters and less vertical separation.
- Keep cards unboxed and omit excerpts. Preserve the same archive heading, latest-first query, and native pagination.

This keeps more stories visible on wide screens. The tradeoff is smaller images and less of the spacious, image-led feeling of the reference.

## Proposed native composition

- `patterns/blog-post-archive.php`: shared registered native Query Loop pattern, so the blog index and every archive use the same card and pagination markup.
- `templates/home.html`: “Journal” heading and the shared inherited Query Loop pattern.
- `templates/archive.html`: dynamic `core/query-title` and the shared inherited Query Loop pattern. WordPress routes category, tag, author, and date archives here unless a more-specific template is later added.
- Use `core/post-featured-image`, `core/post-title`, `core/post-author-name`, and `core/post-date`. Keep author/date text visible; decorative icon shapes must not be the only label.
- Reuse `assets/css/content.css` with page-scoped selectors. The CSS uses the supplied SVGs as current-color masks. Keep single-post and homepage behavior intact. The new registered pattern contains native block markup only; no custom runtime PHP or JavaScript is added.
- No taxonomy navigation is added; it would expand the requested latest-post browsing task.

## Rendered review

The first prototype had the right image-first rhythm but left the two-column grid constrained to the default 47.5rem text measure at expanded width. The gallery and heading now share Alice’s 70rem media-section measure, giving the images more room while keeping the heading aligned to the cards. WordPress’s core Query Loop also collapses its grid through 781px; a scoped breakpoint override keeps two columns from 600px upward, matching the approved medium-width direction.

After reviewing the wide-screen draft, the owner requested tighter spacing between blog cards. At expanded widths (840px and up), the grid now uses 24px between columns and a 48px row gap, reduced from the shared 32px gutter and fluid extra-large row gap. The 800px medium layout keeps its existing spacing.

### Browser outcomes

- `/blog/`: “Journal” heading, latest post first, image and title link to the post, author and date text alongside the supplied user/calendar icon masks, native page numbers and next link.
- `/blog/summer/`, `/tag/things-to-do/`, `/author/wooadmin/`, `/2026/`: each shows its dynamic archive title and the route’s own post set. Author pagination links stay within that archive.
- `/blog/uncategorized/`: the empty archive title and “No posts are available in this archive yet.” message render without a site-error presentation.
- The pretty permalink emitted by native pagination (`/blog/page/2/`) returns the preview’s 404. The same inherited main query advances to older posts at `/blog/?paged=2`, with page 2 active. This points to a preview rewrite limitation; the theme keeps native Query Pagination and does not synthesize alternate links.
- At 390/590px, the grid is one column; at 600/781/782/800/1440px it is two. No horizontal overflow appeared at those widths. At 390px cards remain readable and the metadata wraps as needed.
- The post-title link receives a visible 2px keyboard-focus outline. The author and date icons load from the two light SVG files; their visible text provides the meaning.

### Evidence and remaining verification

Screenshots are saved under `docs/frontend/sprints/blog-archives-preview/`: compact is full-page at 390px; medium is a clean viewport at 800px; expanded is a clean viewport at 1440px, updated after the tighter-gap refinement. Full-page captures at wider widths retained a transient header menu overlay in Playwright, so viewport captures are used there.

The browser self-review and art-direction critique are complete for the checked routes and widths. Site Editor and physical-device behavior remain unverified under project policy. Owner review of the rendered direction and treatment remains pending.
