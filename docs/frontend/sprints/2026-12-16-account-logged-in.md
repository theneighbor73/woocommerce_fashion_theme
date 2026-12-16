# Logged-in My Account

Issue [#100](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/100)

## Direction

The owner supplied a clean, informative account reference and requested equally weighted navigation. Keep WooCommerce's native endpoints and use Alice typography, square controls, restrained dividers and clear selected navigation.

## Scope

Dashboard, orders and actions, addresses and editing, payment methods, account details and password fields. Preserve logged-out forms and native account behavior. Stack navigation above content on compact screens and wrap order information within the available content width.

## Review

[My Account preview](http://localhost:8083/my-account/) on branch `codex/100-account-logged-in`.

The live preview loaded the logged-out form and the account stylesheet from the assigned port. Playwright reviewed representative, locally inserted account markup at 390px, 1024px and 1280px. The review covered navigation, dashboard, orders, addresses, payment empty state and account fields. It caught and corrected grid placement from WooCommerce clearfix elements, narrow table alignment and account form row overlap. No document overflow was measured at 390px.

Authenticated endpoint rendering, live form submissions, saved payment methods, order actions and Site Editor behavior remain unverified. Owner review of the logged-in preview is pending.

## Address feedback

The owner requested short Edit buttons beside the relevant address headings. Use the shared secondary button appearance and retain native address destinations. The native Add action is shortened similarly for an unset address. A template-scoped translation filter limits the label change to the account address template.

Playwright reviewed representative address markup at 1024px and 390px. Both buttons measured 48px high and the compact layout had no document overflow. Authenticated rendering remains unverified.

## Follow-up feedback

Apply the shared inline prose-link treatment to account content links, separate order action buttons, and align billing and shipping sections in equal columns. Address headings use the plain information type role. The address grid suppresses WooCommerce clearfix pseudo-elements so they do not occupy grid cells.

Playwright checked representative native-class markup at 1280px and 390px. Address sections shared the same top edge and width, order actions had 16px spacing, and the compact order row remained within the viewport. Authenticated rendering remains unverified.

## Order action feedback

The account order list now retains only WooCommerce's native View action for each order. Payment and cancellation endpoints remain under WooCommerce's control.

## Button and alignment feedback

Merged the latest `dev` button guidance. Log out uses the secondary button treatment, Add payment method uses primary, and account form submissions follow the primary button states. Edit remains secondary. Account content starts at a consistent desktop inset aligned with the navigation labels, and table text aligns to the content edge.

Playwright checked representative payment, address, and account-detail markup at desktop and compact widths. The Log out focus state used the shared light-gold fill. Authenticated endpoint rendering remains unverified.
