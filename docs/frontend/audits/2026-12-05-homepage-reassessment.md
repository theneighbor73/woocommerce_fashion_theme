# Homepage UX/UI reassessment — 2026-12-05

**Scope:** Anonymous localhost homepage, shared header/footer, category menu, hero, collections, native products, editorial and recent posts. Native empty mini-cart and no-result search were sampled; purchases, account data and Site Editor were excluded.
**Method:** Pinned Playwright MCP 0.0.86 with visible isolated Chrome on Windows; DOM/computed styles, screenshots, pointer/keyboard and separate touch-emulation contexts. Five representative viewports plus breakpoint probes. This is a fresh agent review, not a replacement for prior owner approvals or physical-device testing.
**Specification:** [User Journeys](../../constraints/03-user-journeys.md), [UI Registry](../09.ui-registry.md), [UI Tokens](../08.ui-tokens.md), [Component Design System](../component-design-system.html), [Design Foundations](../design-system-reference.html), and [manual intended results/history](2026-12-05-manual-review-history.md).
**Evidence:** Local artifacts at C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05. Markdown reports are tracked; screenshots/raw logs must be shared separately for another checkout. Full-page stills contain sticky/hover capture artifacts; settled viewport and element captures take precedence.

## Summary

Four findings remain for owner decisions: two P2 presentation/usability findings and two P3 proposed refinements. Three findings (HOME-001, HOME-002 and HOME-003) have authorized CSS corrections and passed the rendered Playwright recheck; their status is Owner recheck. Initial observations and prior approvals remain recorded. No P1 findings were verified in this scope.

The accepted header composition, footer columns, native category hierarchy, product column counts and sale-badge suppression remain useful foundations. The implemented corrections restore the compact editorial stack, journal card track sizing and product-card information order. The dead footer destinations need an owner content/destination decision. Logo hit areas can grow without enlarging the accepted logo artwork.

## Prior acceptance and fresh strengths

The [historical report](2026-12-05-manual-review-history.md) preserves all 16 queue entries, including 11 owner manual approvals. Those approvals describe the owner's acceptance at the time. New findings below have their own evidence and pending status; none silently revokes that history.

- **Header composition:** All five representative captures retain one header row with left branding, flexible search and right utilities. Portrait shows the compact square hamburger. Current logo artwork remains 48px/64px at narrow phone sizes, 80px on tablet/short landscape, and 112px on desktop. I do not recommend another visual logo-size change from this evidence.
- **Footer appearance:** Three equal-width tracks at tablet, landscape and desktop; one stacked track on portrait phones. At desktop the computed tracks are approximately 406.93px each, with aligned group starts. Brand typography and left-aligned content retain the accepted appearance. Navigation failures below concern destinations.
- **Category menu:** Men hover shows Men's subtree; moving into its panel keeps it open. After transitions settle, switching to Women shows only Women's panel. Keyboard Escape closes both and retains trigger focus. Portrait drawer opens with 12 links, closes with Escape and returns focus to its summary.
- **Touch emulation:** At 768×1024 and 844×390, first tap opens without navigating; a later tap closes. Fresh rapid taps at approximately 65.5ms and 65.8ms intervals navigate to /men/. Physical-device verification remains pending.
- **Product columns:** One on portrait phones, two at tablet, four at expanded desktop/landscape. Sale badges are absent in the observed product fixtures; the sale price remains visible.
- **Navigation and recovery:** Homepage CTA reaches Shop; a product preview reaches Summer bucket hat. Back navigation returns. The first Tab reaches Skip to content; sampled controls have visible focus. Full keyboard/screen-reader conformance was not established.
- **Hero behavior:** Actual scrolling keeps the stage at the viewport top and changes the active slide around the later scroll samples. Reduced motion removes is-enhanced and yields a static relative stage, approximately 768px tall at 390×844. The large blank region in full-page stills is not evidence of a live scrolling gap.
- **Overflow:** No page-level horizontal overflow was measured in the sampled representative or boundary states. This does not establish correctness under text zoom or every data extreme.

