# Linciel publication identity and migration

The public theme name is Linciel. The WordPress theme directory, publication slug and translation domain are `linciel`.

## Compatibility

The existing `alice-theme/` pattern slugs, `alice-theme-` block style names, `alice-` CSS classes, interaction namespaces and CSS properties remain stable. Saved block markup and merchant Global Styles can refer to these values. The existing `alice_theme_` PHP functions and asset handles remain stable to preserve hook callbacks and integrations. Use the existing prefixes when extending these interfaces. New independent public identifiers may use Linciel after checking their persistence requirements.

WordPress associates saved templates, template parts and Global Styles with the active stylesheet directory. Installing under `linciel` creates a different theme identity. Existing customizations under `alice` or another directory will not automatically follow it. Back up the site and export or migrate the relevant theme-associated records on a staging copy, checking references and saved styles before switching production. Keep the previous theme and backup available for rollback. Review child themes' `Template` headers and any hard-coded theme paths separately.

Translations for the previous text domain need rebuilding or updating to `linciel`. Existing translations are not automatically loaded under the new domain. No automatic database migration or publication is performed by this theme.

## Verification

The isolated preview at http://localhost:8084/ selected the `linciel` stylesheet and template with a read-only worktree mounted at the Linciel directory. The site title and saved sample branding remained Alice. Shop and Oxford Shirt rendered at 375 and 1280 pixels. The header icon paths were changed to stylesheet-relative URLs after the initial check found two 404 responses. Both icons returned HTTP 200 after the correction.

PHP syntax and JSON parsing passed. WordPress Theme Check 20260901 returned a failure. It found the additional `woocommerce` domain in calls for WooCommerce strings, missing license and license URI headers, a spelling warning in the development toolkit, large PNG files, and recommendations for version headers and tags. The public name, directory and text domain now agree. License and asset decisions remain part of #80. Recheck the clean submission contents when authorized.

The owner accepted the Linciel public identity and isolated rendered review in chat. Merge authorization and publication remain separate decisions.
