# Action Text Link merchant editing

## Goal and scope

[Issue #130](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/130) and [draft PR #131](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/131) provide the reusable Action Text Link pattern. Review merchant editing of an inserted instance while preserving the accepted storefront design and native link navigation.

The proposed test is to insert the pattern into a page or template in the isolated Site Editor, select its paragraph, and choose a contrasting palette text color and Cormorant Garamond under Typography → Font. Save and inspect the same page on the preview. Reset the block's color and font, save and check the defaults, then reapply the test choices for review. These choices await owner confirmation.

Theme patterns are registered in files. Inserting an unsynced pattern copies its blocks into the page or template; editing that instance does not update the theme file or other instances.

## Native block styles

The owner accepted the visual component and requested a native block style. **Button → Styles → Action Text Link** selects the treatment for a native linked button. The Paragraph style remains available for existing links. Legacy class styling remains supported for previously saved blocks.

The style is registered through a theme block-style JSON file. The existing button sprint owns the PHP block-style registration file.

## Direct insertion

The owner requested insertion from Blocks. A native Paragraph variation named **Action Text Link** inserts the original underlined link and arrow from Blocks. The pattern uses the same paragraph. The optional Button style also supports the editor before a URL is set.

## Environment and status

[Site Editor](http://localhost:8081/wp-admin/site-editor.php) · [Storefront](http://localhost:8081/)

The preview uses a private database and uploads volume cloned from development. The previous shared-data preview on port 8085 was replaced. Branch `codex/130-action-text-link` includes current `dev` (`8f19fad`). The clean preview was checked at merge commit `73ec51d`. The homepage serves all three action links with their destinations on port 8081. The editor redirects unauthenticated requests to the preview login.

## Review

The Button treatment was also checked with temporary native Button markup on light and inverse surfaces. The PHP variation registration passed syntax and structure checks. Authenticated inserter discovery and saving remain unverified. PHP and JSON validation passed. Playwright verified the three homepage links at desktop and 375px, their 44px targets, destinations, and hover behavior. The isolated preview remains ready. Owner Button style selection, saves, chosen values, and reset results are pending. Verify the saved instance on the frontend at desktop and mobile widths, including color contrast, link focus and navigation. Record any block overrides and WooCommerce effects if relevant. Site Editor behavior remains unverified until the owner reports it.

The owner reported a black Button in the editor. The direct inserter now uses a Paragraph to preserve the original design. Authenticated editor verification of the revised variation is pending.
