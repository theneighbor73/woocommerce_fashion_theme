---
name: alice-global-styles-wiring
description: Map shared Alice storefront appearances to native Global Styles controls and wire saved merchant choices to the rendered components. Use during merchant editing sprints that add or repair sitewide appearance controls.
---

# Alice Global Styles wiring

Use the [merchant editing sprint](../alice-merchant-editing-sprint/SKILL.md) for owner choices, isolated Site Editor saves, review and closeout. This skill helps map any shared appearance that needs a merchant-facing Global Styles control. It applies to typography, color, spacing, borders and other supported styles when the approved design calls for them.

## Find the appearance group

Start with the Component Design System and UI Tokens. Inventory the rendered components, their actual markup, CSS owners, token roles and relevant saved templates. Compare the appearance property the merchant wants to change, such as type metrics, surface color or border treatment. Group components when that property has the same approved role and default appearance. A component can share one control while retaining its own layout or other distinct properties. Similar names or block types alone do not establish a shared appearance.

For each proposed group, map the merchant action, exact Styles path, affected components and routes, approved default, existing CSS owner and expected exceptions. Check whether a native global or block control already gives the requested effect. Choose a broader control for a genuinely shared role and a separate control where the appearances differ. Register a block style variation only when a distinct appearance needs its own editable control. Confirm the proposed control is available in the Site Editor before promising its path to the owner.

## Wire saved choices

Use the native block type and supported Styles setting that best represent the appearance. Trace how WordPress stores and emits a saved choice, then identify where theme or plugin CSS blocks that choice from reaching the visible component. Prefer native inheritance when it works. Where theme-owned components or saved templates need a bridge, read effective saved styles, validate the values, and connect them to scoped CSS properties with the approved token as the default. Choose the smallest bridge that covers the group and preserves saved styles and local block choices.

Target the element that shoppers actually see. Inspect computed styles and winning rules on that element. Account for nested plugin markup, saved template classes, inline styles and important presets before adding a narrow override. If theme defaults and an explicit local choice are indistinguishable in the markup, document the resulting precedence exception.

## Verify the contract

Use the merchant sprint's isolated preview and saved editor choices. Verify that each control is visible, saves, changes the intended rendered element on representative routes, leaves other appearance groups independent, and returns to its approved default after a native reset. Check affected responsive layouts, existing saved templates and local block choices. Separate owner-confirmed editor behavior from agent-observed storefront results. If a visual rule itself is wrong, record a separate frontend issue under the project workflow.

## Example from PR #210

Product and blog card titles shared a typography appearance, while card and detail prices needed separate controls. Registered block style variations exposed those groups in Global Styles. Saved variation values reached theme CSS through scoped properties. The visible WooCommerce card price had an inner important font preset, so checking the outer block alone missed the override. This example illustrates the inspection method; choose groups and wiring from the current design and rendered markup each time.
