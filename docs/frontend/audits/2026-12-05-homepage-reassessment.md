# Homepage UX/UI reassessment — 2026-12-05

**Scope:** Anonymous localhost homepage, shared header/footer, category menu, hero, collections, native products, editorial and recent posts. Native empty mini-cart and no-result search were sampled; purchases, account data and Site Editor were excluded.
**Method:** Pinned Playwright MCP 0.0.86 with visible isolated Chrome on Windows; DOM/computed styles, screenshots, pointer/keyboard and separate touch-emulation contexts. Five representative viewports plus breakpoint probes. This is a fresh agent review, not a replacement for prior owner approvals or physical-device testing.
**Specification:** [User Journeys](../../constraints/03-user-journeys.md), [UI Registry](../09.ui-registry.md), [UI Tokens](../08.ui-tokens.md), [Component Design System](../component-design-system.html), [Design Foundations](../design-system-reference.html), and [manual intended results/history](2026-12-05-manual-review-history.md).
**Evidence:** Screenshots are tracked in `screenshots/2026-12-05-homepage-reassessment/`; raw logs are tracked in `logs/2026-12-05-homepage-reassessment/`. Full-page stills contain sticky/hover capture artifacts; settled viewport and element captures take precedence.

## Summary

HOME-001, HOME-004 and HOME-006 have passing rendered rechecks and owner acceptance. HOME-002 and HOME-003 have passing rendered rechecks and remain at Owner recheck. HOME-005 is resolved as merchant-editable footer placeholders. HOME-007 was rejected by the owner because phone keyboard-order refinement does not match the intended touch-first phone use. No P1 findings were verified in this scope.

The accepted header composition, footer columns, native category hierarchy, product column counts and sale-badge suppression remain useful foundations. The implemented corrections restore the compact editorial stack, journal card track sizing, product-card information order, logo hit-area height and left-aligned hero title. HOME-005's editable footer destinations are resolved; Site Editor review and physical-device verification remain outstanding.

A later UI Visual Composition skill test identified HOME-008, a P2 issue with the relative scale of the four desktop homepage sections. Live measurements at 1440px and 1920px supported a temporary 70rem preview; a tablet-width review identified HOME-009. The owner accepted both directions on 2026-12-05, and both corrections are implemented. A portrait-phone screenshot exposed HOME-010 in the collection grid, and a 768px review found the same stranded final card in Recent Posts. The owner directed a reusable item-count rule and approved implementing it across both grids.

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

