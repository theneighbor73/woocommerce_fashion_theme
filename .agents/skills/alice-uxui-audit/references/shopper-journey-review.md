# Shopper journey review

Use this before handing off a full slice. For a focused fix, use only the part of the journey it could affect. Start with the approved goal and scope in the sprint brief. Use [Alice’s User Journeys](../../../../docs/constraints/03-user-journeys.md) to choose a representative shopper task.

1. **Start with the shopper’s goal.** Open the entry page in Playwright from a known state. Frame the task in terms of what the shopper wants to achieve. Follow the labels, links, and other cues the page presents. Notice when completing the task depends on knowing where a control is or what a label means in advance.
2. **Check what the page communicates.** At each meaningful step, ask whether the next action is easy to find, the language makes sense in context, and the shopper can tell what happened. Look for missing information at the point where a decision is needed and for inconsistent labels that make a control or destination hard to recognize.
3. **Try a recovery path.** Where the native UI supports it, try a wrong turn, an empty result, or another relevant interruption. Check whether the shopper can understand the state, find a way forward, and resume the task. Mark unavailable states unverified and record why.
4. **Record and recheck friction.** Use the existing sprint record for the goal, the route and state, what the interface showed, the likely impact, and the correction and recheck. Apply the audit skill’s rules for fixing issues within scope and raising material decisions. Treat assumptions about how shoppers will interpret the interface as hypotheses. If an important assumption remains at a milestone, flag it as a candidate for a short session with someone unfamiliar with Alice.

## Catalog example

Start on Shop with the goal of finding a suitable product. Narrow the list with an in-scope filter, identify a product from the information shown, and open it. Notice whether the filter is easy to find, its label is understandable, applied filters are visible, and a no-match result offers a clear way to recover if the test catalog supports it. For this catalog journey, stop at arrival on the product page.

For a focused fix to a confusing filter label, start at the catalog, find and operate that filter, and confirm the new label makes its purpose clear and the nearby results and recovery cues still make sense.

Use [Nielsen Norman Group’s usability heuristics](https://www.nngroup.com/articles/ten-usability-heuristics/) for prompts about discoverability, familiar language, feedback, and recovery.
