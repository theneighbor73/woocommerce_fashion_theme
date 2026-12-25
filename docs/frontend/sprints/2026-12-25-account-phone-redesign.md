# My Account phone redesign — temporary sprint record

**State:** Owner review. Owner delegated phone design and requested feedback after all account views are ready.  
**Scope:** Logged-in My Account dashboard, orders, addresses, payment methods, account details, and stock notifications at phone portrait and landscape widths. Include endpoint subviews (order/address/payment form) where available, navigation and empty states, and a proportionate iPad transition audit. Desktop is the reference and should remain visually stable. Logged-out sign-in is a nearby regression check.  
**Problem:** Current phone navigation is a wrapping multirow link strip. It consumes vertical space and weakens the current section hierarchy. Endpoint content also needs per-view narrow-width review; no per-view defect is assumed before rendering.

## Direction

Desktop reference: native WooCommerce side navigation aligns to the account content and distinguishes the current destination with a rule and subtle surface. The user wants this information and behavior retained at phone widths.

Research: [Baymard account-dashboard examples](https://baymard.com/ecommerce-design-examples/58-account-dashboard) describe account visitors as task oriented, making clear destination labels useful. [WooCommerce’s native navigation template](https://woocommerce.github.io/code-reference/files/woocommerce-templates-myaccount-navigation.html) exposes endpoint labels and active state; the mobile treatment can use the same APIs without replacing account behavior.

- **Direction A, compact section switcher:** A single full-width native disclosure above the endpoint content shows the current section name, then opens a vertical list of all destinations. Keep Log out as a separated action. Use Alice's restrained borders, surface, typography, and existing active marker. This lets content start promptly and keeps a labeled route switcher on every view.
- **Direction B, stacked destination index:** Keep all six destinations visible in two or three rows of compact tiles above every endpoint. This makes destinations immediately visible but repeats a large navigation block before short account tasks on a phone.

**Chosen direction:** A. The owner's instruction delegates the phone design and asks for feedback on the completed result. Use native `<details>` for the phone disclosure and native WooCommerce endpoint URLs/current-state helpers. Keep the existing side rail on desktop and retain all source information. No new media or design-rule exception is needed.

**Planned checks:** Dashboard, orders, addresses, payment methods, account details, stock notifications, and available subviews at 320–430px portrait and 568–844px landscape; 768–1024px iPad transition; desktop reference; keyboard focus/disclosure state; horizontal overflow; field labels and actions; logged-out form regression.

## Rendered review

Dedicated preview: [My Account](http://localhost:8085/my-account/) · [Draft PR #249](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/249) · branch `codex/247-account-phone-redesign`. Direct Playwright MCP encountered shared-profile contention; the approved isolated bridge launched Chromium and completed the rendered checks. No personal account contents or credentials are stored in this report.

- **Desktop reference, 1440px:** WooCommerce's native side rail and content grid remain visible. The mobile disclosure is hidden. The dashboard is unchanged.
- **Dashboard:** The current section appears above the native greeting and task links. Compact and expanded nav states were reviewed at 390px. Enter on the focused summary opened the disclosure; all six links and Log out were visible. Clicking Orders navigated to its native endpoint, updated the current label, and reset the disclosure to closed.
- **Orders:** At 390px, the email-confirmation prompt and empty-orders guidance retained their text and actions. The test account has no orders, so populated rows and order-detail content were unavailable for live review.
- **Addresses:** At 390px, billing and shipping cards stack. WooCommerce clearfix pseudo-elements had shifted both headings away from the card edge; hiding them and clearing the native action margin aligned headings at 16px and actions at 273px. Both native address edit forms were checked at 390px, including labels, select controls, and Save address actions. No changes were submitted.
- **Payment methods:** The empty state and native Add payment method action remain visible at 390px. The payment form's PayPal controls and vector images render within the content column; the logo source is 124×33 CSS pixels for a 109×29 box, and the SVG illustration is 102×52 for a 110×56 box. SVG rendering remains sharp. No payment submission was attempted. Saved-method rows were unavailable.
- **Account details:** Native name, email, password, visibility controls, and Save changes action reflow into one column at 390px and 320px. No changes were submitted.
- **Stock notifications:** Empty state and Browse products action fit at 390px. A populated notification table was unavailable on this test account.
- **Responsive sweep:** All six configured routes had no horizontal document overflow at 390×844, 568×320, 844×390, 768×1024, and 1024×768. At 568px and 844px landscape, the shortened account top spacing brought the first content above the viewport bottom. iPad portrait and landscape retain the side rail and readable content. At 768px, the account detail form stays in one column as its content column narrows.
- **Logged-out regression:** At 390px, the existing login and signup switch and login form remain centered and readable, with no horizontal overflow. New mobile account navigation does not render while logged out.

The shared header's search field compresses enough to truncate its placeholder at 320px. This belongs to the shared shell and is tracked separately in [#248](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/248). The tracker still lists a #241 reservation for `assets/css/site-header.css`, although #241 and its PR are now closed/merged; the next sprint must recheck live ownership before editing. The account content itself had no overflow at 320px.

## Outcome

Draft ready for owner review. After acceptance, file the mobile account navigation and address alignment rules in permanent guidance, remove this temporary report, then seek separate merge authorization. Populated orders, saved payment methods, and stock notifications remain unverified because the disposable account has no such data.
