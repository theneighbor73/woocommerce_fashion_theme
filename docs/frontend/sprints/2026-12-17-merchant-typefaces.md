# Merchant typefaces sprint

Issue #135. Branch `codex/135-merchant-typefaces`, stacked on PR #134. Isolated review preview is http://localhost:8082/.

## Goal and boundary

Merchants can upload their own fonts in WordPress's Font Library, choose a body font through Styles → Typography → Text, and choose a display font through Styles → Blocks & Elements → All headings. Alice's display and headline roles follow the heading choice. Its title, body, and label roles follow the text choice, including smaller headings and product titles. Existing bundled fonts remain the defaults. Color and layout wiring are separate work.

## Implementation and coordination

The frontend and editor both read WordPress's merged Global Styles font values. Alice's shared typography tokens use those values with the existing reference families as fallbacks. This keeps component styles coordinated while allowing native per-block font classes to take precedence. `assets/css/theme.css` overlaps issue #130's active reservation under the owner's explicit authorization; reconcile both changes before integration.

Owner-provided Source Serif 4 and Bricolage Grotesque font files and their OFL files are in the PR #134 worktree. They were uploaded only to this isolated preview, not bundled in the theme. Playwright's permitted upload root required byte-identical temporary copies under the original checkout's ignored `.playwright-mcp/` directory; those copies were removed after testing.

## Self-review evidence

- Isolated Site Editor on port 8082 accepted both uploaded families. Source Serif 4 normal and italic variants and Bricolage Grotesque normal variant appeared in its Typography font list.
- Saved Source Serif 4 for headings and Bricolage Grotesque for text. Frontend and editor iframe computed fonts reflected both selections; the browser loaded the normal font faces.
- Swapped the assignments and confirmed the two roles changed independently. Used each section's native Font reset, saved, and confirmed Cormorant Garamond and Plus Jakarta Sans returned.
- Tested homepage, shop, Smart Pants product page, and My Account at 390, 768, and 1280 px. Sampled headings, body text, header search, and card typography. In a separate guest browser context, the visible My Account login fields used the body-family token and responded to a temporary Bricolage Grotesque value. No new page-level horizontal overflow was observed.
- A native `has-sans-font-family` class applied to the hero heading overrode Alice's role token in the storefront. In the isolated page editor, a draft paragraph saved with Source Serif 4 retained its `has-source-serif-4-font-family` class and computed font after reloading the editor. The test draft was moved to Trash afterward. This verifies native saved per-block font precedence, though direct selection of the template heading in the Site Editor preview was not exercised.

## Review status

Owner review is pending. The merchant instructions are drafted in `docs/merchant/customization-guide.md`, and the technical mapping is recorded in the UI Implementation Guide. Keep this temporary report, preview, and issue reservations active until owner acceptance. After acceptance, confirm the permanent documents retain the lasting decisions and remove this report. Merge requires separate authorization.
