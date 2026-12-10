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

### Editorial imagery boundary

The supplied screenshot is a reference, not a licensed theme asset. The media inventory contains homepage imagery, but no category-specific campaign media approved for this catalog. Do not source or generate replacements. A large image inserted at an arbitrary position inside the native repeating product template is not assumed feasible within this sprint's boundaries. The recommended first draft omits it. If the owner later wants a catalog editorial image, request a relevant supplied asset and agree a native, separate editorial section and its relationship to filtering/pagination before adding it.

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

**Implementation:** Shared `templates/archive-product.html` serves Shop/category/tag routes with the accepted shell classes and product-card presentation. Catalog-only CSS uses existing tokens and the 8px shared card gap. Native stock indicators show unavailable/backordered status; native in-stock text is visually omitted in this catalog. Cards retain native product destinations. The merchant's 10-item page size is unchanged. No product/database/settings edits or custom shopping JavaScript were made.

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
