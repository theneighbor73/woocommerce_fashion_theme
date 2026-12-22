# Native editorial templates

## Goal

Include the approved editorial sections directly in the two native templates. Show ordinary content examples and retain Page Content for merchant additions.

## Decisions

Template edits are shared. Merchants can duplicate and assign a custom template for individual layouts. Preserve existing page introductions without repeating the H1. Reuse existing patterns and WooCommerce blocks.

## Review

The isolated preview on port 8084 was checked at 1440 and 390 pixels with a temporary read-only page fixture. Both templates rendered their sections with one H1. The landing gallery enhanced successfully and no horizontal overflow was observed. The fixture was removed without changing saved pages.

The existing gallery uses an H1 on the homepage. The editorial variant reuses its composition with an H2. Template duplication and authenticated saving remain unverified. Dependencies are #199 and #201.

## Reading width and paragraph example

The ordinary example ends with the requested long paragraph. Both editorial templates match the single-post body reading measure for ordinary content and the example, while preserving wide and full alignments.

Read-only browser checks measured 796.4px for the single-post content and both editorial paragraph examples at 1440px. At 390px the editorial paragraphs measured 343px without horizontal overflow. The preview contains a saved customized template, so a temporary fixture checked the fresh theme template. Saved customizations were left untouched.

## Saved preview example

At the owner's request, the saved Editorial Content template in the isolated 8084 preview was updated through the Site Editor to append the paragraph inside its existing ordinary-content example. The editor confirmed “Template updated,” and reopening it confirmed the paragraph is present. The landing template already contained it. These preview database changes are separate from the theme pattern files.

## Portable collection and brand styling

The owner requested the homepage composition on native and copied templates. The shared pattern classes now carry the collection and brand styling across template and page-content locations. Assets are loaded when the current content or assigned template contains these sections.

At 800px the homepage and Sales page matched for margins, image proportions, grid widths and section spacing. At 1440px the homepage, Sales page and a read-only simulated template copy measured identically. The simulated copy was also checked at 390px without horizontal overflow. The temporary fixture was removed. Saved template edits remain untouched.

## Ordinary content spacing

The example keeps its opening space after immersive sections. When Page Content follows immediately, its trailing padding is removed so the example and page content share the normal 24px block gap. Sales and a read-only Editorial Content preview were checked at desktop and mobile sizes. No saved templates were changed.

## Native template picker presets

Added two starter patterns that reuse the shipped template markup. WordPress matches the pattern's template type against the beginning of the new template slug, so merchants name a custom template beginning with Editorial to see both choices. The merchant guide records the steps.

The authenticated pattern REST response on the isolated 8084 preview contained both presets with the editorial template type, hidden from the general inserter, and resolved section blocks, header and Post Content. The actual picker click and template save were not performed. Saved templates and pages were left unchanged.

## Picker name correction

The owner’s screenshot showed a custom template named my-template. The previous prefix restriction excluded it. The presets now match all valid custom slug initials, allowing any custom template name. WordPress also offers them in other new-template pickers because the native filter matches slug prefixes without a custom-only option. Existing templates and pages are unchanged.

The live API now returns a JSON array of prefixes for each preset. Opening the existing my-template editor in a separate browser session showed both editorial descriptions in the Choose a pattern dialog. No template was selected or saved.

## Documentation closeout preparation

The merchant instructions are prepared in [Use the editorial templates](../../merchant/editorial-templates.md). They cover assigning either template, creating a custom template from the picker, editing and assigning the copy, and the effect of shared template edits.

Technical mapping for the UI Implementation Guide

- The shipped layouts live in `templates/editorial-content.html` and `templates/portable-editorial.html`. Both retain the Post Content block.
- `inc/theme-setup.php` registers the two complete layouts as starter patterns. WordPress matches template types against slug prefixes, so the presets also appear in other new template pickers.
- The introduction uses the page title for H1. The template owns its eyebrow and description. Ordinary page content uses the single post reading width.
- Shared pattern classes and conditional asset loading preserve the homepage collection, brand editorial and gallery presentation in editorial templates and copies.
- Saved template customizations remain in the WordPress database. Existing copies do not automatically receive later theme pattern changes.

After final owner acceptance, add the merchant guide link and verified control steps to the Merchant Customization Guide, and transfer the technical mapping to the UI Implementation Guide. Those files are reserved by #203. Coordinate their updates with that sprint before removing this temporary report. Record any unverified selection or save behavior accurately, then commit the closeout and run the final checks before requesting merge authorization for #206.
