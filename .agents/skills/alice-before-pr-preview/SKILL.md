---
name: alice-before-pr-preview
description: Show Alice's localhost storefront before a GitHub PR was integrated, or before an open PR's changes. Use for requests such as "Show me Alice before PR #189" or an issue's pre-change reference preview.
---

# Alice before PR preview

Provide a read-only reference to earlier theme code. Never revert or switch the original checkout or change GitHub history.

## Resolve the revision

1. Read the project tracker, [Git workflow](../alice-git-workflow/SKILL.md) and the preview section of [toolkit](../../../toolkit.md). Inspect worktrees, registered previews and live PR metadata. Use the repository remote to resolve the supplied URL or number. For an issue, inspect linked PRs and timeline, then verify the PR relationship. Ask only if multiple revisions are genuinely plausible or no relationship can be established.
2. Inspect `gh pr view <number> --json state,baseRefName,headRefOid,mergeCommit,mergedAt,url,commits,files` and local Git history. Fetch missing objects without changing the original checkout. For a merged PR, verify the merge commit belongs to the target branch and corresponds to this PR. Its first parent is the pre-integration revision for a verified merge commit. For squash or rebase, establish the actual target-branch boundary using integration history and PR commits. A single verified squash commit's parent is the boundary. For rebased commits, verify the first integrated commit and its parent. If the boundary cannot be established, explain the missing evidence and stop without guessing.
3. For an open PR, resolve the current target branch tip for the base without the PR changes. Identify the PR head separately. Label the base as the current target revision, and distinguish it from the merge base if the branches have diverged. Do not present the head as the before revision.

## Serve and verify

Follow [the toolkit preview procedure](../../../toolkit.md#previewing-a-task-worktree) for the environment lifecycle, safety checks and browser verification. Use the current workflow checkout's helper if the historical tree lacks it.

Reuse a healthy matching preview after checking its revision, cleanliness and data mode. Otherwise create a unique detached worktree at the resolved SHA and start its preview using the toolkit. Share current data by default. Use `--isolated-db` only on explicit owner request. Preserve the runtime and plugin baseline and avoid writes to shared data.

Find the affected route from the PR diff and relevant content. Verify it on the preview and compare the current route read-only. Report verification gaps. Give the full revision, worktree path, affected page URL and current comparison URL. Label the data as current shared or cloned data unless a genuine historical backup was used. Current WordPress, plugins, content and settings can affect fidelity. Keep the preview running for review.

## Cleanup

For an explicitly finished reference, follow [the toolkit cleanup procedure](../../../toolkit.md#previewing-a-task-worktree) and its [port 8080 safety checks](../../../toolkit.md#protect-the-original-site-on-port-8080). Apply them only to the identified reference worktree. Leave other previews running.
