# Resettable Linciel templates

## Goal
Ensure every Linciel-provided Site Editor template with saved customizations can be reset to its current theme-file default. The motivating case is Page: Cart, which appears under the Linciel theme and lacks Reset while Front Page exposes it.

## Scope and control
- Native path: Appearance → Editor → Templates → Linciel → Page: Cart.
- Requested merchant outcome: Reset clears only the saved template customization and restores the Linciel template file.
- Preserve page content, WooCommerce Cart page assignment, plugin templates and custom templates.
- Check reset in the template list and open-template menu; verify through an isolated Site Editor preview.

## Initial status
Investigation. The owner reports the Page: Cart reset action is missing. The repository provides `templates/page-cart.html`; cause and implementation are not yet verified.

## Investigation, 2026-12-28
The isolated preview copied the original site's template records. Authenticated WordPress REST inspection reports `linciel//page-cart`, `linciel//front-page`, and `linciel//page-checkout` with `source: theme`, `has_theme_file: true`, and `wp_id: 0`. There is no saved template override to reset for any of these three. WordPress therefore disables reset selection for them in the Templates list. Other Linciel templates with `source: custom`, `has_theme_file: true`, and a nonzero `wp_id` are selectable for reset.

The Cart **page** (`/wp/v2/pages/1997`) has a separate content record and multiple revisions, including saves dated December 27 and 28. Its content contains the WooCommerce Cart block. The Page: Cart template contains `core/post-content`, so Cart page content appears inside that template. Cart block changes saved on the page do not create a `wp_template` override and cannot trigger the template Reset action.

The initial premise that WooCommerce templates listed under Linciel cannot reset is not supported by the saved template records. The missing action is expected while `wp_id` is zero. A safe path for Cart page content is the page's Revisions UI; choosing the correct revision is an owner decision because earlier revisions include both Cart block and classic shortcode states.

## Remaining review
Owner should identify the intended Cart page revision or confirm the current content is desired. A separate native template save/reset check in the isolated preview can verify the general reset action, but it is not needed to explain the current missing action.
