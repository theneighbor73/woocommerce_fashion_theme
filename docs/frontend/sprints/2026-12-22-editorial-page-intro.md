# Editorial page introduction

## Goal

Offer an introduction pattern for Editorial Content and Editorial Landing Page. The page title supplies the H1. Merchants edit the eyebrow and description on each page.

## Decisions

Insert the pattern as the first page block. The template's default title is then replaced by the title in the pattern. Existing pages retain their title when the pattern is absent.

## Review

A temporary, read only rendering fixture on the isolated preview showed one H1 and the introduction at 1440 × 900 and 390 × 844. A simulated landing template also suppressed the fallback title. The existing Editorial Content page retained its title without the pattern. The fixture was removed.

The actual landing template depends on #199. Its integrated behavior and authenticated pattern insertion remain unverified. The owner can review the pattern in the [isolated editor](http://localhost:8082/wp-admin/post-new.php?post_type=page).

Draft PR [#202](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/202) is ready for owner review. The preview uses commit d3cc8bc plus this documentation update.

## Follow-up on ordinary blocks

Slider One contained ordinary paragraphs and images directly inside an editorial chapter. Those blocks now use the same reading width in both templates. The chapter's named image and copy blocks retain their layout.

The preview includes the landing template from #199. A temporary read only preview of Slider One confirmed the same paragraph and image widths in both templates at desktop and mobile sizes. The temporary preview was removed and the saved page was left intact.

PR #202 depends on PR #200. Integrate #200 first, then refresh and verify #202 before its separate merge approval.

## Homepage patterns on Editorial Content

The owner preferred the homepage patterns on 8081. Editorial Content did not load their presentation, and Slider One placed the patterns inside the introduction group. Both editorial templates now load the homepage section styles and gallery behavior. The introduction group allows full width sections while keeping its text and ordinary blocks aligned.

Compared the two previews at 1440 × 900 and 390 × 844. The collection grid, section spacing, full width hero and gallery enhancement match. The homepage retained its gallery behavior. The saved page was left intact.

## Introduction spacing

Owner feedback showed the title and description aligned to the outer page margin while the list used the reading column. The introduction now shares the reading column with ordinary blocks and removes the extra description padding before the list. Full width sections retain their width.

Slider One was reviewed at 1440 × 900 and 390 × 844. The intro and list align, the hero remains full width, and the collection stacks on mobile without horizontal overflow.

## Logo alignment

The owner requested the introduction align with the site logo. The introduction now follows the header's outer width, with readable copy widths. On compact headers the text follows the logo's position after the menu button.

Slider One was checked at 1440, 390 and 320 pixels wide. The title and logo share the same left edge, and the hero remains full width.
