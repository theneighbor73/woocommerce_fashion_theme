---
name: alice-trial-integration-sprint
description: Coordinate merchant workflow trials through a temporary integration branch before owner-approved delivery to dev.
---

# Alice trial integration sprint

Use during the owner-directed merchant workflow trial. Follow the [merchant editing sprint](../alice-merchant-editing-sprint/SKILL.md) and [Git workflow](../alice-git-workflow/SKILL.md) except for the trial base and consolidation target described here. `codex/merchant-workflow-trial` is the shared trial base.

## Start and review

1. Inspect live issues, reservations, PR bases, worktrees and the remote trial tip. Create a separate sprint worktree from that tip. Record its base commit and reserve files. Coordinate overlaps with owners of active reservations.
2. Start an isolated WordPress preview. Agree on native Site Editor actions; the owner saves choices and the agent verifies the storefront. Keep saved choices active for review and record owner-reported resets.
3. Push scoped commits and open a draft PR into the trial branch. Link the issue, preview, checks and pending review. Attach the PR to the chat. Record workflow findings in the issue.
4. Coordinate workflow changes on their owning branch. If the trial branch advances, merge its latest tip into the sprint branch, resolve conflicts preserving both changes, push and recheck the combined preview and diff. Never force-push.

## Consolidate and close

- After owner acceptance, complete the owning sprint's documentation closeout in its own PR. Merchant sprints add tested steps to the Merchant Customization Guide and mappings to the UI Implementation Guide. Design-system guidance changes only when approved visual rules or values change. Verify the temporary report's lasting decisions are filed, then remove the report and evidence. Commit and push closeout to the sprint PR.
- Present the final diff and checks for explicit owner authorization to merge into the trial branch. Preserve commits with a merge commit. Verify the merged result and checks before closing the issue and releasing reservations. Report missing CI coverage and run relevant local checks.
- Owner approval to merge the sprint PR also authorizes cleanup after the merge and verification. No separate confirmation that the preview is no longer needed is required. Record necessary test settings, stop only that sprint's preview with `stop <worktree> --forget`, and verify the original port 8080 mount and storefront. Check all containers for remaining worktree mounts. Remove the clean worktree and merged branch only after verifying no active dependencies remain. Preserve untracked owner assets and report cleanup blockers.

## Finish the trial

Keep `dev` unchanged until the owner accepts the overall workflow. Prepare a draft PR from the trial branch to `dev`, review the complete diff and run required checks. Merge only with explicit owner authorization. After verification, retire the temporary skill and links, retaining accepted practices in the permanent skills. Delete the trial branch only when no active PR or worktree depends on it.
