# Agent Design Workflow

This is the operational workflow for researching, proposing, and implementing Alice theme UI. The project boundary and technical/design source documents remain authoritative. General principles and constraints are grouped separately from the phases and slice roadmap below.

## Workflow phases

### Phase 1 — Orient to the UI slice

1. Identify the page/template group and customer goal. Use the Project Tracker for current and next slices.
2. Read the relevant UI Implementation Guide entry, then applicable Technical Constraints, Sitemap, User Journeys, Design Foundations, and UI Tokens. Inspect the implementation and relevant authored skills before coding.
3. Use the Project Tracker for slice status. Use the UI Implementation Guide for verified WordPress/WooCommerce mappings and constraints. Use Design Foundations for universal visual rules, the Component Design System for shared component appearance, and UI Tokens for shared values.

### Phase 2 — Research and sketch options

1. The owner may provide three to five inspiration URLs. Inspect them at compact, medium, and expanded widths using the approved tools and access rules in [the Agent Toolkit](toolkit.md).
2. Treat observations and measurements from reference sites as research evidence only; do not use their dimensions as Alice's implementation specifications.
3. If inspiration URLs are not provided, research current UX conventions and relevant examples online. Include links, concise findings, and why a pattern may suit Alice, following the Toolkit's research guidance.
4. Every proposed layout option must comply with Technical Constraints, Sitemap, User Journeys, Design Foundations, UI Tokens, media policy, and owner instructions; consult relevant audit reports for recorded findings and accepted trade-offs. If a necessary foundation is missing, flag it before presenting the layout as implementation-ready.
5. Present one to three rough layout options. Explain hierarchy, composition, and notable interactions. These are directional estimates, not final specifications; use the prototype formats and artifact rules in the Toolkit.
6. Save Phase 2 sketch artifacts in the Toolkit's review-only proposal location and keep them outside production theme code.
7. For major or distinctive layouts, show options for owner selection or combination before detailed specification. Simple, system-supported templates such as a functional 404 can proceed directly to implementation without separate design approval; the owner's final validation still applies.
8. For each slice, ask the owner for any useful inputs not already available: inspiration URLs, the desired customer outcome, required content or sections, and relevant project-provided assets. The owner may provide assets as each slice begins.

### Phase 3 — Apply the shared foundations

After a direction is selected, derive Alice's actual layout from Design Foundations and UI Tokens, not from inspiration-site dimensions. Work through the relevant layout, responsive, component, accessibility, state, and editing needs using those shared rules. If a shared component needed by the slice is not yet specified, define its appearance in the Component Design System before preparing the refined proposal; document native WordPress implementation mappings in the UI Implementation Guide. Add component tokens only when existing system tokens cannot express a recurring role.

- Viewport examples and compact/medium/expanded behavior.
- Content max width, container margins/padding, grid columns/gutters, and component gaps.
- Section dimensions and rhythm; sidebar/content proportions where relevant.
- Typography hierarchy using approved type tokens.
- Responsive breakpoints and content-driven layout transitions.
- Component composition, media treatment using approved assets, and interaction/component states.
- Semantic structure, keyboard/focus behavior, target sizing, contrast, reduced motion, and relevant empty/error/loading states.
- Editing/locking requirements and whether compositions belong in inserter patterns or template parts.

Record lasting approved visual decisions in Design Foundations, the Component Design System, or UI Tokens as appropriate. Keep accepted trade-offs, rejected hypotheses, and recheck evidence in their originating audit reports. The UI Implementation Guide is limited to verified implementation mappings, constraints, merchant controls, and workarounds.

### Phase 4 — Propose the responsive UI

