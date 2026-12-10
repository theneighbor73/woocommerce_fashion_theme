# Planning sprints and UX/UI learning — working notes

**Date:** 2026-12-08  
**Status:** Provisional ideas for the project owner to revisit. This note does not set project requirements or approve a new skill, template, study, or UI change.

The [sprint workflow meeting minutes](2026-12-07-ui-sprint-workflow.md) describe the current shared understanding. These notes explore how to make a planning sprint more specific and how to review Alice with clearer vocabulary. They are intentionally separate from permanent design guidance.

## Possible task breakdown for a planning sprint

A planning sprint may introduce a page or reconsider an existing UX/UI approach. Research should answer the sprint's questions, then lead to a brief, a rendered implementation, and feedback. The amount of work should follow the uncertainty and importance of the decision.

| Task | Question to answer | Small output |
| --- | --- | --- |
| Frame the decision | What does the owner want to change? Which customer task or brand outcome matters, and what is inside this sprint? | A concise problem or opportunity statement, scope boundary, and two to four research questions. |
| Inspect Alice | What does the current frontend do? Which approved rules, customer journeys, assets, and native behavior apply? | Observed baseline, relevant project links, and known gaps. |
| Inspect supplied references | How does each site support the **same task** at phone and desktop widths? What happens when a control is used? | Specific observations and links or captures; separate attractive details from useful behavior. |
| Check independent evidence | What do relevant UX studies, accessibility guidance, or platform documentation support or challenge? | Short cited findings and their limits. Do not call a repeated reference-site pattern a proven best practice. |
| Check feasibility | Can the approach use native WordPress/WooCommerce presentation, approved assets, and Alice's design rules? | Native path, constraints, and alternatives requiring an owner decision. Stop at the technical boundary. |
| Synthesize a brief | Which direction is worth trying, why, and what remains uncertain? What content, responsive changes, controls, and supported states must the draft show? | A recommendation, component inventory, acceptance tasks, and assumptions. Define a new component's purpose and essential behavior; defer its permanent visual specification. |
| Render and review | Does the implementation achieve the intended result in context? What did browser inspection actually verify? | A localhost draft, proportionate self-review, coverage gaps, and an owner feedback loop. |

This breakdown is a menu for focused work, not seven mandatory reports. One temporary sprint report can hold the useful evidence and proposed brief. The [User Journeys](../../constraints/03-user-journeys.md), [Design Foundations](../design-system-reference.html), [Component Design System](../component-design-system.html), [UI Implementation Guide](../09.ui-implementation-guide.md), and [Technical Constraints](../../constraints/05.technical-constraints.md) supply Alice's existing context. External research should resolve a question they do not settle.

