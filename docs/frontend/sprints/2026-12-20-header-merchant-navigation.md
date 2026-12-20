# Header merchant navigation

## Goal

Keep automatic WooCommerce categories first and append an optional, explicitly selected WordPress Navigation menu using the existing header presentation.

## Agreed controls and effects

In the isolated Site Editor, create a menu named Header Navigation Menu and select it in the header Navigation block. Save About us, Journal and one nested link. The storefront should show categories followed by the saved links in order. Renaming the menu should retain the selection. Removing the selection should leave categories alone. Check native reset and reapply the review choices afterward.

## Implementation

The header contains a native category block and a native Navigation block. The presentation adapter scopes its changes to the header Navigation block and maps its rendered list to the existing dropdown styles and interaction. An unassigned menu does not display WordPress's fallback page list. Existing saved header template parts may need their customizations reset or their structure updated to expose the new block.

## Review

[Isolated Site Editor](http://localhost:8082/wp-admin/site-editor.php) · [Storefront](http://localhost:8082/)

Branch `codex/157-header-merchant-navigation`. The preview has an isolated database and uploads. The cloned site initially rendered the older saved header structure. Owner save and reset observations are pending. Verify the selected menu, responsive layout, keyboard and touch interaction after the owner saves.
