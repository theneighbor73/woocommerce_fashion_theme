# Action Text Link merchant editing

## Goal and scope

[Issue #130](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/130) and [draft PR #131](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/131) provide the reusable Action Text Link. Preserve its accepted underlined appearance and editable link content.

## Insertion

The native Paragraph variation appears under **Design** in the Blocks inserter with the Button icon. It inserts linked text and an arrow. The pattern remains available for quick insertion.

The owner requested removal of the Action Text Link style choices from Button and Paragraph. The style registration has been removed. CSS retains compatibility with blocks saved using the former style classes.

## Preview and checks

[Site Editor](http://localhost:8081/wp-admin/site-editor.php) · [Storefront](http://localhost:8081/)

The isolated preview has its own database and uploads. Branch `codex/130-action-text-link` includes current `dev` at `8f19fad`.

PHP syntax and variation setting checks passed. Playwright verified the three homepage links, their destinations and 44px target height. Authenticated editor verification of the category, icon and insertion remains pending.

## Merchant review

The proposed test is to insert Action Text Link from Design, edit its label and destination, and optionally choose a contrasting palette color and font. Save the page or template, then review it on the preview storefront. Reset any block color and font changes, save, and reapply the desired choices. Owner saves and reset results remain pending.