Owner and agent reviews can reveal problems, but they do not establish how representative shoppers will use a page. If a consequential assumption remains, record it as untested; consider a small task-based usability session at a meaningful milestone. [NN/g's usability introduction](https://www.nngroup.com/articles/usability-101-introduction-to-usability/) explains the difference between expert review and observing users.

## Vocabulary for describing a problem

Start in ordinary language. A precise diagnosis can come after inspection. These terms help keep a brief clear:

| Term | Ask |
| --- | --- |
| **Observation** | What can I see or reproduce, and where? |
| **Intended outcome** | What should the shopper understand or do, or what brand impression should the page create? |
| **Impact** | Why does the gap matter? Is it a shopping obstacle, a clarity issue, or a mismatch with the intended mood? |
| **Hypothesis** | What might cause the gap? What else could explain it? |
| **Evidence** | What inspection, comparison, or user task would distinguish the explanations? |
| **Change to try** | Which smallest change addresses the likely cause while preserving the shopping path? |

A useful first message to an agent is: “On **[page and viewport]**, I observe **[what happens]**. I want **[customer task or intended feeling]**. I suspect **[possible cause]**, but please inspect it and consider other causes. These **[references]** show the direction I have in mind. Keep **[boundary]** in scope.” The suspected cause is a starting point, not a fact. [NN/g's problem-statement guide](https://www.nngroup.com/articles/problem-statements/) explains why the problem can be stated before its root cause is known.

### Homepage example to practice

- **Observation:** In the earlier homepage design, the editorial feeling weakened after the hero.
- **Intended outcome:** A sustained photographic brand story with a clear path to products. This is an owner-directed brand goal; it should not be presented as a measured shopper complaint.
- **Possible causes to inspect:** Relative image scale, framing and crop, similar-looking adjacent sections, whitespace between chapters, or a transition to small product imagery that arrived too early.
- **Evidence to gather:** Inspect the complete section sequence at compact, medium, and expanded widths. Compare visible media area, focal points, alignment, and spacing between adjacent sections. Check whether collection and product actions remain easy to find.
- **Focused question:** “At which section transition does the visual emphasis change, and which compositional choices create that change?”

The [Design Foundations](../design-system-reference.html) and [UI Visual Composition skill](../../../.agents/skills/ui-visual-composition/SKILL.md) offer prompts for that inspection. The current homepage has already been reviewed; this is a learning exercise rather than a request to change it.

## Foundational concepts and reading order

Use this as a short path, with Alice's rendered homepage open beside the reading. The [NN/g visual-design glossary](https://www.nngroup.com/articles/visual-design-cheat-sheet/) is a reference for unfamiliar terms, not a chapter to memorize.

1. **Users, tasks, and outcomes:** Read [Usability 101](https://www.nngroup.com/articles/usability-101-introduction-to-usability/) and [Problem Statements in UX Discovery](https://www.nngroup.com/articles/problem-statements/). Practice separating “what I dislike” from the task or outcome affected.
2. **Choosing research questions:** Read [GOV.UK's research-planning guide](https://www.gov.uk/service-manual/user-research/plan-user-research-for-your-service/) and the [NN/g UX Research Cheat Sheet](https://www.nngroup.com/articles/ux-research-cheat-sheet/). Match each method to a question; inspecting reference sites is one method, not a substitute for observing shoppers.
3. **Visual composition:** Read [Five Principles of Visual Design](https://www.nngroup.com/articles/principles-visual-design/) and [Using Imagery in Visual Design](https://www.nngroup.com/articles/imagery-in-visual-design/). On Alice, name the **hierarchy** (what draws the eye first), **scale** (relative size), **balance**, **proximity** (what feels grouped), **contrast**, **alignment**, **rhythm** (how emphasis and space change down the page), and **image framing/crop**.
4. **Interaction and accessibility:** Read [NN/g's usability heuristics](https://www.nngroup.com/articles/ten-usability-heuristics/) and [W3C accessibility principles](https://www.w3.org/WAI/fundamentals/accessibility-principles/). Ask whether controls show their purpose and state, give feedback, support recovery, and remain usable by keyboard and at supported widths.
5. **Commerce context:** When preparing catalog work, consult [Baymard's product-list and filtering research](https://baymard.com/research/ecommerce-product-lists/). Use its findings to question a layout, then check Alice's products, customer journey, and native WooCommerce capabilities before proposing it.

Material 3 supplies component categories and design principles. Alice's approved tokens, foundations, component guidance, and actual native controls determine the theme's implementation. Learning the terms helps the owner ask sharper questions; the agent remains responsible for researching, diagnosing, and testing its proposal.

## Documentation triage idea

Before adding a rule, ask: **Is it approved? Will it change a future agent's decision? Is it already stated elsewhere? Does it belong in a temporary sprint report, a reusable design rule, a platform mapping, or the short progress tracker?** Keep observations, rejected options, and uncertain causes temporary. Promote only accepted guidance that is useful beyond the sprint, and keep each fact in one authoritative place.

**Practice after reading:** Choose one homepage section transition. Write an observation, the intended outcome, two competing possible causes, the evidence that would distinguish them, and one question for an agent. Do not propose a fix until the likely cause is checked.