1. Prepare the proposal from Design Foundations, the Component Design System, UI Tokens, relevant audit findings, and verified implementation mappings in the UI Implementation Guide.
2. Create a refined, responsive prototype following the Toolkit's prototype and artifact rules. Keep it separate from the Phase 2 sketches and identify which selected or combined sketch informed it.
3. Show compact/mobile, medium/tablet, and expanded/desktop contexts, component composition, and important interaction states. Check the proposal against the shared foundations and resolve mismatches before presenting it.
4. For major or distinctive layouts—including the homepage, catalog, product detail, and single post—present the proposal for owner approval before implementation. For simple templates already supported by the design system, such as a basic standard content page or functional 404, separate design approval is not required.

### Phase 5 — Implement and maintain approved guidance

1. When slice work begins, set its status to `Building` in the Project Tracker. For major layouts, first obtain approval of the visual proposal; straightforward system-supported layouts can proceed directly.
2. Implement the smallest native presentation change that meets the agreed design. Track reusable section candidates and intended contexts. Keep merchant-facing compositions independently editable as native patterns, use template parts for recurring site structure, and reuse source patterns in templates rather than duplicating markup.
3. Present consequential design changes for owner review. After approval, update the applicable foundation or component guidance; record accepted trade-offs and recheck evidence in the audit report. Update the UI Implementation Guide only when verified implementation mappings or constraints change.
4. If a requirement cannot be met within the project boundary, stop that implementation path and present a native fallback plus a suitable existing-plugin option when available. Do not create/install plugins or implement custom blocks without a separate owner decision. Discard custom recreations of out-of-boundary features.

### Phase 6 — Verify and hand off

1. Run relevant existing lint, build, and validation checks according to the Toolkit. Report exactly what ran and the result.
2. Once code is complete and applicable checks pass, update the Project Tracker progress and audit links.
3. Review each major completed UI slice using the browser procedure and access rules in the Toolkit. Small changes are reviewed only when requested.
4. The owner checks block/pattern editing and usability in the WordPress Site Editor and gives final approval. After required reviews pass and the owner approves, set the Project Tracker status to `Reviewed`.
5. Follow the Toolkit for Git-check permissions and release ownership.
6. Update the Project Tracker when progress changes. Keep it an at-a-glance status list, with concise done and next notes for the active slice.

## Slice order

Use the Project Tracker for the complete slice list, status, current progress, and next work. Use the UI Implementation Guide for relevant implementation mappings and constraints.

Reassess shared header and footer components in the context of each relevant template. If they need substantive redesign, track that work in the Project Tracker and include it in the active shell work.

## General guardrails and principles

- **Alice's boundary:** This is a presentation-only WordPress/WooCommerce block theme. Use native blocks, templates, template parts, patterns, `theme.json`, CSS, and narrowly scoped Interactivity API enhancements for progressive visual interactions. WordPress/WooCommerce own data, commerce, and business behavior.
- **No out-of-scope implementation:** Do not add custom blocks, business logic, persistent data, external services, or plugins. Research patterns beyond the boundary as findings only. Explain a native fallback and a suitable existing-plugin option when one exists; the owner decides whether to preserve the pattern's essence in the final direction. Discard options requiring custom blocks/plugins or prohibited behavior.
- **Reusable merchant UI:** Treat portability as a design principle. Use inserter patterns for reusable merchant-facing compositions that produce independent editable copies. Use template parts for recurring site structure. Do not duplicate pattern markup when the pattern is the source composition.
- **Media:** Follow the approved asset and icon rules in the Toolkit.
- **Sources of truth:** Technical Constraints defines scope and implementation boundaries; Design Foundations defines universal visual rules; the Component Design System defines shared component appearance; UI Tokens define shared values; the UI Implementation Guide documents verified WordPress/WooCommerce implementation mappings, constraints, merchant controls, and workarounds; audit reports record findings and trade-offs; the Project Tracker owns slice status and active-slice progress. Consult the other project documents and skills named in `AGENTS.md` for each task.
- **Tool permissions:** The Toolkit is the single source for tool access, invocation, approval, and review rules. The agent handles research through implementation and technical verification; the owner provides design direction where requested, validates in the Site Editor, and approves the result.
