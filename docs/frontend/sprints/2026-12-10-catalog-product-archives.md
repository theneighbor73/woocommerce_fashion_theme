# Catalog and product archives — temporary sprint record

**State:** First draft built and self-reviewed; owner review pending refreshed product listings. Direction A approved on 2026-12-10.
**Issue:** [#40](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/40), milestone Catalog and product archives.
**Branch:** `codex/40-catalog-product-archives`.
**Worktree:** `/home/theneighbor73/.codex/worktrees/40-catalog-product-archives/alice`.
**Baseline:** `origin/dev` at `12ca55e`; post-merge Theme checks passed. Project triage identifies a WordPress block theme with no existing automated test suite or build scripts.

## Approved intent and scope

Owner approved the initial breakdown: research and direction brief; implementation and rendered checks after brief approval; owner review and documentation closeout before separate final merge authorization. This chat owns Catalog only; no parallel slice was opened here.

Shopping comes first. The owner likes the elegant, clean, simple presentation and restrained editorial character of Deadly Ponies and Almada Label. The supplied Deadly Ponies screenshot illustrates a large editorial image among product rows. Preserve the accepted homepage product-card design. Existing WordPress products are placeholders; request specific useful cleanup rather than treating their current presentation as an approved visual direction.

Scope: main Shop, product category and product tag archives; headings and descriptions, native product collection, sorting and filtering where supported, result feedback, pagination, and empty results. Exclude product detail, product search, cart/checkout/account behavior, product-card redesign, shared-shell redesign, new merchant controls, custom blocks, custom commerce JavaScript, and database/product edits.

## Research evidence

### Reference observations and aesthetic interpretation

Inspected both references in Playwright at 390 × 844, 768 × 1000, and 1440 × 1000 on 2026-12-10. These are compositional observations, not evidence that either site's design improves conversion.

- [Deadly Ponies — Wallets](https://deadlyponies.com/collections/wallets): compact category title and short description precede a quiet filter entry and image-led grid. Four products across at 1440px; two at the inspected narrower widths. Larger editorial images appear farther down the expanded grid (measured image width 686px versus roughly 338px product images). The owner's screenshot makes the intended product/editorial relationship particularly clear. The restrained utility typography and sparse framing let photography carry the impression. Alice can borrow the short introduction and uninterrupted first product row; it should retain its approved fonts, margins, cards, and 8px product gap.
- [Almada Label — All products](https://almadalabel.com/collections/all-products-8782390671), redirected in this session to `/collections/all-products?cmread=true`: small title, generous blank space, simple Filter entry, and a regular image grid. Four columns at 1440px and two at 768px/390px. The visible desktop View choices and mobile numeric choices are grid-density controls; Alice does not need to add those controls. Consistent model photography and background tones create much of the editorial character. Alice can borrow the regular scan rhythm, but a long blank opening would work against this sprint's shopping-first priority.

### Independent shopper and platform evidence

- [Baymard — Applied filter overview](https://baymard.com/research-articles/how-to-design-applied-filters): selected filters should remain understandable from the results, with a clear way to remove them. This supports a visible native active-filter summary near the result count; reference-site minimalism alone does not justify hiding filter state.
- [WooCommerce — Product Filters](https://woocommerce.com/document/woocommerce-store-editing/customizing-shop-page-catalog/filter-products/): the native block connects to Product Collection and provides inline/mobile/always-overlay presentations. Prefer its own overlay and controls, subject to verifying availability and behavior on Alice's supported baseline. Do not recreate its shopping behavior in theme JavaScript.
- [WooCommerce — Shop and archive theming](https://developer.woocommerce.com/docs/theming/block-theme-development/shop-and-archive-page-theming/): inherited archive queries, product templates, result/sorting controls, and native pagination form the implementation path. Current documentation is feasibility evidence; actual block attributes and behavior still need baseline verification during implementation.
- [WooCommerce — Template hierarchy](https://developer.woocommerce.com/docs/theming/block-theme-development/template-hierarchy/): `templates/archive-product.html` can serve Shop and product taxonomy archives; category/tag overrides are only needed for a different composition. Attribute/brand-specific work is not added to this sprint merely because it can inherit that fallback.

### Alice baseline and content findings

Read-only storefront inspection used the existing localhost preview; no worktree mount or database changes. Shop inspected at all three reference widths. Category and tag routes inspected for content and hierarchy, not fully audited. The public Store API was used only for published product information.

- `/shop/`: 14 products, currently 10 on page one, with `/shop/page/2/` linked. Native sorting is present. The inherited WooCommerce fallback has card action buttons ahead of images and centered names; this differs from the accepted homepage card composition. Reusing that composition in the archive template is in scope and does not require changing `product-cards.css`.
- `/men/`: 9 products; `/women/`: 7 products. The actual category permalinks omit `/product-category/` on this installation.
- `/product-tag/summer/`: 3 products and the description “Summer collection.” This is a useful real tag/description fixture.
- Many products have only one image, so there is little gallery-preview coverage. Loaded product thumbnails inspected on Shop were square responsive sources; some are stretched visibly at the current large three-column layout. A below-fold image initially had no decoded dimensions but loaded after scrolling: do not classify lazy loading as a broken image.
- The public product data confirms placeholder VND prices such as 20₫ and 25₫. Some entries show “Read more”; several variable products have a zero Store API price and incomplete-looking attribute data. The API alone does not establish the cause of every “Read more” state.
- Attribute values conflict with names in places: Brown Coat for Men has Blue; Blue Blazer has Gray; Black Cotton Beanie has Red. These are content-quality issues, not a reason to infer or repair colors in theme code.
- At 390px, the current fallback loses the intended page edge spacing and the header appears crowded. The catalog template should use the accepted shell markup and classes, then recheck. A remaining shared-header defect requires separate ownership rather than expanding this sprint silently.

## Two feasible directions

### A — Quiet full-width catalog (recommended)

**Thesis:** The product grid is the visual event; Alice's typography and spacing supply the editorial restraint.

**Focal idea and attention:** Small breadcrumb → concise serif archive heading and optional existing description → result/filter/sort group → an uninterrupted first row of accepted product cards. No hero or introductory campaign image.

Use the approved Cormorant headline role, Plus Jakarta utility roles, Alice neutral surfaces and ink, standard 85rem container and responsive margins, 8px internal product gap, and accepted 3:4 product imagery. No new motion. At expanded widths, aim for four columns when real names and prices fit; medium aims for two or three; compact follows the existing count-aware grid rule, with one column for odd counts and two only when the content/count supports it. Final counts are verified with real results, not fixed as a density preference.

Keep native filters in an overlay at all widths if the supported version provides this configuration, with native sorting nearby and applied filters visible above the grid. If the native overlay is unavailable, present the same native filters inline; do not invent a custom drawer. Keep the toolbar in flow initially. Use only filters backed by meaningful data: price and stock first; color/size only when global attributes and actual variation data support them.

**Benefit/tradeoff:** Closest to the owner's shopping priority and to Almada's regular rhythm. Lower dependency on campaign assets; less of the overt image interruption shown in the Deadly Ponies screenshot.

### B — Category reading rail

**Thesis:** A narrow category rail gives the listing an editorial index structure while products still begin near the top.

**Focal idea and attention:** Category title → persistent expanded-width left rail with native category navigation, optional short archive description, and native filters → three-column product grid on the right. At narrower widths, move the description above the products and use the native filter overlay where supported; no sticky custom behavior.

Use the same approved typography, neutral palette, card imagery, margins, and gaps as A. The memorable difference is the asymmetric text/product composition and continuously visible browsing context. No additional media or motion is required. Native Product Categories and Product Filters blocks provide the rail; Product Collection retains the archive query.

**Benefit/tradeoff:** Stronger category identity and more visible desktop navigation/filtering, inspired by Deadly Ponies' category framing. It gives fewer pixels to products and adds more interface weight than the supplied references' initial views. Longer category lists need careful grouping and reflow.

## Recommendation and draft contract

Recommend **A**. It carries the owner's intent without relying on replacement media or changing product cards. Direction approval authorizes a localhost draft, not a fixed final design.

- Use the existing header/footer template parts with their accepted classes; own only the catalog main region.
- Build one inherited `archive-product.html` first, with a dynamic archive title/description and native Product Collection. Do not hardcode products, category names, prices, or term URLs. Add category/tag files only if the selected composition needs them.
- Reuse the accepted homepage product-card block composition and shared CSS. Preserve product destinations, gallery/color-preview guards, statuses, and variation selection on product detail. Archive action blocks currently added by WooCommerce's fallback are not part of the accepted homepage composition.
- Keep native result count, sorting, available filtering, removable selected filters, pagination, loading/error feedback, and no-results recovery. Do not remove native status feedback to make the page appear cleaner. Inherited query and pagination must keep the active category/tag and filtering context.
- Preserve the existing 10-item archive page size initially to avoid changing merchant configuration. Check count-aware layout with 10/4 Shop pages, 9 Men products, 7 Women products, and 3 Summer products. No settings/database change is part of this draft.
- On compact screens, wrap utilities without changing logical reading order or creating page overflow. Check 320px and 200% text zoom, 44px targets, long names/prices, and keyboard focus. Native overlay breakpoints may differ from Alice's grid breakpoints; verify both.
- No new colors, typography, tokens, or design-rule exceptions are proposed. No wishlist, quick view, grid-density switch, custom load-more, or automatic infinite scroll.

### Initial-draft editorial imagery boundary (superseded by owner request)

The initial shopping-first draft omitted a separate campaign image because no category-specific asset was approved. The owner has since asked for selected existing product cards to become editorial moments. Use each product's own native image and data; do not add or source campaign media. The new proposal below is limited to this product-card variation and keeps the inherited query, product order, filters, and native pagination.

### Useful owner product cleanup

No catalog rebuild is needed before the first draft. Before final visual acceptance, improve a representative group of roughly 8–12 existing products while retaining enough published products to exercise page two:

1. Use coherent primary photography with enough resolution and a useful subject position for the approved 3:4 presentation; add at least one real alternate gallery image where available.
2. Set realistic prices for the store's chosen currency; keep one intentional sale example.
3. Correct misleading color/size terms; complete at least one variable product's actual variation prices, stock, and images. Keep one intentional unavailable example so native status behavior can be checked.
4. Keep category and tag assignments meaningful. Existing Men/Women and Summer provide enough initial route coverage; short category descriptions are optional.

The owner edits products through WordPress. Do not change site currency, products, attributes, settings, or database from this sprint without separate authorization. Configured color-preview dots remain conditional on the supported WooCommerce feature and real merchant data.

## Planned rendered verification

After direction approval and implementation, use the shared-preview reservation procedure. Record task branch/commit, mount, viewport and page; restore the original preview afterward.

| Route/state | Expected shopper outcome |
| --- | --- |
| `/shop/` at 390, 768, 1440px | Products begin near the top; title, result count, sorting and filtering are legible; accepted cards fit within page margins. |
| `/men/`, `/women/`, `/product-tag/summer/` | Correct title, optional description, product subset and query context; short and odd-count grids follow approved layout rules. |
| `/shop/page/2/` and native page navigation | Correct products/count and current-page state; working back/forward navigation; controls and card enhancements still work after updates. |
| Native sorting | Price/latest ordering matches product data and retains the archive context. |
| Filter open/apply/remove/clear | Keyboard-operable native controls; updated results and visible active state; category/tag context retained; overlay close restores useful focus. |
| No matching results | Clear native no-results feedback and a working way to remove filters; no blank product area with stale count. |
| Variable, sale, unavailable, long name/price | Existing card behavior and native destinations/statuses remain intact; no fabricated option or color data. |
| 320px, intermediate widths, 200% text zoom | No page-level horizontal overflow; controls wrap and retain visible focus and adequate targets. |
| First prototype art-direction critique | Whole-page compact/medium/expanded screenshots show product-first hierarchy, coherent edge alignment and restrained rhythm against this brief. |

Site Editor, physical-device and cross-browser verification are deferred/unverified. Current research is not a completed implementation audit. Missing data/feature coverage must be reported, not counted as passed.

## Coordination and outcome

Research reservation: this temporary record only. Project Tracker and AGENTS.md status entries are serialized coordination updates. Estimated future files: `templates/archive-product.html`, optional `templates/taxonomy-product_cat.html` / `templates/taxonomy-product_tag.html`, `assets/css/catalog.css`, `inc/assets.php`, `inc/theme-setup.php`, and closeout sections in `docs/frontend/component-design-system.html` and `docs/frontend/09.ui-implementation-guide.md`. These future files are not claimed yet; recheck and publish whole-file reservations after direction approval and before edits. Shared enqueue and documentation files must take turns with any parallel slice. No product-card files or shared token files are claimed.

**Owner approval:** “approve direction A, you can start building.” Owner is updating products independently and will report when ready. Direction A implementation is authorized. Rendered acceptance, permanent-documentation closeout and final merge approval remain future steps.

Implementation reservations published in #40: `templates/archive-product.html`, `assets/css/catalog.css`, `patterns/catalog-filters.php`, `inc/assets.php`, `inc/theme-setup.php`, and this sprint record. Permanent documentation remains unclaimed until closeout. #42 currently claims only its own research brief.

## First draft implementation and rendered review

**Implementation:** Shared `templates/archive-product.html` serves Shop/category/tag routes with the accepted shell classes and product-card presentation. Catalog-only CSS uses the shared 16px horizontal and 32px vertical product-grid tokens. Native stock indicators show unavailable/backordered status; native in-stock text is visually omitted in this catalog. Cards retain native product destinations. The initial draft retained the existing 10-item page size; owner review first requested 12 to complete three four-column rows, then set 18 products per page to allow up to two editorial moments among the regular products. On 2026-12-12, the owner changed the page size to 26 to test the expanded catalog. The inherited archive query uses the native WooCommerce page-size hook; homepage collections remain unchanged. No product/database/settings edits or custom shopping JavaScript were made.

**Owner review adjustment:** On expanded screens, the product grid now uses the available viewport width while retaining responsive side gutters, giving product photography more room. Shop and product taxonomy archives currently request 26 products per page (owner update, 2026-12-12). Editorial positions remain every ninth product. A short final page keeps the same four-column tracks at expanded widths, so remaining products stay normal card width instead of stretching. Compact odd-result lists retain their one-column behavior, including a single product. Native pagination handles any remainder on the final page. Owner-approved 16px horizontal and 32px vertical product-grid spacing is shared by catalog and homepage collections. Client-side pagination intentionally focuses the first product link; its card outline uses `:focus-visible` so pointer-triggered navigation does not look pressed while keyboard focus remains visible.

**Native fallback:** WooCommerce 10.8.1 has no all-width overlay setting. Its mobile drawer left the trigger focused on opening and hid applied selections after closing. Direction A's permitted fallback is used: native filters remain inline at every width, with core Details disclosures for Price and Availability. Applied native chips and Clear filters remain outside those closed disclosures. Scoped CSS resets only the catalog instance's overlay presentation; a guarded HTML-tag presentation filter makes that inline container a named group rather than a dialog. Native WooCommerce owns filtering and navigation.

**Integration corrections and replay:**

- A newly added file-based pattern did not appear through cached theme pattern discovery. Explicit native registration of the two catalog patterns in `inc/theme-setup.php`, with an existing-registration guard, made them available without clearing caches or changing settings.
- On a page initially loaded with `filter_stock_status=outofstock`, clearing the filter changed the products but left the sorting form's old hidden field intact. Subsequent sorting reapplied the removed filter. Stable scoped Interactivity router regions around the native count/sorting output now refresh the whole native forms. The wrappers require `data-wp-interactive` as well as `data-wp-router-region`; both are present. Replayed filter → clear → sort: the hidden stock field is absent and sorting keeps the cleared state. These regions contain no custom actions or commerce state.
- A zero-result query initially left count/sorting absent after client navigation recovered. The same stable wrappers now restore them with the grid. Replayed `/shop/?min_price=9999999` → native Clear filters: products, count, and sorting return; the custom translated no-results message disappears.
- The bundled WooCommerce empty-result pattern's clear link resolved to `http://localhost/shop/`, dropping this environment's port. The catalog uses translated no-results copy pointing shoppers to the visible native filters above, whose clear action preserves the current archive route. No hardcoded recovery URL or copied commerce behavior.
- The first compact composition inherited WooCommerce's mobile Group stacking and child margins, placing filters on separate rows and pushing the first product row down. Scoped inline-layout resets and removal of the extra main block margin bring the first product images to y=361 at 390px (y=349 at 1440px, y=337 at 768px). Card appearance and global tokens remain intact.

### Shopper checks completed

- Shop, Men, Women, Summer tag, and Shop page two at 320, 390, 599, 600, 768, 839, 840 and 1440 CSS pixels: no page-level horizontal overflow. Compact odd-result lists follow the approved single-column rule; the nine-item Men archive uses three expanded columns. Sparse single results keep a normal expanded card scale.
- Native pagination gives four products and “Showing 11–14 of 14 results” on page two; browser Back returns to Shop. Native product links reach `/hat/`; the journey stops at product-detail arrival.
- Price entry uses the native one-second debounce. On `/men/?max_price=18`, the heading stays Men and native results narrow to Shoes, Socks and Sweater. On `/product-tag/summer/?max_price=18`, the heading stays Summer and the result is Blouse. Native Clear filters returns to the same unfiltered category/tag route.
- Keyboard: focus Availability summary, Enter, Tab to In stock, Space. Native selection applies, the checkbox retains visible solid focus and checked state, applied filters stay visible, and the result count updates. Chip removal targets and breadcrumb/control targets were enlarged where necessary; checkboxes retain associated native labels. Price text fields offer 44px-high editable alternatives to the native range handles.
- Filter → clear → sort and direct zero-results → clear recovery passed after the corrections above. Price sorting dispatches the selected native query and preserves/clears filter context correctly; actual numeric ordering remains a store-data issue to recheck below.
- At 320px with the document root text size temporarily doubled to emulate 200% text resize, controls wrap and there is no page overflow. This is text-resize emulation, not a physical-device or browser-zoom certification.
- Current browser console reports no errors. Product media used in the captured draft loaded. PHP lint on all changed PHP files, `theme.json` syntax, balanced serialized block comments/JSON attributes, and whitespace checks passed. Authenticated Site Editor validation is unverified.

### First prototype art-direction critique

Reviewed whole-page [expanded](catalog-preview/desktop.png), [medium](catalog-preview/medium.png), and [compact](catalog-preview/compact.png) screenshots against direction A. The regular image rhythm and aligned names/prices carry the focal point, while the concise Cormorant heading, Alice neutral surface and quiet utilities retain the theme's restrained identity. The accepted header/footer frame the grid consistently. The first row remains uninterrupted, adopting the regular rhythm seen at Almada and the short category framing seen at Deadly Ponies; no campaign tile or hero was added. The compact spacing correction above makes the shopping-first hierarchy clearer. Existing mismatched/low-resolution product photographs still limit visual coherence and are awaiting owner updates.

Some full-page Chromium screenshots briefly painted hidden header menus even though DOM opacity was zero and visibility hidden. Viewport captures were clean. Recapturing with screenshot animations disabled removed that capture artifact; no shared-header change was made for it.

### Remaining checks and acceptance

The owner is updating products and will signal when ready. Native price ordering is currently not numerically consistent (for example Blue Blazer at 35₫ appears before cheaper products). A read-only comparison with `/wp-json/wc/store/v1/products?orderby=price&order=asc` returns the same ordering outside the theme template. Do not diagnose or repair lookup tables/database/indexes from this theme sprint. Recheck after the owner saves refreshed listings; if it persists, report it as a store-level issue needing separate investigation. Placeholder zero prices/incomplete variations also limit meaningful price, availability, and color/size coverage. No visual color dots are fabricated on unsupported configurations.

A zero-result state was reached through a direct URL rather than forcing an unavailable combination in the UI. Native loading/error feedback, browser history beyond the sampled Back path, reduced-motion emulation, physical devices, other browser engines and authenticated Site Editor are not certified. Permanent documentation closeout and final merge authorization await owner acceptance. The shared preview is restored and released after this review; future review requires remounting this task branch under the published preview procedure.

## Editorial product moments — approved direction A

**Goal:** Give the long catalog a recurring image-led pause without removing or duplicating products, changing the accepted product-card content, or replacing native pagination.

**Reference observation:** The supplied Zara screenshot places a large portrait product image at the center of the viewport, with quiet whitespace around it. That scale creates a clear focal pause between ordinary browse items. Alice should adapt the principle rather than copy Zara's surrounding navigation: keep Alice's archive controls and native cards, then give one existing product a larger, centered image moment.

**Count rule:** The archive now requests 26 products per page (owner update, 2026-12-12). Products at positions 9 and 18 receive the editorial treatment; a final page with 9–17 products gets only position 9; fewer than 9 products get no editorial treatment. Every product remains once in sequence. Filtering and sorting use the resulting visible order. The page-size change preserves this every-ninth-product rule.

### A — Centered portrait pause (selected 2026-12-11)

Keep the featured card as a full-row grid item. At expanded widths, center its existing 3:4 image at a width equal to roughly two regular grid columns, so it approaches viewport height while leaving quiet space at both sides. At compact and medium widths, let it span both columns and use the full content width. Keep its native title, price, availability, and product link directly below. The next ordinary product row follows it in DOM and reading order. Use CSS `:nth-child(9n)` so positions 9 and 18 repeat naturally on each 26-product page without changing the query or sequence.

This most directly adapts Zara's solitary centered product image while preserving Alice's product data and card behavior. The tradeoff is a deliberate wide-screen whitespace interval and a longer page. On compact archives with 9 or more products, retain two columns even when the total is odd, so the first eight regular products fill four rows before position 9. Existing odd-result single-column behavior remains for fewer than nine products.

### B — Half-grid feature

At expanded widths the featured card spans two of the four columns, with ordinary product cards continuing beside it; at compact widths it spans both columns as a full-width row. Keep the same image and product details as A.

This keeps more products visible in the surrounding viewport and shortens the feature's row, but adjacent cards compete with the editorial focus shown in the reference.

**Recommendation:** A, because the owner specifically wants one product to command the screen and the current archive already provides a quiet four-column rhythm before and after it. Both directions use existing product images, preserve the native archive order and links, use CSS positioning only, and keep native pagination. No new block, asset, query, JavaScript, or shopping behavior is proposed.

**Owner approval:** “A — Centered portrait pause” approved on 2026-12-11.

**First rendered review:** Implemented as a CSS-only variation of the native product card. Playwright against `http://localhost:8081` confirmed Shop has 14 products, position 9 spans the full row, and the featured image measures 696px at 1440px viewport width (approximately two standard tracks); it spans the 720px content width at 768px and 358px at 390px. No horizontal overflow occurred. Men with 9 results retains two compact columns before the featured ninth card; Women (7) and Summer (3) retain their single-column compact rule and receive no feature. Product images loaded after scrolling through the archive. PHP lint and whitespace checks passed.

The owner then reported that the new portrait looked soft. Inspection traced this to the archive block's `imageSizing: thumbnail`: WooCommerce supplied only the 300px `woocommerce_thumbnail` source set, and the 696×696 asset was enlarged into a 696×928 display box. Changing the archive image block to `imageSizing: single` makes WooCommerce provide the `woocommerce_single` responsive image set. Playwright now selects a 768×1152 source for the 696px-wide desktop feature, with larger sources available through the attachment's `srcset`; the authored attachment includes a 1125px-wide original. The portrait now uses an appropriately sized image instead of enlarging the thumbnail.

At the owner's request, apply this image-source fix to every shared product-card context: the homepage collection block now also requests `imageSizing: single`, and the shared card hook uses `woocommerce_single` for alternate-gallery and color-variation preview images as well. Thus ordinary cards and their image previews use responsive card-sized sources across the homepage, Shop, category, and tag archives. Playwright confirmed the homepage and Shop card blocks now expose the larger responsive source set. Product-detail galleries and unrelated thumbnails are unaffected.

The owner asked specifically about the second image on hover and a project-wide photography quality scan. Playwright hovered an ordinary card and the featured ninth card: the alternate image became visible and used its responsive source set (the featured example selected 768×1152 for a 696px card image). Source inspection found no Alice theme image-quality/compression filters or other product-card thumbnail size requests; custom color-variation preview images now use the same larger source size. Existing `object-fit: cover` crops images to the approved card/hero frames, and the brief press/hover brightness/scale effects are temporary presentation states; neither re-encodes nor alters source photography. The native WooCommerce product-detail gallery remains outside the theme's card-image hook.

The centered portrait pause reads clearly after the first eight cards, with the native title and link below the enlarged image. The tradeoff is the intended increase in page length and whitespace; the 14-result archive currently has no second feature because position 18 will only appear when the page has enough results. This is a first rendered draft for owner review; no broader Catalog acceptance or permanent design-system closeout is implied.

The owner asked to scale the editorial card's sale badge with its larger image. The position-9 badge now uses the 12px label-medium role, increased padding, and a 16px image inset; ordinary card badges are unchanged. Playwright confirmed the 51×32px badge at desktop and compact widths, with no horizontal overflow.

**Editorial product-card acceptance:** The owner approved the editorial product-card implementation on 2026-12-11. This accepts the centered position-9/18 card treatment and its proportionally larger sale badge. The wider Catalog slice remains under owner review pending refreshed product listings and price-order recheck. Permanent component-system closeout is pending because `docs/frontend/component-design-system.html` is reserved by Product detail #48 through its own closeout; coordinate the documentation edit after that reservation is released.

## Filter and sort drawer — direction proposal, 2026-12-11

Owner intent: replace the expanding inline Price/Availability disclosures and separate sorting select with a viewport-following Filter & sort trigger opening an overlay drawer. Owner's Zara screenshots show a transparent resting trigger, a hover background, and a right-side drawer over the products. Preserve the accepted grid and editorial moments. This supersedes the original inline-control direction, subject to owner choice below.

Reference inspection: https://www.zara.com/vn/vi/woman-jackets-l1114.html?v1=2417772 was accessible as indexed text; the supplied screenshots are the visual evidence for the open panel and hover states. The quiet trigger keeps photography dominant; the drawer concentrates choices without reflowing the grid. This is a design observation, not a usability certification. https://web.dev/articles/cls explains unexpected shifts and notes that recent user-input shifts are treated differently by CLS: opening an inline disclosure is not automatically an SEO failure, although moving the grid can disrupt browsing. https://www.w3.org/WAI/ARIA/apg/patterns/dialog-modal/ defines dialog focus containment, Escape closure, and focus restoration.

Native feasibility: installed WooCommerce ProductFilters renders an overlay/dialog, open/close actions, Escape action, and a footer whose action only closes the overlay. Its desktop CSS switches back to inline above 600px. Scoped presentation overrides can retain the overlay at every width; move the native catalog-sorting block into its content. Native filters continue to update immediately; no staged filters or custom commerce state will be implemented. Label the footer Show results, not an implied deferred Apply. Sorting remains native and may navigate, so persistence/closure and scroll behavior must be verified rather than promised. A narrowly scoped Interactivity API presentation enhancement may be needed for consistent desktop focus containment, inert background, scroll locking, and focus restoration; inspect native behavior first.

### A — Quiet sticky utility (recommended)

A compact row below the archive introduction has result count left and Filter & sort right. Keep its footprint reserved; make it sticky beneath the Alice header while within the catalog. Trigger uses Alice utility type and ink on a transparent surface, with a small neutral background on hover and keyboard focus. The sticky row itself has a quiet opaque surface so text stays legible above photography. On expanded screens a right overlay drawer around 400–480px wide contains Sort, Price, Availability, active choices, and Clear filters. Compact screens use a full-width drawer. Header title/close and footer Show results stay available while the choices scroll. The grid stays in place behind the overlay; use stable scrollbar space to avoid lateral movement. Attention: photography → available utility → focused choices in the drawer. This adapts Zara's restraint while fitting Alice's existing header and margins. Tradeoff: a narrow persistent utility row uses viewport height.

### B — Floating text utility

A single transparent Filter & sort trigger remains fixed near the lower right of the viewport, above safe-area spacing. It opens the same drawer. Result count stays with the introduction. Hover/focus adds a neutral surface to the trigger; its position and typography give it the memorable visual emphasis. This most closely reproduces the isolated viewport-following control in the reference, but may cover product captions/images and has less predictable contrast over photography. Compact presentation needs a small permanent supporting surface to remain legible, weakening the transparent-resting reference.

Recommend A for stable composition, readable utility text, and less interference with product photography. Both directions preserve Alice tokens and native commerce controls; no new filter attributes are fabricated from incomplete product data.

Before handoff: verify closed/open geometry without grid displacement; scroll/header/footer interaction at compact/medium/expanded widths; filter → results → clear; native sort and filtered sort; direct query/back behavior; zero results recovery; keyboard open/Tab/Shift+Tab/Escape/return focus; background inertness; scroll locking; reduced motion; long labels and 200% text resize. Authenticated Site Editor remains unverified. Direction choice is pending before implementation, per Alice art-direction workflow.

**Owner selection:** Direction A approved in chat on 2026-12-11; implemented on the dedicated port-8081 preview.

The toolbar now reserves a stable 60px row with result count and a transparent Filter & sort trigger. It stays beneath the existing hide-on-scroll header within the catalog. The native Product Filters overlay becomes a right drawer (480px maximum), full width on compact screens. Native sorting, expanded price and availability sections, active filters, and Clear filters live inside; a fixed footer says Show results. Alice tokens supply the surface, type, scrim, spacing, and reduced-motion handling. A native 60px price-input cap was widening/clipping VND values, so the inputs now share the drawer width. The Interactivity API module delegates open/close to WooCommerce and adds focus containment, background inertness, and return focus. All filtering and sort navigation remain native. No staged filter selections are implied.

Playwright verified at 1440/768/390px and 320px with 200% root-text emulation: no horizontal overflow; identical product-grid bounding boxes before/after opening; keyboard Shift+Tab wraps to Show results, Tab wraps to Close, Escape returns focus to trigger; background inertness clears on close. Men → In stock → Show results → reopen → Clear filters → native price sort → browser Back passed. Zero-results Shop query → drawer → Clear filters restored 14 products under reduced-motion emulation. Scrolling to 1400px puts the utility at viewport top while the native header is hidden. PHP lint and whitespace checks passed. Native price sorting correctness is still the previously reported store-data concern. Site Editor, physical devices, and other browser engines are unverified.

First prototype critique: expanded/medium/compact captures retain photography as the browse focal point, with a restrained utility and an Alice serif drawer heading over a neutral panel. Unlike the reference's isolated floating text, the reserved utility row keeps text readable without overlaying product captions. The drawer adds deliberate whitespace and uses the existing native sorting select; it does not reproduce Zara's radio-style sorting controls. Owner rendered review remains pending.

Owner refinement: the native sort select and its operating-system popup do not fit Alice's aesthetics. The drawer now presents WooCommerce's generated sort options as vertically stacked text submit buttons, with a small dot identifying the current order and a neutral hover/focus surface. The existing GET form and hidden fields remain intact; no JavaScript sorting handler or duplicate option list is introduced. Playwright confirmed all five existing choices render; choosing ascending price on filtered Men preserves `filter_stock_status=instock`, submits `orderby=price`, and marks ascending price on reopening. Dialog focus behavior remains active; no horizontal overflow at compact/expanded widths. PHP lint and whitespace checks pass.

Owner feedback on the drawer's sort list: retain the compact dropdown. Restored WooCommerce's native `orderby` select and styled its closed state with Alice utility type, a transparent surface, one fine underline, a drawn chevron, and a restrained hover surface; preserved keyboard focus indication. The operating-system picker remains native for consistent keyboard and assistive-technology behavior. Playwright at 1440px and 390px confirmed a compact 240×44px control with all five native choices; selection submits through the native form. The browser's open OS picker remains platform-rendered; the newer fully stylable select-picker CSS is still not supported across all common browsers, per MDN: https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Customizable_select. The Alice dropdown treatment is recorded here for eventual component-system closeout.


Owner refinement (2026-12-12): align the sticky catalog utility directly under the header when it reappears, remove the border between those rows, keep the utility below the header navigation stacking layer, and use the owner-supplied filter/sort SVGs. The hide-on-scroll header offset already tracks the transformed header bounds; raise the catalog header stacking layer and remove its catalog-only border while retaining the utility's reserved second row.


Owner refinement (2026-12-12): removed the sort glyph, leaving the owner-supplied filter icon. The earlier header offset tracked the transformed header's current bounding box and only updated at scroll/transition events, which could leave a momentary gap while the toolbar caught up. It now follows the header's visible/hidden class and actual height; the toolbar animates its sticky inset with the same duration and easing as the header. Playwright sampled 30 animation frames while revealing the header: maximum separation was 0.016px, ending with both header and toolbar at y=88px. When hidden, both meet at y=0. Reduced-motion preference disables the toolbar transition.


Owner-approved motion exception (2026-12-12): under reduced-motion preference, retain the matched header transform and sticky-toolbar top transitions for this specific catalog pair. Their movement is the same continuous placement change, and synchronizing them avoids a visible gap as the utility replaces the header at the viewport edge. Drawer transitions remain reduced-motion compliant.


Follow-up to the 2026-12-12 transition refinement: a surface-colored 8px extension now bleeds from the bottom of the header over the top edge of the sticky utility during their synchronized motion. This masks any subpixel transparent seam while preserving the second-row layout. Mid-transition Playwright capture showed the header bottom and toolbar top aligned within 0.004px; the bridge uses the Alice surface token. The trigger uses the filter icon only, per owner correction.

The owner still saw the gap after the small header overlap. Replaced that patch with a continuous toolbar-owned opaque surface extending upward to cover the whole join. A zero-height anchor tracks the utility's natural position; the surface activates as that position approaches the header, before the sticky boundary, and clears when returning above it. This avoids depending on subpixel alignment or an 8px overlap to hide exposed product content. Removed the previous header pseudo-element patch.

Playwright wheel-scroll review at 390/768/1440px: repeated slow (8px) and fast (220px) wheel steps in both directions across three cycles per speed; no missing sticky surface or horizontal overflow in the sampled states. Additional controlled mobile checks captured both directions at 16/40/100ms with 8px and 160px wheel steps. Inspected the actual transition screenshots: no transparent strip appeared between the primary header and utility or above the utility when it took the header's place. Unlike earlier bounding-box-only checks, these checks included rendered screenshot inspection. Owner verification remains pending.

Owner update (2026-12-12): increase Shop/category/tag archives from 18 to 26 products per page. On the current Shop data, page one returns 26 of 32 products with editorial cards at positions 9 and 18; page two returns the remaining six ordinary cards.

Owner drawer refinements (2026-12-12): place the applied-filter summary on its own row and align Clear filters at the drawer's content edge; keep its 44px target but reduce it to a compact text-width outline control. Left-align the native sort select, give it a white surface and visible outline against the Alice canvas.

Playwright responsive review on the 8081 preview: opened the drawer with one active In stock filter at 320, 375, 390, 768, 1024 and 1440px widths. The chip and Clear filters control remained in a clear vertical stack; the clear control measured 121×44px and aligned to the content's left edge. The sort select aligned to that same edge, measured 257–320×44px on compact screens and 320×44px in the desktop drawer, with its white background and outline visible. The drawer remained within the viewport and produced no horizontal overflow. Clear filters returned the URL to the unfiltered Shop and hid the active-filter summary. Authenticated Site Editor remains unverified.

Drawer spacing refinement (2026-12-12): native WooCommerce adds a 24px top margin above the Price slider and Availability checkbox list inside the open disclosures. Override those margins with the shared 8px spacing token. Playwright measurements at 320, 390, 768 and 1440px show an 8px label-to-control gap for both sections, with no horizontal overflow. Rendered compact screenshot confirms the reduced gap retains clear separation and readable controls.

Owner layout refinement (2026-12-12): remove the unused tracks around each large editorial product image at expanded widths. The native featured card now spans two columns and two grid rows; four surrounding native product cards fill the two adjacent columns across those rows. This changes the feature from a centered, isolated pause to a shared editorial/product mosaic while preserving DOM and archive order. Below 840px, the featured card keeps its full-width row because the two-column layout has no side tracks. Playwright confirms the first and second editorial features both keep their surrounding cards in place at 1440px; at 390px and 768px the feature remains full width with normal cards flowing below. No horizontal overflow at tested widths.

Owner composition refinement (2026-12-12): alternate expanded editorial placement: position 9 remains in columns 1–2; position 18 moves to columns 3–4, so regular products fill the opposite side. Add the same subtle outline-variant lower edge to the primary header and catalog utility when separate. When the returning header and sticky utility form one continuous surface, suppress their shared inner edge and retain the utility's lower edge. Playwright verified border states at the top, with the header hidden, and while the header returns; the joined state has no internal divider. Position 18 renders on the right with products 19–22 filling the left tracks.

Owner follow-up (2026-12-12): CSS Grid's auto-placement cursor initially advanced after the right-hand two-row feature, leaving only products 19–20 beside it while 21–22 fell below. Explicitly place 19–20 in the left columns of row 6 and 21–22 in the left columns of row 7, with position 18 spanning those rows on the right. The rendered 1440px review now shows all four normal cards beside the editorial card; subsequent products 23–26 continue in a regular four-column row.
