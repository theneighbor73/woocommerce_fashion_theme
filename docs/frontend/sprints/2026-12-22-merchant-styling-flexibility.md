# Merchant styling flexibility

## Goal

Expose native layout, spacing, typography, border and other supported appearance controls. Preserve Alice's design defaults and palette, restrict custom color picking, gradients and duotone, and allow Font Library uploads. The owner requested background image customization remain disabled.

## Saved review choices

The owner authorized agent operation of the [isolated Site Editor](http://localhost:8083/wp-admin/site-editor.php). Choices remain saved for [storefront review](http://localhost:8083/).

- Global Styles Text uses 1.38rem, weight 600, line height 1.5 and letter spacing 0.04em.
- Global Styles Layout uses 50rem content width and 87.5rem wide width.
- Front Page's Everyday layers card uses 24px padding, 32px vertical margins, 20px block spacing, a 2px dashed border and 12px radius.
- Its heading uses 1.5rem, weight 700, line height 1.4 and letter spacing 0.03em.

## Findings

Read the saved values from the isolated WordPress database and inspected the storefront at 390px, 800px and 1440px. At 800px the homepage height changed from 4614px to 4660px, with no horizontal page overflow. The edited card has visible padding and border and the image becomes narrower. The heading remains absolutely positioned against the card, so its alignment no longer follows the image edge. Its saved typography renders at 24px, 700 weight and 33.6px line height. The card's block gap has no visible effect on the absolutely positioned heading.

Global Text saved successfully, but the homepage and Contact page body still render at 16px. Alice's body rule in `assets/css/theme.css` overrides the WordPress root font size. Component rules also retain their own sizes. Global width values saved, but the checked homepage and Contact layouts use theme rules that limit their effect.

## Review status

Choices remain saved. Native resets were not exercised at the owner's request. The owner can compare the preview before accepting the result. Global typography wiring and the card alignment limitation need a decision before final closeout.

Preserve the Editorial Landing Page registration from #199 when integrating that sprint.
