---
name: alice-art-direction
description: Shape and critique Alice's visual identity for research-heavy storefront sprints and substantial aesthetic redesigns.
---

# Alice art direction

Use this skill when a sprint needs a new visual direction or a substantial change to how a page feels. Alice is a reusable fashion storefront with a recognizable, restrained editorial identity; make the default presentation distinctive without depending on one merchant's brand. Start with the owner's intended impression, the shopper's task, [Design Foundations](../../../docs/frontend/design-system-reference.html), [UI Tokens](../../../docs/frontend/08.ui-tokens.md), the [Component Design System](../../../docs/frontend/component-design-system.html), and the [Media Asset Inventory](../../../docs/media-assets.md). Follow the [Alice frontend sprint](../alice-frontend-sprint/SKILL.md) clarification and approval rules.

## Research and choose a direction

1. Inspect the current rendered page or neighboring slices and the owner's supplied references. If the owner has not explained what attracted them to a reference, ask before researching its design direction. Observe concrete choices such as focal point, image scale and crop, type treatment, visual density, section rhythm, and transitions. Separate reference observations from Alice recommendations; borrow principles rather than copying layouts. Repeated examples are inspiration, not evidence of shopper behavior.
2. Form **two meaningfully different, feasible visual directions** for the same page goal. For each, state a short visual thesis, the memorable focal idea, the intended sequence of attention, and how Alice's approved type, color, imagery, spacing, and motion express it. Explain how the direction supports the shopper's task and which reference observations informed it. Make the distinction visible in composition and emphasis, not just adjectives or decorative styling.
3. Use real page content, native WordPress/WooCommerce presentation, and available owner-supplied media as constraints. Do not promise imagery, fonts, motion, or functionality that the project cannot use. Identify missing media and any change to approved visual rules in the existing sprint brief; the owner decides on those changes before implementation. Preserve approved tokens and components unless the owner approves a proposal to revise them.
4. Recommend one direction with a short reason and tradeoff. Put both concise options and the recommendation in the [temporary sprint brief](../alice-frontend-sprint/report-template.md), then let the owner choose before building. The brief is the only planning artifact; the selected direction is tested as a rendered localhost draft.

## Critique the rendered direction

After implementation, inspect screenshots of the whole affected page at compact, medium, and expanded widths, including transitions between sections. Ask whether the chosen focal idea remains clear, whether the page feels recognizably Alice rather than interchangeable, whether the visual rhythm sustains interest, and whether imagery, copy, and restrained details support the intended feeling. Name the exact visual relationship behind any weak moment and refine within the approved direction; do not treat a subjective impression as a measured shopper finding. The owner decides whether the result achieves the desired feeling.

Use [UI Visual Composition](../ui-visual-composition/SKILL.md) to resolve placement, hierarchy, and responsive relationships. Use [Alice UX/UI Audit](../alice-uxui-audit/SKILL.md) and Playwright to verify the rendered behavior and accessibility. Use [Material 3](../material-3/SKILL.md) only when a component definition needs it. Keep research and rejected directions temporary; after acceptance, file only reusable decisions through [Alice design-system documentation](../alice-design-system-documentation/SKILL.md).

The visual-thesis and critique method is informed by [Anthropic's Frontend Design](https://github.com/anthropics/skills/blob/main/skills/frontend-design/SKILL.md) and [OpenAI's Frontend Skill](https://www.skills.sh/openai/plugins/frontend-skill). Alice's approved guidance remains authoritative.
