# Phone landscape brand feature and gallery thumbnails

Issue #232 · branch `codex/232-landscape-gallery` · preview http://localhost:8084/

## Goal and rule

Keep the brand feature readable on short phone landscape viewports and the product gallery thumbnails at the documented 3:4 ratio. The component guide specifies portrait thumbnails and a 128px maximum. The gallery remains WooCommerce native.

## Reproduction and change

At 844×390, immersive snap and the paired three column layout squeezed brand copy to 244px and fixed its inner stage at 326px. The short landscape layout now uses two equal columns and natural section height; snap starts at 501px viewport height. At 390×844, WooCommerce's thumbnail strip 5:1 aspect and image maximum height compressed the 80px thumbnail to 69px tall despite the theme's 3:4 image ratio. The strip height now follows its content and the image renders at 80×106px.

## Checks

Dedicated preview ready on port 8084. Browser checks at 844×390: brand inner static, 375px copy column, 250px natural height. At 390×844: first thumbnail 80×106px. A temporary DOM clone to 12 thumbnails produced 870px scroll width in a 343px strip with horizontal overflow auto. This confirms CSS capacity, not native selection for 12 real gallery images. Four real gallery images were present. The theme has no gallery count slicing; WooCommerce owns the list. Physical phone review and a real 12 image product remain unverified.

## Owner review follow-up

The first landscape check missed a narrower 667×375 phone. There, the paired composition still used three columns and left only 191px for copy. The short landscape rule now starts at 600px; at 667×375, the copy column is 294px and the natural section height is 324px. This width is added to the review conditions.

The portrait hero was visibly soft before cookie clearing. At 390×844, its saved full-width `sizes` hint selected a 599×337 source for a 375×844 cover box. The source could not cover the crop height. The theme now sets the editorial Gallery's `sizes` hint to 178svh in portrait; the browser selects a 1536×864 source for the first slide and the original source for the second. The first slide reports 1502×845 density-corrected natural size, covering the 844px rendered height. No theme hero code reads cookies. Whether a remote cache or session cookie changes source behavior on the owner's site remains unverified.

## Second owner review follow-up

At 667×375 the brand feature still looked disproportionate: the heading was 28px/36px, took three lines, and a 24px inset on each side left 246px for text. The short landscape rule now uses the approved 24px/32px headline-small tokens and removes the paired composition's copy inset. The heading takes two lines and the section is 256px high. At 932×430 it is 279px high, with the same two-line heading. This viewport and visual screenshot review were missing in the first handoff.

The Oxford Shirt variation reproduced the Mini-Cart defect at 390px. The sale total reduced the product cell to 166px, forcing the 134px stepper and 48px remove target onto separate lines. The row now uses a two-column image/details grid and places the total at the upper right of the details area. At 390px the quantity and remove targets share a 190×48px line; the 104×139px image ends below them, and the row height is 172px including padding. At 320px the 80×107px image stays 3:4 and the item row grows to 169px, as the owner chose, to retain legible details and 48px controls. The component specimen currently permits wrapping; the single-line treatment is proposed for permanent guidance after owner visual acceptance.

At 667px landscape, the footer's centered content ruler is 528px. Four columns would be only 114px wide after gaps, which does not fit the navigation and social targets cleanly. The owner requested the fallback pairing. At short landscape phone widths from 600 through 1023px, identity and Follow us share row one; Explore and Customer care share row two. At 667px both columns are 252px, and at 932px both are about 317px. The 1024px iPad viewport retains four columns; 390px portrait retains one. This changes the documented 840px four-column breakpoint for short phone landscape only; permanent guidance awaits owner acceptance.

## Third owner review follow-up

The owner showed a 768px iPad portrait footer still pairing identity with Explore and Customer care with Follow us, and requested the short groups to share a row there too. The footer pairing now applies throughout 600–839px regardless of orientation, plus short landscape widths from 840–1023px. At 768×1024 the footer has two 302px columns ordered identity + Follow us, then Explore + Customer care. At 1024×768 the four-column iPad landscape layout remains. The permanent component guide still states a four-column breakpoint at 840px, so this scoped short-landscape exception and revised medium pairing await rendered acceptance before documentation closeout.

For the brand feature, the owner clarified that the image should dominate the medium landscape composition and that the copy should fit within the image height. Before revision, the 600×360 viewport had a 174px image beside 256px of copy. The layout now uses a 1.3:0.7 image/copy column ratio, a content-led row, and a covering image frame that reaches the copy height. Measured viewport → image / copy: 600×360 → 339×312 / 182×312; 667×375 → 382×312 / 206×312; 768×500 → 448×299 / 241×299; 844×390 → 487×325 / 262×325; 932×430 → 544×363 / 293×363. At 1024×500 the existing wider composition measures 625×416 image beside 304×300 copy. Selected image sources covered each tested frame without upscaling. The real device and owner visual check remain pending.

