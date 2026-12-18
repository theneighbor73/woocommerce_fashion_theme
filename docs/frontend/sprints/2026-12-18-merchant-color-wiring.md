# Merchant palette and site background — temporary sprint record

**State** Owner review. [Issue #138](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/138) · [Draft PR #139](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/139).

## Scope and setup

Connect the native theme palette and global site background to Alice’s storefront. Preserve saved Global Styles and block choices. The [isolated preview](http://localhost:8081/) and [Site Editor](http://localhost:8081/wp-admin/site-editor.php) use separate database and uploads. The branch is `codex/138-merchant-color-wiring`, based on `3e544eb`.

The owner confirmed saving the palette and background. Native reset observations have not been separately reported. The following values were confirmed in the frontend’s generated WordPress styles.

| Preset | Saved value |
| --- | --- |
| Primary / dark | #163B56 |
| Canvas | #E7E0CF |
| Body text | #24364B |
| Muted text | #465C70 |
| Borders | #718498 |
| Brand accent | #9C541A |
| Subtle accent surface | #F0DCC4 |
| Feedback / success | #176142 |
| Feedback / alert | #A31C39 |

The global background uses Subtle accent surface. The theme defaults remain unchanged.

## Implementation and verification

Alice’s semantic tokens now reference the corresponding native palette variables with their original reference values as fallbacks. Independent reference roles remain fixed. WordPress supplies the body background and text colors. Footer descendants inherit the group’s saved text color. Native link hover uses the body color and form boundaries use the muted preset.

Playwright checked the homepage, Shop, Oxford Shirt, Cart, Checkout, and My Account at 390, 800, and 1440 pixels. No horizontal overflow was observed. The saved background and palette survived navigation. Product cards, filter selection, the cart, checkout field focus, button hover, press and keyboard focus, and footer contrast were checked. The test cart item was removed after checking checkout.

A browser-only simulation verified independent Canvas and background changes and footer and button block color overrides. No saved settings were changed by these checks. A simulated dark-surface button exposed a contrast limitation with the test accent. The saved primary and accent pair gives 2.06:1 in the focused state. A lighter accent such as #D49C58 gives 4.85:1 with the saved primary. The owner may choose a different test accent. Canvas against body is 9.37:1, primary against Canvas is 8.90:1, and muted against Canvas is 5.28:1. Border against Canvas is 2.93:1, so essential input boundaries use Muted. Accent is unsuitable for small text on Canvas at 4.32:1.

The hero photograph exposed an existing text readability issue. [Issue #140](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/140) and [draft PR #141](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/141) provide a separate frontend correction for owner review at [port 8082](http://localhost:8082/). Its acceptance and integration remain pending.

PHP syntax, JSON syntax, palette fallback matching, and whitespace checks passed. The repository CI workflow does not target the trial branch. Site Editor interaction and reset behavior remain owner-reported checks.

## Closeout

After owner acceptance, file tested merchant steps in the Merchant Customization Guide and technical mappings in the UI Implementation Guide. Remove this temporary record after filing lasting decisions. Keep the preview and saved settings available. Merge requires separate owner authorization.
