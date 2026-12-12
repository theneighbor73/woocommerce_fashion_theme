# Blog and post archives — temporary sprint record

**State:** Brief awaiting owner direction approval  
**Issue:** [#50](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/50)  
**Branch/worktree:** `codex/50-blog-post-archives` · `/home/theneighbor73/.codex/worktrees/50-blog-post-archives/alice`  
**Preview:** [Blog index](http://localhost:8082/blog/) · [Category archive](http://localhost:8082/blog/summer/) · [Tag archive](http://localhost:8082/tag/things-to-do/) · [Author archive](http://localhost:8082/author/wooadmin/) · [Date archive](http://localhost:8082/2026/) · [Empty category](http://localhost:8082/blog/uncategorized/)

## Goal and boundary

Help readers find the newest journal stories and continue into older posts. Cover the blog posts index and general WordPress post archives for category, tag, author, and date routes. Keep the current WordPress query, latest-first order, and native pagination. Exclude the homepage and its recent-post section, single posts, search, product catalog, shared shell, merchant customization, and new media.

The owner selected “Blog index + all archives; latest posts” and approved this sprint sequence: prepare the direction brief; implement after direction approval; then review the rendered result and close out accepted guidance.

## Observed current state

- `templates/home.html` and `templates/archive.html` are absent; the generic `templates/index.html` handles these routes.
- On `/blog/`, the fallback renders one centered column with an image, title, and long excerpt. It has no page heading or post dates. Pagination shows five pages.
- `/blog/summer/` returns three posts, `/tag/things-to-do/` returns five, and `/2026/` returns two pages of posts. Their current presentation has no archive heading. `/blog/uncategorized/` shows the generic “No content is available yet” message.
- `/author/wooadmin/` returns the author’s posts with five pages and no archive heading.
- The newest post has a featured image and a usable excerpt. Several older fixtures contain placeholder copy, which supports keeping excerpts off the repeated archive cards.
- The accepted post-card guidance specifies a linked 3:2 featured image, linked title, and date aligned to the image edge; title is 16px/500 and date is 12px/400. The current homepage art-direction critique owns no implementation files; this sprint leaves the homepage and its recent-post pattern untouched.

## Research

### Reference observations

- [Fashion Anthology Journal](https://journal.fashionanthology.com/) opens with a strong “today” date, a large latest-story image, date label, headline, and short introduction, then continues into recent notebooks. At desktop and medium widths, the date context and story share a broad editorial stage. At compact width, the date/context comes first and the image and story stack. The latest story is easy to identify; the tradeoff is a longer and more visually weighted opening. Alice can adapt the newest-story hierarchy without the reference’s custom calendar, statistics, or archive-specific assets by using post data already available to WordPress.
- [Moda Operandi’s Archive](https://www.modaoperandi.com/editorial/the-archive) uses a centered archive heading followed by a restrained, chronological list with dates and linked titles. At medium widths, long titles wrap into short lines. This makes chronology and scanning obvious with little visual overhead; the tradeoff is a long, text-heavy page and little photographic emphasis. Alice can retain its established editorial imagery and card treatment while borrowing the clear date/title sequence.

These are observations of those sites, not proof of shopper preference or Alice design rules.

### Platform evidence and recommendation

The [WordPress template hierarchy](https://developer.wordpress.org/themes/templates/template-hierarchy/) assigns `home.html` to the blog posts index. Category, tag, author, and date archives fall through their more-specific hierarchies to `archive.html` when no dedicated template exists. The core `post` type uses the Home hierarchy; search uses a separate `search.html` hierarchy. On the current preview, the category, tag, author, and year routes resolve and retain their own post sets. Therefore use `core/query` in inherited mode and native Query Pagination so WordPress keeps the current archive filter and pagination state.

**Recommendation: Direction A — Latest story, then the stream.** The owner’s latest-post goal benefits from a clearly identified lead story, and the current content already supplies a recent post image and excerpt. Keep archive pages quieter and predictable by using the accepted card presentation there. The tradeoff is more emphasis on the newest story and a page-specific post-card variation that is not yet documented.

## Two directions

### A. Latest story, then the stream — recommended

- On `/blog/`, lead with a restrained “Journal” heading and make the first post in the inherited latest-first query the visual anchor. Use its native featured image, date, title, and excerpt in a spacious two-column story feature; place the remaining posts in the standard image-first card grid below.
- On category, tag, author, and date archives, use the dynamic archive title above the same standard card grid. Keep archive context close to its results; leave term descriptions out until merchant content quality is known.
- At compact widths, stack the lead image and text in reading order; preserve a clear title/date before the remaining list. At wider widths, keep the image and lead text adjacent. Do not create a second query or offset the main loop, so the lead remains the first item in the same native query and pagination remains intact.
- Use the existing post-card appearance for remaining stories and every archive page. Preserve focus, touch, and pointer states.

**Component gap and proposed treatment:** The Component Design System documents the standard editorial card but no lead-story variant. This proposal uses the same native post blocks and card typography, with only the first item on the blog index receiving a larger image/text composition. Its effect is to make the newest post immediately recognizable; its tradeoff is additional visual weight and a distinct first card. The owner must approve this narrowly scoped variation before implementation. It will not alter shared card behavior on the homepage or archive pages.

### B. One quiet chronological grid

- Use the same “Journal” page heading and render every post in the accepted image-first card style, newest first, with date and title.
- Use the same title-and-grid structure on category, tag, author, and date archives, with the dynamic archive title identifying the current group.
- Keep card size and rhythm consistent from the first item onward. At compact widths, collapse the grid in logical reading order; wider widths use the shared responsive card grid.

This option most closely follows the documented post-card treatment and keeps all results equally scannable. It gives the latest story less emphasis than Direction A.

## Proposed native composition

- `templates/home.html`: heading, one inherited `core/query`, native post template, native pagination, and a useful empty state. Direction A would use CSS scoped to the first post item for the page-specific lead composition without changing query order or adding a parallel query.
- `templates/archive.html`: dynamic `core/query-title`, inherited `core/query`, standard native post cards, pagination, and empty state. WordPress routes category, tag, author, and date archives here unless a more-specific template is later added.
- Reuse `assets/css/content.css` with new page-scoped selectors. Keep single-post and homepage behavior intact. No new pattern, PHP, JavaScript, tokens, or media are anticipated.
- Use native post date and title blocks. Direction A uses a native excerpt block only in the lead story. No taxonomy navigation is added; that would expand the requested latest-post browsing task.

## Browser checks for the selected draft

At compact, medium, and expanded widths:

1. Open `/blog/`; confirm the newest story is first, the title identifies the page, and moving to page 2 shows older posts without duplicating a separate lead query.
2. Open `/blog/summer/` and `/tag/things-to-do/`; confirm the archive title and that each route only displays posts from its own current archive.
3. Open `/author/wooadmin/` and `/2026/`; confirm the archive context is clear and pagination stays within the current author or year.
4. Open `/blog/uncategorized/`; confirm the empty state is clear and does not imply a site error.
5. Follow a featured image and a post title by keyboard and pointer; verify visible focus, correct destinations, readable long titles, and no horizontal overflow at compact width.

Site Editor and physical-device behavior remain unverified under project policy. Owner chooses the direction and approves or declines Direction A’s page-scoped lead-story treatment before implementation.