## Fourth owner review follow-up

The owner requested the second footer column farther right and the brand copy to stay at most 85% of the image height on phone landscape and iPad portrait. The footer now uses a 1.3:0.7 track ratio from 600–739px and a 1.45:0.55 ratio from 740–839px, also on short landscape widths through 1023px. At 768×1024 the second column is about 166px wide and starts farther right; the three social targets and Customer care links remain readable.

The brand description is visually clamped to two lines on these medium layouts; the complete text stays in the native Paragraph block. The copy now uses its natural height, centered beside the image. CSS aspect ratios provide a stable initial image frame; a ResizeObserver in the existing homepage visual module sets the image minimum height to the measured copy height divided by 0.85 after font or content changes. Without ResizeObserver, the current content still fits through CSS and a window resize fallback measures the copy. The snap query now matches the CSS 501px short-landscape cutoff.

Measured viewport → copy / image height after enhancement: 600×360 → 264/314px (84%); 667×375 → 264/354px (75%); 768×500 → 232/344px (67%); 844×390 → 232/325px (71%); 932×430 → 232/363px (64%); 768×1024 → 312/372px (84%). A temporary longer merchant title at 768×1024 changed the pair to 456/537px (84.9%), confirming resize adaptation. The browser rendered check shows the description ellipsis and the iPad portrait footer arrangement. Physical device verification remains pending.

## Fifth owner review follow-up

The owner pointed out that the phone landscape brand image edge no longer matched the second collection card edge. The short-landscape override had forced an independent two-column grid, overriding the existing composition variables. It now inherits `--homepage-composition-columns` and `--homepage-composition-image-span`: three cards use three columns and the brand image spans two; two cards use two columns and span one; four cards below 1100px use two columns and span one. At 600×360, 667×375, 768×500, 844×390, and 932×430 with three real cards, the second card and brand image right edges differ by 0px. Temporary DOM checks with two and four cards at 667px confirmed the brand edge matches the first card boundary for those two-column layouts. The image/copy height ratios remain at or below 0.85. At 667×375, the image is 397×318px and copy 191×264px; its 667×375 selected source covers the crop.

The footer's unequal track ratio pushed the second group too far right. The medium two-row layout now centers two 10rem tracks with the approved large spacing token. At 768px portrait, the content group starts are 189px and 405px, giving roughly balanced visible space on each side while leaving the divider and legal ruler unchanged. At 667px landscape the group starts are 138px and 354px. The native links and social controls remain readable.

## Sixth owner review follow-up

The owner requested slightly smaller account and cart artwork in phone portrait and short phone landscape header layouts. The visual masks and signed-in account icon fallback now measure 20×20px in those viewports; the 44×44px native links and buttons remain unchanged. The portrait account rule that enlarged its SVG to 26.4px is neutralized within the same phone media scope. Browser checks at 320×700, 390×844, 667×375, and 932×430 measured 20px icons and 44px targets; 1024×768 retained 24px icons and 44px targets. A shopper-session cart badge remained positioned with the smaller cart icon. The signed-in avatar replacement was covered by CSS but was not authenticated for rendered verification.

## Seventh owner review follow-up

The owner liked the centered paired footer but found the two columns too close together. The medium layout keeps the two 10rem tracks and `justify-content: center`, with a wider responsive gap of `clamp(5rem, 18vw, 8rem)`. At 768×1024, the column starts moved from 189/405px to 153/441px. The outer track margins within the content viewport remain balanced (the 15px difference in `innerWidth` measurements is the scrollbar). At 600×360 the starts are 79/347px; at 667×375, 106/386px; at 932×430, 234/522px. The 1024px four-column layout remains unchanged.

## Eighth owner review follow-up

The owner found that tapping a regular navigation parent on a touch landscape phone or iPad followed its URL while a product category parent opened its panel. The About item has a native child list, but the touch handler only recognized a WooCommerce category child list. It now recognizes either direct child list. At 667×375 and 768×1024 in touch browser contexts, the first About tap keeps the home URL and displays its child panel; at 667×375 Men still expands, while Blog, which has no children, follows its URL. At 390×844, the compact drawer already displays both category and regular child links inline; the parent remains a direct link in that layout. Physical device verification remains pending.

## Ninth owner review follow-up

The owner saw the compact hamburger briefly appear open on every page load. The server rendered the native `<details>` with `open`, then the interactivity initializer closed it below 600px. The wrapper now renders closed; initialization opens it only on wider layouts. The wider no-script state exposes a visible native summary so the menu remains reachable if JavaScript fails. Raw response markup has no `open` attribute. At 390px with JavaScript enabled and disabled, the menu starts closed and tapping the hamburger opens its navigation. At 667px and 768px with JavaScript, navigation initializes open; at 768px without JavaScript, the visible summary opens it. This eliminates the initial open state that caused the flash. Physical phone reload review remains pending.
