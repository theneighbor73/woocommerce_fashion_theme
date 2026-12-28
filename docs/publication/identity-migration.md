# Linciel publication identity and migration

The public theme name is Linciel. The WordPress theme directory, publication slug and translation domain are `linciel`.

## Compatibility

The existing `alice-theme/` pattern slugs, `alice-theme-` block style names, `alice-` CSS classes, interaction namespaces and CSS properties remain stable. Saved block markup and merchant Global Styles can refer to these values. The existing `alice_theme_` PHP functions and asset handles remain stable to preserve hook callbacks and integrations. Use the existing prefixes when extending these interfaces. New independent public identifiers may use Linciel after checking their persistence requirements.

WordPress associates saved templates, template parts and Global Styles with the active stylesheet directory. Installing under `linciel` creates a different theme identity. Existing customizations under `alice` or another directory will not automatically follow it. Back up the site and export or migrate the relevant theme-associated records on a staging copy, checking references and saved styles before switching production. Keep the previous theme and backup available for rollback. Review child themes' `Template` headers and any hard-coded theme paths separately.

Translations for the previous text domain need rebuilding or updating to `linciel`. Existing translations are not automatically loaded under the new domain. No automatic database migration or publication is performed by this theme.

## Verification

The disposable #227 isolated preview selected the `linciel` stylesheet and template with a read-only worktree mounted at the Linciel directory. The site title and saved sample branding remained Alice. Shop and Oxford Shirt rendered at 375 and 1280 pixels. The header icon paths were changed to stylesheet-relative URLs after the initial check found two 404 responses. Both icons returned HTTP 200 after the correction.

PHP syntax and JSON parsing passed. WordPress Theme Check 20260901 returned a failure. It found the additional `woocommerce` domain in calls for WooCommerce strings, missing license and license URI headers, a spelling warning in the development toolkit, large PNG files, and recommendations for version headers and tags. The public name, directory and text domain now agree. These are historical findings, not a current package test. Track remaining license, metadata and asset decisions in [#80](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/80) and [#231](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/231); recheck the clean package before submission.

The owner accepted the public identity and [PR #228](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/228) merged into dev. On 2026-12-28 the local WordPress directory and theme identity were migrated after a database backup; the active stylesheet/template became linciel, saved theme-specific records were retained, homepage and shop returned HTTP 200 with no old theme asset references, and 24 theme assets returned HTTP 200. [PR #279](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/279) updated and tested the worktree preview mount helper. These are local verification results only, not a production migration or publication readiness claim.
