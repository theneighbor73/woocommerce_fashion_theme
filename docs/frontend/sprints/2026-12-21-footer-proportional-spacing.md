# Footer proportional spacing

**State:** Owner review

**Scope:** Shared footer on all storefront routes. Keep the four-column grid, divider and legal row aligned. Preserve the existing two-column and stacked layouts.

**Problem:** At 1440px the current preview leaves about 70px on each side. At 1920px the 85rem cap leaves about 273px. The owner supplied the monitor view as the reference for proportional spacing.

**Decision:** The owner approved an exception to the shared desktop margin and container cap for the four-column footer. Use one seventh of the available width on each side. The content area grows with the viewport, which also widens the columns on very large screens. Below 840px retain the shared container rule.

## Rendered review

[Preview](http://localhost:8082/) on branch `codex/186-footer-proportional-spacing`. Check the original desktop widths, a very wide viewport, and the two responsive breakpoints. Verify alignment and check links and keyboard focus.

On the homepage at 1920px, the footer starts at 267px and ends at 1638px in the isolated browser. The grid, divider and legal row share these edges. At 1440px the rendered spacing follows the same proportion. At 2560px the content continues to grow with the viewport.

Reviewed the Shop footer at 840px and 1440px. At 840px the social icons wrap within their column. At 839px and 599px the existing two-column and stacked layouts remain in place. Footer keyboard focus remains visible and the stylesheet loads from port 8082. Social destinations are existing placeholders.
