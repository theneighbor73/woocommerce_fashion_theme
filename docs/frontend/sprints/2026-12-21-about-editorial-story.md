# About editorial story — temporary sprint record

**State:** Building; owner approved Direction A and the About-only exception on 2026-12-21.
**Scope:** `/about/` at compact, medium, and expanded widths. Replace the sample About body with two photography-led story sections using native blocks. Preserve Contact, policy pages, the shared shell, and commerce flows.
**Problem:** The current About route shows WordPress sample copy in the standard Page composition. That does not convey the intended fashion brand story.

## Direction

The owner wants a quiet, minimal editorial mood like [Almada's About page](https://almadalabel.com/pages/about-us), with two photography-led sections and accompanying typography. Placeholder copy is authorized. [Deadly Ponies' About page](https://deadlyponies.com/pages/about) was also supplied. Almada's concise brand narrative and image sequence suggest space for imagery and short text; Deadly Ponies separates an origin story from a vision passage. These are visual/editorial references, not evidence of shopper performance. Alice currently uses a conventional page title, optional featured image, and prose measure.

- **A — wide opening, intimate second chapter (selected):** A wide image and spare introduction establish the mood. A narrower portrait beside a limited text column then makes the story feel closer. Approved display type, neutral canvas, body copy, and generous token spacing carry the hierarchy. At compact widths, images precede their respective text and the second chapter stacks.
- **B — alternating editorial spreads (not selected):** Two more evenly weighted photo/text splits alternate sides, producing a more active magazine rhythm. It would give both images equal emphasis but reduce the calm opening the owner prefers.

Use `editorial-hero-image-gallery/desktop-hero-image1.png` for the wide opening and `homepage-collection-feature/collection-feature-2.jpg` for the portrait provisionally. Both are existing supplied assets; the owner can replace them later. Copy is illustrative and must not assert real founders, manufacturing, sourcing, or sustainability. The photo crops and source resolution require rendered review.

**Approved page exception:** The Sitemap maps About to Standard Page, and Design Foundations describes ordinary pages as title, optional image, and prose. The owner approved an About-only native block template for a two-chapter story, replacing the current sample body. Update the sitemap mapping for About; keep the reviewed ordinary-page treatment for other pages. Tradeoff: editing the existing About page body will no longer change this route; the owner edits the About template's blocks in the Site Editor. No custom block or business logic is needed.

**Checks:** Confirm `/about/` contains one H1 and exactly two media-led sections; images load, crop acceptably, and do not upscale at relevant widths; text remains readable and ordered at 390, 768, and 1440px; no horizontal overflow; header/footer and `/contact/` retain their reviewed presentation; About links stay on the dedicated preview port. Check the Site Editor representation where accessible and report anything unverified.

## Rendered review

[Dedicated About preview](http://localhost:8081/about/) serves `codex/172-about-editorial-story` on its own web container. The original port 8080 mount and storefront were healthy before preview startup.

The first 1440px render had excessive top space because `.site-main` padding compounded the About section padding. WordPress's constrained layout also centered the title and second chapter heading independently of their text. The main spacing was removed only for the About route, and both text groups use default block layout; a second browser pass confirmed aligned headings at 1440 and 390px. The initial full-page screenshots showed a translucent header menu artifact during browser capture; a separate 768px viewport screenshot and `elementFromPoint` check showed the live page unobscured.

Art direction critique at 390, 768, and 1440px: the wide, light opening remains the clear focal point, followed by a warmer and more intimate portrait. The display title and short statement retain Alice's serif identity while the copy stays subordinate to the imagery. The two photo chapters differ in scale and pace without becoming a repeated split grid. At 390px the image-first reading order remains clear; at 768px the second chapter holds a readable side-by-side relationship. The reused images are a provisional editorial fit, not a claim of Alice's actual origin or production.

Browser checks: one H1 and two About sections; no horizontal overflow at 320, 390, 768, or 1440px. At 1440px, the opening source is 1672×941 with a 1360×765 box; the portrait is 700×990 with a 596×844 box. At 768px, boxes are 705×397 and 337×476. At 390px, boxes are 343×429 and 343×485; at 320px, 273×341 and 273×386. Device pixel ratio was 1 in the browser check. Both images loaded from the dedicated preview's theme path and showed no obvious crop or compression problem. These theme-file images have no attachment-generated `srcset`; the single source is large enough for the measured slots. The footer's Our story link resolves to port 8081. `/contact/` has no About sections or About stylesheet and no horizontal overflow. Site Editor editing remains unverified because the owner has not asked the agent to operate editor controls.

## Outcome

Pending owner review.
