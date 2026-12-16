# Drawer focus

[Issue #108](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/108)

Pointer activation leaves native focus on drawer controls. The cart close and filter close controls show the pressed fill after the drawer opens. The cart trigger can retain it when focus returns.

Keep pressed feedback during activation and for visible keyboard focus. Pointer focus should return to the normal or hover appearance. Preserve native focus movement and Escape behavior.

Preview: [Shop](http://localhost:8083/shop/). Branch `codex/108-drawer-focus`.

## Verification

The original preview showed a focused cart close button and filter close button after pointer opening. At the dedicated preview, Playwright verified pointer opening and closing, keyboard opening and Escape, and focus returning to each trigger. Keyboard focus retains its visible fill. Site Editor and forced-colors rendering remain unverified.
