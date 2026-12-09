---
name: ui-visual-composition
description: Decide how components and sections fit together across viewport widths in Alice’s storefront.
license: MIT
metadata:
  author: hueyexe
---

# UI Visual Composition

Adapted for Alice from [hueyexe/frontend-agent-skills](https://github.com/hueyexe/frontend-agent-skills/tree/main/ui-visual-composition) under the MIT license. See [LICENSE](LICENSE).

Apply these techniques to the shopper task and visual direction established in the [Alice frontend sprint](../alice-frontend-sprint/SKILL.md). Use [Design Foundations](../../../docs/frontend/design-system-reference.html), the [Component Design System](../../../docs/frontend/component-design-system.html), and [UI Tokens](../../../docs/frontend/08.ui-tokens.md) for approved rules and values. Find the layout and card grid rules in [Space and Layout](../../../docs/frontend/design-system-reference.html#space).

Use this skill when planning or refining how existing or proposed components sit together on the page. Produce a concrete placement or layout decision and explain how it helps the shopper at the relevant widths. Consult [Material 3](../material-3/SKILL.md) if a new component or one of its states needs a definition. Use [Alice UX/UI audit](../alice-uxui-audit/SKILL.md) to verify the composition in the browser.

## Make the page decision

1. Name what the shopper should notice or do first. Give that content or action the strongest appropriate emphasis, then identify what needs to stay nearby.
2. Group related controls and content by their purpose. Use proximity, alignment, and consistent section edges to show which controls act on which content.
3. Describe what wraps, stacks, or moves relative to its neighbors as space narrows. Use the existing layout rules and keep the visual sequence consistent with the logical reading and keyboard order. Consider long labels and real content when choosing where a group breaks.

For example, if a catalog uses filters and sorting, a wide layout can keep the controls in one row beside the result count. At a narrow width, let the same group wrap above the grid in a logical sequence. The placement keeps discovery controls close to the products they affect. If a long sorting label causes crowding, adjust where the group wraps and check the controls against the first row of products.

## Composition techniques

- **Hierarchy.** Give the primary content or action the clearest visual emphasis. Use order, grouping, scale, weight, placement, and contrast to make the secondary material easy to find without competing. In a catalog, keep names and prices easy to scan with their product images.
- **Grouping and spacing.** Use proximity and shared edges to communicate relationships. Check whether the space between two sections comes from both sides of a boundary. Compare adjacent sections together for media area, content width, alignment, and visual emphasis. Keep prose readable at its own measure and use the shared layout rulers where they apply.
- **Typography.** Use approved type roles to distinguish titles, supporting text, and control labels. Check wrapping, measure, and alignment with the actual content, including headings and labels that take two lines.
- **Surfaces and color.** Use approved roles to reinforce hierarchy and state. Let whitespace, a boundary, or a surface change carry the grouping as appropriate. Reserve layered treatments for a clear purpose and give meaningful states a cue beyond color.
- **Imagery.** Use approved assets and judge focal point, crop, image scale, and legibility of text over the image. Compare the effect across widths and look at how the image changes the pace of the surrounding page.
- **Refinement.** Identify the specific visual relationship that weakens the result and change the smallest element that improves it. Explain the expected effect in terms of the shopper task or the approved editorial direction.

For a difficult composition problem, consult the relevant entries in the [principle cards](references/principle-cards.md) or [visual anti-patterns](references/anti-patterns.md).
