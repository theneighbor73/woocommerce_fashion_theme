# Merchant button patterns

Issue [#126](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/126)

The owner requested portable Primary and Secondary button patterns for light and dark surfaces. Each pattern uses native Buttons and Button blocks with the existing Alice styles. Dark patterns include a dark Group with the existing inverse surface class. Merchants can edit the text and link and move the Group as a unit.

A temporary 404 template change displays the patterns for frontend review. It will be removed before integration. Site Editor insertion and editing remain unverified without an authenticated session.

## Review

[Preview](http://localhost:8084/merchant-button-pattern-preview/) displays the four patterns using a temporary 404 template. Branch `codex/126-merchant-button-patterns`. [Draft PR #127](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/127).

PHP lint and HTTP response inspection passed. Playwright could not open the browser because its profile was already in use. Visual states and responsive appearance remain unverified. The temporary preview template is excluded from the draft PR.
