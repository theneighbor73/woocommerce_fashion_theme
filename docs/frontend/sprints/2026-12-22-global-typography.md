# Global Styles typography wiring

The owner accepted the current global typography support after confirming that block-level typography customization works. No further global typography appearance groups are requested for this sprint. Permanent merchant and implementation guidance is reserved by parent #203 and will be filed after that reservation is released. This report remains until documentation closeout. PR #210 has not been authorized for merge.

## Goal and controls

Issue #209 implements saved Styles → Typography → Text metrics on ordinary body text, using Alice's body large token role. The test choice is 1.38rem, weight 600, line height 1.5 and letter spacing 0.04em. Default type metrics come from UI Tokens. Native block overrides and font family support remain in place.

## Implementation

Compare effective WordPress Global Styles with theme defaults. Emit sanitized CSS bridge variables only for changed Text metrics. The body large role consumes those variables. This keeps the default rendered metrics and gives saved Text settings effect on ordinary prose without changing compact label, price, control or editorial type roles.

## Review evidence

The isolated 8086 preview has its own database and uploads. Before saving, Contact rendered body text at 16px, weight 400, line height 24px and tracking 0.5px. After the authorized Site Editor save, WordPress generated 1.38rem, 600, 1.5 and 0.04em. Contact body and an ordinary paragraph computed at 22.08px, 600, 33.12px and 0.8832px. At 390px, Contact had no horizontal overflow and retained a distinct 57px heading. The saved choices remain active on 8086. The editor's native reset was confirmed in the #207 preview. Reset on 8086 is still unverified.

## Dependencies

This sprint owns assets/css/theme.css and inc/assets.php. The parent #203 issue retains theme.json and permanent guide reservations. Later typography heading and block mapping, layout and other supported styles should be sequenced after this CSS work is integrated into the parent branch. No merge authorization has been given.

## Card titles proof

The owner approved grouping product and blog card titles because their typography is shared. Registered a native core/post-title style named Card titles with style_data. It appears at Styles → Blocks & Elements → Title → Card titles. Alice's existing product and blog card CSS reads the saved style values while preserving the established 16px/500 defaults and saved template markup.

In the isolated 8086 preview, saved Medium (1.25rem) in Card titles. Shop and Blog card titles computed at 20px, while Contact's main title remained 57px. At 390px, Shop titles remained 20px and no horizontal page overflow occurred. Font family, style, weight, line height and tracking are bridged but have not each been exercised with distinct saved values. Native Size reset was saved in the 8086 editor; Shop card titles returned to 16px. Medium (1.25rem) was reapplied and saved for review. Local block overrides remain unverified for this group. The 1.25rem choice remains saved for review.

Further appearance groups in the approved plan require separate sequential wiring and verification. Theme switching has not yet been checked.

## Title variation list

The owner asked for all distinct Title appearances to be visible together in the native Styles panel. Under Blocks & Elements → Title, WordPress now lists Card titles, Page titles, Search result titles and Editorial titles. The panel presents registered styles as a list rather than a dropdown. The existing Card titles slug and saved choice were preserved.

Saved Page titles at 2.25rem: Cart's main title rendered at 36px, while Contact's editorial title stayed 57px and product cards retained their separate size. Saved Search result titles at 1.25rem: general search results rendered at 20px and had no horizontal overflow. Saved Editorial titles at 2.25rem: Contact's main title rendered at 36px without horizontal overflow. Card titles remains 1.25rem. All four choices now coexist in the isolated 8086 preview. Other typography attributes, resets for the three new controls, local block overrides, and theme switching remain unverified.

## Additional appearance controls

The owner reported missing controls for header navigation, supporting copy, eyebrow, card price and detail price. Registered native block style variations for Navigation, Paragraph and WooCommerce Product Price. The same saved style bridge used by Title variations now reads each variation's typography and passes changes to Alice's matching component selectors. Defaults remain the existing token roles, and the styles are scoped to their appearance groups.

| Global Styles path | Storefront targets | Saved size in isolated preview | Observed result |
| --- | --- | --- | --- |
| Blocks & Elements → Navigation → Header navigation | Header menu links and automatic product category links | 1rem | Homepage category link computed 16px; no horizontal overflow |
| Blocks & Elements → Paragraph → Supporting copy | Blog card excerpts and footer identity description | 1rem | Blog excerpt and footer description computed 16px; no horizontal overflow |
| Blocks & Elements → Paragraph → Eyebrow | Homepage and editorial story eyebrow labels | 1rem | Homepage eyebrow computed 16px; no horizontal overflow |
| Blocks & Elements → Product Price → Card price | Product card price on Shop, Home and related products | 1.9rem, changed during owner review | Visible Shop and Home prices computed 30.4px after the price-layer correction; no horizontal overflow at 390px |
| Blocks & Elements → Product Price → Detail price | Single product purchase price | 2.1rem, changed during owner review | Smart Pants detail price computed 33.6px; no horizontal overflow at 390px |

All five variations appeared in the Site Editor's Style Variations list. The values above remain saved in the isolated preview for owner review. Header navigation and Supporting copy line-height edits were reset through the editor, leaving only their saved size changes. Main merchant-authored menu links were absent from this preview, so their rendered typography was not directly checked; the same header rule covers those links. Other typography attributes, native size reset for these new controls, local block overrides and theme switching remain unverified.

Owner review caught an error in the first Card price check: the outer WooCommerce price wrapper computed the saved size, but the visible inner price retained WordPress's `has-small-font-size` preset at 13px because that preset is marked `!important`. The theme's card patterns carry that small preset. Added a narrow important override for the inner small-preset price only, excluding an inline font-size style. Shop and Home visible prices now compute the owner's saved 1.9rem (30.4px), including at 390px with no horizontal overflow. Detail price remains independently controlled. A merchant's explicit small-preset override on a card price is indistinguishable from the preset embedded in these theme patterns and will follow Card price; other preset choices and inline custom sizes are outside the override selector.

An existing shopper-facing defect was found while checking Eyebrow. The CSS uses the documented emphasized label-small weight token, but its definition is missing. Its default currently computes 400, while the design system specifies 700. This is tracked separately in [#211](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/211) and awaits release of the #209 `assets/css/theme.css` reservation. The saved Eyebrow size change above remains verified; default weight and saved weight effects need rechecking after that frontend correction.
