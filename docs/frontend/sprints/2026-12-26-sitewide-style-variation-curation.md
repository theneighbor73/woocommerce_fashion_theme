# Sitewide style variation curation

## Goal
Keep theme-authored typography and spacing variations editable in Site Editor Global Styles, but remove them from the regular post/page editor's block Styles panel so the merchant-facing scope is clear.

## Scope
The regular post/page editor should not offer these Alice variations as local block styles: Card titles, Page titles, Search result titles, Editorial titles, Header navigation, Section spacing, Page margins, Supporting copy, and Eyebrow. Site Editor Global Styles should continue to expose all nine choices. Existing saved Global Styles variation values, saved `is-style-*` classes, storefront presentation, and native reset behavior must remain intact.

## Agreed control and expected effect
- Global control path: Appearance → Editor → Styles → Blocks & Elements → select the block → Style Variations.
- Regular content editor: the named choices do not appear in the selected block's local Styles panel.
- Site Editor: the named choices remain available in the Global Styles variation panel.
- Storefront: saved variation values continue to affect their mapped shared components; no frontend styling or data changes are intended.

## Initial implementation decision
Use WordPress editor-context curation for the regular post editor, scoped so Site Editor registration and Global Styles remain unchanged. Verify whether the registered variation entries can be hidden in this context while existing saved classes and global values continue to render. If the supported API cannot keep the Site Editor list intact, stop and report the platform limitation before changing registration semantics.

## Verification plan
Use an isolated worktree preview. Check a regular page editor and the Site Editor Global Styles panels for all nine choices. Confirm existing saved values remain stored and visible, and verify a representative saved appearance on the storefront. Record owner-confirmed editor and reset observations separately from agent-observed rendering. No custom theme style value is changed, so a new design value is not needed.

## Worktree and coordination
- Issue: [#255](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/255), linked to Wire merchant Global Styles.
- Branch: `codex/255-sitewide-style-variation-curation` at `cd1fc93`.
- Draft PR: [#256](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/256) into `dev`.
- Worktree: `/home/theneighbor73/.codex/worktrees/255-sitewide-style-variation-curation/alice`.
- Isolated preview: http://localhost:8084/
- Site Editor: http://localhost:8084/wp-admin/site-editor.php?p=%2Fstyles
- Regular page editor: http://localhost:8084/wp-admin/post-new.php?post_type=page
- Whole-file reservations: `inc/assets.php`, `assets/js/global-styles-editor-curation.js`, this report, `docs/frontend/09.ui-implementation-guide.md`, `docs/merchant/customization-guide.md`, and the Project Tracker coordination entry.

## Implementation and current verification

The regular post editor conditionally enqueues `assets/js/global-styles-editor-curation.js` from `inc/assets.php` only when the current admin screen base is `post`. On WordPress DOM ready, that script unregisters only the nine named Alice styles from the four corresponding client block registrations. It is not enqueued in the Site Editor. Server-side registrations, saved variation data, saved block classes, and storefront styling are untouched.

The isolated preview is ready on port 8084. Playwright navigation to the regular page editor redirected to the WordPress login screen, so authenticated editor behavior has not yet been inspected. The owner needs to confirm the nine choices remain under Site Editor → Styles → Blocks & Elements and are absent from local block Styles while editing a regular page. No styles were saved or changed.

Checks run: `php -l inc/assets.php`, `node --check assets/js/global-styles-editor-curation.js`, and `git diff --check` passed.
