---
name: alice-illustrative-design-guides
description: Make Alice's Design Foundations and Component Design System HTML guides visually explanatory when creating or updating their rules, examples, or states.
---

# Illustrative Alice design guides

Use this skill when editing `docs/frontend/design-system-reference.html` or `docs/frontend/component-design-system.html` for visual guidance. It applies to both guides, including small later updates.

Read the Project Tracker, UI Registry, UI Tokens, both HTML guides, and relevant current component styles before changing an example. Approved project decisions and live implementation determine what the examples show. Flag a conflict instead of resolving it by inventing a new rule.

For each section whose guidance changes, show the rule where a reader can see its effect: a component specimen, labeled state comparison, annotated image, layout diagram, or short interaction. Keep concise prose beside the visual to explain purpose, conditions, and exceptions. Do not add decoration merely to fill space, or repeat an illustration already clear elsewhere. Reference and source lists need no specimen.

Use HTML and CSS in the guide; small JavaScript demonstrations are appropriate when movement or interaction explains the rule. Label simulated states so they are not mistaken for working controls. Real demos must have semantic labels, keyboard access, visible focus, and reduced-motion behavior where relevant. Use supplied project assets and approved tokens/values. Keep examples responsive at compact, medium, and expanded widths, including 320px reflow.

Before finishing, render both guides at representative widths, inspect the changed visuals and any interactive states, verify asset loading and overflow, and compare depicted states with the UI Registry and current styles. A visually persuasive example is still wrong if it contradicts an approved rule. Updating a guide does not by itself authorize a change to production components or design decisions.
