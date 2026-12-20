# Hero button contrast — temporary sprint record

**State:** Owner review

## Scope

Improve the visibility of the transparent primary hover and secondary default states on the editorial hero. Preserve the normal button hierarchy and native interactions. Merchant style registration belongs to #155 after integration.

## Direction

The owner rejected the shadow experiments and proposed Sub-primary, which should behave like Primary with a different hover text color. The supplied reference identifies On primary container. Alice currently maps that role and the light Primary hover text to the same body color. The owner selected a warm primary-container fill with On primary container text for hover. Sub-primary retains Primary’s default, focus and pressed treatments. The hero CTA previews the new appearance. Native style registration remains with #155.

## Rendered review

[Homepage preview](http://localhost:8081/) on `codex/154-hero-button-contrast`.

The rejected shadows have been removed. The hero CTA previews Sub-primary. At 1280px, verified its default fill, warm hover fill (#F2E8D4), On primary container text (#222222), and focus appearance. The existing Primary and Secondary styles remain unchanged. Native style selection and saved settings remain for #155.

## Outcome

Owner acceptance and integration remain pending.
