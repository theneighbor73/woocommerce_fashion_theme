# Alice UI sprint workflow — meeting minutes

**Date:** 2026-12-07  
**Status:** Draft for owner review. These minutes do not yet replace project instructions.

## Agreed working model

- Work proceeds through **planning and building sprints within a UI slice**. A planning sprint researches and plans an approach, then implements it for rendered feedback; it can address a new page or rethink an existing UX/UI issue. A building sprint improves an existing result using decisions and evidence already available, with little or no external research. Both invite owner feedback and may iterate. Either the owner or an agent may initiate a focused sprint. A reviewed sprint may be reopened when feedback or new evidence warrants it; planning can resume at any point.
- The [Project Tracker](../../07.project-tracker.md) stays short and shows the current slice's items and progress. [AGENTS.md](../../../AGENTS.md) holds the project-wide slice order and status. Detailed discussion and evidence stay in interim sprint reports.
- The owner accepts each sprint's result. After acceptance, file only lasting decisions in the appropriate permanent guidance, close temporary material that is no longer needed, and mark the sprint **Reviewed** in the slice tracker. The slice finishes when its in-scope items are accepted or explicitly deferred and the owner approves the overall frontend result.

## Planning sprints

**Owner:** Open with the new need or existing problem, provide useful reference sites and any required project assets, work with the agent on the proposed approach and scope, and approve the planning report. Review the rendered implementation, give feedback, and accept the direction when it works.

**Agent:** Inspect Alice's existing guidance and implementation; research the supplied sites and relevant UX guidance; distinguish repeated reference patterns from evidence-backed practices; check proposed functions against native WordPress/WooCommerce and the theme's constraints. In a temporary planning report, propose the problem and customer goal, scope and exclusions, functional needs, layout direction, components needed, assumptions, and decisions requiring the owner. Define missing components by purpose and essential behavior, leaving detailed visual specifications to rendered work. Refine the report with the owner, then implement the approved approach on localhost and revise it through rendered feedback until the owner accepts the direction.

Approval of the report authorizes an approach to try, not a fixed design. Once the rendered direction is accepted, the detailed planning report can be removed. Retain only the goal, boundary, and at-a-glance progress needed to guide current work.

## Building sprints and review

**Agent:** Refine the existing localhost result using the current design guidance, accepted direction, owner feedback, and observed findings. This can cover related routes, components, responsive states, and UX/UI. Use native blocks, patterns, and template parts for reusable merchant-facing structure. Use Playwright MCP, the visual-composition skill, and the Alice UX/UI audit skill to find, fix, and recheck issues within the authorized scope. Do targeted technical lookup when necessary; if a different design approach needs external research and a new specification, start a planning sprint.

**Owner and agent:** Either may identify a bug or refinement at any time. For a consequential finding, the agent confirms the problem, records discussion and evidence in an interim report, makes the change, and shows the rendered result for feedback. Iterate as often as needed. Ask the owner when a change would alter the agreed slice boundary, replace an approved design rule, or require missing assets. Reopen a focused planning sprint when the goal or boundary changes materially, or an existing approach needs to be reconsidered through research.

**Technical boundary:** Never implement beyond [Technical Constraints](../../constraints/05.technical-constraints.md). If a requirement cannot be met within them, stop that implementation path and flag it to the owner with a native fallback and a suitable existing-plugin option when available. The owner decides whether to use the fallback, choose another direction, defer the requirement, or record it in the [Consideration List](../../consideration-list.md).

The localhost frontend is the working design proposal; a separate visual-proposal artifact is not required. For now, prioritize rendered frontend templates and defer detailed merchant customization and Site Editor review until those templates are complete. Keep block markup valid and reusable so that later editor work remains feasible.

## Document roles and closeout

- **Temporary:** Planning research and specifications, sprint discussions, audit findings, screenshots, logs, and these draft minutes. Keep them while they support an active decision or unresolved issue; remove them after the useful decisions are filed and the work is closed.
- **Permanent:** [Design Foundations](../design-system-reference.html) for shared visual rules; [Component Design System](../component-design-system.html) for accepted component design and states; [UI Tokens](../08.ui-tokens.md) for approved values; [UI Implementation Guide](../09.ui-implementation-guide.md) for verified platform mappings and workarounds; [Technical Constraints](../../constraints/05.technical-constraints.md) for project boundaries. Keep these focused on lasting guidance rather than sprint history.
- **Operational:** [Agent Toolkit](../../../toolkit.md) governs tool access and approval limits. The Alice design-system-documentation skill guides filing accepted decisions and closing interim reports.

**Catalog example:** Shop, product category, and product tag archives are in scope. Verify their own controls and the route from a product card to a product. Product-detail and checkout experiences are separate slices. Identify any intentional placeholder links in the planning boundary so they do not trigger unrelated implementation work.

If the catalog's filter layout proves unsuitable and the owner supplies new references for a different approach, use a planning sprint to research, specify, and render the replacement. If a filter control merely has a spacing or focus defect that can be corrected from current guidance and evidence, use a building sprint.

## Follow-up after owner review

If these minutes match the intended workflow, align the existing workflow, tracker, Toolkit, and audit/documentation skill instructions. Their current phase and report rules still describe the earlier process.
