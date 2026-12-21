# Header navigation pattern

Sprint: [#188](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/188) · [Header navigation menu upgrade](https://github.com/theneighbor73/woocommerce_fashion_theme/milestone/12)

## Merchant control

The default header references the Header Navigation pattern. Its group contains the automatic WooCommerce product categories followed by a native Navigation block named **Header Navigation Menu** in List View. The storefront resolves the published WordPress navigation menu with that exact title. Categories remain first; without a matching menu only categories appear.

## Owner preview

[Storefront](http://localhost:8083/) · [Site Editor](http://localhost:8083/wp-admin/site-editor.php)

1. In the Site Editor, open Navigation and create or select the menu titled **Header Navigation Menu**. Save a link and a submenu, for example About → Contact and Blog.
2. Open the Header template part and inspect List View. The Header Navigation pattern contains the named Navigation block. If the editor asks for a menu, select **Header Navigation Menu** in that block and save.
3. Open the storefront and review the order and dropdown appearance. Also review the header with the named menu absent or unpublished if convenient.

WordPress stores menu IDs per site, so the theme resolves the title on the storefront. The editor may ask for a selection to show the menu in its canvas. Renaming the menu changes the storefront lookup. Existing saved header templates can retain their earlier structure; use the theme header or insert the pattern when reviewing its editor representation. Review changes to saved template parts before resetting them.

## Closeout

Owner review is pending. After acceptance, record the merchant steps and implementation mapping in the permanent guides and remove this temporary report.
