# Editorial page introduction

## Goal

Offer an introduction pattern for Editorial Content and Editorial Landing Page. The page title supplies the H1. Merchants edit the eyebrow and description on each page.

## Decisions

Insert the pattern as the first page block. The template's default title is then replaced by the title in the pattern. Existing pages retain their title when the pattern is absent.

## Review

A temporary, read only rendering fixture on the isolated preview showed one H1 and the introduction at 1440 × 900 and 390 × 844. A simulated landing template also suppressed the fallback title. The existing Editorial Content page retained its title without the pattern. The fixture was removed.

The actual landing template depends on #199. Its integrated behavior and authenticated pattern insertion remain unverified. The owner can review the pattern in the [isolated editor](http://localhost:8082/wp-admin/post-new.php?post_type=page).

Draft PR [#202](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/202) is ready for owner review. The preview uses commit d3cc8bc plus this documentation update.
