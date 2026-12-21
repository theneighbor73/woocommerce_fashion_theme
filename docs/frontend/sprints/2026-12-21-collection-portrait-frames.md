# Homepage collection portrait frames

**State:** Owner review

**Scope:** Homepage collection with exactly two cards. Preserve the 3:4 portrait frame and allow the page to scroll through both images.

**Problem:** In landscape immersive layouts the section and image frames are limited to the viewport height. Reproduce on the homepage with two cards at a wide, short viewport.

## Rendered review

[Homepage preview](http://localhost:8081/) on branch `codex/167-collection-portrait-frames`, based on `df53391`.

- At 1200 × 700, each frame measured 553 × 737px. The page scrolls through the full frames. Both images loaded from the preview origin at DPR 1.
- At 844 × 390 and 390 × 844, frames retained 3:4 proportions. No horizontal overflow at 390px.
- At 1440 × 900, the section was static and the frame measured 673 × 897px. The image link received visible keyboard focus and points to the preview shop.
- Browser-only copies of the grid with three and four cards retained their immersive layout at 1440px. These counts were simulated, and the saved storefront has two cards.
- The first image is 564px wide and may soften at larger desktop widths. The source was unchanged.
- Reduced motion removed image transitions. Tab moved visible focus to the next link, and the shop route loaded on the preview port.
- The shared browser profile was busy, so review used the toolkit's isolated Playwright MCP bridge.

## Outcome

Owner review pending.
