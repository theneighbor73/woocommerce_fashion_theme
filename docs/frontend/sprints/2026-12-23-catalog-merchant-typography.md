# Catalog merchant typography

## Goal and control
The owner redirected this sprint to **Appearance → Editor → Templates → Product Catalog**. In List View, select the Group named **Product results count typography** or **Filter and sort typography**. Use the Group's Typography controls, save the template, and check Shop and product archives.

The first Group contains the native Product Results Count block. The second contains the catalog filters pattern. WooCommerce generates the trigger inside Product Filters, so the trigger inherits the Group's typography. Scoped CSS keeps the drawer typography independent. Product search uses a separate template and retains its defaults.

## Verification
The default Shop typography matches the original at 390, 800 and 1280px. Browser-only changes to the two Groups independently changed the count and trigger. The drawer heading retained its default typography. The drawer opened and closed without horizontal overflow. Removing the simulated choices restored the defaults.

The shared Playwright MCP browser was busy, so a separate local Playwright browser was used. Actual Site Editor save and reset remain unverified.

## Review handoff
[Draft PR #219](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/219) · [Site Editor](http://localhost:8081/wp-admin/site-editor.php) · [Shop](http://localhost:8081/shop/).

In the isolated editor, open Product Catalog and use List View to select each named Group. Save a 20px bold count and an 18px italic trigger. Check Shop and a product category. Reset the Group typography, check the defaults, and reapply the review choices. Report the save and reset results.
