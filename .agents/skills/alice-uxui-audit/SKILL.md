---
name: alice-uxui-audit
description: Inspect Alice's rendered localhost storefront and self-review a UI sprint with checks proportionate to its customer task, layout, interactions, and responsive states.
---

# Alice rendered UX/UI review

Adapted from GuidanceStudio/uxui-audit-skill, commit 997ce6e1b288b4d556ed67b6cf9bb34f78f37087. Preserve [LICENSE](LICENSE).

Use this skill for a requested audit or self-review after an authorized UI change. Alice's Design Foundations, Component Design System, UI Tokens, Technical Constraints, and the sprint brief define the intended result. Use Playwright MCP on `http://localhost:8080/`; its [isolated bridge](scripts/playwright-mcp-bridge.py) is the approved fallback in the Toolkit. Site Editor verification is deferred and must be reported as unverified.

Choose review depth based on the changed surface and risk. For a full slice, inspect representative phone, medium, and desktop widths, affected states and routes, and the customer path through the slice. For a small fix, inspect the changed state and nearby regressions. Include edge content such as long names, missing imagery, odd final grid rows, and empty or error states when supported and relevant. Do not turn a generic checklist into a required report or invent behavior that WooCommerce does not provide.

Inspect the **rendered result**, not only source or screenshots. Check the customer task; visual hierarchy and adjacent-section composition; content clarity; native control behavior; keyboard focus and order; pointer/touch feedback; relevant hover, pressed, selected, disabled, loading, error, and empty states; responsive reflow and overflow; image crop; WCAG 2.2 AA requirements; reduced motion; and obvious performance regressions. Use [UI Visual Composition](../ui-visual-composition/SKILL.md) when hierarchy or layout is the issue. Material 3 is optional background guidance and cannot override Alice's approved decisions.

For each consequential finding, record where and how it was observed, its impact, a concrete correction, and the recheck result in the active temporary sprint record. Screenshots or measurements support findings when needed; do not save every capture. Challenge serious findings by ruling out loading and capture artifacts. Do not mark untested behavior clean. During authorized implementation, fix supported in-scope problems and recheck them before owner review. For audit-only requests, report findings without changing the frontend.

Hand off what works, what changed or remains wrong, exact coverage and gaps, and decisions needing the owner. An agent review cannot establish how representative shoppers behave; consequential assumptions remain untested until user evidence exists.