## Coverage by viewport

| Requested viewport | Orientation/input | Actual recorded inner width | Observed checks |
|---|---|---:|---|
| 320×568 | Portrait / desktop pointer | 320px | Full-page and header captures, editorial/journal/footer element captures, DOM layout, product columns, overflow |
| 390×844 | Portrait / desktop pointer | 390px | Full-page and header captures, editorial/journal/footer element captures, DOM layout, product columns, overflow |
| 844×390 | Landscape / desktop pointer | 844px | Full-page and header captures, editorial/journal/footer element captures, DOM layout, product columns, overflow |
| 768×1024 | Portrait / desktop pointer | 768px | Full-page and header captures, editorial/journal/footer element captures, DOM layout, product columns, overflow |
| 1440×900 | Landscape / desktop pointer | 1440px | Full-page and header captures, editorial/journal/footer element captures, DOM layout, product columns, overflow |

Separate touch contexts used 768×1024 and 844×390 with hasTouch/isMobile enabled. These are emulations, not physical phones/tablets.

Boundary requests: 599/600/601 and 839/840/841px, all 900px tall. Native Chrome/Windows fractional scaling recorded rounded inner widths of 599/600/602 and 839/840/842px. At the nominal 599 and 839 samples none of the integer-bounded width-class queries matched; do not label those captures exact integer breakpoint passes. Header screenshots and DOM data preserve the observation. Fractional breakpoint continuity needs a dedicated check before declaring all boundary behavior verified.

## Rechecks of originating findings

<a id="home-001"></a>

### HOME-001 — Compact editorial image collapsed beside copy on phones

