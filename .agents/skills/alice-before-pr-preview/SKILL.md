---
name: alice-before-pr-preview
description: Show Alice's localhost storefront before a GitHub PR was integrated, or before an open PR's changes. Use for requests such as "Show me Alice before PR #189" or an issue's pre-change reference preview.
---

# Alice before PR preview

Provide a read-only reference to earlier theme code. Never revert, reset, or switch the original checkout, change GitHub history, modify shared WordPress data, or stop port 8080 or another preview.

## Resolve the revision

1. Read the project tracker, [Git workflow](../alice-git-workflow/SKILL.md) and the preview section of [toolkit](../../../toolkit.md). Inspect worktrees, registered previews and live PR metadata. Use the repository remote to resolve the supplied URL or number. For an issue, inspect linked PRs and timeline, then verify the PR relationship. Ask only if multiple revisions are genuinely plausible or no relationship can be established.
2. Inspect `gh pr view <number> --json state,baseRefName,headRefOid,mergeCommit,mergedAt,url,commits,files` and local Git history. Fetch missing objects without changing the original checkout. For a merged PR, verify the merge commit belongs to the target branch and corresponds to this PR. Its first parent is the pre-integration revision for a verified merge commit. For squash or rebase, establish the actual target-branch boundary using integration history and PR commits. A single verified squash commit's parent is the boundary. For rebased commits, verify the first integrated commit and its parent. If the boundary cannot be established, explain the missing evidence and stop without guessing.
3. For an open PR, resolve the current target branch tip for the base without the PR changes. Identify the PR head separately. Label the base as the current target revision, and distinguish it from the merge base if the branches have diverged. Do not present the head as the before revision.

## Serve and verify

1. Check `python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py status` and `git worktree list --porcelain`. Reuse a matching healthy reference preview after verifying its exact commit, clean state and data mode. In particular, PR #189 merged as `7e6c1cb` with first parent `b2ef03e`, previously registered on port 8082. Check status before reusing it and leave it running.
2. If needed, create a new detached worktree with `git worktree add --detach <new-path> <full-sha>`. Use a unique path outside the original checkout. Do not edit another worktree. Use the current workflow checkout's helper even if the historical tree lacks it. After checking the original container mounts and port 8080 health, run `python3 .agents/skills/alice-git-workflow/scripts/worktree-preview.py start <new-path>`. By default the preview shares the existing database and uploads. Add `--isolated-db` only when the owner explicitly requests a separate database. This clones current data and uploads into preview-owned resources. Do not change the runtime or plugin baseline. Never run WP-CLI without the project's explicit approval.
3. Verify helper status, exact revision and readiness. Use the approved Playwright tools or the isolated bridge documented in toolkit to inspect the affected page, navigation and assets on the assigned port. Find the route from the PR diff and relevant content. Check the current comparison route on the original site without changing it. Report any route or rendering verification gaps.
4. Give the full revision, affected page URL, current comparison URL and preview path. Label the result as historical theme code with shared current WordPress data, or cloned current data if isolation was requested, unless a genuine historical backup was supplied and used. Note that current WordPress, plugins, content and settings can affect fidelity. On shared previews avoid actions that write data, including cart changes, checkout and editor saves. Keep the preview running for review.

## Cleanup

Provide the specific worktree path and `stop <path>` helper command for a temporary stop. For a reference explicitly finished with, use `stop <path> --forget` through the same helper to remove only its verified resources, including its isolated data. Check 8080 mounts and health and all running and stopped container mounts before removing the clean detached worktree with `git worktree remove <path>`. Preserve it if any check fails. Never retire a preview still in use or remove shared resources.
