---
name: alice-global-styles-wiring
description: Map shared Alice storefront appearances to native Global Styles controls and wire saved merchant choices to the rendered components. Use during merchant editing sprints that add or repair sitewide appearance controls.
---

# Alice Global Styles wiring

Use the [merchant editing sprint](../alice-merchant-editing-sprint/SKILL.md) for owner choices, isolated Site Editor saves, review and closeout. This skill covers the appearance mapping and wiring within that sprint. PR #210 provides the accepted typography example.

## Find the appearance group

Start with the Component Design System and UI Tokens. Inventory the rendered components, their actual markup, CSS owners, token roles and relevant saved templates. Group components only when their approved typography or other in-scope appearance is shared. Similar names or block types alone do not establish a shared appearance. Product and blog card titles share a typography group, while card and detail prices have separate groups because their sizes differ. Keep spacing or layout differences local when the shared control concerns typography.

For each group, write down the merchant action, the exact Styles path, the affected storefront selectors and routes, the token-backed default, and the expected exceptions. Check whether a native global or block control already gives the requested effect. Add a registered block style variation only when a distinct appearance needs its own editable control. Confirm that the variation appears under the intended block in the Site Editor before promising that path to the owner.

## Wire saved choices

Use the native block type that best represents the appearance. PR #210 registers `style_data` variations for Title, Navigation, Paragraph and WooCommerce Product Price in `inc/block-styles.php`. The storefront also contains theme patterns and saved templates that may not carry a new style class. When necessary, read the effective variation values with `wp_get_global_styles()`, compare them with the base values, validate emitted CSS declarations, and expose only changed values as scoped custom properties. Let the component CSS consume those properties with its existing token as the fallback. This keeps default appearance intact and lets a merchant save and reset through WordPress.

Target the element that shoppers actually see. WooCommerce's product price can have an outer block and an inner amount with a preset font class. In PR #210, the inner `has-small-font-size` rule was important and hid a successful change on the outer block. Inspect computed styles and their winning rules before adding a narrow override. Preserve local block choices where the markup can distinguish them. Record an unavoidable collision, such as the theme's embedded small preset and a merchant's explicit small preset, as an exception.

## Verify the contract

Use the merchant sprint's isolated preview and saved editor choices. Verify that each control is visible, saves, changes the intended rendered element on representative routes, leaves other appearance groups independent, and returns to its token default after a native reset. Check narrow layouts, existing saved templates and local block overrides where affected. Separate owner-confirmed editor behavior from agent-observed storefront results. If a visual rule itself is wrong, record a separate frontend issue under the project workflow instead of silently changing the design while wiring the merchant control.
