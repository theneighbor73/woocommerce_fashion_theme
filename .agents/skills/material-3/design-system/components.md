# Native Components and Patterns

Use Material 3 to guide visual hierarchy and state styling. Build with the native WordPress and WooCommerce blocks already responsible for structure and commerce behavior; do not import Material components or create custom blocks.

## Reuse

- Package reusable merchant-facing page sections as inserter patterns made from native blocks. Keep each inserted copy independently editable.
- Use template parts for recurring site structure such as the shared header and footer. Compose templates from the same registered patterns when the pattern is the source composition.
- Keep product, cart, checkout, account, and form behavior native to WordPress or WooCommerce. CSS may refine presentation but must not introduce new business behavior.

## Define the missing details

Start with the [Component Design System](../../../../docs/frontend/component-design-system.html) and [UI Tokens](../../../../docs/frontend/08.ui-tokens.md). Inspect the native control that will provide the behavior. In the existing sprint brief, reference the approved definition and specify only what the new use leaves open:

- **Purpose and parts.** State the shopper action or information the component provides. Identify the label, icon, container, and any supporting text that matter to that use.
- **Hierarchy and appearance.** Identify the approved variant and token roles for the needed emphasis, shape, and styling. Describe a proposed addition if the existing definition leaves a gap.
- **States and transitions.** For each relevant supported state that needs a definition, state what triggers it and what the shopper sees. Include how the control communicates the state beyond color when applicable. Preserve the names, roles, and state that the native control exposes.

Raise any proposed change to an approved rule before implementing it. Give the resulting definition to [UI Visual Composition](../../ui-visual-composition/SKILL.md) for placement and to [Alice UX/UI audit](../../alice-uxui-audit/SKILL.md) for rendered verification.

## Styling and states

- Use project semantic color, type, spacing, shape, and motion tokens. Apply the same visual rules in the frontend and Site Editor where practical.
- Keep standardized components within the class grid and margin rulers; use intrinsic sizing and wrapping at all widths. Keep container padding at least as large as the internal gap, targets at least 44px square, and card actions aligned across grid rows without fixed card heights.
- Choose one grouping treatment per component: outer border, internal dividers, tonal shift, or whitespace. A dense checkout/order summary may combine boundaries only when each serves a distinct structural purpose.
- Preserve native semantics, accessible names, keyboard operation, and focus behavior. Keep a visible, sufficiently contrasting focus indicator.
- Style only states that the underlying component supports: default, hover, focus, active/pressed, disabled, selected, validation, or loading as applicable.
- Keep foreground and surface pairings legible in every state. Do not rely on color alone to convey status, selection, availability, or errors.
- Respect reduced-motion preferences and do not create interactions that imitate app-only Material components when a native block already provides the needed behavior.

## Worked example

Suppose an in-scope filter panel has an explicit native Apply action. Alice's [Buttons and links](../../../../docs/frontend/component-design-system.html#actions) already defines the primary button's shape, label anatomy, and applicable interaction states. The brief only needs the decision for this panel: “Use Alice’s primary button variant for Apply filters, the panel’s main action. Keep native button behavior.”

If an in-scope filter option also exposes selection and Alice has yet to define its visual treatment, record that detail separately in the same brief. For example, propose keeping the option label visible beside the native checked indicator when selected and clearing the indicator when the option is deselected. Use the approved roles for both states. This example assumes the installed control exposes the checked state.

## Pattern composition example

```html
<!-- wp:group {"className":"editorial-feature"} -->
<div class="wp-block-group editorial-feature">
  <!-- wp:heading {"level":2} -->
  <h2 class="wp-block-heading">Collection title</h2>
  <!-- /wp:heading -->
  <!-- wp:paragraph -->
  <p>Merchant-editable supporting copy.</p>
  <!-- /wp:paragraph -->
  <!-- wp:buttons -->
  <div class="wp-block-buttons">
    <!-- wp:button -->
    <div class="wp-block-button"><a class="wp-block-button__link" href="/shop/">Explore collection</a></div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->
</div>
<!-- /wp:group -->
```

Register reusable sections as patterns so merchants can insert and edit copies. Use actual links and native product blocks in implementation; this markup illustrates composition, not a custom block or commerce action.
