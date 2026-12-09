---
name: alice-frontend-sprint
description: Run Alice storefront UI slice sprints from a focused brief through localhost implementation, self-review, owner feedback, and accepted-documentation closeout.
---

# Alice frontend sprint

Use this loop for a new UI slice or a focused change to an existing rendered slice. Start with the [Project Tracker](../../../docs/07.project-tracker.md), applicable [Technical Constraints](../../../docs/constraints/05.technical-constraints.md), [UI Implementation Guide](../../../docs/frontend/09.ui-implementation-guide.md), and relevant design guidance. Read the sitemap, journeys, media inventory, and coding skills only as the task needs them. The localhost storefront is the working design draft; no separate visual proposal is required.

## Clarify intent before deliverables

Before creating a scope statement, sprint brief, or implementation, assess whether the request gives enough understanding of the owner's intended result. When missing intent or context could materially change the work, ask first, before inspecting references or researching a direction based on an assumed interpretation. Existing project guidance can settle established decisions; discover repository and technical facts through inspection rather than asking the owner.

Ask a few related questions in plain language, then adapt follow-ups to the answers. Accept paragraph answers and offer meaningful choices or concrete examples when helpful. Help the owner express preferences without requiring UX/UI or frontend terminology. Ask about missing outcomes, what a reference should inform, ambiguous feedback, competing priorities, or expectations that would change the result. Do not make the owner diagnose the technical cause or prescribe the solution.

For unexplained reference sites, ask what attracted the owner, why they chose them, and which aspects should inform Alice before researching a direction. For feedback such as “more editorial,” ask what feels unsatisfactory and what impression or experience is wanted before assuming a cause. A clear defect within existing guidance can be reproduced and corrected without a mandatory questionnaire.

Once consequential uncertainty is resolved, briefly reflect the understood intent in conversation and proceed. If later evidence raises a consequential ambiguity, reopen the discussion before continuing the affected work; continue independent work where possible. Keep clarification conversational and capture only its resulting goal, boundary, and relevant decisions in the existing temporary sprint record. This adds no separate questionnaire document or approval stage.

## Frame and route

State the customer task or intended brand outcome, observed problem if any, affected routes and states, and the sprint boundary. Identify links and downstream flows that are placeholders or belong to later slices. Either the owner or agent may initiate a focused sprint within an authorized active slice. Keep consequential active records under `docs/frontend/sprints/<date>-<slug>.md`, with only their necessary evidence alongside them; link the active record from the Project Tracker.

- **Research-heavy direction:** A new page, materially different layout or behavior, or rethought approach needs reference inspection and relevant independent evidence. Separate observed patterns from evidence-backed recommendations. Check native WordPress/WooCommerce feasibility and available owner-provided assets. Put the recommendation and unresolved choices in one [temporary sprint brief](report-template.md). Obtain owner approval of the brief before implementing the direction. Approval authorizes an approach to try, not a fixed visual result.
- **Focused refinement:** A defect or adjustment supported by existing guidance and rendered evidence can proceed without a new research brief. Record only the problem, evidence, proposed correction, and outcome in the temporary sprint record when the change is consequential. Small routine fixes need no formal report.

Never cross Technical Constraints to achieve a design. If the intended result needs a forbidden mechanism, stop that path and present a native alternative and any suitable existing-plugin option. The owner decides whether to change direction, defer it, or add it to the Consideration List. Bring changes to approved design rules, slice boundaries, missing assets, and consequential unresolved choices to the owner.

## Render, review, iterate

Implement a coherent draft using native templates, blocks, patterns, and parts where appropriate. Keep structure reusable and valid without adding merchant customization work. Use [Alice UX/UI audit](../alice-uxui-audit/SKILL.md) and Playwright MCP to inspect the rendered localhost result. Fix supported problems within the approved direction, then show the owner one working draft with the relevant URLs, what was checked, remaining gaps, and only the choices needing judgment. The owner may initiate another focused sprint from any observed issue; the agent may also initiate in-scope corrections during the active task. Repeat until the owner accepts the result.

The agent's Linux browser does not reliably share the owner's authenticated Chrome session. Defer Site Editor verification and label it unverified. Do not treat valid markup or a frontend pass as proof of editor behavior.

## Closeout

Keep detailed research, discussion, evidence, and implementation notes temporary. Keep the Project Tracker short: current slice, sprint link, at-a-glance item status, and next action. After owner acceptance, use [Alice design-system documentation](../alice-design-system-documentation/SKILL.md) to file only reusable decisions in permanent guidance, then remove obsolete sprint material and mark the accepted item reviewed. A slice is reviewed when its in-scope frontend items are accepted or explicitly deferred and the owner approves the overall result.
