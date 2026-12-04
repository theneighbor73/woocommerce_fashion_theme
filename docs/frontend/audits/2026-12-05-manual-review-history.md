# Frontend manual review history

Migrated on 2026-12-05 from the former Project Tracker refinement queue. These are historical records, not a new agent verification. **Reviewed** means the owner manually accepted the result at that time. Prior acceptance remains valid history and does not exclude the component from fresh reassessment.

All recorded fields are retained below. Empty original fields are marked Not recorded; missing screenshots or runtime proof have not been invented. Original review dates were not recorded. Pending review areas are retained too.

Active findings are in the [homepage reassessment](2026-12-05-homepage-reassessment.md). The two pilot findings originate in the [pilot report](2026-12-05-homepage-pilot.md). Lasting approved design decisions remain in the [UI Registry](../09.ui-registry.md).

## HIST-001 — Header category panel

**Component:** Header category panel

**Observed problem:** With DevTools set to iPad Pro 13, the first tap both opens the panel and navigates to the category.

**Viewport / state:** Tablet

**What works so far:** With DevTools set to iPad Mini, the first tap opens the panel; the second tap closes it.

**Intended result:** A single tap opens the panel. A later tap on the same category closes it. A second tap within 250 ms navigates to the category destination.

**Clarification note:** Verify the 250 ms double-tap behavior on a physical phone if DevTools emulation does not reproduce it.

**Priority:** P1

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-002 — Header category panel

**Component:** Header category panel

**Observed problem:** After the panel opens, moving the pointer away from the top-level category and into the panel area closes it. Hovering Men can also show Women's subtree instead of Men's.

**Viewport / state:** Desktop

**What works so far:** Hovering a top-level category in the header opens the panel.

**Intended result:** Keep the panel open as the pointer enters it, show only the active top-level category's subtree, then close it when the pointer leaves the panel.

**Clarification note:** Not recorded.

**Priority:** P1

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-003 — Header category panel

**Component:** Header category panel

**Observed problem:** With DevTools set to iPhone SE, the first tap neither opens nor navigates. With iPhone 16, the first tap navigates immediately.

**Viewport / state:** Mobile, landscape

**What works so far:** Portrait view works as intended.

**Intended result:** In landscape, match tablet interaction: one tap opens; a later tap closes; a second tap within 250 ms navigates.

**Clarification note:** Device profiles behave differently; verify double-tap navigation on a physical phone.

**Priority:** P1

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-004 — Header composition — landscape, tablet, desktop

**Component:** Header composition — landscape, tablet, desktop

**Observed problem:** The logo, search field, and right-side navigation/utilities do not have even, harmonious spacing; the right group can feel crowded at narrower widths.

**Viewport / state:** Landscape mobile, tablet, desktop

**What works so far:** Logo left, search in the middle, category navigation and utilities on the right.

**Intended result:** Balance spacing within each group and between groups; let the search field shrink and shift left to make room for the right group.

**Clarification note:** Refined spacing; logo capped at 80px on tablet and short landscape, and 112px on desktop.

**Priority:** P1

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-005 — Header composition — portrait mobile

**Component:** Header composition — portrait mobile

**Observed problem:** The hamburger looked too wide, and the utility buttons’ 44px targets made the user-to-cart gap feel larger than the search-to-user gap.

**Viewport / state:** Portrait mobile

**What works so far:** The hamburger opens the category drawer; search and utility controls remain usable.

**Intended result:** Group hamburger and logo on the left, search in the middle, and utility icons on the right, with even optical spacing within and between groups.

**Clarification note:** Refined compact glyph and utility artwork spacing; search shrinks within its grid track. Logo caps at 64px and 48px below 360px.

**Priority:** P1

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-006 — Hero

**Component:** Hero

**Observed problem:** Not recorded.

**Viewport / state:** Not recorded.

**What works so far:** Not recorded.

**Intended result:** Not recorded.

**Clarification note:** Not recorded.

**Priority:** Not recorded.

**Status:** Not reviewed

**Review outcome:** No manual acceptance recorded; coverage remained pending at migration.

## HIST-007 — Collection features

**Component:** Collection features

**Observed problem:** Not recorded.

**Viewport / state:** Not recorded.

**What works so far:** Not recorded.

**Intended result:** Not recorded.

**Clarification note:** Not recorded.

**Priority:** Not recorded.

**Status:** Not reviewed

