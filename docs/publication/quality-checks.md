# Alice publication quality checks

Checked on 2026-12-23 against dev `f89110991bd41f284f8715f69937a7fb184b3e64`. Results cover the configurations below. Publication approval and the remaining milestone tasks stay open.

## Release baseline

- The [dev Theme checks](https://github.com/theneighbor73/woocommerce_fashion_theme/actions/runs/51322885919) succeeded. Local PHP lint passed for 42 tracked PHP files and `theme.json` parsed successfully.
- The owner closed [#211](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/211) as completed. The current dev tree still lacks the emphasized label-small token. The homepage eyebrow computed to 400 in the preview. Saved style overrides were not independently ruled out. No explanation accompanied closure. Preserve the owner's closure and ask whether to reopen or explicitly defer this discrepancy before release.

## WordPress Theme Check

Ran the [Theme Check](https://wordpress.org/plugins/theme-check/) 20260901 check engine against the active theme in the isolated preview and again under the intended `alice-theme` directory on the minimum-version test site. Both returned failure.

- Required license and license URI headers are missing. A copyright notice was also requested. Resolve during publication metadata and licensing work.
- The checkout directory is `alice`, while the project specifies `alice-theme`. Theme Check derives `alice` from the theme name. The [WordPress.org Alice listing](https://wordpress.org/themes/alice/) already uses that name and slug. The [directory requirements](https://make.wordpress.org/themes/handbook/review/required/#language-internationalization) align the name-derived slug, folder and text domain. Obtain owner approval for a distinct public name and migration of saved identifiers before renaming.
- The check detects the `woocommerce` translation domain in calls intended to translate WooCommerce strings. Review those calls against directory requirements while preserving the intended translations.
- It recommends major/minor PHP and major WordPress header versions. Tags are absent. Confirm metadata against the tested versions during publication preparation.
- Large PNG warnings cover both desktop hero images, the screenshot and development evidence images. Review optimization and exclude development evidence from the eventual package. Theme Check also flags the shell command in `toolkit.md` as a WordPress spelling issue. Recheck the clean package when authorized.

No submission package was built for this check.

## Theme Unit Test

Imported the official [WordPress theme test data](https://github.com/WordPress/theme-test-data) into the isolated preview database and downloaded its media into the preview uploads. The first import skipped media, then a second import fetched attachments and reported existing posts. This is a representative fixture, with possible duplicate content.

Reviewed the long special-character title, formatted HTML and tables, image alignment, comments and empty content at 1280 and 375 pixels. The formatting page contained two tables, the image alignment page's images loaded after scrolling, and the tested pages had no horizontal overflow. The comments route rendered. Comment submission, password-protected content and every fixture page remain unverified.

## Accessibility

Used Chromium 141 with axe-core WCAG 2 A/AA, 2.1 A/AA and 2.2 AA rules on Home, Shop, Oxford Shirt, Cart, My Account and representative unit-test pages. Empty checkout redirected to Cart on the reference store. Tested desktop and narrow layouts. The first Tab reached the visible skip link on the narrow routes. On Home, 18 successive Tab presses showed visible focus and did not enter an aria-hidden ancestor. Opening the mini-cart with Enter focused Close, and Escape returned focus to its trigger. At 375 pixels, the account login fields had associated labels and a deliberately invalid test username produced an error message.

- The inactive product Reviews tab had 2.68:1 contrast. [#224](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/224) and [PR #225](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/225) restore full tab opacity. The separate preview passed the contrast check at both widths and keyboard activation selected Reviews. The owner accepted the rendered correction. Merge authorization and integration remain pending.
- Axe reported focusable content inside the closed WooCommerce mini-cart drawer and a required-children error in the native product variation selector. The closed drawer was absent from the sampled Tab sequence. Investigate the native markup and supported WooCommerce versions before choosing a theme correction.
- Automated checks and sampled keyboard interactions do not establish full WCAG 2.2 AA conformance. Screen-reader testing, complete form error handling, zoom and reflow at all required sizes, and broader browser coverage remain open.

## Compatibility and commerce

The reference preview ran WordPress 7.2, WooCommerce 11.3.2 and PHP 8.3.30. A separate fresh local site ran the documented minimum WordPress 7.1.4, WooCommerce 10.8.1 and PHP 8.3.30. Alice rendered general page content with WooCommerce absent and showed its admin notice. WooCommerce activated successfully. The minimum-version site rendered Shop, a test product, empty and populated block Cart and Checkout, classic shortcode Cart and Checkout, and My Account. A disposable customer signed in and reached the account dashboard with Orders, Downloads, Addresses and Account details links. No order was placed.

On the reference store, a simple product reached the populated block Cart and classic Checkout. The guest account form rendered. Payment processing, order placement, account registration, all account endpoints and physical devices were not tested. Firefox, Edge and Safari compatibility remain unverified.

## Provisional performance

Host was local WSL2 with Docker 28.4.0, using the isolated reference-store preview. The fixture contained 32 published products, the store's existing media and imported theme test media. Browser was headless Chromium 141 on Linux at 1280 × 800. Active plugins were WooCommerce, Query Monitor, FakerPress, PayPal for WooCommerce, WooCommerce PayPal Payments, UpdraftPlus, WebP Converter for Media and Premmerce Permalink Manager.

Three sequential navigations per route used the browser's LCP and layout-shift observers, sampled one second after load. Values below are individual observations in milliseconds for LCP and unitless for CLS. The cart held one test item.

| Route | LCP samples | CLS samples |
| --- | --- | --- |
| Home | 14000, 1392, 1664 | 0.014, 0.014, 0.014 |
| Shop | 912, 1368, 940 | 0.011, 0.011, 0.011 |
| Oxford Shirt | 1468, 1656, 1172 | 0, 0, 0 |
| Cart | 1104, 812, 1244 | 0.003, 0.003, 0.003 |
| Checkout | 920, 904, 872 | 0.136, 0, 0.136 |
| My Account | 876, 676, 1068 | 0, 0, 0 |

The first Home run had a 13.7-second response start. Checkout exceeded the 0.1 CLS target twice. A further three Checkout runs showed one 0.136 shift involving the native WooCommerce form and container, followed by two runs without shifts. Investigate this intermittent behavior and the Home outlier with a controlled repeat run before release. These local lab samples are provisional. Field Core Web Vitals, 75th-percentile results and INP remain unavailable.

## Reproduction

Run PHP lint on tracked PHP files and parse `theme.json`. Use an isolated test site for Theme Check and the WordPress XML import. Check both WooCommerce page types with a disposable product and customer, stopping before order submission. Use browser accessibility checks and keyboard navigation on the routes above. Repeat performance measurements with the same fixture, browser and plugin set after material changes.
