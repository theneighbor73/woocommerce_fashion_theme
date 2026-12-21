# Four-column footer — temporary sprint record

**State:** Owner review
**Scope:** Shared footer across storefront routes. Add an editable social group and use the available width for four groups on wide screens, two columns at tablet widths, and one column on compact screens.
**Problem:** The existing footer had three groups across a wide section, with a large unused area at the right. The owner asked to try a fourth “Follow us” group with Instagram, TikTok, and LinkedIn icons. The owner selected `#` as the initial editable destination for each social link.

## Direction

This is a focused refinement using the existing dark footer and native WordPress Social Links block. The Component Design System asks the footer to group identity, useful navigation, social and legal links, and stack groups sensibly on narrow screens. Following owner feedback, the block uses the native Logos Only style and small icon size with the canvas icon color. The current arrangement puts Alice's title and tagline in the first column and Follow us in the fourth. Their text and visible icon marks start at the left edge of their groups. No design-rule exception or new token is proposed.

## Rendered review

Preview route: [Homepage](http://localhost:8082/)

- At 1440px, the footer main area is 1300px wide with four equal 301px columns and 32px gaps. The Follow us, Explore, Customer Care, and brand groups span the available area.
- At 800px, the footer uses two 326px columns and wraps into two rows.
- At 390px, the footer uses one 282px column. The page width remains 390px with no horizontal overflow.
- The three social links render as 44px square targets with 16px platform marks and screen-reader labels. The icons are white with transparent backgrounds, matching the supplied Logos Only screenshot.
- The current order is Alice and tagline first, Explore second, Customer Care third, and Follow us fourth. CSS keeps the first and fourth groups at the outside columns across breakpoints.
- The site title and tagline start at the same x-coordinate. The Follow us heading and visible icon marks also start at the same x-coordinate. The social links retain 44px square targets with 16px marks.
- At tablet widths, the identity and Explore groups occupy the first row, and Customer Care and Follow us occupy the second. On mobile, the identity starts the stack and Follow us ends it.
- The three social destinations remain `#` placeholders for merchant replacement.
- Browser console check at the reviewed route reported zero errors and zero warnings.

## Outcome

The revised draft is ready for owner review. The footer uses the wide section cleanly, Alice's title and tagline sit first, and Follow us sits fourth with the heading aligned to the icon marks. The social destinations remain `#` placeholders for merchant replacement. No permanent design guidance has been changed.
