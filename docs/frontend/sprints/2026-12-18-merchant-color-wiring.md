# Merchant palette and site background — temporary sprint record

**State** Building. [Issue #138](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/138).

## Scope

Connect native theme palette and global background choices to Alice’s storefront. Preserve saved Global Styles and individual block choices. Test on an isolated database and uploads at [the preview](http://localhost:8081/) and [Site Editor](http://localhost:8081/wp-admin/site-editor.php). Base `3e544eb`, branch `codex/138-merchant-color-wiring`.

## Owner setup

Under Styles → Colors → Edit palette → Theme → Edit colors, save the following test colors.

| Preset | Value |
| --- | --- |
| Primary / dark | #163B56 |
| Canvas | #E7E0CF |
| Body text | #24364B |
| Muted text | #465C70 |
| Borders | #718498 |
| Brand accent | #9C541A |
| Subtle accent surface | #F0DCC4 |
| Feedback / success | #176142 |
| Feedback / alert | #A31C39 |

Under Styles → Background select Subtle accent surface. Test native resets separately, then reapply and save. Owner confirmation and observations pending. These values are preview fixtures, not changes to approved theme defaults.

## Verification

Await owner save before wiring. Review saved palette and background independently and together, block overrides, buttons, text contrast, interaction states, cards, forms, dark surfaces, and responsive layouts. Record owner editor observations separately from browser evidence.
