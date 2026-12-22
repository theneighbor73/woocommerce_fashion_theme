# Editorial landing page presentation

## Goal

Support the hero gallery, collection features and brand editorial patterns on a separate page template. Show the page title above editable page content and preserve Editorial Content.

## Scope and decisions

Reuse the approved homepage presentation, including responsive grids and progressive gallery behavior. Patterns remain independent editable copies. The template supplies the title and content area. The merchant editing sprint follows this frontend work.

## Review

Check the three patterns separately and together, responsive widths, reduced motion, and homepage behavior. A temporary rendering fixture on the isolated preview reproduced the template structure with all three patterns. At 1440 × 900 the collection used three columns and the brand image aligned with the grid. At 390 × 844 the sections stacked without horizontal overflow. Gallery enhancement and chapter initialization were observed. The fixture was removed after review.

The registered template and owner insertion workflow still need an authenticated editor check. The hero pattern supplies a level-one heading by default. When using the page title as the main heading, set the hero heading to level two in the editor. The homepage was also checked at 1440 × 900 with its gallery enhancement and three-column grid intact. Draft PR [#200](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/200) is ready for owner review on the [isolated preview](http://localhost:8081/). Create a page, select Editorial Landing Page, and insert the three patterns. Save and review the page. The merchant editing sprint follows frontend acceptance.

## Owner feedback

The owner reviewed Slider One and requested better presentation for ordinary paragraphs, images and headings. The page uses the Editorial Landing Page template.

Default text and images now share a centered reading width. Native wide and full alignments remain available. Desktop and mobile review of Slider One confirmed the reading width, image alignment, full-width gallery and no horizontal overflow. The owner's page content was left intact.
