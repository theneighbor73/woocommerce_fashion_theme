# Account login form refinement

- Issue: [#94](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/94)
- Slice: My Account, logged-out native WooCommerce login form
- Status: Building a focused visual refinement; owner review pending
- Preview: [My Account login](http://localhost:8083/my-account/)
- Password reset route: [Lost password](http://localhost:8083/my-account/lost-password/)
- Branch/worktree: `codex/94-account-login-compact` at `/home/theneighbor73/.codex/worktrees/94-account-login-compact/alice`

## Goal and boundary

Make the login form more compact and bring its visual treatment into line with Alice's existing component guidance. Keep WooCommerce responsible for login, remember-me, password visibility, validation, and password reset. No new behavior or shared design rule is proposed.

## Evidence and intended result

The owner-provided 1021 × 501 screenshot shows the form occupying almost the full available width, with large labels, large vertical gaps, and a heavy form outline. Compact the form into a readable measure, reduce field and section spacing, and use the shared field, button, and text-link treatments while retaining usable touch targets and native semantics.

Relevant rules: [Text fields and search](../component-design-system.html) requires persistent labels, an unobscured focus ring, and native disabled/invalid states. [Design Foundations](../design-system-reference.html) sets the 44px minimum interactive target. Checkout fields already use 14px label-large labels, 48px minimum square controls, and token-based borders. Filled primary button states use the shared button treatment.

## Implementation

Added `assets/css/account.css`, scoped to WooCommerce's native `.woocommerce-form-login.login` markup and enqueued on `is_account_page()` via `inc/assets.php`. The form has a 24rem maximum width, no enclosing border/padding, 14px labels, 48px square inputs, 16px row spacing and 8px label spacing, the existing filled primary login action, and an underlined password-reset link with a 44px target. Password visibility, remember-me, and authentication remain native.

The Component Design System does not document a checkbox appearance. Keep the native checkbox appearance and native checked behavior; enlarge its visible control to 18 × 18px per owner feedback, with a 24px gap after the Login button and the documented 44px label target.

## Rendered review

- Desktop: 1021 × 720 CSS px. After owner feedback, left-align the form with both account headings and use 16px row spacing and 8px label spacing. At 1021px the form measures 384 × 298px at x=105; each text input measures 384 × 48px. The checkbox is 18 × 18px, 24px after the button, and its label preserves a 44px target.
- Compact: 390 × 844 CSS px. The form measures 343 × 298px at x=16; both fields remain 48px high and fit without horizontal overflow.
- Password visibility toggled `password` → `text` → `password`; its accessible label changed to “Hide password” while revealed. Remember-me toggled on and back off.
- Username field keyboard-visible focus ring was present and unobscured. Login button default and hover appearances match the filled-primary rule; hover resolves to the outlined neutral treatment. No credentials were submitted, so its pressed state and login validation response were not exercised.
- Lost-password link opened `/my-account/lost-password/` on port 8083. The account stylesheet loaded from port 8083 with the file-modification version. Console showed only normal WooCommerce dependency-detection and jQuery Migrate informational messages.
- Logged-in account state is unavailable without authentication; Site Editor behavior remains unverified. Disabled, invalid, and loading states were not produced by the native form during this review.

![Desktop logged-out account form](2026-12-15-account-login-evidence/login-form-desktop.png)

## Coordination

The publishing-readiness sprint #80 reserves `AGENTS.md`'s slice-status table and the Project Tracker coordination entry. Leave those files untouched until that reservation clears; issue #94 tracks this active work in the meantime. The overall My Account slice status remains Deferred during this refinement.
