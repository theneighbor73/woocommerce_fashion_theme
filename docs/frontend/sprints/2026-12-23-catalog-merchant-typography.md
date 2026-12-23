# Catalog merchant typography

## Goal and controls
In **Appearance → Editor → Templates → Product Catalog**, select **Product Results Count** or **Catalog Filters** in List View. Use each block's Typography controls and save the template. The count changes independently of the filter trigger. The filter drawer retains its own typography.

The theme exposes native typography support on the two WooCommerce block types. Scoped catalog CSS connects the filter block's typography to its generated trigger. The separate product search template retains its appearance.

## Implementation and verification
The template uses native blocks directly. The shared filter controls are expanded inside Product Filters to retain WooCommerce's parent context. Without that context, attribute choices are empty.

Request-only testing of the theme template and representative block typography confirmed 12px defaults, independent 20px bold count and 18px italic trigger, unchanged drawer heading, and working drawer opening at 390, 800 and 1280px. Attribute choices also rendered with the context fix. PHP and JavaScript syntax checks passed.

The isolated preview contains a saved custom Product Catalog template with the earlier Groups. WordPress prioritizes it over the theme file. The owner can clear template customizations to load the new version, after preserving any desired edits. No saved template was changed by the agent.

## Review handoff
[Draft PR #219](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/219) · [Site Editor](http://localhost:8081/wp-admin/site-editor.php) · [Shop](http://localhost:8081/shop/).

Check the controls in the editor, save representative typography, verify Shop and a product archive, then reset the block typography and reapply the review choices. Editor visibility, persistence and reset remain unverified.
