# Hero overlay contrast — temporary sprint record

**State** Owner review. [Issue #140](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/140).

## Scope

The merchant color preview exposed pale text over bright homepage photography at 800×513 and 1440×900. The existing 20% image tint leaves the heading and small copy difficult to read. The correction adds a local scrim behind overlay content and uses the stable white surface role for text. Preserve the image, native action and all overlay positions.

## Review

Check real crops at compact, medium and expanded widths, text contrast, button interactions, and the image focal point. Record owner feedback before acceptance. This is separate from merchant wiring #138.

The [isolated preview](http://localhost:8082/) shows the correction. Playwright checked 390, 800 and 1440 widths with no horizontal overflow. The local backing fades at its edges and keeps white text legible over the bright window crop. [Draft PR #141](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/141) awaits owner acceptance.
