# Header merchant navigation

## Goal

Keep automatic WooCommerce categories first and append an optional, explicitly selected WordPress Navigation menu using the existing header presentation.

## Agreed controls and effects

In the isolated Site Editor, create a menu named Header Navigation Menu and select it in the header Navigation block. Save About us, Journal and one nested link. The storefront should show categories followed by the saved links in order. Renaming the menu should retain the selection. Removing the selection should leave categories alone. Check native reset and reapply the review choices afterward.

## Implementation

The header contains a native category block and a native Navigation block. The presentation adapter scopes its changes to the header Navigation block and maps its rendered list to the existing dropdown styles and interaction. An unassigned menu does not display WordPress's fallback page list. Existing saved header template parts may need their customizations reset or their structure updated to expose the new block.

## Review

[Isolated Site Editor](http://localhost:8082/wp-admin/site-editor.php) · [Storefront](http://localhost:8082/)

[Draft PR #158](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/158) · [Milestone](https://github.com/theneighbor73/woocommerce_fashion_theme/milestone/12). Branch `codex/157-header-merchant-navigation`. The preview has an isolated database and uploads. The cloned site initially rendered the older saved header structure. Owner save and reset observations are pending. Verify the selected menu, responsive layout, keyboard and touch interaction after the owner saves.

The preview's original header renders the older category block despite the updated theme template. In the isolated editor, clear customizations for the Header template part to expose the theme's new Navigation block, then select the saved menu and save the header. This affects the isolated preview only. Preserve any desired preview-specific header edits before clearing them.

PHP and JavaScript syntax and whitespace checks passed. The normal Playwright browser profile was in use, so the isolated browser bridge verified the storefront baseline. The selected-menu behavior still requires the owner save.

## First save check

The isolated WordPress menu is published with About, Contact nested under About, and Blog. The saved header Navigation block has no menu reference yet, so the storefront still shows categories only. The owner needs to select the existing Header Navigation Menu in the header block and save the Header template part. Menu rendering and interaction checks remain pending.
