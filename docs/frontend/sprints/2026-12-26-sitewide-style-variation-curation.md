# Sitewide style variation curation

## Goal
Keep theme-authored typography and spacing variations editable in Site Editor Global Styles, but remove them from the regular post/page editor's block Styles panel so the merchant-facing scope is clear.

## Scope
Regular post/page editing and Site Editor template, template-part, and pattern canvases should not offer these Alice variations as local block styles: Card titles, Page titles, Search result titles, Editorial titles, Header navigation, Section spacing, Page margins, Supporting copy, and Eyebrow. Site Editor Global Styles should continue to expose all nine choices. Existing saved Global Styles variation values, saved `is-style-*` classes, storefront presentation, and native reset behavior must remain intact.

## Agreed control and expected effect
- Global control path: Appearance → Editor → Styles → Blocks & Elements → select the block → Style Variations.
- Regular content editor: the named choices do not appear in the selected block's local Styles panel.
- Site Editor: the named choices remain available in the Global Styles variation panel.
- Storefront: saved variation values continue to affect their mapped shared components; no frontend styling or data changes are intended.

## Initial implementation decision
Use WordPress editor-context curation for the regular post editor and Site Editor entity canvases, while keeping the Site Editor Global Styles route intact. The script identifies template, template-part, and pattern routes from the Site Editor URL, unregisters the local block choices in those views, and restores the captured style registrations when the Site Editor returns to Global Styles. Server-side registrations remain unchanged.

## Verification plan
Use an isolated worktree preview. Check a regular page editor and the Site Editor Global Styles panels for all nine choices. Confirm existing saved values remain stored and visible, and verify a representative saved appearance on the storefront. Record owner-confirmed editor and reset observations separately from agent-observed rendering. No custom theme style value is changed, so a new design value is not needed.

## Worktree and coordination
- Issue: [#255](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/255), linked to Wire merchant Global Styles.
- Branch: `codex/255-sitewide-style-variation-curation` at `686702d` plus the current editor-context update.
- Draft PR: [#256](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/256) into `dev`.
- Worktree: `/home/theneighbor73/.codex/worktrees/255-sitewide-style-variation-curation/alice`.
- Isolated preview: http://localhost:8084/
- Site Editor Global Styles: http://localhost:8084/wp-admin/site-editor.php?p=%2Fstyles
- Front page template: http://localhost:8084/wp-admin/site-editor.php?p=%2Fwp_template%2Falice%2F%2Ffront-page&canvas=edit
- Synced pattern: http://localhost:8084/wp-admin/site-editor.php?p=%2Fwp_block%2F3063&canvas=edit
- Regular page editor: http://localhost:8084/wp-admin/post-new.php?post_type=page
- Whole-file reservations: `inc/assets.php`, `assets/js/global-styles-editor-curation.js`, this report, `docs/frontend/09.ui-implementation-guide.md`, `docs/merchant/customization-guide.md`, and the Project Tracker coordination entry.

## Implementation and current verification

The script is enqueued on regular post editing and the Site Editor. In regular post editing it hides the nine named Alice styles. In the Site Editor it applies only on template, template-part, and pattern entity routes, and restores the captured client registrations on other routes such as Global Styles. It changes only the editor block-style registry; server-side registrations, saved variation data, saved block classes, and storefront styling remain untouched.

The isolated preview is ready on port 8084. Playwright navigation to the regular page editor redirected to the WordPress login screen, so authenticated editor behavior has not yet been inspected. The owner needs to confirm the nine choices remain under Site Editor → Styles → Blocks & Elements and are absent from local block Styles while editing a regular page, a template, and a pattern. No styles were saved or changed.

Checks run: `php -l inc/assets.php`, `node --check assets/js/global-styles-editor-curation.js`, and `git diff --check` passed.
