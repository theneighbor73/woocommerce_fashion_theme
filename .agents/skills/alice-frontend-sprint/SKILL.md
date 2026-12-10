---
name: alice-frontend-sprint
description: Run Alice storefront UI slice sprints from a focused brief through localhost implementation, self-review, owner feedback, and accepted-documentation closeout.
---

# Alice frontend sprint

Use this loop for a new UI slice or a focused change to an existing rendered slice. Start with the [Project Tracker](../../../docs/07.project-tracker.md), applicable [Technical Constraints](../../../docs/constraints/05.technical-constraints.md), [UI Implementation Guide](../../../docs/frontend/09.ui-implementation-guide.md), and relevant design guidance. Read the sitemap, journeys, media inventory, and coding skills only as the task needs them. The localhost storefront is the working design draft; no separate visual proposal is required. Use [Alice Git workflow](../alice-git-workflow/SKILL.md) alongside this loop for scope coordination, reservations, worktrees, commits, pushes, PRs, and merge approval.

## Clarify intent before deliverables

Before creating a scope statement, sprint brief, or implementation, assess whether the request gives enough understanding of the owner's intended result. When missing intent or context could materially change the work, ask first, before inspecting references or researching a direction based on an assumed interpretation. Existing project guidance can settle established decisions; discover repository and technical facts through inspection rather than asking the owner.

Ask a few related questions in plain language, then adapt follow-ups to the answers. Accept paragraph answers and offer meaningful choices or concrete examples when helpful. Help the owner express preferences without requiring UX/UI or frontend terminology. Ask about missing outcomes, what a reference should inform, ambiguous feedback, competing priorities, or expectations that would change the result. Do not make the owner diagnose the technical cause or prescribe the solution.

For unexplained reference sites, ask what attracted the owner, why they chose them, and which aspects should inform Alice before researching a direction. For feedback such as “more editorial,” ask what feels unsatisfactory and what impression or experience is wanted before assuming a cause. A clear defect within existing guidance can be reproduced and corrected without a mandatory questionnaire.

Once consequential uncertainty is resolved, briefly reflect the understood intent in conversation and proceed. If later evidence raises a consequential ambiguity, reopen the discussion before continuing the affected work; continue independent work where possible. Keep clarification conversational and capture only its resulting goal, boundary, and relevant decisions in the existing temporary sprint record. This adds no separate questionnaire document or approval stage.

## Frame and route

State the customer task or intended brand outcome, observed problem if any, affected routes and states, and the sprint boundary. Identify links and downstream flows that are placeholders or belong to later slices. Either the owner or agent may initiate a focused sprint within an authorized active slice. Keep consequential active records under `docs/frontend/sprints/<date>-<slug>.md`, with only their necessary evidence alongside them; link the active record from the Project Tracker.

- **Research-heavy direction:** A new page, materially different layout or behavior, or rethought approach needs reference inspection and relevant independent evidence. Separate observed patterns from evidence-backed recommendations. Use [Alice art direction](../alice-art-direction/SKILL.md) to develop two distinct visual directions and recommend one within Alice's identity. Check native WordPress/WooCommerce feasibility and available owner-provided assets. Put the options, recommendation, browser checks for the intended shopper outcome, and unresolved choices in one [temporary sprint brief](report-template.md). Obtain owner approval of the selected direction and brief before implementing. Approval authorizes an approach to try, not a fixed visual result.
- **Focused refinement:** A defect or adjustment supported by existing guidance and rendered evidence can proceed without a new research brief. Before changing it, identify how to reproduce the issue, what should happen, and the nearby behavior most likely to regress. Use the temporary sprint record for consequential changes. Small routine fixes need no formal report.

Never cross Technical Constraints to achieve a design. If the intended result needs a forbidden mechanism, stop that path and present a native alternative and any suitable existing-plugin option. The owner decides whether to change direction, defer it, or add it to the Consideration List. Bring changes to approved design rules, slice boundaries, missing assets, and consequential unresolved choices to the owner. In either sprint route, get the owner's decision on a proposed design-rule exception before implementing it; record the affected rule, intended effect, limited scope, variation, and tradeoff in the temporary sprint record.

## Render, review, iterate

Automatically start and verify a dedicated WordPress preview mounted to this sprint’s worktree using the [Toolkit](../../../toolkit.md#previewing-a-task-worktree). Use its assigned URL for all self-review and owner review. Each active frontend sprint has its own web container and stable port, sharing existing store data; no owner request to switch a mount is needed. Keep it running across feedback and chat handoffs. Publish its URL and relevant page links in the owning issue, active sprint record, and tracker.

Implement a coherent draft using native templates, blocks, patterns, and parts where appropriate. Keep the structure reusable and valid. After the first rendered prototype of a direction briefed with [Alice art direction](../alice-art-direction/SKILL.md), use that skill once to critique how the prototype carries out its brief. Also use it when the owner explicitly requests an art-direction audit. Do not repeat the full art-direction critique for routine revisions or focused fixes. Use [Alice UX/UI audit](../alice-uxui-audit/SKILL.md) and Playwright MCP to walk the shopper task on localhost. Before handing off, iterate on verified defects and small improvements to clarity, hierarchy, or spacing supported by rendered evidence. Work within the approved direction and recheck each correction. Bring material changes to scope, design direction, or approved rules to the owner before changing them.

Before handoff, confirm the preview still serves this worktree and that page links, redirects, and assets stay on its port. Show the owner one working draft with the ready dedicated review URLs, branch/commit and uncommitted-change status, material fixes, what was rechecked, gaps, and any choice that needs their judgment. Apply the same review loop after feedback. The owner may open another focused sprint and the agent may initiate further corrections within the authorized task. The owner accepts the rendered outcome.

If owner review surfaces a routine defect that self-review missed, note the missing check or test condition in the existing sprint record. Use those examples after the catalog pilot to decide whether a recurring gap warrants more guidance or tooling.

The agent's Linux browser does not reliably share the owner's authenticated Chrome session. Defer Site Editor verification and label it unverified. Do not treat valid markup or a frontend pass as proof of editor behavior.

## Closeout

Keep detailed research, discussion, evidence, and implementation notes temporary. Keep the Project Tracker short: slice priorities, active sprint/issue and PR links, acceptance and integration status, file reservations, blockers, and next action. After owner acceptance, use [Alice design-system documentation](../alice-design-system-documentation/SKILL.md) to file lasting decisions, including narrowly scoped accepted design-rule exceptions, in permanent guidance; then remove obsolete sprint material and mark frontend acceptance reviewed. Commit and push closeout in the same sprint PR, then obtain separate final merge authorization under the Git workflow. Keep its issue open and reservations active until verified integration; visual acceptance and integration are distinct statuses. A slice is reviewed when its in-scope frontend items are accepted or explicitly deferred and the owner approves the overall result.
