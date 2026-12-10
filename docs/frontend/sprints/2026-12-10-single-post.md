# Single post — temporary sprint record

**State:** Building approved direction A — Quiet journal.
**Issue / milestone:** [#42](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/42) / Single post.
**Branch / worktree:** `codex/42-single-post` / `/home/theneighbor73/.codex/worktrees/42-single-post/alice`.

## Intent and boundary

The owner approved the initial scope and three stages: research and direction brief; native implementation and responsive review after brief approval; rendered owner review and documentation closeout. The requested outcome is a clean, readable article fitting Alice’s editorial style, with unobtrusive links to related stories and relevant products. No owner references were supplied.

Scope: individual blog posts through `templates/single.html`, including title and post details, featured and body imagery, reading typography, ordinary article blocks, and end-of-article navigation at compact, medium, and expanded widths. Blog archives, product detail, shared shell redesign, custom recommendation logic, new merchant controls, media creation, and database edits are outside this sprint. Comments are proposed as deferred; do not change discussion settings or stored comments.

## Existing evidence and research

### Alice baseline

Inspected the original `dev` checkout at `12ca55e`, with no task preview switch, using the approved isolated Playwright MCP bridge. The normal MCP browser reported its shared profile was already in use. Local HTTP returned 200. No WP-CLI or database access was used.

- Homepage links already lead to `/me-and-tom/` (title: “Day to day items for effortless look”), `/how-to-take-care-of-your-shiba-inu/` (“Match your shoes with your purse”), and `/lorem-ipsum/` (“Organize closet guide for minimalists”). Use existing URLs; do not infer article subjects from their legacy slugs.
- `/me-and-tom/` contains a featured photograph, several headings, and long placeholder paragraphs. Its template currently consists of title, fixed 3:2 featured image, and Post Content. No metadata or onward story navigation is authored by this template.
- At 390, 768, and 1440 CSS px, initial DOM inspection found no page overflow. Initial featured-image frames were approximately 343, 705, and 760 px wide; those pre-settlement measurements are provisional. A later desktop check waited for fonts and decoded the image successfully (natural width 1175 px); its main container measured approximately 796 px. This is baseline inspection, not completed-slice acceptance.
- Source currently constrains the entire single-post main area to a prose measure. This couples image and prose widths; the new direction should give each its appropriate ruler.
- Existing content supports an initial typography draft. It does not establish meaningful related-story/product choices or full block-state coverage. Do not rewrite posts or add product links through database changes without separate authorization. Ask for a targeted representative fixture when needed; mark absent cases unverified.

### Reference observation and aesthetic interpretation

[TOAST, Autumn — Styling Conversations](https://us.toa.st/blogs/magazine/autumn-toast-styling-conversations-1) was inspected with Playwright at 390, 768, and 1440 px. Observed: a distinct magazine/date/title/category introduction, photography wider than the title area at larger widths, narrative paragraphs interspersed with media, and named garments linked within the story. The warm, restrained presentation supports an editorial impression. This is an aesthetic judgment, not measured evidence that the composition improves conversion or reading speed. Alice can borrow the separation of reading measure from media scale and the contextual product-link principle, while keeping its own typefaces, left alignment, spacing, and shell. TOAST’s delivery and consent overlays limited unobstructed visual inspection; no preferences or consent were submitted.

ARKET’s editorial URL was also attempted but returned an Access Denied page (HTTP 403); no design claims are based on it.

Research-tool limits: the pinned bridge does not expose `browser_run_code` (reported “Tool not found”); the supported `browser_evaluate` completed the settled-media check instead. A follow-up screenshot attempt outside the MCP allowed roots was denied and produced no artifact. Initial viewport captures showed transient media/header states and TOAST overlays; no persistent Alice defect is inferred from them. Temporary captures are not shipped assets or final review evidence.

### Independent accessibility and native-platform evidence

- [W3C, Visual Presentation](https://www.w3.org/WAI/WCAG22/Understanding/visual-presentation.html) discusses line length, left alignment, leading, and text resizing. It is a Level AAA criterion, used here as reading guidance rather than an AA requirement or a claim of conformance. Alice’s approved 68ch prose measure and body-large typography remain the implementation defaults.
- [WordPress Query Loop documentation](https://wordpress.org/documentation/article/query-loop-block/) documents native post lists, filters, and excluding the current post. A recent-post list is feasible without custom recommendation logic. It should be titled “More stories”, not presented as semantically related content.
- Genuine relevance comes from author-selected ordinary links to stories or products in Post Content. The theme presents these links; it does not infer relationships from text, install a plugin, or add custom business data.

## Two feasible visual directions

### A — Quiet journal (recommended)

**Thesis / focal idea:** A composed serif title opens a continuous reading column, with wider photography providing an occasional change of pace.

**Attention and rhythm:** Title → date/byline → featured photograph if present → article → optional author-selected further reading/product links → two modest “More stories” previews and a route back to the blog. The article leads; onward choices arrive after it.

Use Alice’s Cormorant Garamond headline roles, Plus Jakarta Sans body-large reading role, warm canvas, primary reading text, muted metadata, square imagery, and existing spacing tokens. Keep text left-aligned. Use the standard container for the page, approved 68ch measure for reading, and the existing 70rem media ruler where a wider featured image benefits the actual photograph. No text overlay, parallax, sticky reading rail, or new motion. Related previews retain the accepted content-card anatomy and typography.

The TOAST reference informs the independent media/prose widths and contextual product links. Alice’s existing article and homepage supply its typography and content-card continuity. Tradeoff: less theatrical arrival than B, and author curation is needed for genuinely related links.

### B — Photograph-led opening

**Thesis / focal idea:** A magazine spread introduces the story with title/details beside a substantial featured photograph at expanded widths, followed by the same calm reading column.

**Attention and rhythm:** Photograph and title as a paired opening → centered prose column → restrained end-of-article discovery. Compact and medium stack title/details, image, then article in document order. Use the same approved type, palette, spacing, static imagery, and content cards as A; distinguish it through composition, not extra decoration.

The reference’s image-led scale informs this alternative; the paired opening is an Alice-specific design proposal, not a claim that TOAST uses it. No full-bleed section or new tokens are required. Tradeoff: stronger dependence on photograph quality and framing, and long titles or missing images require more opening-layout adaptation. This is less consistent with the owner’s primary request for a simple reading experience.

## Proposed build brief — direction A

1. Preserve the shared header/footer. Use one semantic article within the main landmark and a single H1. Keep title at the approved headline scale, without an oversized display treatment for long titles. Place native post date and author name as a quiet wrapping metadata group; avoid an avatar or author bio panel by default.
2. Show the native featured image when supplied, with a responsive frame that preserves the subject. Test natural-ratio presentation before enforcing a crop; no reserved blank media area when an image is absent. Keep normal page margins and cap wide media at the approved media ruler. Do not copy the featured image into body content.
3. Render native Post Content with the approved 68ch reading measure, body-large reading text, existing headline roles, and token-based paragraph/section rhythm. Preserve author block alignment, headings, lists, quotes, captions, links, galleries, and native embeds. Respect saved user styles. Avoid overriding every article descendant with one typography rule.
4. Treat products and genuinely related stories as optional, author-selected text links in the article or a short closing group. Offer a small reusable native-block pattern for that closing group if useful; its instances remain ordinary editable content. No automatic product rail, product-card redesign, Add to Cart controls, hard-coded product selections, or fabricated relationships. No empty “Shop this story” region on articles without product references.
5. Add a restrained native Query Loop of at most two other posts under “More stories”, excluding the current post. Reuse approved editorial-card visual rules (16px/500 title, 12px date, image/title spacing and usable title link area). Expanded/medium: two columns when content fits; compact: stack. No carousel. If there are no other posts, suppress the preview region rather than display an empty recommendation message; verify the native empty-state behavior before finalizing composition. Keep a simple “All stories” link to the configured blog route, resolved natively rather than assuming every installation uses `/blog/`.
6. Comments, share widgets, estimated reading time, sticky table of contents, and author biography are deferred. No new colors, typefaces, tokens, supplied-media edits, or proposed design-rule exceptions.

### Responsive behavior and browser acceptance checks

- Enter the real post from the homepage, read through it, follow another story, return, and follow any available author-supplied product link. Verify correct destinations and no invented relevance. Product-detail presentation remains outside scope.
- Check 390×900, 768×1024, and 1440×1000, plus 320 px reflow. Confirm margins, readable measure, wrapping title/metadata, natural image proportions, and no page overflow or empty image frame. Inspect only after fonts/images settle; distinguish loading and hover artifacts from persistent layout defects.
- Sample all three existing posts; include long title, absent featured image, short article, and zero/one/multiple other-post cases when fixtures permit. Check no self-recommendation, no empty section heading, and no oversized gap before footer.
- Exercise body headings, lists, quotes, captions, inline/closing links, and wide media as available. Check keyboard access and visible focus, link recognition, 200% text resize, 44px standalone targets, reduced motion, and native content behavior. Evaluate inline-link spacing against Alice’s target rules during implementation; if a prose treatment needs an exception, bring the exact proposal to the owner first.
- Inspect media/font request failures and layout stability. Do not claim Core Web Vitals or field performance from these checks.
- After the first draft, run the art-direction critique once across all width classes and the proportionate UX/UI shopper journey review. Site Editor and physical-device checks remain deferred and unverified.

### Files and parallel coordination

**Current whole-file claims:** this sprint record, `templates/single.html`, `assets/css/content.css`, `patterns/single-post-discovery.php`, and `patterns/article-further-reading.php`. Published in issue #42 after a fresh check of Catalog #40. Tracker coordination entries and the AGENTS slice-status table take turns. Catalog owns its templates/styles, enqueue/editor setup, and WooCommerce presentation integration; its draft PR is #41. Its active shared-preview claim is respected; Single post is queued after release.

Implementation choice: extend existing article presentation in `assets/css/content.css`, already loaded on the frontend and in the editor. No new stylesheet or edits to Catalog-owned enqueue/editor-setup files are needed. Native post data and the two-post query remain dynamic blocks; the discovery pattern resolves only the configured posts-index URL through WordPress. The optional Further Reading pattern provides editable guidance, without fictional story/product URLs or automatic insertion into posts. Estimated closeout files, **not yet claimed**: `docs/frontend/component-design-system.html` and `docs/frontend/09.ui-implementation-guide.md`. Recheck and serialize shared permanent-guidance reservations after owner acceptance. Do not edit Catalog’s worktree. No `theme.json` or shared product-card changes anticipated.

Starter CI is configured for PHP syntax and JSON validation; current `dev` checks passed before parallel work. This research-only PR needs diff/CI checks; it does not represent a built frontend. Reserve the shared preview only when a task draft is ready, verify its mount/branch, and restore it afterward.

## Approval and outcome

Owner approved in chat: “i approve A — Quiet journal and the proposed build scope. keep comments deferred and proceed with implementation.” This approves the implementation approach and does not authorize merging. Rendered acceptance is pending; Site Editor remains unverified.
