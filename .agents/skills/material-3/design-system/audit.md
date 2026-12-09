# Design System Audit

Use when asked to audit or review a theme page, pattern, template, or design-system implementation. Review the supplied source or live page within the available environment; do not claim to have tested a WordPress editor or live site that was not provided. For browser audits, use the authorized visible browser on the local Docker site at `http://localhost:8080/`; the AWS site is reserved for owner device checks.

Before reviewing, read the relevant UI Implementation Guide entry, Project Tracker summary and active sprint record, then the applicable Design Foundations, Component Design System, UI Tokens, and slice-specific references. These Alice documents define the expected result. Material 3 is optional background guidance, not a reason to override an approved Alice decision.

## Browser review

- Proactively inspect the affected page or slice at relevant portrait phone, landscape phone, tablet, and desktop sizes. Choose sizes based on the change; for a major responsive slice, cover each affected width class and orientation. Include widths immediately below, at, and above a breakpoint when behavior changes there. Do not require every size for a small, isolated change.
- Use the project's compact, medium, and expanded classes (`<600px`, `600–839px`, `≥840px`) and responsive checks in [Responsive Layout](layout-and-responsive.md). Check 320px page overflow, short landscape, 200% text zoom, and wide layouts when relevant.
- At each selected size, observe the initial view and the interactions or states affected by the change. Check content reflow, cramped or uneven spacing, wrapping, overflow, alignment, image cropping, navigation and control behavior, focus, target usability, and reduced-motion behavior where applicable.
- Record the exact viewport width × height and orientation for consequential findings. Attach browser evidence when useful and distinguish what was observed from what could not be checked. Record actionable findings and outcomes in the active temporary sprint record; keep the Project Tracker to brief progress and links. Do not silently treat skipped sizes or states as passes.

## Classify findings

- **Usability or accessibility defect:** a problem that blocks or materially harms use regardless of brand, such as clipped content, broken interaction, insufficient required contrast, or inaccessible keyboard behavior.
- **Material 3 difference:** a stylistic or scale difference from the relevant Material 3 guidance. Report it separately and do not call it a defect unless it conflicts with an Alice requirement or harms use.
- **Alice-approved decision:** retain project-approved values and exceptions, including the approved typefaces, palette, layout rules, and control dimensions. Do not flag them as defects solely to match a generic M3 value. Previously owner-reviewed results may be reassessed against intended results; preserve approvals as history and report new defects or visual refinements separately.
- **Not verified:** behavior that could not be established from the available source, browser, or viewport. State what remains unchecked.

## Review

- Check that project palette and font families are preserved and styles use approved semantic tokens.
- Review hierarchy, typography, shape, surfaces, borders, and restrained use of elevation and motion against the project UI specification.
- Check the compact/medium/expanded 4/8/12-column rulers, 320px page overflow, intrinsic reflow, isolated horizontal scrollers, and prose measure. Site Editor parity is deferred and unverified until authenticated browser access is available.
- Check 44px touch targets, card-action alignment, section/gap proximity, safe-area use, short-landscape/200% text zoom behavior, and the strict base/sticky/backdrop/pane/toast z-index order.
- Confirm that a grouping uses one visual boundary mechanism, full-bleed sections keep their inner content on the grid, and no component adds a local density or spatial-token system.
- Review native block behavior, keyboard access, accessible names, visible focus, state clarity, reduced motion, and WCAG 2.2 AA contrast.
- Confirm the implementation stays within the WordPress theme boundary: native blocks and templates, no custom blocks, commerce logic, persistent data, external services, or imported Material component library.

## Report

List actionable findings first, with severity, viewport dimensions and orientation, evidence, user impact, and a concrete fix. Include file and line when source is available. Separate defects from Material 3 differences and Alice-approved decisions; separate verified findings from items needing browser or editor review. Finish with concise passing observations and checks that could not be performed. Do not assign an overall “Material compliant” score.

The audit structure is informed by the [Material 3 skill by Esko Koivula](https://github.com/eskokoivula/material-3-skill) (MIT). Its Claude-specific workflow and browser scripts are not required here; use Alice's project guidance and the available browser tools.
