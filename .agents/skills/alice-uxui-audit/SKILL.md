---
name: alice-uxui-audit
description: Verify Alice's rendered design and shopper behavior on localhost with Playwright during audits and sprint self-review.
---

# Alice rendered UX/UI review

Adapted from GuidanceStudio/uxui-audit-skill, commit 997ce6e1b288b4d556ed67b6cf9bb34f78f37087. Preserve [LICENSE](LICENSE).

Use this skill for a requested audit or self-review once there is a rendered result, including after consequential fixes. Alice's Design Foundations, Component Design System, UI Tokens, Technical Constraints, and the sprint brief define the intended result. Use Playwright MCP on the owning sprint’s verified dedicated preview URL from the [Toolkit](../../../toolkit.md#previewing-a-task-worktree); start the environment automatically if needed and check the worktree mount, branch/commit, and readiness before collecting evidence. Verify navigation, redirects, and theme assets remain on its assigned port. Keep the preview running for owner review; its [isolated bridge](scripts/playwright-mcp-bridge.py) is the approved fallback in the Toolkit. For merchant editing checks, use the [merchant editing sprint](../alice-merchant-editing-sprint/SKILL.md) and its isolated Site Editor preview.

Produce browser evidence of what shoppers can see and do. For example, operate the catalog filter and check that its selected state, the updated results, and keyboard focus behave as specified. If the expected component behavior is unclear, bring the gap back to the sprint's design discussion and consult [Material 3](../material-3/SKILL.md) where it can help define the component. Use [UI Visual Composition](../ui-visual-composition/SKILL.md) to diagnose page relationships, then use this skill to verify the resulting change.

For components placed on dark regions or image overlays, use [Alice dark-surface design](../alice-dark-surface-design/SKILL.md) to establish the visual criteria. Verify them on the actual background and crop, including contrast, hierarchy, and applicable focus and interaction states; a token pairing or contrast result alone does not establish visual quality.

Walk the brief's shopper task and verify its expected outcomes in the browser. Before handing over a full slice, run a [shopper journey review](references/shopper-journey-review.md) of its primary journey and sample affected routes, width classes, and meaningful states. For a focused fix, reproduce the problem and walk the part of the journey the change could affect. Select additional checks by the change and its risk:

For visible information groups, verify that labels and nearby context make each value understandable without guesswork—for example, distinguish a publication date from an author's name—and that the reading order preserves the relationship. Review interactive states separately from content-availability states such as missing media or empty recommendations; exercise available states with real content and mark unavailable states unverified.

Before completing a component review, inventory every in-scope component family, visual variant, and applicable appearance, interaction, and availability state—not only links or controls. Include families such as buttons, links, fields, cards, navigation, and feedback components. Identify relevant default, hover, pressed, keyboard focus, selected, disabled, validation/loading/empty, and touch states, marking a state not applicable only when it truly does not apply. The frontend, another component's treatment, common convention, or an earlier agent's choice describes implementation but does not establish an approved shared rule. Compare every observed state with Alice's written component guidance. If a needed variant or state is undocumented or optional, record it as an unresolved design decision; do not silently treat its absence as intentional or invent a treatment. A successful activation alone does not verify visual feedback.

Record the outcome for every applicable component variant/state in the audit evidence: observed feedback or content, expected rule and guidance source (or the missing rule), and whether it was verified, a finding, unavailable (with reason), not applicable, or unresolved (with the decision needed). Do not count a component family as covered from one successful activation or one tested variant.

- [Responsive layout and real content](references/responsive-layout-and-content.md) for page structure, reflow, grids, images, or variable content.
- [Interaction and accessibility](references/interaction-and-accessibility.md) for controls, navigation, dynamic updates, focus, or motion. Verify the shopper-visible result and relevant native WooCommerce behavior.
- For changes to media, fonts, asset loading, or dynamic updates, look for broken or delayed rendering and unexpected layout shifts. Use rendered evidence and the performance requirements in Technical Constraints when investigating a regression.

## Reproduce, fix, and recheck

1. Reproduce the issue on the rendered storefront. Record the route, viewport, state, steps, actual result, and shopper impact or approved requirement. Rule out transient loading and evidence artifacts. Use source inspection to distinguish a theme issue from native behavior, site configuration, or a missing test condition.
2. During authorized implementation, fix verified defects and make small improvements supported by rendered evidence within the approved direction. Prioritize task blockers, accessibility, and functional regressions before polish. During an audit-only request, report findings for review.
3. Replay the original route, viewport, and state. Exercise the closest behavior that could regress. For example, after correcting clipped filter labels at one width, check the adjacent breakpoint and confirm that the control still works. Record the outcome for consequential findings in the temporary sprint record. Use screenshots or measurements where they help explain or reproduce a finding.
4. Repeat while actionable in-scope findings remain. Complete the planned checks that can be run and resolve findings the agent can fix within scope before handoff. If a finding is blocked by a missing test condition, a technical boundary, or a decision the owner needs to make, record what was tried and continue other checks. Label unchecked behavior unverified and state why.

Report material corrections, coverage, gaps, and decisions requiring the owner. Record conclusions about observed behavior separately from assumptions about how shoppers will use it.
