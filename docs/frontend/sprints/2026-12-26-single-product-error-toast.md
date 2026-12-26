# Single product error toast dismissal — temporary sprint record

**State:** Building
**Scope:** Single product page WooCommerce error notice timing; preserve the existing appearance, position, and five second success toast behavior.
**Problem:** The error toast remains visible after the validation error appears. Source inspection found a CSS override that cancels the shared five second notice animation for errors.

## Focused refinement

Reproduce by submitting an invalid email address in the single product notification form. Expected: the error notice remains readable, then fades and becomes hidden after five seconds. Recheck the successful add-to-cart toast and reduced-motion behavior nearby. No visual rule exception is proposed.

## Rendered review

Pending dedicated preview and browser verification.

## Outcome

Pending owner review.
