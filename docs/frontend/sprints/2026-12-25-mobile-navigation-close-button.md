# Mobile navigation drawer close button

**State:** Building
**Scope:** Shared header navigation drawer on phone widths. Preserve the current menu opener, header layout, and the already integrated header behavior. Recheck drawer open and close behavior at phone widths and the expanded inline navigation state at desktop width.
**Problem:** At phone width, opening the hamburger reveals the navigation drawer, but no close button is visible. The shopper can dismiss it only by clicking outside. Reproduce by opening the hamburger; expected result is a visible, keyboard-operable close control in the drawer that dismisses it and returns focus to the trigger.

## Initial review

- Latest `origin/dev` is `8037f25` and includes the other agent's header work from PR #242. The branch starts from this commit and will preserve it.
- The Component Design System requires visible focus for navigation, and the shared navigation uses the native WordPress Navigation block.
- The affected file was reserved by the now-closed independent issue #241; its issue states the reservation was released after integration. The owner also explicitly authorized this overlap.
- Dedicated preview: http://localhost:8085/ (`codex/244-mobile-navigation-close-button`, commit `8037f252152bc5e1e6a3688f0deb8a9b70d7ee68`).
- The supplied phone screenshot shows the open drawer without a close control; the screenshot is the initial visual evidence. Playwright reported its shared browser profile is already in use, so no interactive rendered state has been recorded yet.
- Added open-state styling for the native WordPress close button: explicit display, 44px target, top/end placement inside the drawer, and on-surface contrast. Existing focus-visible styling remains in effect.

## Rendered review

- Preview helper reports the dedicated worktree mounted and ready at http://localhost:8085/ on branch `codex/244-mobile-navigation-close-button`, commit `a99220bb688e2dbf711f046750570cc72fbc87f0`. The homepage responds HTTP 200.
- Theme checks passed on draft PR #245. `git diff --check` passed before the scoped change was committed.
- Playwright interaction review remains blocked because its shared browser profile is already in use. Phone drawer visibility and activation, keyboard focus/return, and desktop navigation have not been self-reviewed.

## Outcome

Pending implementation and owner review.