Origin/status/intended result: [HOME-001](2026-12-05-homepage-pilot.md#home-001). Fresh evidence: [phone editorial](screenshots/2026-12-05-homepage-reassessment/390x844-editorial.png) and [DOM measurements](logs/2026-12-05-homepage-reassessment/fresh-matrix-data.json).

Before the correction, at 390×844 the editorial inner container computed to flex, and the image was approximately 122px wide; at 320×568 it was approximately 83px. The pilot's earlier 113px measurement was a different scrollbar/layout state; both runs confirm the same side-by-side shrinkage. The authored compact grid rule in [front-page.css](../../../assets/css/front-page.css) did not produce a stacked rendered layout. The original proposed correction was to resolve the WordPress flex/grid cascade while retaining the native blocks and supplied 3:2 image; implementation is recorded below.

**Implementation:** Scoped the authored grid selector to the native editorial inner group and kept its compact single-column rule on that same group. This overrides the native flex layout without changing the pattern markup. **Rendered recheck:** PASS at 320×568 and 390×844: computed display is grid, the image fills the content width (272.8px and 343.2px respectively), and the copy follows it. The 390×844 screenshot was visually inspected: [editorial stack](screenshots/2026-12-05-homepage-fixes/homepage-fixes-390x844-editorial.png). **Status:** Reviewed; owner accepted.

<a id="home-002"></a>

### HOME-002 — Journal cards collapsed within grid tracks

Origin/status/intended result: [HOME-002](2026-12-05-homepage-pilot.md#home-002). Fresh evidence: [desktop journal](screenshots/2026-12-05-homepage-reassessment/1440x900-journal.png) and [DOM measurements](logs/2026-12-05-homepage-reassessment/fresh-matrix-data.json).

Before the correction, at 1440×900 the three card widths were 64px inside the approximately 760px list, causing word-by-word title wrapping. At tablet they were also narrower than their available tracks (approximately 100px in this run). Compact cards filled their tracks. The original proposed correction was to override native is-flex-container/columns-* child width constraints within the scoped journal layout; implementation is recorded below.

**Implementation:** Reset the native Query Loop card width, maximum width and flex basis only within the homepage journal grid so each item fills its assigned track. **Rendered recheck:** PASS at 320×568 (one 272.8px card per row), 390×844 (one 343.2px card per row), 768×1024 (two 340.4px tracks), 844×390 and 1440×900 (three 232px tracks in the 760px list). The desktop screenshot was visually inspected; all three images and titles align as cards, without word-by-word title wrapping: [journal grid](screenshots/2026-12-05-homepage-fixes/homepage-fixes-1440x900-journal.png). **Status:** Owner recheck.

## New presentation and usability findings
<a id="home-003"></a>
### HOME-003 — Product prices render above the image

**Priority:** P2 · **Status:** Owner recheck · **Type:** Implementation mismatch
**Dimension:** Visual design / recognition / consistency
**Viewport / state:** 1440×900 landscape and both portrait phone captures; loaded product collection

**Intended result:** The accepted product-card design presents the image before its price/name information, with native price semantics retained.

**Observed evidence before correction:** The first card price had order:0 and y≈329px; its image has order:1 and y≈365px; its title has order:3. The actual price block has wp-block-woocommerce-product-price, while the ordering rule targets wc-block-components-product-price. The price therefore renders above the image despite the authored order:2 intent.

**Evidence:** [product-card-desktop.png](screenshots/2026-12-05-homepage-reassessment/product-card-desktop.png); [fresh-verification-data.json](logs/2026-12-05-homepage-reassessment/fresh-verification-data.json)

**Impact:** A price floats above its image and is easier to associate with the preceding card on a long phone page. The accepted card anatomy is not reflected in the current runtime.

**Correction applied:** The homepage-scoped ordering and information-spacing rules now target the rendered native price block while retaining native sale price semantics. Source: assets/css/front-page.css:132 and :198.

**Prior review relationship:** Fresh finding following HIST-008, the owner-approved product-card refinement. The prior approval remains historical.

**Review outcome:** The owner authorized correction of this finding.
**Implementation and recheck:** Updated the homepage-scoped order and price-style selectors to include the rendered .wp-block-woocommerce-product-price wrapper while retaining support for .wc-block-components-product-price. **Rendered recheck:** PASS at all five representative sizes (320×568, 390×844, 844×390, 768×1024 and 1440×900): computed order is image 1 → price 2 → title 3. The desktop screenshot was visually inspected: [product cards](screenshots/2026-12-05-homepage-fixes/homepage-fixes-1440x900-products.png). **Status:** Owner recheck.

<a id="home-004"></a>
### HOME-004 — Small logo artwork also has a short link hit area

**Priority:** P2 · **Status:** Reviewed · **Type:** Project target-size mismatch
**Dimension:** Interaction design / accessibility
**Viewport / state:** 320×568, 390×844, 768×1024 and 1440×900; logo link

**Intended result:** Retain the approved smaller logo artwork while meeting Alice’s minimum 44×44px interactive target requirement.

**Observed evidence:** The real custom-logo-link measures 48×14.99px at 320px, 64×19.99px at 390px, 80×24.98px at tablet, and 112×34.98px at desktop. It has zero padding and no before/after generated hit-area content. Its visible focus outline follows the short artwork-height box.

**Evidence:** [portrait-logo-focus.png](screenshots/2026-12-05-homepage-reassessment/portrait-logo-focus.png); [fresh-verification-data.json](logs/2026-12-05-homepage-reassessment/fresh-verification-data.json)

**Impact:** The home link is harder to hit vertically, especially on phones. This is measured against Alice’s 44px rule, not a blanket WCAG failure claim; target-spacing exceptions were not assessed.

**Proposed correction:** Give the native logo link a vertically centered minimum 44px height while retaining the current image dimensions and avoiding overlap with the hamburger/search targets. Source: parts/header.html:3 and assets/css/site-header.css:36.

**Prior review relationship:** New hit-area finding following HIST-004/HIST-005; the accepted visual logo size is retained.

**Review outcome:** The owner authorized the correction while adding the CSS change.
**Implementation:** The native custom-logo link uses an inline-flex box with the approved minimum target height token and vertical centering; the logo image dimensions remain unchanged. Source: [site-header.css](../../../assets/css/site-header.css).
**Rendered recheck:** PASS at 320×568, 390×844, 768×1024 and 1440×900. The link measures 44px high at all four sizes; the artwork remains 48×14.98px, 64×19.98px, 80×24.98px and 112×34.97px respectively. The smallest observed adjacent gap is 2px at 320px; no overlap was observed. Keyboard Tab focus at 1440×900 shows a 2px outline with 3px offset around the full 112×44px link. Screenshots: [320×568](screenshots/2026-12-05-homepage-reassessment/home-320x568.png), [390×844](screenshots/2026-12-05-homepage-reassessment/home-390x844.png), [768×1024](screenshots/2026-12-05-homepage-reassessment/home-768x1024.png), [1440×900](screenshots/2026-12-05-homepage-reassessment/home-1440x900.png), and [keyboard focus](screenshots/2026-12-05-homepage-reassessment/1440x900-home-004-focus-recheck.png). Measurements: [implementation recheck data](logs/2026-12-05-homepage-reassessment/homepage-fixes-implementation-recheck.json).
**Owner review:** Accepted on 2026-12-05.
**Status:** Reviewed.

<a id="home-005"></a>
### HOME-005 — Footer policy links are merchant-editable placeholders

**Priority:** P2 · **Status:** Reviewed · **Type:** Merchant-editable content placeholders
**Dimension:** Information architecture / trust / journey
**Viewport / state:** Footer links across all viewports; anonymous localhost GET and browser navigation

**Intended result:** Footer links provide a visual representation that merchants can edit to match their published policy destinations.

**Observed evidence:** Both read-only requests and browser navigation return HTTP 404 with Page not found for /shipping/, /returns/ and /terms-and-conditions/. Home, Shop, About, Blog, Contact, Account and Privacy returned HTTP 200 in the request sample; their full content was not reviewed.

**Evidence:** [shipping-404.png](screenshots/2026-12-05-homepage-reassessment/shipping-404.png); [returns-404.png](screenshots/2026-12-05-homepage-reassessment/returns-404.png); [terms-and-conditions-404.png](screenshots/2026-12-05-homepage-reassessment/terms-and-conditions-404.png); [fresh-verification-data.json](logs/2026-12-05-homepage-reassessment/fresh-verification-data.json)

**Impact:** Seed footer policy links may not resolve until the merchant publishes or supplies the matching content. The owner confirmed these links are placeholders that merchants can edit, and asked to retain the known `/terms` destination for Terms.

**Resolution:** Synced the theme footer to the saved Customer care links (Shipping & Returns → `/refund_returns/`, Contact → `/contact/`, Account → `/my-account/`) and Legal links (Privacy policy → `/privacy-policy/`), and set Terms to the owner-specified `/terms`. These are native editable navigation links; no policy content was invented. Source: parts/footer.html.

**Prior review relationship:** New navigation finding following HIST-013/HIST-014/HIST-015 footer appearance approvals.

**Review outcome:** Owner accepted the placeholder behavior and approved the link destinations. **Status:** Reviewed; no longer treated as a theme defect.

## Proposed visual and navigation refinements

These are recommendations for owner consideration, not newly proven accessibility failures.

<a id="home-006"></a>
### HOME-006 — Align the hero title with its overlay copy

**Priority:** P3 · **Status:** Reviewed · **Type:** Proposed visual refinement
**Dimension:** Visual hierarchy / alignment
**Viewport / state:** 1440×900 landscape; bottom-left hero overlay

**Intended result:** Make the selected bottom-left overlay read as one intentional text/action group.

**Observed evidence:** Eyebrow, description and action start at x=32px; the heading starts at x≈145.68px, with margin-left≈113.68px within the same 608px overlay. Its constrained width is approximately 381px.

**Evidence:** [1440x900-top.png](screenshots/2026-12-05-homepage-reassessment/1440x900-top.png); [fresh-verification-data.json](logs/2026-12-05-homepage-reassessment/fresh-verification-data.json)

**Impact:** The title’s inset weakens the shared left edge and makes the group feel less coherent. The copy remains readable; this is a polish recommendation.

**Proposed correction:** For the left-aligned overlay variation, remove the constrained-layout auto horizontal margins on the title while retaining its measure, typography and all six approved overlay positions. Recheck right/center variants before shipping. Source: assets/css/editorial-hero-image-gallery.css:113.

**Prior review relationship:** Fresh refinement for the selected hero composition; other overlay variants were not audited.

**Review outcome:** The owner authorized the correction while adding the CSS change.
**Implementation:** The selected homepage style is applied to the hero root as `is-style-hero-overlay-bottom-left`, rather than as an `--left` modifier on the overlay. The title rule now targets that root style and explicitly overrides WordPress constrained-layout auto margins; its 14ch measure and typography remain unchanged. Other overlay styles are not targeted. Source: [editorial-hero-image-gallery.css](../../../assets/css/editorial-hero-image-gallery.css).
**Rendered recheck:** PASS at 1440×900. The title's left edge now aligns with the overlay copy at x=32px, its margin-left is 0px and its width remains 380.64px. Temporary rendered class switches to center-left, center-right and bottom-right retained their prior 113.67px title margin and width, confirming those variants are unaffected. Screenshot: [1440×900 hero recheck](screenshots/2026-12-05-homepage-reassessment/1440x900-home-006-recheck.png). Measurements: [implementation recheck data](logs/2026-12-05-homepage-reassessment/homepage-fixes-implementation-recheck.json).
**Owner review:** Accepted on 2026-12-05.
**Status:** Reviewed.

<a id="home-007"></a>
### HOME-007 — Consider matching portrait keyboard order to the visual grouping

**Priority:** P3 · **Status:** Needs clarification · **Type:** Proposed navigation refinement
**Dimension:** Interaction design / cognitive consistency
**Viewport / state:** 390×844 portrait; Tab navigation from a fresh homepage load

**Intended result:** Let keyboard travel follow the visible compact row: hamburger, logo, search and utilities.

**Observed evidence:** After Skip to content, Tab visits logo → search input → search button → category summary → account → cart. Visually the summary is first, left of the logo. Sampled focus outlines are visible.

**Evidence:** [390x844-header.png](screenshots/2026-12-05-homepage-reassessment/390x844-header.png); [fresh-interactions-data.json](logs/2026-12-05-homepage-reassessment/fresh-interactions-data.json)

**Impact:** Focus jumps back left after search. All sampled controls remain reachable, so this is an ordering refinement rather than proof of a WCAG focus-order failure.

**Proposed correction:** Consider arranging native header/disclosure markup so its meaningful keyboard order follows portrait composition, retaining category data and interactions. Avoid positive tabindex. Verify desktop order and all disclosure behavior if approved. Source: parts/header.html:3.

**Prior review relationship:** New refinement following HIST-005 compact composition acceptance; prior approval remains intact.

**Review outcome:** Awaiting owner implementation decision. This audit does not approve a correction.
**Implementation and recheck:** No frontend change made. Append correction and same-state verification here after implementation.

<a id="home-008"></a>
### HOME-008 — Balance the four desktop homepage sections as one composition

**Priority:** P2 · **Status:** Owner recheck · **Type:** Visual composition correction
**Dimension:** Visual hierarchy / grouping and layout / imagery
**Viewport / state:** Loaded homepage at 1440×900 and 1920×1080; 768×1024 and 390×844 used for responsive checks. Live Playwright MCP, desktop pointer.

**Intended result:** The collection, product, brand/editorial, and journal sections should have a deliberate page-level rhythm. The editorial feature may lead, while the other image-led sections should remain substantial enough to be read as peers on a desktop viewport.

**Observed evidence:** In the live 1440px render, each section's outer inner group is 1360px wide, but WordPress's constrained child layout limits the collection, product and journal content to 760px. The collection and journal images are 232px wide; the four product images are 166px wide. The authored editorial grid uses all 1360px, with a 768×512px image and 512px copy column. The same 760px-versus-1360px split persists at 1920px. The editorial section is therefore about 1.8 times the width of its neighbors. This is a page-composition issue, not an accessibility failure or a demand for equal-sized cards.

**Live evidence:** [Collection](screenshots/2026-12-05-homepage-composition-live/1440-collection.png), [products](screenshots/2026-12-05-homepage-composition-live/1440-products.png), [editorial](screenshots/2026-12-05-homepage-composition-live/1440-editorial.png), [journal](screenshots/2026-12-05-homepage-composition-live/1440-journal.png), and [1440px measurements](logs/2026-12-05-homepage-composition-live/1440-metrics.json). [1920px product](screenshots/2026-12-05-homepage-composition-live/1920-products.png), [editorial](screenshots/2026-12-05-homepage-composition-live/1920-editorial.png), and [measurements](logs/2026-12-05-homepage-composition-live/1920-metrics.json) confirm the wide-view behavior. The earlier archived run measured the editorial image at ≈877×584px; that is not the current live size and is superseded by the 768×512px measurement here.

**Impact:** The editorial image becomes the only substantial image-led section after the hero. The collection, product and journal sections read as small islands in a wide viewport, reducing the apparent importance of shopping and recent content. The visual jump is especially strong between the 760px product grid and the following 1360px editorial grid.

**Design proposal and browser preview:** Use a shared media-section width of about 70rem (1120px) at expanded widths for collection, product, journal and editorial content, while keeping prose at its independent readable measure. A temporary browser-only style rendered this proposal at 1440px: collection and journal images grew from 232px to 352px, product images from 166px to 256px, and the editorial image narrowed from 768px to 624px. The four sections read more evenly in the inspected [collection](screenshots/2026-12-05-homepage-composition-live/1440-collection-preview.png), [product](screenshots/2026-12-05-homepage-composition-live/1440-products-preview.png), [editorial](screenshots/2026-12-05-homepage-composition-live/1440-editorial-preview.png), and [journal](screenshots/2026-12-05-homepage-composition-live/1440-journal-preview.png) captures. [Baseline](logs/2026-12-05-homepage-composition-live/1440-metrics.json) and [preview](logs/2026-12-05-homepage-composition-live/1440-preview-metrics.json) measurements show no page-level horizontal overflow. The preview also measured 1120px at 1920px and left the 768px and 390px layouts unchanged; compare the [1920px](logs/2026-12-05-homepage-composition-live/1920-preview-metrics.json), [768px](logs/2026-12-05-homepage-composition-live/768-preview-metrics.json), and [390px](logs/2026-12-05-homepage-composition-live/390-preview-metrics.json) logs with their baseline counterparts. The preview style was removed after capture. This is directional evidence, not a production implementation or a check of merchant-customized content and image quality.

**Approved implementation direction:** Scope a homepage media-width rule to the non-editorial constrained media and heading regions plus the editorial inner grid, rather than changing global `theme.json` contentSize (47.5rem) or wideSize (85rem). Preserve native product/post queries, four product columns, three journal cards, supplied media, and readable prose measure.

**Approved design-guidance revision:** Design Foundations and UI Tokens now state that adjacent image-led sections should be compared as a page composition, may share an optional 70rem media ruler when that improves balance, and must retain an independent readable prose measure. The homepage registry applies that ruler to its collection, product, editorial and journal media.

**Prior review relationship:** New visual-composition finding after the earlier component-level homepage audit. Existing approvals remain history; this finding does not reverse them.

**Review outcome:** Owner accepted the proposed guidance revision and implementation direction on 2026-12-05.
**Implementation:** Added the `--md-sys-layout-media-section-max` 70rem token and applied it to the four homepage media areas and their headings at expanded widths. The copy beside the editorial image keeps its existing readable measure.
**Rendered recheck:** At 1440px and 1920px, collection, product, editorial, and journal media regions each measure 1120px; their headings share the same left edge. Collection and journal cards are 352px, product cards are 256px, and the editorial image is 624px wide. At 840px the media regions fit the 776px content area. At 390px the prior compact layout remains: two collection columns, one product and journal column, and a stacked editorial feature. No page-level horizontal overflow was measured at 390, 600, 768, 839, 840, 1440, or 1920px. Captures: [collection](screenshots/2026-12-05-homepage-composition-live/homepage-approved-1440-collection.png), [products](screenshots/2026-12-05-homepage-composition-live/homepage-approved-1440-products.png), [editorial](screenshots/2026-12-05-homepage-composition-live/homepage-approved-1440-editorial.png), and [journal](screenshots/2026-12-05-homepage-composition-live/homepage-approved-1440-journal.png).

<a id="home-009"></a>
### HOME-009 — Collection portraits dominate the medium-width page

**Priority:** P2 · **Status:** Owner recheck · **Type:** Responsive composition correction
**Dimension:** Responsive composition / imagery
**Viewport / state:** 768×1024 portrait, loaded homepage; live Playwright MCP desktop pointer

**Observed evidence:** The native Columns layout stacks all three collection cards at medium width. Each image measures 720×960px, making the collection section about 3200px tall. The adjacent product cards use two 348px tracks, and the editorial image is about 398px wide. The result reverses the desktop imbalance: collection imagery is much larger than neighboring content. There is no page-level horizontal overflow.

**Evidence:** [Tablet collection capture](screenshots/2026-12-05-homepage-composition-live/768-collection-unobstructed.png) and [768px measurements](logs/2026-12-05-homepage-composition-live/768-metrics.json). The sticky header was temporarily hidden for this element capture to avoid a screenshot-only overlay; it was restored immediately afterward. The measured card widths and section height came from the unmodified live layout.

**Impact:** Three nearly viewport-width portraits create a long interruption between the hero and shopping content on tablet.

**Proposed correction:** Test a tablet-specific collection grid that keeps the three cards in one row where their imagery and titles remain readable, then compare at 600px, 768px, 839px and 840px. Use a selector that wins over WordPress Columns' generated flex layout. Keep the native pattern and compact phone stack. Do not include this change in HOME-008's desktop-only width treatment without a separate rendered check.

**Review outcome:** Owner accepted the proposed correction on 2026-12-05.
**Implementation:** At medium widths, the homepage collection cards use a three-column grid that overrides WordPress Columns' generated flex layout. The compact two-column phone rule remains in place.
**Rendered recheck:** At 600, 768 and 839px, the collection renders three columns measuring 168px, 224px and approximately 237px respectively; titles wrap naturally and remain visible. At 840px the native three-column layout remains; at 390px the authored two-column compact grid is retained. There is no page-level horizontal overflow at these widths. Tablet capture: [768px collection row](screenshots/2026-12-05-homepage-composition-live/homepage-approved-768-collection.png); [600px collection row](screenshots/2026-12-05-homepage-composition-live/homepage-approved-600-collection.png).

<a id="home-010"></a>
### HOME-010 — Count-aware card grids prevent orphaned final rows

**Priority:** P2 · **Status:** Owner recheck · **Type:** Responsive composition refinement

**Dimension:** Visual hierarchy / responsive composition

**Viewport / state:** Loaded homepage at 390×844 portrait phone and 768×1024 tablet; live Playwright MCP with versioned theme stylesheets loaded and cache disabled.

**Observed evidence:** The collection grid contains three features. At 390px, two 171px columns left “Made for every day” alone on row two. Recent Posts also contains three cards; at 768px its two-column layout placed the third post alone on row two. There was no page-level horizontal overflow in either case.

**Evidence:** [Owner-provided phone screenshot](screenshots/2026-12-05-homepage-composition-live/homepage-390-collection-orphan-row.png) shows the original collection issue. The rendered correction is shown in [390px collection features](screenshots/2026-12-05-homepage-composition-live/homepage-390-collection-count-aware.png) and [768px recent posts](screenshots/2026-12-05-homepage-composition-live/homepage-768-recent-posts-count-aware.png).

**Impact:** The unbalanced second row leaves a conspicuous blank beside the final card and makes the collection group feel unfinished on a phone.

**Owner direction:** Inspect the actual item count in each repeated card grid. At phone widths, odd counts use one column and even counts may use two. At wider widths, select columns that fill rows or deliberately stack the group. Apply the principle to similar sections, including Recent Posts.

**Review outcome:** Owner approved the count-aware correction on 2026-12-05.

**Implementation:** Updated the collection and recent-post grids to choose columns from their live child count. Three collection features stack below 600px and use three columns from 600px upward. Three recent posts stack below 600px and use three columns from 600–839px. Even counts use two columns where the compact pattern applies. Recorded the reusable count/final-row rule in [Design Foundations](../design-system-reference.html), the [Alice UX/UI audit](../../../.agents/skills/alice-uxui-audit/SKILL.md), and the [UI Visual Composition skill](../../../.agents/skills/ui-visual-composition/SKILL.md).

**Rendered recheck:** Both grids showed three complete rows at 320px and 390px (one column), one complete row at 600px, 768px and 839px (three columns), and one complete row at 840px, 1440px and 1920px (three columns). No horizontal overflow was measured. Count-selector simulations also confirmed phone behavior for two, three, four and five cards: even counts use two columns; odd counts stack. Captures: [390px collection](screenshots/2026-12-05-homepage-composition-live/homepage-390-collection-count-aware.png) and [768px recent posts](screenshots/2026-12-05-homepage-composition-live/homepage-768-recent-posts-count-aware.png). Awaiting owner recheck.

## Evidence quality and checks not promoted to findings

- Full-page screenshots can trigger hover/transition artifacts and cannot faithfully depict a sticky scroll sequence. Settled menu captures show one subtree at a time; immediate transition samples showing both were excluded.
- Header hide/reveal was exercised: scrolling down hides it and scrolling up reveals it. Captures were repeated after waiting for the header to reach its top position. Subpixel positions during animation are not spacing defects.
- Initial rapid-tap logging was interrupted by navigation. A separate run recorded real touch pointer intervals and awaited the destination; only that settled result supports the rapid-tap conclusion.
- Local fixture identity and pet-related journal content were noted without inventing merchant copy or changing content.
- No exact text-over-image contrast pass is claimed. The hero imagery changes and requires separate contrast sampling.
- Fractional breakpoint-class gaps are recorded in coverage, not presented as a verified device-wide failure. The nominal integer boundary requests did not all resolve to exact CSS integers.
- WP-Optimize initially served a stale combined CSS bundle during implementation review. After the owner disabled cache, a fresh localhost navigation loaded the versioned theme source stylesheets normally, with the 70rem token and homepage rules present and no browser-injected preview links. The desktop and tablet screenshots linked above were refreshed from that page load.
- HOME-008 initially used archived evidence because the local browser profile was held by an older Playwright server. After the owner directed closure of that session, an unsandboxed localhost check returned HTTP 200 and the current Playwright server navigated successfully. The later live measurements and browser-only preview above supersede the earlier capture limitation. The local HTTP refusal came from the restricted shell network, not from a stopped Docker site.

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

1. Owner review of HOME-002 and HOME-003 after their passing rendered checks; HOME-001, HOME-004 and HOME-006 are accepted. Physical-device verification remains pending.
2. Physical-device verification, full accessibility/customer journeys and Site Editor review remain outstanding or deferred as described in coverage. HOME-005 is resolved and HOME-007 is rejected; neither needs another implementation decision.
3. Owner recheck HOME-008 and HOME-009 against the refreshed rendered evidence. Review merchant-customized content and Site Editor behavior separately.
4. Owner recheck HOME-010's count-aware collection and Recent Posts layouts against the rendered captures.

Shared shell and homepage remain Building. Site Editor review is deferred. No permanent test suite was added. The HOME-004 and HOME-006 rendered rechecks used the visible isolated Playwright MCP browser at localhost:8080. Two console messages were recorded, with zero errors and zero warnings. The 1440×900 keyboard-focus capture is a desktop keyboard check; mobile keyboard behavior and physical-device hit testing were not verified.

## Raw run records

All raw records from this run are in the [reassessment log bundle](logs/2026-12-05-homepage-reassessment/).

- [fresh-matrix-data.json](logs/2026-12-05-homepage-reassessment/fresh-matrix-data.json)
- [fresh-interactions-data.json](logs/2026-12-05-homepage-reassessment/fresh-interactions-data.json)
- [fresh-verification-data.json](logs/2026-12-05-homepage-reassessment/fresh-verification-data.json)
- [fresh-states-data.json](logs/2026-12-05-homepage-reassessment/fresh-states-data.json)
- [Playwright implementation recheck data](logs/2026-12-05-homepage-fixes/homepage-fixes-playwright-recheck.json)
- [390×844 editorial screenshot](screenshots/2026-12-05-homepage-fixes/homepage-fixes-390x844-editorial.png)
- [1440×900 journal screenshot](screenshots/2026-12-05-homepage-fixes/homepage-fixes-1440x900-journal.png)
- [1440×900 product screenshot](screenshots/2026-12-05-homepage-fixes/homepage-fixes-1440x900-products.png)
