---
name: alice-git-workflow
description: Coordinate Alice sprint issues, file reservations, worktrees, commits, pushes, draft PRs, and owner-approved merges into dev and main. Use alongside the frontend sprint skill; GitHub infrastructure setup is a separate task.
---

# Alice Git workflow

Use the [Project Tracker](../../../docs/07.project-tracker.md) for priorities and active work, the [frontend sprint skill](../alice-frontend-sprint/SKILL.md) for design and rendered review, and the [toolkit](../../../toolkit.md) for access rules and dedicated worktree preview commands. This skill owns Git coordination; keep design guidance in its existing sources.

## Authority and approval

Within agreed scope, agents may create milestones and issues, commit and push their task branches, and open or update draft PRs without asking for each operation. A milestone tracks a major UI slice; an issue tracks a sprint. Operational approvals in the toolkit, including Windows-to-WSL access and WP-CLI, still apply.

The owner approves research-heavy direction before implementation, accepts the rendered result, and separately authorizes the final PR after closeout and checks. Acceptance of a brief or rendered result does not authorize merging. For non-visual work, present the diff and check evidence. Explicit approval in chat is sufficient; record its scope in the PR. If the agent uses the owner's GitHub identity, do not require the owner to formally approve their own PR.

Never force-push, push directly to `dev` or `main`, or edit another sprint's worktree. Preserve working commits; use merge commits for approved PRs. Do not deploy or package as part of sprint integration or checkpoints.

## Open and reserve a sprint

1. When opening a slice, propose its initial sprint breakdown for owner approval. An owner-requested ad hoc sprint uses the named slice; clarify only consequential missing intent. Parallel slices are owner-directed; prefer little shared-file work and respect priorities and dependencies.
2. Inspect the tracker, live in-progress issues, open PRs including drafts, and relevant implementation before opening an issue or worktree. Reuse an issue/PR that already covers the request. Estimate exact repo-relative files, including permanent documentation needed for closeout.
3. Reserve whole files in the tracker's reservation table and mirror the list in the sprint issue with its branch/worktree, status, and blockers. Reservations are advisory, not filesystem or Git locks. Check live issue reservations and active worktrees as well as the local tracker: separate worktrees have separate tracker copies. Do not infer availability from an old branch copy or an issue's lack of recent activity.
4. Serialize claims and progress updates: one agent completes and publishes its claim before the next checks and claims files. If simultaneous claims are discovered, resolve ownership before either edits the contested file. If coordination cannot be established, leave the file unclaimed and report the blocker.
5. If another sprint owns a required file, defer the overlapping sprint before creating its worktree until the blocker lands in `dev` or its owner explicitly releases the reservation. Recheck whether the work is still needed. Distinct edits to the same file still conflict under whole-file reservations.

Only Project Tracker coordination entries and AGENTS.md's slice-status table are exceptions: take turns updating them and preserve other sprints' entries during integration. Substantive guidance changes reserve the whole file. An agent updates its own checkout and publishes status in the live issue; do not edit another agent's worktree to synchronize trackers. Check for fresh published updates before each coordination edit.

Refine reservations during research and confirm availability after direction approval, before coding. Before editing any newly discovered file, check and publish its reservation. If it is already owned, pause the affected work and continue independent work where possible. Do not silently expand scope or take over another reservation.

## Build and publish

Fetch the remote and start from the latest committed `dev`, comparing local and remote history; preserve uncommitted changes and report divergence rather than discarding it or silently including unrelated commits. Use one temporary branch and worktree per sprint, including ad hoc sprints. For new branches use `codex/<issue>-<slug>` and create worktrees under `/home/theneighbor73/.codex/worktrees/<name>/alice`; attach the worktree to the chat. Keep revisions in the same branch and PR; retain existing sprint branch names when continuing work.

For frontend work, start the toolkit’s dedicated preview helper against this worktree automatically before the first rendered self-review. Keep its stable URL running for the owner; publish the URL in the sprint issue and tracker. No shared mount reservation or switching is needed.

Follow the frontend sprint's research-heavy or focused-refinement route. Commit scoped working increments and push the task branch; stage only its intended changes. Open or update a draft PR into `dev` linking the issue and describing the complete diff, checks, and pending review. Attach the PR to the chat. Report failed commits, pushes, or unavailable access accurately; do not treat them as completed or bypass access restrictions.

## Review, closeout, and integrate

