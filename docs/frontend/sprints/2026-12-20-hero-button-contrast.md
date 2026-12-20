# Hero button contrast — temporary sprint record

**State:** Owner review

## Scope

Improve the visibility of the transparent primary hover and secondary default states on the editorial hero. Preserve the normal button hierarchy and native interactions. Merchant style registration belongs to #155 after integration.

## Direction

The owner rejected the shadow experiments and proposed Sub-primary, which should behave like Primary with a different hover text color. The supplied reference identifies On primary container. Alice currently maps that role and the light Primary hover text to the same body color. The owner selected a warm primary-container fill with On primary container text for hover. Sub-primary retains Primary’s default, focus and pressed treatments. The hero CTAs preview Sub-primary and Sub-secondary. The owner requested Sub-secondary with a quieter fill at rest and Secondary behavior for hover, focus and press. Native style registration remains with #155.

## Rendered review

[Homepage preview](http://localhost:8081/) on `codex/154-hero-button-contrast`.

The rejected shadows have been removed. The hero CTAs preview Sub-primary and Sub-secondary. At 1280px, verified its default fill, warm hover fill (#F2E8D4), On primary container text (#222222), and focus appearance. Verified Sub-secondary’s default, filled Secondary hover and gold focus at 1280px. At 375px the buttons wrap naturally. The About link returns HTTP 200. Existing Primary and Secondary styles remain unchanged. Native style selection and saved settings remain for #155.

## Outcome

Owner acceptance and integration remain pending.

The owner preferred a quieter fill, then requested a lighter label and clarified that colors must remain editable through the Site Editor palette. The owner selected an existing palette color over adding a new preset. The owner selected Muted text as the Sub-secondary fill and Canvas as its label. This pairing gives 5.41:1 contrast with the default palette. Both colors follow saved WordPress palette values. The shared focus outline remains visible.

The owner requested matching Sub-primary hover to Sub-secondary at rest. Both now use the Muted text and Canvas palette presets.
