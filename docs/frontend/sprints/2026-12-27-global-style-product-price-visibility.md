# Product Price Global Styles visibility

## Follow-up goal
Extend #255’s accepted Global Styles-only block style curation to the WooCommerce Product Price block’s Card price and Detail price variations. These appearance groups stay available in Site Editor Global Styles and do not appear as local block styles in page/post, template, template-part, or pattern editing.

## Agreed controls and effects
- Global Styles path: Appearance → Editor → Styles → Blocks & Elements → Product Price → Card price or Detail price.
- Local editing: `woocommerce/product-price` does not offer the two choices in page/post, template, template-part, or pattern editing.
- Storefront: saved values, local classes already present in content, default typography and visible product-price output remain unchanged.

## Initial technical decision
Keep all variation registrations intact. Scope an editor-only class to local post/page and Site Editor entity editing, then hide the local picker items by stable variation IDs in `assets/css/global-styles-editor-curation.css`. This preserves the shared registrations the Global Styles panel needs. Update the UI Implementation Guide mapping. Do not edit the Merchant Customization Guide.

## Verification plan
Use a fresh isolated preview. Check both variations in Global Styles and their absence in regular page/post, template, and pattern local Styles panels. Confirm default and saved price presentation remains intact in representative storefront views. Record owner-confirmed editor observations separately from agent-verified rendering.

## Coordination
- Issue #255, linked to the reopened **Wire merchant Global Styles** milestone.
- Base: `origin/dev` at `6842792`.
- Branch: `codex/255-product-price-variation-curation`.
- Worktree: `/home/theneighbor73/.codex/worktrees/255-product-price-variation-curation/alice`.
- Reservations: `assets/js/global-styles-editor-curation.js`, this report, and `docs/frontend/09.ui-implementation-guide.md`. Project Tracker coordination waits on active #264 / PR #267 tracker work.
- Isolated preview: http://localhost:8086/
- Site Editor Global Styles: http://localhost:8086/wp-admin/site-editor.php?p=%2Fstyles
- Regular page editor: http://localhost:8086/wp-admin/post-new.php?post_type=page
- Template and pattern routes use the same preview at port 8086.
- Separate PR: pending. Tracker coordination remains pending release of #264 / PR #267.

## Owner feedback and implementation revision

The first follow-up draft used `wp.blocks.unregisterBlockStyle()` and re-registered the captured choices when returning to Global Styles. The owner confirmed local choices were hidden, but Product Price Card price and Detail price also disappeared from the Global Styles list. The implementation now leaves block style registration untouched and uses a body class plus narrow CSS selectors on local variation picker items. Corrected Global Styles visibility is pending owner confirmation.

## Revision update

The owner checked the first follow-up preview: Card price and Detail price were hidden locally, but were also missing from Global Styles. The script no longer unregisters or re-registers any block style. It now toggles only the editor-context body class and loads `assets/css/global-styles-editor-curation.css`, whose selectors target the local picker items by style ID. Both updated preview assets returned HTTP 200. The owner is rechecking the corrected Global Styles list. `php -l inc/assets.php`, `node --check assets/js/global-styles-editor-curation.js`, `git diff --check`, and GitHub Theme checks passed for this revision.

## Owner review

The owner confirmed the corrected preview: Card price and Detail price are visible in Product Price under Global Styles, and remain hidden from local page/post, template, and pattern Styles panels. No saved variation values were changed. The script and CSS assets both load successfully in the isolated preview, and Theme checks pass.