- Run relevant local checks. For visible changes, self-review and show the owner the rendered result using the toolkit’s dedicated worktree preview procedure. Verify its mount, readiness, page links, redirects, and assets on the assigned port; identify branch/commit, uncommitted changes, page, viewport, shopper behavior, and unverified states. Keep the container running through review and feedback, including chat handoffs; do not restore or switch another preview. Store data remains shared.
- After rendered acceptance, file lasting decisions with the [documentation skill](../alice-design-system-documentation/SKILL.md), remove obsolete temporary evidence, and update acceptance status. Commit and push closeout to the same PR before seeking final merge authorization. Keep the issue open and reservations active.
- Present the final PR and check evidence for the owner's separate merge approval. Preserve working commits and merge one approved sprint at a time into `dev`. If `dev` moved, merge current `dev` into the task branch, reconcile progress entries without losing other work, and recheck the combined result. Resolve merge conflicts while preserving both sprints’ intended changes; do not discard either side just to complete the merge. If the intended changes cannot be reconciled, ask the owner to decide before continuing. After resolving conflicts, rerun relevant checks and verify the combined behavior before merging. Material differences or a changed approved result need renewed owner review; do not bypass missing or failed required checks.
- After each approved merge into `dev`, sync the original local `dev` checkout automatically; merge authorization includes this sync, so the owner need not request it separately. Locate that checkout with `git worktree list`, confirm it is on `dev` with a clean working tree, fetch `origin`, and fast-forward with `git merge --ff-only origin/dev`. Verify local `dev` matches `origin/dev` and report the result. If the checkout is dirty, has diverged, is on another branch, or is in active use by another task, leave it untouched and report the blocker; do not reset, stash, switch branches, or change another sprint’s worktree to force synchronization.
- Verify the merged result and post-merge checks before closing the issue or releasing reservations. If verification fails, keep the issue and reservations active and report the failure. Close the milestone only after the owner accepts the overall slice and all in-scope sprints are accepted or explicitly deferred.

## Temporary branch cleanup

After a sprint PR is merged into `dev` and the merged result and post-merge checks pass, automatically delete that sprint’s temporary branch on GitHub and locally; merge authorization includes this cleanup. Fetch current refs and confirm the PR is merged, the branch’s current tip is contained in `origin/dev`, and no other active PR or task uses it. Never delete `dev`, `main`, another sprint’s branch, or a branch with unmerged commits. If a ref is already absent, treat that part as complete.

Before deleting a local branch checked out in its own sprint worktree, confirm it is clean (including untracked files) and no longer in use. Stop and release only that sprint’s dedicated preview with the toolkit helper’s `stop <worktree> --forget` command; confirm cleanup succeeded before removing the worktree. If a legacy shared preview still uses the worktree, preserve it and report the blocker until that review reservation is explicitly released. From another checkout, remove only that completed sprint’s worktree with `git worktree remove` without force, then unlink its worktree attachment. Delete the merged local branch with `git branch -d <branch>` and the verified remote branch with `git push origin --delete <branch>`. Keep the PR, issue, and commit history. Do not use forced deletion, resets, or stashing to make cleanup succeed. If cleanup is unsafe or fails, preserve the affected worktree/ref and report what remains; issue closeout can record cleanup as blocked without claiming it completed. Do not enable blanket repository auto-deletion in place of this verified cleanup.

## CI readiness and main checkpoints

Starter CI must be configured and verified before parallel implementation begins: PHP syntax, `theme.json` validation, and existing relevant automated tests, on PRs into `dev` and `main` and after merges. Until setup is complete, report local evidence and missing CI explicitly; do not claim it passed or bypass the parallel-readiness prerequisite. Authentication, Actions workflow creation, merge settings, and branch protection are a separate setup task, subject to actual repository permissions and plan support. No deployment or packaging job is needed. Defer WordPress Theme Check and submission packaging until project completion; package only if the owner decides to submit the theme.

For a checkpoint, propose a draft `dev` → `main` PR listing the entire diff by issue/PR, including other slices and changes without issues. A checkpoint may mix accepted sprints from open milestones. Hold it if any included work lacks acceptance. Propose one short cross-slice shopper check on the combined result and present required check evidence. Merge with a merge commit only after explicit owner approval of that entire batch; refresh the list and renew approval if its contents change. Verify the merged result. `main` is a stable learning checkpoint, not a deployment trigger.
