# Global Styles layout and spacing

## Goal

Expose the agreed shared content and wide widths, ordinary content block spacing, section padding and horizontal page margins. Preserve responsive defaults, full-bleed sections and independent product grids, media caps, navigation and form spacing.

## Review plan

Use Layout for content width, wide width and block spacing. Use the Group styles for section spacing and page margins. Save visibly different linked padding values in the isolated Site Editor, inspect the storefront at compact, medium and expanded widths, check native reset, then reapply the review values. Owner confirms editor save and reset. Agent verifies the saved storefront effect and local block overrides.

## Decisions and evidence

- Owner agreed to the shared appearance proposal in chat.
- Use contextual Group styles for section padding and page margins. Root site padding would also affect full-bleed regions.
- Keep the default responsive section rhythm and page margins when no merchant choice is saved.

## Preview and initial verification

- Isolated storefront [http://localhost:8082/](http://localhost:8082/) and [Site Editor](http://localhost:8082/wp-admin/site-editor.php).
- Compared the original and preview homepage at 390, 800 and 1280px. Section padding, page margin tokens and product grid gaps matched. No horizontal overflow was observed on the homepage.
- The owner will confirm editor control visibility, saved values and reset behavior. Saved storefront effects remain unverified until then.
- Suggested test values are content width 42rem, wide width 75rem, block spacing 2rem, section padding 3rem vertically and page margins 2rem horizontally. Keep padding sides linked for symmetric margins.
