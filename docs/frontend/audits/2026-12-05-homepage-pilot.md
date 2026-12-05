# Alice homepage audit pilot — 2026-12-05

Historical initial audit. Canonical finding records: HOME-001 and HOME-002 below. Fresh rechecks are in the [reassessment](2026-12-05-homepage-reassessment.md).

Scope: read-only localhost homepage, anonymous session, visible isolated Chrome via pinned @playwright/mcp@0.0.86. Screenshots are tracked in `screenshots/2026-12-05-homepage-pilot/`; raw measurements are tracked in `logs/2026-12-05-homepage-pilot/`. This pilot verifies the workflow; it is not full store or WCAG certification.

Raw capture bundle: [pilot logs](logs/2026-12-05-homepage-pilot/), including viewport metrics, interaction snapshots, console/network records, and the original capture report.

## Coverage and strengths

- Captured and measured 320×568 and 390×844 portrait, 844×390 landscape, 768×1024 portrait, 1440×900 landscape. Also captured/probed 599/600/601px and 839/840/841px widths at 900px height. Five representative full-page captures were visually inspected; boundary probes are supporting captures/measurements rather than independent complete design reviews.
- DOM measurements show no page-level horizontal overflow in the representative fresh captures. Browser scrollbars consume roughly 15px of layout width; viewport and content width are different measurements.
- Phone header keeps logo, shrinking search and utilities on one row. Footer stacks on phones and presents three groups on wider captures. Reviewed shell decisions remain approved.
- At 390×844 the native category disclosure opens on click and closes with Escape. First Tab reaches Skip to content.
- Shop the collection navigated to http://localhost:8080/shop/ and Back returned to the homepage.
- Reduced-motion emulation removed the hero is-enhanced state: stage became relative and hero height was 768px at 390×844, rather than the enhanced 2532px scroll region. This verifies the static fallback structure, not all animation timing.
- Initial homepage console check returned zero errors. Later navigation events were not comprehensively diagnosed.

## Verified findings

<a id="home-001"></a>
### HOME-001 — Editorial image collapses beside copy on phones

**Priority:** P2 · **Impact:** S2 · **Status:** Needs clarification · **Type:** Responsive presentation defect

**Intended result:** The authored compact single-column editorial layout presents a prominent supplied 3:2 image and readable copy.

**Review outcome:** At audit time, awaiting owner implementation decision; no correction was authorized by the audit.
Dimension: responsive / visual design. State: loaded homepage editorial section, 390×844 portrait; also visible at 320×568.
Evidence: [fresh viewport capture](screenshots/2026-12-05-homepage-pilot/verified-390-editorial.png), [verified live checks](logs/2026-12-05-homepage-pilot/verified-live-checks.json), [320×568 capture](screenshots/2026-12-05-homepage-pilot/home-320x568.png).
The editorial image is about 113px wide, alongside a 206px copy column, within a 343px content row. The image cannot serve as the intended prominent editorial feature.
Source: assets/css/front-page.css:217 defines a grid and :335 specifies one compact column, while rendered markup includes native is-layout-flex/is-nowrap classes.
Proposed correction: resolve the native flex/grid cascade for this section (homepage-brand-editorial__inner), ensuring computed grid display and one compact column; retain the supplied 3:2 image. The exact winning declaration still needs inspection before editing.
Migrated from the Editorial feature queue entry. No frontend change made.

<a id="home-001-recheck"></a>
**2026-12-05 fresh agent recheck:** Reproduced in a fresh run: the image remains beside the copy at approximately 122px wide at 390×844 and 83px at 320×568. See the [reassessment evidence](2026-12-05-homepage-reassessment.md#home-001).

**2026-12-05 implementation update:** The owner authorized this correction. A homepage-scoped direct-child grid selector now targets the rendered native group, including the compact single-column layout. Current status: Owner recheck. The rendered result passed at 320×568 and 390×844; rendered details are appended to the reassessment report at finding HOME-001.

<a id="home-002"></a>

### HOME-002 — Desktop journal cards shrink to narrow content widths

**Priority:** P2 · **Impact:** S2 · **Status:** Needs clarification · **Type:** Readability/presentation defect

**Intended result:** Each native post card fills its allocated responsive grid track with readable titles.

**Review outcome:** At audit time, awaiting owner implementation decision; no correction was authorized by the audit.
Dimension: visual design / content readability. State: loaded journal, 1440×900 landscape.
Evidence: [fresh viewport capture](screenshots/2026-12-05-homepage-pilot/verified-1440-journal.png), [verified live checks](logs/2026-12-05-homepage-pilot/verified-live-checks.json).
The three cards each measure 64px wide inside a 760px list, causing the longer title to wrap almost one word per line.
Source: assets/css/front-page.css:251 defines three grid tracks; native list markup also carries is-flex-container/columns-3. The observed narrow cards contradict the intended full-track layout.
Proposed correction: inspect and override native flex-item width constraints only within homepage-recent-posts so each item fills its intended grid track; retain the native Query Loop and its content.
Migrated from the Recent posts / cards queue entry. No frontend change made.

**2026-12-05 fresh agent recheck:** Reproduced in a fresh run: desktop card widths remain 64px; tablet cards are also undersized. See the [reassessment evidence](2026-12-05-homepage-reassessment.md#home-002).

**2026-12-05 implementation update:** The owner authorized this correction. Homepage journal items now reset the native width, maximum width and flex basis that made cards shrink inside their grid tracks. Current status: Owner recheck. The rendered result passed at 320×568, 390×844, 768×1024, 844×390 and 1440×900; rendered details are appended to the reassessment report at finding HOME-002.

## Observations requiring no automatic redesign

- Full-page captures show a large blank area beneath the hero. The source and approved registry deliberately allocate an extended sticky scroll sequence. A full-page still cannot prove a live scrolling gap; do not report that as a defect without scrolling through it.
- Early full-page desktop/tablet captures show overlapping category panels. A fresh load with pointer moved away did not reproduce that overlay (verified-1440-top.png). Excluded as a capture/state artifact; category behavior is not reopened.
- Journal fixture posts include pet content and Lorem Ipsum; footer/title use Your Brand Name. These are local content/identity observations, not authorization to replace merchant data.

## Thirteen-dimension review coverage

| Dimension | Pilot result |
|---|---|
| Usability | Main navigation/CTA and disclosure sampled; not all controls tested. |
| Accessibility | First keyboard focus and disclosure dismissal observed; exact contrast, complete focus traversal and screen-reader semantics not verified. |
| Visual design | Representative responsive screenshots reviewed; two P2 findings above. |
| Content/language | English labels reviewed; fixture content noted. |
| States/data | Loaded anonymous homepage reviewed; loading/error/zero-one-many states not exercised. |
| Responsive | Five representative sizes reviewed; six breakpoint boundaries captured/probed. Physical devices and touch contexts not tested. |
| Information architecture | Header, footer and section links inspected; destination coverage incomplete. |
| Interaction | Disclosure open/Escape and CTA navigation verified with pointer/keyboard; timed double-tap not tested. |
| Journey | Homepage → Shop → Back sampled; product/purchase journeys not reviewed. |
| Cognitive load | Section headings and calls to action reviewed; no user study or timed discoverability claim. |
| Trust | Placeholder fixture identity/content noted; policy accuracy not assessed. |
| Error/recovery | Escape/Back observed; validation, network failures and transactional recovery not tested. |
| Performance perception | Loaded layout and static reduced-motion fallback observed; no Lighthouse or field metric claims. |

No test suite added. Site Editor, AWS, purchases, authentication, touch emulation, full accessibility and all dynamic data states remain outside this pilot.