**Review outcome:** No manual acceptance recorded; coverage remained pending at migration.

## HIST-008 — Product collection / cards

**Component:** Product collection / cards

**Observed problem:** It looks nothing like the product card in design system. And remove the "sale" badge on product card thumbnail.

**Viewport / state:** Tablet, Mobile, Desktop

**What works so far:** Not recorded.

**Intended result:** Not recorded.

**Clarification note:** Not recorded.

**Priority:** Not recorded.

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-009 — Product collection / cards

**Component:** Product collection / cards

**Observed problem:** Don't arrange multiple products per row, 1 product per row provides better editorial aesthetics on mobile

**Viewport / state:** Mobile

**What works so far:** Not recorded.

**Intended result:** Not recorded.

**Clarification note:** Not recorded.

**Priority:** Not recorded.

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-010 — Product collection / cards

**Component:** Product collection / cards

**Observed problem:** Don't arrange 4 products per row, 2 product per row provides better editorial aesthetics on tablet

**Viewport / state:** Tablet

**What works so far:** Not recorded.

**Intended result:** Not recorded.

**Clarification note:** Not recorded.

**Priority:** Not recorded.

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-011 — Editorial feature

**Component:** Editorial feature

**Observed problem:** On the localhost pilot, the image stays beside the copy and shrinks to about 113px wide instead of stacking.

**Viewport / state:** 390×844 portrait; also observed at 320×568

**What works so far:** Content and Our story action remain visible; tablet/desktop image is larger.

**Intended result:** Restore the authored compact single-column editorial layout with a readable full-width image.

**Clarification note:** Playwright pilot 2026-12-05; verified fresh viewport capture and DOM bounds. Inspect WordPress flex/grid style precedence before implementing.

**Priority:** P2

**Status:** Needs clarification

**Active record:** [HOME-001](2026-12-05-homepage-pilot.md#home-001). This section preserves the former queue entry only.

## HIST-012 — Recent posts / cards

**Component:** Recent posts / cards

**Observed problem:** At desktop, each journal card is only 64px wide inside a 760px list; titles wrap word by word.

**Viewport / state:** 1440×900 landscape

**What works so far:** Three posts render, with links, images and dates; compact cards fill the available width.

**Intended result:** Let each card fill its intended grid track while retaining native post content.

**Clarification note:** Playwright pilot 2026-12-05; verified fresh viewport capture and DOM bounds. Inspect native flex-item width constraints alongside grid rules.

**Priority:** P2

**Status:** Needs clarification

**Active record:** [HOME-002](2026-12-05-homepage-pilot.md#home-002). This section preserves the former queue entry only.

## HIST-013 — Footer

**Component:** Footer

**Observed problem:** Site title and Site tagline placement is weird

**Viewport / state:** Tablet

**What works so far:** Not recorded.

**Intended result:** Not recorded.

**Clarification note:** Not recorded.

**Priority:** Not recorded.

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-014 — Footer

**Component:** Footer

**Observed problem:** Site title and Site tagline in first group within the row block: its spacing with the second group is narrower than the spacing between the second group and the third group

**Viewport / state:** Mobile

**What works so far:** Not recorded.

**Intended result:** Not recorded.

**Clarification note:** Not recorded.

**Priority:** Not recorded.

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-015 — Footer

**Component:** Footer

**Observed problem:** On landscape view, the three groups did not share the intended top line and layout was not evenly distributed. The Site title used the wrong typeface and scale on the live page.

**Viewport / state:** Tablet, desktop, landscape mobile

**What works so far:** Three groups render in equal-width columns with a shared top edge; site title uses Cormorant Garamond at an approved headline scale.

**Intended result:** Distribute Site identity, Explore, and Customer care in equal-width columns with a shared top edge. Give the Site title the Cormorant Garamond typeface and an approved headline scale.

**Clarification note:** Owner approved the footer after review.

**Priority:** P2

**Status:** Reviewed

**Review outcome:** Owner manual approval before migration; reassessment may identify refinements without replacing this approval.

## HIST-016 — Global layout / spacing

**Component:** Global layout / spacing

**Observed problem:** Not recorded.

**Viewport / state:** Not recorded.

**What works so far:** Not recorded.

**Intended result:** Not recorded.

**Clarification note:** Not recorded.

**Priority:** Not recorded.

**Status:** Not reviewed

**Review outcome:** No manual acceptance recorded; coverage remained pending at migration.

