# General search and 404

## Goal and scope

Build the theme's native WordPress general search results and not-found experiences. Visitors should be able to find site content through a clear general search, understand a search with no matches, and recover from an invalid URL. The existing WooCommerce product search remains its own product-focused flow.

In scope:

- `templates/search.html` for WordPress's main general search query.
- A visible general search form, native result query, and useful no-results recovery.
- `templates/404.html` with a concise explanation, general search, and a clear route back into the site.
- Localized native-block patterns for the fixed form labels, empty-state copy, 404 copy, and home link.
- Scoped responsive styles using existing Alice tokens and native blocks.

Out of scope: custom search matching/query logic, replacing WooCommerce product search, new blocks, business behavior, merchant controls, Site Editor customization, and changes to the shared component rules unless a genuine gap is found and approved.

## Owner direction

The owner approved one sprint for both pages on 2026-12-13. Use Product Search as the visual reference for clear hierarchy, spacing, and search affordance; general search remains content-oriented rather than a product catalog. The 404 treatment is intentionally straightforward and left to the implementation judgment of the sprint.

## Existing guidance and decisions

- The UI Implementation Guide maps WooCommerce product searches to `templates/product-search-results.html` and explicitly keeps generic WordPress search out of that template.
- The Product Search template uses a native query title and inherited product collection. General results will instead use the native WordPress Query Loop inheriting the main search query, so WordPress keeps ownership of matching, result context, and pagination.
- The Component Design System documents search purpose, persistent labeling, visible focus, and native submission behavior. The general form will use the native Search block without the product-only query configuration.
- Editorial result cards already use native post blocks and Alice's journal-card presentation. Reuse relevant established type and spacing treatment without changing the journal pattern or its stylesheet.
- No new shared component rule is assumed. If implementation reveals that the new pages need a rule outside the accepted guidance, stop that decision and ask before turning it into a shared rule.

## Implementation approach

- Keep the shared Alice header/footer and build both pages from native block template markup.
- Keep fixed, translatable copy in PHP block patterns; keep templates as serialized native block markup.
- On search results, lead with the native search query title, offer a general retry search, and show content results with title, excerpt, and available editorial context. Use native pagination and a distinct general no-results recovery state.
- On 404, state the problem plainly, provide a general search form, and offer a direct home route.
- Put page-specific CSS in `assets/css/search-404.css`; scope it to the search and 404 main classes and load it through `inc/assets.php` using the existing file-modification-time version helper.
- The owner explicitly authorized the `inc/assets.php` overlap with issue #52 on 2026-12-13. Keep the enqueue change additive and preserve the current Cart, Checkout, and quantity-stepper registrations.

## Review plan and status

Review a populated general search, a no-results general search, and an invalid URL. Check the result form's native submission, focus visibility, useful links, and responsive layout at desktop, tablet, and narrow mobile widths. Confirm product search still uses its WooCommerce template and product-only recovery. Authenticated Site Editor behavior remains unverified.

## Rendered review

Dedicated preview: `http://localhost:8083/` mounted to this worktree. Reviewed the search results, no-results, 404, and product-search routes. The native search form submits a general `?s=...` query; its label and current query are visible. The `outfit` query returns the journal article with an excerpt; `shirt` returns 13 searchable records including products, while the generic template keeps its text-first results and no product filters/prices. Query pagination preserved `s=shirt` on page 2.

The unmatched query reports zero results, presents a retry form prefilled with the term, and offers a home link. The 404 route returns HTTP 404, explains the problem, offers site search, and its home button returned to the preview root. Product-only search continues to use the WooCommerce Product Collection, product card details, and filters.

Responsive review at 1440, 768, and 320 CSS pixels found no page-level horizontal overflow. At 320px, the result title wraps, the result list and search control fit, and the 404 heading/message wrap without clipping. The shared header's compact product-search placeholder is still truncated at 320px; that known shared-shell issue is outside this slice.

The search button matches the documented 48px Alice search control with visible hover feedback and a 3px keyboard focus ring. The homepage CTA uses the existing primary button style. No loading/disabled states apply to these native GET forms. The default, hover, focus, empty, and recovery states were exercised. Authenticated Site Editor behavior remains unverified.

First browser pass found an icon button rendered as a solid dark square; scoped styles restored the documented outlined search-button appearance. Searchable products without excerpts displayed an orphan “Read more” label; removed the explicit more text and hid truly empty excerpt wrappers. Fixed copy was moved from templates to localized PHP patterns to meet WordPress theme translation guidance. Final browser recheck after pattern localization confirmed the form labels, empty-state copy, 404 copy, and dynamic home link. At 320px, the Search button retains its visible keyboard focus ring; submitting the 404 form to `outfit` produced a general query without `post_type`.

The invalid URL returned HTTP 404 as expected; the browser console reported that response status and no JavaScript errors. Search CSS delivered successfully (HTTP 200). PHP syntax checks passed for all four patterns and both changed PHP files; `git diff --check` passed. The full preview routes are listed in the Project Tracker and issue #64.

Status: Owner review. Draft PR targets `dev`; await owner feedback on the rendered prototype. Authenticated Site Editor behavior remains unverified.

## Owner feedback correction

The owner pointed out that the first implementation had not followed the Component Design System's “Inline prose link” treatment, and that the search form differed from the supplied Product Search reference. Updated the native search field to use the reference's single outlined wrapper, labeled field, transparent icon button, and documented dimensions/states. Changed the 404 home action to an inline prose link and placed the no-results home route inline in its recovery sentence. Re-rendered the empty-results page and 404 at desktop and narrow mobile widths; the form now matches the Product Search anatomy and the links retain the inline prose underline, hover, pressed, focus, and target-size treatment.

The owner then flagged that general-search content sat detached in the page's center. The inner results group had an unnecessary `max-width` and auto margins inside the already constrained site main. Removed that second centering layer and matched Product Search's default main layout so the heading, form, and results align with the page container. For the no-results state, hid the redundant zero-count label and reduced the recovery block's extra vertical padding. Rechecked populated results and empty results at 1920px, plus the empty state at 320px; the content aligns to the shared page edge and the recovery message sits directly under the search control.

The owner asked to apply the improved page-edge alignment to Product Search as well. Scoped the same centered page-container width to `.site-main--product-search` in the existing search stylesheet, which already loads on WordPress search routes. This preserves the WooCommerce query, product filters, and the broader Shop/catalog layout. Rechecked Product Search's empty and populated states at 1920px and the empty state at 320px.

The owner then asked to redo Product Search's empty-state composition using the general-search results layout as reference. Reordered its localized native pattern to place the product-only retry form immediately after the query title, then the “No products found” heading and concise recovery sentence with an inline Shop link. Matched the title-to-form and form-to-empty-heading gaps to general search, reduced the empty recovery block's padding, and preserved the WooCommerce product query on its form. Rechecked the empty state at 1920px and 320px; the hierarchy is compact and consistent with general search, with no horizontal overflow.

The owner requested identical placement for every shared element. Product Search's breadcrumb remains above its heading, while its empty-state layout now offsets the page container responsively so the query title, labeled field, empty-state heading, and recovery sentence align with general search at 320px, 768px, and 1902px. The empty-state heading now uses the same type scale, so the recovery sentence also lands at the same position. Rechecked the rendered Product Search empty page at all three widths.
