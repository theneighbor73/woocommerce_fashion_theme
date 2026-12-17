---
name: alice-stacked-testing-sprint
description: Temporarily stack draft Alice merchant editing PRs while the owner trials the workflow across sprints.
---

# Alice stacked testing sprint

Use only when the owner requests the temporary workflow trial. Follow the [merchant editing sprint](../alice-merchant-editing-sprint/SKILL.md) and [Git workflow](../alice-git-workflow/SKILL.md) for all other requirements. This skill permits a draft PR to target its designated parent branch instead of `dev` during the trial.

## Start a sprint

1. Inspect live PR bases, remote branches, the tracker, active issues, reservations and worktrees. Confirm the dependency with the owner if the next parent is unclear. Use the latest designated parent containing the needed workflow and code.
2. Fetch the parent and create a separate `codex/<issue>-<slug>` worktree from its remote tip. Record the parent branch and commit in the issue and PR. Reserve files using the Git workflow. Coordinate overlapping files with their owners before editing, including files inherited from earlier sprints.
3. Start the isolated database preview and agree on Site Editor actions with the owner. The owner saves choices there. Verify the frontend and leave the choices active for review. Record reset results as reported by the owner.
4. Push scoped commits and open a draft PR against the immediate parent branch. List the parent PR, dependent PRs, preview URL, checks and pending review. Attach the PR to the chat. Keep the issue and reservations active.

## Maintain the stack

- Record the chain and integration order in the tracker and PR descriptions. Check each PR diff against its parent. Run relevant local checks when repository CI does not run on stacked PRs and report the gap.
- Record trial findings in the sprint issue. Coordinate changes to the workflow with its owning branch. To propagate parent updates, merge the updated parent into each child in order, resolve conflicts while preserving both changes, and push without rewriting history. Recheck affected behavior and previews.
- Keep PRs in draft and leave `dev` unchanged during the trial. If a dependency or reservation conflicts, coordinate with its owner before editing. Never force-push or change another sprint's worktree.

## Integrate and retire

- Wait for the owner's explicit merge authorization after the trials. Integrate in dependency order with merge commits. After each merge, retarget the next PR to `dev`, reconcile current `dev` into its branch, and verify its diff, preview and required checks before seeking its separate merge authorization.
- Keep branches and previews used by remaining PRs. Apply normal verified cleanup only when no active dependency needs them. Once the owner ends the trial, transfer accepted practices to the permanent skills and remove this temporary skill and its links in a scoped change.
