# Product Price Global Styles visibility

## Follow-up goal
Extend #255’s accepted Global Styles-only block style curation to the WooCommerce Product Price block’s Card price and Detail price variations. These appearance groups stay available in Site Editor Global Styles and do not appear as local block styles in page/post, template, template-part, or pattern editing.

## Agreed controls and effects
- Global Styles path: Appearance → Editor → Styles → Blocks & Elements → Product Price → Card price or Detail price.
- Local editing: `woocommerce/product-price` does not offer the two choices in page/post, template, template-part, or pattern editing.
- Storefront: saved values, local classes already present in content, default typography and visible product-price output remain unchanged.

## Initial technical decision
Add the existing registered variation names `alice-theme-card-price` and `alice-theme-detail-price` to `assets/js/global-styles-editor-curation.js`. Keep server registrations in `inc/block-styles.php`; use the same editor-context curation already accepted in PR #256. Update the UI Implementation Guide mapping. Do not edit the Merchant Customization Guide.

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
