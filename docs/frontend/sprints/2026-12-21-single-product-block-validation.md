# Single Product block validation

Issue: #184 · Milestone: Single product page refinement

## Goal and scope
Repair the invalid block in Appearance → Editor → Templates → Single Product. Preserve the approved storefront and saved overrides. The owner operates editor controls in the isolated preview.

## Diagnosis and fix
The editor marked Product Gallery, Large Image and its Previous/Next block invalid. The installed WooCommerce block serializers require the gallery and large image wrapper classes and a saved div for Previous/Next. Match those serializers in the theme template.

## Verification
- Preview: http://localhost:8081/ · Site Editor: http://localhost:8081/wp-admin/site-editor.php?postType=wp_template&postId=alice%2F%2Fsingle-product&canvas=edit
- Branch: codex/184-single-product-block-validation, based on de44bfe; template changes uncommitted at verification.
- Authenticated editor: theme source, 30 blocks, zero invalid blocks and zero validation warnings after reopening. No custom template override in this preview.
- Oxford Shirt and Smart Pants storefronts rendered gallery and purchase controls without horizontal overflow at the browser's default viewport. Smart Pants Next image control could be activated.
- Owner save and native reset remain unverified.

## Owner review
In the isolated Site Editor, select the Product Gallery thumbnail block and change its thumbnail size from 12% to 15% if the native control is available. Save the template and confirm the storefront reflects the choice. Check the native template reset, then reapply the review choice. Reset affects the template's saved customizations; use only this isolated preview.

## Storefront regression follow-up
The required gallery class activated WooCommerce's default vertical thumbnail rule. Thumbnails stretched to the gallery width. The theme now keeps the default strip horizontal while allowing an explicit vertical gallery setting.

Verified on Smart Pants at 1440px and 390px. The strip is horizontal without page overflow. Selecting the third thumbnail and using Previous changed the active image to images 3 and 2. Next also changed the active image. The editor markup is unchanged. Owner save and reset remain unverified.
