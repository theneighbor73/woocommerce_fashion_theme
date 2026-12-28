# Sitewide Query Pagination

## Goal

Apply Alice’s documented Pagination component treatment to native Query Pagination blocks across storefront routes and Query Loops, not only product archives and the Blog archive.

## Scope and expected behavior

- Make the shared pagination component styles apply to every storefront `core/query-pagination` block.
- Preserve route-specific spacing where needed, native page links and arrows, `aria-current="page"`, keyboard focus, and the documented hover/pressed treatment.
- Check representative general search, Blog, catalog, and another Query Loop context at narrow and desktop widths.

## Existing behavior

`assets/css/pagination.css` is enqueued sitewide, but most selectors are scoped to `.catalog-pagination` or `.site-main--blog`. General search has its own pagination class, and other Query Loops receive native defaults. The Component Design System documents the shared appearance and interaction requirements.

## Initial risk checks

- General-search scoped CSS may override shared styles and needs inspection.
- Catalog and Blog margins currently differ; retain those contextual offsets while sharing the component treatment.
- Native query pagination structures can vary; keep selectors tied to the core block and its child blocks.

## Progress and verification

Updated `assets/css/pagination.css` so layout, page-number links, current-page underline, arrows, hover, and pressed styles target `.wp-block-query-pagination` globally. Catalog, Blog, and general-search spacing remains context-specific. Added the native `paginationArrow: "arrow"` setting to the general-search and fallback index templates; Blog and product pagination already used it.

The dedicated preview is ready at `http://localhost:8084/` on branch `codex/270-global-query-pagination`, commit `e32a392` before the change. The worktree preview helper and container mount both confirmed the URL maps to this worktree.

Rendered checks through the isolated Playwright bridge:

- Blog page 1 and page 2: shared styles applied; Blog top spacing retained; page and navigation links measured 44px high; current page is underlined and has `aria-current="page"`.
- Blog page 2 at 390px: pager wraps into two rows, links remain 44px high, and document width remains 375px with no horizontal overflow.
- Blog page 2 at 1440px: pager fits on one row with the documented 8px gap and no horizontal overflow.
- Product search `/?s=a&post_type=product`: shared treatment applied, 44px link targets, and catalog top spacing retained.
- General search `/?s=a` and page 2: native left/right arrow spans appear on Previous Page and Next Page, each link remains 44px high, and page navigation works through the native Query Pagination block.
- The fallback `templates/index.html` now opts into native arrows. The available preview routes use `templates/home.html` for the posts index, whose reusable Blog pattern already renders native arrows.

The normal Playwright MCP browser was occupied by another session; the project's isolated local bridge worked. `git diff --check` passed. No tests were added or run.
