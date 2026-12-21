# Header navigation pattern

Sprint: [#188](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/188) · [Header navigation menu upgrade](https://github.com/theneighbor73/woocommerce_fashion_theme/milestone/12)

## Merchant control

The default header references the Header Navigation pattern. Its group contains the automatic WooCommerce product categories followed by a native Navigation block named **Header Navigation Menu** in List View. The storefront resolves the published WordPress navigation menu with that exact title. Categories remain first; without a matching menu only categories appear.

## Owner preview

[Storefront](http://localhost:8083/) · [Site Editor](http://localhost:8083/wp-admin/site-editor.php)

1. In the Site Editor, open Navigation and create or select the menu titled **Header Navigation Menu**. Save a link and a submenu, for example About → Contact and Blog.
2. Open the Header template part and inspect List View. The Header Navigation pattern contains the named Navigation block. The editor receives the local reference to **Header Navigation Menu** when that published menu exists.
3. Open the storefront and review the order and dropdown appearance. Also review the header with the named menu absent or unpublished if convenient.

WordPress stores menu IDs per site, so the theme resolves the title on the storefront. The editor receives the matching menu ID in the header template response. The pattern also prevents WooCommerce from inserting account and cart blocks after its Navigation block, since the header already includes them separately. Renaming the menu changes the storefront lookup. Existing saved header templates can retain their earlier structure; use the theme header or insert the pattern when reviewing its editor representation. Review changes to saved template parts before resetting them.

## Editor feedback

The owner reported that the Navigation block was missing from the canvas. Read-only inspection of the isolated preview showed the published menu exists. The header template response now includes its ID on the Navigation block and contains one account block and one Mini-Cart block outside the pattern. PHP syntax checks passed. The storefront rendered About, Contact and Blog with one account and one Mini-Cart control. The visual editor canvas still needs owner review.

The header's Custom HTML block supplies the checkout cart link. The Mini-Cart is hidden on checkout, and `inc/mini-cart.php` adds the cart URL and quantity to the HTML link. Removing it would remove the checkout cart control. Keep it until an equivalent native block is wired to those checkout styles and behavior.

## Closeout

Owner review is pending. After acceptance, record the merchant steps and implementation mapping in the permanent guides and remove this temporary report.
