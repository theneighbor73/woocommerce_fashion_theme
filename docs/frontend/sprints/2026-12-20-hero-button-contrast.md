# Hero button contrast — temporary sprint record

**State:** Owner review

## Scope

Improve the visibility of the transparent primary hover and secondary default states on the editorial hero. Preserve the normal button hierarchy and native interactions. Merchant style registration belongs to #155 after integration.

## Direction

Reproduce with the hero CTA hovered and a secondary button at rest over dark and detailed image crops. The light-surface label and border can disappear into the image. Compared a translucent light backing with a transparent light outline and label with a dark edge. The backing looked nearly filled and weakened the outlined hierarchy. The owner requested the original button design with only a soft shadow. The revision preserves the original foreground, border and transparent background and uses a soft shadow matching the border and a text shadow matching the label. Check default, hover, focus and press at desktop and mobile widths.

## Rendered review

[Homepage preview](http://localhost:8081/) on `codex/154-hero-button-contrast`.

At 1280 × 900, checked the real hero crop and a browser-only darkened crop. The primary hover and secondary rest retain their original transparent background, label and border, with soft shadows matching the border and label colors. Secondary hover returns to the filled treatment. The darkened crop and secondary button were simulated in the browser without changing saved content.

At 375 × 812, checked the responsive crop and keyboard focus using a temporary secondary button. Focus retained the light-gold fill. Checked the actual hero image sources at 1280px and confirmed both loaded at 1672 × 941, with a 1280 × 900 display box and DPR 1. The crop covers the stage without upscaling. Physical-device touch and forced-colors checks remain unverified.

The proposed hero-only exception adds a soft shadow to the outlined states. Owner review is needed before filing this treatment in the component guidance.

## Outcome

Owner acceptance and integration remain pending.
