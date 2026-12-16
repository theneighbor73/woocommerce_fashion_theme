# My Account form switch

**State:** Owner review · [Issue #96](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/96)

## Scope

When registration is enabled, My Account currently displays login and registration together. Show one native WooCommerce form at a time using a Log in / Sign up switch on the same URL. Preserve the accepted login form styling from #94. WooCommerce continues to process submissions and password reset.

The account guidance covers the login form but does not specify registration presentation. The switch follows the existing [Tabs guidance](../component-design-system.html#tabs) and the product information tabs on the single product page. The draft gives registration fields and the action the existing Alice form styling.

The owner requested the shared tab appearance after reviewing the first draft. The switch now uses text sized to its content, muted inactive text, and a dark underline on the selected choice.

## Rendered review

[My Account preview](http://localhost:8083/my-account/) · branch `codex/96-account-form-switch`

- At 390px, both views display one form without horizontal overflow. The login field, button, remember-me and reset styles remain in place.
- At 1024px, the form column remains 24rem wide with no horizontal overflow.
- Selecting Sign up reveals the native registration form. Arrow Left returns to Log in with focus on its radio control.
- Registration submission, server error recovery and authenticated account screens remain unverified because the preview shares store data. The signup selection is retained when WooCommerce redisplays a registration POST.
- Site Editor behavior remains unverified.

## Outcome

Awaiting owner feedback on the switch and registration presentation. File accepted decisions in permanent guidance at closeout.
