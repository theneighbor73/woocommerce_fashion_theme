# Text swatch height

## Goal

Match the visible text option height to the 32px color and image swatches on the single product page. Keep 44px interaction targets and allow longer labels to expand.

## Review

Oxford Shirt previously rendered 44px-high text borders beside 32px swatches. Check Shrinkable Yes/No, selection, keyboard focus, disabled options and responsive wrapping.

## Status

Issue #160. Owner review pending.

Desktop 1280px and mobile 390px checks confirmed 32px text and visual swatches with 44px targets. Selecting Yes updates the native caption. Keyboard focus retains a single border, tint and underline. Mobile has no horizontal overflow.

[Draft PR #161](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/161) targets `dev`.

## Follow-up

The owner still saw a height difference. Selected image and color swatches have a 1px outline with a 2px offset, extending their visible bounds to 38px. Text selection and keyboard focus now use the same outline geometry, with no second border.
