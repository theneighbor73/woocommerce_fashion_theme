# Homepage collection gallery

**State:** Owner review pending

**Scope:** Homepage collection cards with two, three or four native Columns children. Preserve image links, labels, focus and the existing single-row immersive treatment. No new merchant controls.

**Problem:** At 1440 × 900, adding a fourth card to the rendered native grid produced two columns and rows of 0px and 720px. The fixed-height stage collapsed the first row. The owner selected the Implement Homepage milestone.

## Direction

Use two columns for two cards, three for three on wider screens, and four for four from 1100px. Four cards use two natural-height rows below 1100px. On phones, three cards stack and two or four use two columns. Multi-row collections scroll naturally.

## Rendered review

The dedicated [homepage preview](http://localhost:8081/) now shows four cards, including a supplied image from the preview uploads. The initial layout review used the original three-card content. In the browser, temporarily removed or duplicated native card elements to check counts without changing saved content. Checked 320, 390, 600, 740, 800, 1099, 1100 and 1440px widths. All cards and images had positive dimensions and the page had no horizontal overflow. Checked the two- and four-card desktop crops and four-card phone layout visually.

At 1440 × 900, the four-card grid uses four 332px columns. At 1099 × 800 it uses two 510px columns with natural-height rows. The original three-card layout remains intact. Source images are supplied portraits. The first image is 564 × 846px and can be enlarged in the two-card desktop stage; higher-resolution merchant images are advisable for larger displays.

## Collection title comparison

The owner requested four treatments on the current images. The [interactive canvas](http://localhost:8081/wp-content/themes/alice/docs/frontend/sprints/2026-12-21-homepage-collection-label-canvas.html) starts with a dark gradient, an elevated card with its caption below the image, a text shadow, and a light gradient. Each image has a treatment selector. The global selector applies the same treatment to all images for comparison. Width controls support tablet and phone previews.

Rendered at 1440px and checked image loading, treatment switching, the elevated caption position, and the 390px layout. Text shadow alone can lose clarity over bright or detailed crops. The dark gradient is the recommended shared treatment for captions over photographs, subject to contrast checks with the final content. The elevated card keeps captions off the image and adds a visible shadow. The owner selected the dark gradient and asked for a smaller fade. The storefront now uses a fade limited to the bottom 19% of each image, with a minimum height of 5.5rem for smaller cards. White titles retain the existing typography and have a light shadow for legibility. The image zoom and keyboard focus ring remain visible above the fade. The canvas is temporary.

## Outcome

The selected treatment was applied to all four cards. Reviewed the rendered result at 1440, 390 and 320px, including the bright fourth image and keyboard focus. The owner can review the updated [homepage preview](http://localhost:8081/).
