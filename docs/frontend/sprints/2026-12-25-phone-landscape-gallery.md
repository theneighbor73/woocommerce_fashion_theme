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
