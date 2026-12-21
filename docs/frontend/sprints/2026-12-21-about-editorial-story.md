# About editorial story — temporary sprint record

**State:** Building; owner approved Direction A, then requested independently portable chapters and a Page template usable beyond About on 2026-12-21.
**Scope:** `/about/` at compact, medium, and expanded widths, plus an optional editorial template for any Page. Replace the sample About body with two photography-led story sections using native blocks; register each chapter as its own inserter pattern. Preserve Contact, policy pages, the shared shell, and commerce flows.
**Problem:** The current About route shows WordPress sample copy in the standard Page composition. That does not convey the intended fashion brand story.

## Direction

The owner wants a quiet, minimal editorial mood like [Almada's About page](https://almadalabel.com/pages/about-us), with two photography-led sections and accompanying typography. Placeholder copy is authorized. [Deadly Ponies' About page](https://deadlyponies.com/pages/about) was also supplied. Almada's concise brand narrative and image sequence suggest space for imagery and short text; Deadly Ponies separates an origin story from a vision passage. These are visual/editorial references, not evidence of shopper performance. Alice currently uses a conventional page title, optional featured image, and prose measure.

- **A — wide opening, intimate second chapter (selected):** A wide image and spare introduction establish the mood. A narrower portrait beside a limited text column then makes the story feel closer. Approved display type, neutral canvas, body copy, and generous token spacing carry the hierarchy. At compact widths, images precede their respective text and the second chapter stacks.
- **B — alternating editorial spreads (not selected):** Two more evenly weighted photo/text splits alternate sides, producing a more active magazine rhythm. It would give both images equal emphasis but reduce the calm opening the owner prefers.

Use `editorial-hero-image-gallery/desktop-hero-image1.png` for the wide opening and `homepage-collection-feature/collection-feature-2.jpg` for the portrait provisionally. Both are existing supplied assets; the owner can replace them later. Copy is illustrative and must not assert real founders, manufacturing, sourcing, or sustainability. The photo crops and source resolution require rendered review.

**Approved page exception and owner revision:** The Sitemap mapped About to Standard Page, and Design Foundations describes ordinary pages as title, optional image, and prose. The owner approved a slug-specific native block template for About, then asked to make both chapters independently portable and offer the editorial layout to any Page. About's template composes the two registered patterns and still replaces its old sample body. A `theme.json` custom Page template titled Editorial Content renders the selected page's own `Post Content`; an author inserts either chapter as an independent, unsynced pattern. This avoids sharing About's placeholder copy across pages. Other pages retain the reviewed standard template unless they opt in. Tradeoff: About's saved page body remains hidden by its slug-specific template; other editorial pages require authors to insert the desired patterns into their own page content. No custom block or business logic is needed. [WordPress custom template guidance](https://developer.wordpress.org/themes/global-settings-and-styles/custom-templates/) supports a registered template file and `Post Content` for page-owned content.

**Checks:** Confirm `/about/` contains one H1 and exactly two media-led sections; images load, crop acceptably, and do not upscale at relevant widths; text remains readable and ordered at 390, 768, and 1440px; no horizontal overflow; header/footer and `/contact/` retain their reviewed presentation; About links stay on the dedicated preview port. Check the two separate pattern registrations and the Page template registration. Check the Site Editor representation where accessible and report anything unverified. Retest the rendered page after the pattern split.

## Rendered review

[Dedicated About preview](http://localhost:8081/about/) serves `codex/172-about-editorial-story` on its own web container. The original port 8080 mount and storefront were healthy before preview startup.

The first 1440px render had excessive top space because `.site-main` padding compounded the About section padding. WordPress's constrained layout also centered the title and second chapter heading independently of their text. The main spacing was removed only for the About route, and both text groups use default block layout; a second browser pass confirmed aligned headings at 1440 and 390px. The initial full-page screenshots showed a translucent header menu artifact during browser capture; a separate 768px viewport screenshot and `elementFromPoint` check showed the live page unobscured.

Art direction critique at 390, 768, and 1440px: the wide, light opening remains the clear focal point, followed by a warmer and more intimate portrait. The display title and short statement retain Alice's serif identity while the copy stays subordinate to the imagery. The two photo chapters differ in scale and pace without becoming a repeated split grid. At 390px the image-first reading order remains clear; at 768px the second chapter holds a readable side-by-side relationship. The reused images are a provisional editorial fit, not a claim of Alice's actual origin or production.

Browser checks on the initial draft: one H1 and two About sections; no horizontal overflow at 320, 390, 768, or 1440px. At 1440px, the opening source is 1672×941 with a 1360×765 box; the portrait is 700×990 with a 596×844 box. At 768px, boxes are 705×397 and 337×476. At 390px, boxes are 343×429 and 343×485; at 320px, 273×341 and 273×386. Device pixel ratio was 1 in the browser check. Both images loaded from the dedicated preview's theme path and showed no obvious crop or compression problem. These theme-file images have no attachment-generated `srcset`; the single source is large enough for the measured slots. The footer's Our story link resolves to port 8081. `/contact/` had no editorial sections or horizontal overflow. Site Editor editing remains unverified because the owner has not asked the agent to operate editor controls.

After the owner-requested split, the About template references two separate `alice-theme/` patterns. The first pattern no longer owns the page H1; About supplies its static title, and the optional Editorial Content template supplies each page's Post Title above its own Post Content. This keeps standalone pattern insertions from duplicating the page title. The second rendered pass at 320, 390, 768, and 1440px still showed exactly two chapters, one H1, loaded images at the measured source/box sizes, and no horizontal overflow. Contact still has no editorial chapters. Both new PHP pattern files pass syntax checks, and `theme.json` parses as JSON. Public REST requests for template and pattern registries returned 401, so picker presence, insertion, saving, and independently edited page output remain unverified pending the owner's editor review.

## Outcome

Pending owner review.

### Portrait placement and page editing

The owner requested Image left and Image right choices for the portrait chapter. Register these as native Group styles and apply them to the Group containing the image and text. The columns swap at wider widths and stack with the image first on phones. WordPress also lists these styles for other Group blocks. Their layout rules apply only to the portrait chapter.

The Editorial Content template renders each selected page's own content. Authors can insert either chapter and edit its copy, image and Group style in the Page editor. About still uses the slug-specific template until Editorial Content is selected for that page. Its current chapters remain in the template, and its saved page body contains the original sample content. Move the chapters into the About page content before switching its template.

Browser checks confirmed the right style swaps the columns at 1440px and stacks the image first at 390px by applying the style class in the browser. Saving the style in the authenticated editor remains unverified.
