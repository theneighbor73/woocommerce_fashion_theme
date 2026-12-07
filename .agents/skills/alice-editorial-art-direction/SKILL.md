---
name: alice-editorial-art-direction
description: Research and direct Alice's fashion editorial mood, image-led homepage pacing, photography suitability, and coherence across sections. Use for aesthetic direction and visual review alongside UI Visual Composition and Alice UX/UI Audit.
---

# Alice Editorial Art Direction

Judge the page as one experience before judging individual components. Ask what a visitor feels in the first few seconds, what draws their eye next, and whether the page sustains a recognizable point of view while keeping shopping clear.

Alice's current owner-selected direction is **quiet luxury and calm**, informed by the overall mood of Almada Label, Deadly Ponies, and Comptoir des Cotonniers. Treat those sites as references for judgment, not layouts to copy. Confirm the direction with the owner if a later brief changes it. The owner is open to replacing the supplied hero photos when alternatives are available; do not substitute or create media independently.

The owner's 2026-12-06 homepage brief calls for the hero's photographic impact to continue through more of the page. Large, immersive photographs should carry the early visual story; useful negative space should come primarily from light, setting, and subject placement *inside the image*. Smaller collection and product grids can follow as quieter shopping moments. The owner's “80%” describes the desired emphasis, not a fixed height or image-count requirement. Use the approved homepage direction recorded in this skill, and verify the current section order and 70rem media ruler against the Project Tracker, Design Foundations, and UI Tokens before proposing a layout.

The follow-up brief applies this visual direction across Alice's image-bearing pages, excluding the shared header and footer. Preserve Alice's approved typography and button voice. On the homepage, place closely grouped collection imagery immediately after the hero, then the existing brand feature as a later large image chapter; the owner does not want two wide rectangular photographs stacked at the opening. Keep the quieter native product grid and recent-post grid on the same centered width span at medium and expanded widths. The owner favors Comptoir's photographic scale and rhythm; Zara's closely spaced product photos are the reference for a connected product-grid look throughout the store. Source photos' consistent framing and backgrounds matter alongside the gap. Functional cart, checkout, and account screens remain task-led.

Read the [Project Tracker](../../../docs/07.project-tracker.md), implementation mappings in the [UI Implementation Guide](../../../docs/frontend/09.ui-implementation-guide.md), [Design Foundations](../../../docs/frontend/design-system-reference.html), [Component Design System](../../../docs/frontend/component-design-system.html), [UI Tokens](../../../docs/frontend/08.ui-tokens.md), and [User Journeys](../../../docs/constraints/03-user-journeys.md) before reviewing or changing Alice. Use [UI Visual Composition](../ui-visual-composition/SKILL.md) for visual-composition reasoning and [Alice UX/UI Audit](../alice-uxui-audit/SKILL.md) for rendered evidence and rechecks.

## What to judge

- **Arrival:** the combined impression of header, hero image and crop, overlay, headline, action, and first transition. Describe the mood in plain language and identify which visible choices produce it.
- **Continuity:** whether photography, color, typography, copy, and section order tell one fashion story. Separate theme decisions from merchant-supplied content and data.
- **Editorial pacing:** compare adjacent sections for varied scale, alignment, density, and pauses. Identify repeated formulas and accidental empty space; measure combined boundary space, not only each section's padding.
- **Photographic takeover:** identify where the page moves from immersive imagery into bounded cards or background-color space. Judge whether that transition arrives too early, and whether subsequent image chapters have enough scale and distinct composition to sustain the story. Do not assume every section should be full bleed.
- **Image-internal space:** inspect each actual supplied photograph for subject placement, environment, light, usable copy area, crop tolerance, and resolution at phone and desktop sizes. Distinguish space within the photograph from empty page padding. Flag when a proposed composition needs a differently framed owner-supplied image.
- **Grid cohesion:** judge image-to-image distance separately from outer page margins. Check whether adjacent product photographs share enough framing, subject scale, and background character to read as a connected edit; narrowing gaps alone cannot create that effect. Keep prices, titles, and focus states readable.
- **Commerce:** whether collections and products feel curated while names, prices, navigation, and actions remain clear.
- **Responsive mood:** check that the intended feeling survives phone, tablet, and desktop compositions, including the actual count and final row of repeated cards.

Explain the intended feeling, cite visible evidence, and name the highest-impact changes. Test proposals against the whole page, not isolated screenshots. When the owner's taste or available imagery leaves a material choice unresolved, present a small number of coherent directions and ask for that choice. Do not turn aesthetic preference into a universal numeric rule.

For a photography-led homepage proposal, show the sequence of image chapters and quieter shopping moments from hero to footer. For each proposed chapter, name the photograph, its intended scale and crop, where copy and a shopping path sit, and what changes at compact widths. Separate compositions possible with current media from those needing new owner-supplied photography. Compare the proposal against the approved section order and media ruler; record a precise proposed guidance change for owner review before implementation.

For other slices, identify where a large photograph can establish a collection, product, or editorial story without delaying the customer's task. Apply the proposed close product-grid spacing only to product listings, not editorial text or general layout gutters. Use the owner-approved direction above and relevant design guidance; recheck live references before claiming their current appearance.

Preserve approved Alice rules, supplied-media restrictions, accessibility, and native WordPress/WooCommerce behavior. Propose changes to approved design guidance for owner review before replacing it. A critique alone does not authorize frontend implementation; use the project's finding workflow and self-review after authorized changes.