Origin/status/intended result: [HOME-001](2026-12-05-homepage-pilot.md#home-001). Fresh evidence: [phone editorial](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/390x844-editorial.png) and [DOM measurements](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-matrix-data.json).

Before the correction, at 390×844 the editorial inner container computed to flex, and the image was approximately 122px wide; at 320×568 it was approximately 83px. The pilot's earlier 113px measurement was a different scrollbar/layout state; both runs confirm the same side-by-side shrinkage. The authored compact grid rule in [front-page.css](../../../assets/css/front-page.css) did not produce a stacked rendered layout. The original proposed correction was to resolve the WordPress flex/grid cascade while retaining the native blocks and supplied 3:2 image; implementation is recorded below.

**Implementation:** Scoped the authored grid selector to the native editorial inner group and kept its compact single-column rule on that same group. This overrides the native flex layout without changing the pattern markup. **Rendered recheck:** PASS at 320×568 and 390×844: computed display is grid, the image fills the content width (272.8px and 343.2px respectively), and the copy follows it. The 390×844 screenshot was visually inspected: [editorial stack](C:/Users/theneighbor73/.codex/visualizations/alice-uxui-audits/homepage-fixes-390x844-editorial.png). **Status:** Owner recheck.

<a id="home-002"></a>

### HOME-002 — Journal cards collapsed within grid tracks

Origin/status/intended result: [HOME-002](2026-12-05-homepage-pilot.md#home-002). Fresh evidence: [desktop journal](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/1440x900-journal.png) and [DOM measurements](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-matrix-data.json).

Before the correction, at 1440×900 the three card widths were 64px inside the approximately 760px list, causing word-by-word title wrapping. At tablet they were also narrower than their available tracks (approximately 100px in this run). Compact cards filled their tracks. The original proposed correction was to override native is-flex-container/columns-* child width constraints within the scoped journal layout; implementation is recorded below.

**Implementation:** Reset the native Query Loop card width, maximum width and flex basis only within the homepage journal grid so each item fills its assigned track. **Rendered recheck:** PASS at 320×568 (one 272.8px card per row), 390×844 (one 343.2px card per row), 768×1024 (two 340.4px tracks), 844×390 and 1440×900 (three 232px tracks in the 760px list). The desktop screenshot was visually inspected; all three images and titles align as cards, without word-by-word title wrapping: [journal grid](C:/Users/theneighbor73/.codex/visualizations/alice-uxui-audits/homepage-fixes-1440x900-journal.png). **Status:** Owner recheck.

## New presentation and usability findings
<a id="home-003"></a>
### HOME-003 — Product prices render above the image

**Priority:** P2 · **Status:** Owner recheck · **Type:** Implementation mismatch
**Dimension:** Visual design / recognition / consistency
**Viewport / state:** 1440×900 landscape and both portrait phone captures; loaded product collection

**Intended result:** The accepted product-card design presents the image before its price/name information, with native price semantics retained.

**Observed evidence before correction:** The first card price had order:0 and y≈329px; its image has order:1 and y≈365px; its title has order:3. The actual price block has wp-block-woocommerce-product-price, while the ordering rule targets wc-block-components-product-price. The price therefore renders above the image despite the authored order:2 intent.

**Evidence:** [product-card-desktop.png](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/product-card-desktop.png); [fresh-verification-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-verification-data.json)

**Impact:** A price floats above its image and is easier to associate with the preceding card on a long phone page. The accepted card anatomy is not reflected in the current runtime.

**Correction applied:** The homepage-scoped ordering and information-spacing rules now target the rendered native price block while retaining native sale price semantics. Source: assets/css/front-page.css:132 and :198.

**Prior review relationship:** Fresh finding following HIST-008, the owner-approved product-card refinement. The prior approval remains historical.

**Review outcome:** The owner authorized correction of this finding.
**Implementation and recheck:** Updated the homepage-scoped order and price-style selectors to include the rendered .wp-block-woocommerce-product-price wrapper while retaining support for .wc-block-components-product-price. **Rendered recheck:** PASS at all five representative sizes (320×568, 390×844, 844×390, 768×1024 and 1440×900): computed order is image 1 → price 2 → title 3. The desktop screenshot was visually inspected: [product cards](C:/Users/theneighbor73/.codex/visualizations/alice-uxui-audits/homepage-fixes-1440x900-products.png). **Status:** Owner recheck.

<a id="home-004"></a>
### HOME-004 — Small logo artwork also has a short link hit area

**Priority:** P2 · **Status:** Needs clarification · **Type:** Project target-size mismatch
**Dimension:** Interaction design / accessibility
**Viewport / state:** 320×568, 390×844, 768×1024 and 1440×900; logo link

**Intended result:** Retain the approved smaller logo artwork while meeting Alice’s minimum 44×44px interactive target requirement.

**Observed evidence:** The real custom-logo-link measures 48×14.99px at 320px, 64×19.99px at 390px, 80×24.98px at tablet, and 112×34.98px at desktop. It has zero padding and no before/after generated hit-area content. Its visible focus outline follows the short artwork-height box.

**Evidence:** [portrait-logo-focus.png](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/portrait-logo-focus.png); [fresh-verification-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-verification-data.json)

**Impact:** The home link is harder to hit vertically, especially on phones. This is measured against Alice’s 44px rule, not a blanket WCAG failure claim; target-spacing exceptions were not assessed.

**Proposed correction:** Give the native logo link a vertically centered minimum 44px height while retaining the current image dimensions and avoiding overlap with the hamburger/search targets. Source: parts/header.html:3 and assets/css/site-header.css:36.

**Prior review relationship:** New hit-area finding following HIST-004/HIST-005; the accepted visual logo size is retained.

**Review outcome:** Awaiting owner implementation decision. This audit does not approve a correction.
**Implementation and recheck:** No frontend change made. Append correction and same-state verification here after implementation.

<a id="home-005"></a>
### HOME-005 — Three footer destinations lead to missing pages

**Priority:** P2 · **Status:** Needs clarification · **Type:** Usability/content integration defect
**Dimension:** Information architecture / trust / journey
**Viewport / state:** Footer links across all viewports; anonymous localhost GET and browser navigation

**Intended result:** Shipping, Returns and Terms links should reach the intended readable information pages.

**Observed evidence:** Both read-only requests and browser navigation return HTTP 404 with Page not found for /shipping/, /returns/ and /terms-and-conditions/. Home, Shop, About, Blog, Contact, Account and Privacy returned HTTP 200 in the request sample; their full content was not reviewed.

**Evidence:** [shipping-404.png](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/shipping-404.png); [returns-404.png](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/returns-404.png); [terms-and-conditions-404.png](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/terms-and-conditions-404.png); [fresh-verification-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-verification-data.json)

**Impact:** Customers following delivery/returns information or terms reach a dead end. This concerns content destinations even though the footer alignment was manually approved.

**Proposed correction:** Owner must supply or confirm the intended published local page destinations and content. Then correct native navigation links or publish approved pages through the authorized content workflow. Do not invent policies or create site data as a CSS fix. Source: parts/footer.html:32, :33 and :58.

**Prior review relationship:** New navigation finding following HIST-013/HIST-014/HIST-015 footer appearance approvals.

**Review outcome:** Awaiting owner implementation decision. This audit does not approve a correction.
**Implementation and recheck:** No frontend change made. Append correction and same-state verification here after implementation.

## Proposed visual and navigation refinements

These are recommendations for owner consideration, not newly proven accessibility failures.

<a id="home-006"></a>
### HOME-006 — Align the hero title with its overlay copy

**Priority:** P3 · **Status:** Needs clarification · **Type:** Proposed visual refinement
**Dimension:** Visual hierarchy / alignment
**Viewport / state:** 1440×900 landscape; bottom-left hero overlay

**Intended result:** Make the selected bottom-left overlay read as one intentional text/action group.

**Observed evidence:** Eyebrow, description and action start at x=32px; the heading starts at x≈145.68px, with margin-left≈113.68px within the same 608px overlay. Its constrained width is approximately 381px.

**Evidence:** [1440x900-top.png](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/1440x900-top.png); [fresh-verification-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-verification-data.json)

**Impact:** The title’s inset weakens the shared left edge and makes the group feel less coherent. The copy remains readable; this is a polish recommendation.

**Proposed correction:** For the left-aligned overlay variation, remove the constrained-layout auto horizontal margins on the title while retaining its measure, typography and all six approved overlay positions. Recheck right/center variants before shipping. Source: assets/css/editorial-hero-image-gallery.css:113.

**Prior review relationship:** Fresh refinement for the selected hero composition; other overlay variants were not audited.

**Review outcome:** Awaiting owner implementation decision. This audit does not approve a correction.
**Implementation and recheck:** No frontend change made. Append correction and same-state verification here after implementation.

<a id="home-007"></a>
### HOME-007 — Consider matching portrait keyboard order to the visual grouping

**Priority:** P3 · **Status:** Needs clarification · **Type:** Proposed navigation refinement
**Dimension:** Interaction design / cognitive consistency
**Viewport / state:** 390×844 portrait; Tab navigation from a fresh homepage load

**Intended result:** Let keyboard travel follow the visible compact row: hamburger, logo, search and utilities.

**Observed evidence:** After Skip to content, Tab visits logo → search input → search button → category summary → account → cart. Visually the summary is first, left of the logo. Sampled focus outlines are visible.

**Evidence:** [390x844-header.png](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/390x844-header.png); [fresh-interactions-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-interactions-data.json)

**Impact:** Focus jumps back left after search. All sampled controls remain reachable, so this is an ordering refinement rather than proof of a WCAG focus-order failure.

**Proposed correction:** Consider arranging native header/disclosure markup so its meaningful keyboard order follows portrait composition, retaining category data and interactions. Avoid positive tabindex. Verify desktop order and all disclosure behavior if approved. Source: parts/header.html:3.

**Prior review relationship:** New refinement following HIST-005 compact composition acceptance; prior approval remains intact.

**Review outcome:** Awaiting owner implementation decision. This audit does not approve a correction.
**Implementation and recheck:** No frontend change made. Append correction and same-state verification here after implementation.

## Evidence quality and checks not promoted to findings

- Full-page screenshots can trigger hover/transition artifacts and cannot faithfully depict a sticky scroll sequence. Settled menu captures show one subtree at a time; immediate transition samples showing both were excluded.
- Header hide/reveal was exercised: scrolling down hides it and scrolling up reveals it. Captures were repeated after waiting for the header to reach its top position. Subpixel positions during animation are not spacing defects.
- Initial rapid-tap logging was interrupted by navigation. A separate run recorded real touch pointer intervals and awaited the destination; only that settled result supports the rapid-tap conclusion.
- Local fixture identity and pet-related journal content were noted without inventing merchant copy or changing content.
- No exact text-over-image contrast pass is claimed. The hero imagery changes and requires separate contrast sampling.
- Fractional breakpoint-class gaps are recorded in coverage, not presented as a verified device-wide failure. The nominal integer boundary requests did not all resolve to exact CSS integers.

## Thirteen-dimension coverage

| Dimension | Observed | Not verified / not applicable |
|---|---|---|
| Usability | Main navigation, CTA, drawer, recovery via Escape/Back | All controls, full shopping tasks |
| Accessibility | Logo bounds, sampled focus sequence/outline, overflow | Full traversal, screen reader, exact contrast, 200% text zoom |
| Visual design | Five viewport layouts, header/footer, cards and overlay alignment | All saved customizations and alternate hero overlays |
| Content/language | English UI labels and local fixture identity/content | Production copy/policy accuracy |
| States/data | Loaded anonymous page; native empty cart and no-result search sampled | Loading/degraded/error injection, zero/one/many fixture variants |
| Responsive | Five representative sizes; boundary headers/DOM; touch contexts | Physical devices, Safari/WebKit, font scaling and safe-area devices |
| Information architecture | Header/footer links and destination status | Full destination content and all taxonomy paths |
| Interaction | Hover bridge, subtree switching, focus/Escape, tap timing | Every category, all assistive technology and gesture combinations |
| Journey | Home → Shop → Back; Home → product → Back | Variation selection, cart modification, checkout/purchase |
| Cognitive load | Grouping and focus/visual relationship | User study or measured discoverability timing |
| Trust | Three confirmed missing policy/information destinations | Merchant policy correctness, production trust signals |
| Error/recovery | 404s, search no-results and empty cart feedback, Escape/Back | Transaction validation, offline and server failure recovery |
| Performance perception | Active hero changes and static reduced-motion fallback | Field vitals, lab performance scores or timing guarantees |

## Recommended next work

1. Owner-review the rendered recheck for HOME-001, HOME-002 and HOME-003; keep them at Owner recheck until accepted. Physical-device verification remains pending.
2. Confirm the intended destinations/content for HOME-005.
3. Decide whether to implement HOME-004; consider HOME-006 and HOME-007 as optional refinements.

Shared shell and homepage remain Building. Site Editor review is deferred. No permanent test suite was added. The rendered recheck used a visible isolated Chrome session through Playwright MCP at localhost:8080. The refreshed minified front-page stylesheet returned HTTP 200; the browser console had zero errors.

## Raw run records

- [fresh-matrix-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-matrix-data.json)
- [fresh-interactions-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-interactions-data.json)
- [fresh-verification-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-verification-data.json)
- [fresh-states-data.json](C:/Users/theneighbor73/.codex/visualizations/2026/12/04/01a23f97-1f07-7e10-bcfa-278e4f705abc/alice-reassessment-2026-12-05/fresh-states-data.json)
- [Playwright implementation recheck data](C:/Users/theneighbor73/.codex/visualizations/alice-uxui-audits/homepage-fixes-playwright-recheck.json)
- [390×844 editorial screenshot](C:/Users/theneighbor73/.codex/visualizations/alice-uxui-audits/homepage-fixes-390x844-editorial.png)
- [1440×900 journal screenshot](C:/Users/theneighbor73/.codex/visualizations/alice-uxui-audits/homepage-fixes-1440x900-journal.png)
- [1440×900 product screenshot](C:/Users/theneighbor73/.codex/visualizations/alice-uxui-audits/homepage-fixes-1440x900-products.png)
