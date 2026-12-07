# <Slice> UX/UI audit — <date>

**Scope:** URLs/components, audience/language, browser/input mode, exact viewports and states.
**Specification:** Applicable intended results, historical approvals and project references.
**Screenshot directory:** `docs/frontend/audits/screenshots/<report-or-run>/` (tracked; link screenshots with repository-relative paths).
**Raw log directory:** `docs/frontend/audits/logs/<report-or-run>/` (tracked; link raw measurement and verification logs with repository-relative paths).

## Summary

State the most consequential verified result, findings by P1/P2/P3, and the remaining owner decisions. A clean sampled state is not proof of untested states.

## Strengths and prior approvals

Identify what works. Link historical manual approvals and distinguish fresh observations from prior acceptance. Reassess approved components against intended results; preserve approval history.

## State inventory (for state-focused reviews)

List every interactive component family in scope. For each, compare the Component Design System's intended rest, hover, pressed, and focus behavior with the rendered result; include the input mode and evidence. Record native loading, disabled, error, and empty states as observed, unavailable, or not verified. A component with no visible hover change must be called out explicitly, even if its other states pass.

## Findings

### <Stable ID> — <One specific issue>

- **Priority:** P1 / P2 / P3.
- **Status:** Not reviewed / Needs clarification / Ready to implement / Implemented / Owner recheck / Reviewed.
- **Type:** Usability/accessibility defect, implementation mismatch, or proposed visual refinement.
- **Dimension:** Relevant checklist group.
- **Viewport / state:** Width × height, orientation, input mode and reproducible state.
- **Intended result:** User goal and applicable approved requirement.
- **Observed evidence:** Exact measurement/behavior and screenshot or recording/log link. Label estimates and hypotheses.
- **Impact:** What the user experiences and why the priority fits.
- **Proposed correction:** Concrete remedy within theme boundaries; identify any design choice needing owner input.
- **Review outcome:** Owner decision or explicitly pending. Include source file/line when verified.
- **Implementation and recheck:** Append dated changes, same-state before/after evidence and remaining limitations. Do not erase original observations.

Assign IDs once at the originating finding. Later reports reference the ID, anchor and originating report; append rechecks there and link supporting evidence in later reports. Reproduction in a new run is not a new finding. New issues in an accepted component get new IDs. Keep accepted trade-offs/rejections with rationale in the finding record; put lasting approved design decisions in Design Foundations, the Component Design System, or UI Tokens.

## Rechecks of existing findings

Link originating records and provide fresh evidence and result. Keep workflow status authoritative at the origin; avoid duplicate status fields here.

## Coverage

Record all thirteen audit dimensions with what was observed, not verified, or not applicable. Record viewport/state coverage and exclude artifacts only after checking them. Separate screenshots from live/DOM verification. Never infer exact contrast, full keyboard access, gesture behavior or motion from a still.

## Remaining decisions and next work

List only decisions needed to make a correction concrete, and checks requiring another environment/device. Keep the Project Tracker to report links, progress and remaining coverage.

## Rules for ongoing review

P1 blocks use or causes a serious issue; P2 is a noticeable refinement; P3 is polish. Optional S0–S4 impact labels do not replace P1/P2/P3. Verify serious claims by actively trying to disprove them. Report observations that remain hypotheses as such.

New corrections require an owner implementation instruction. During authorized implementation, self-review the affected layout and interactions before owner recheck. Mark Reviewed after the applicable verification and owner acceptance. An audit-only request makes no frontend changes.
