# Checkout phone summary labels and cart artwork

Issue #234 · branch `codex/234-checkout-variation-labels` · preview http://localhost:8085/checkout/

## Goal and scope

Keep Oxford Shirt variation labels readable beside their values in the classic checkout summary at phone widths. Match the checkout header cart artwork to the 20px phone size established in the ongoing header sprint, while retaining its 44px target. Presentation only; native WooCommerce order and payment behavior stays intact.

## Reproduction and change

At 390px, the summary's product cell is about 162px wide and its variation list about 138px. The existing `fit-content(45%)` label track was only about 59px, so “Shrinkable:” and “Washable:” wrapped onto two lines. The label track now allows up to 65% of the variation width, giving those labels about 72px and leaving room for their values. The checkout cart icon mask now measures 20px in phone portrait and short landscape, matching the other phone header artwork without shrinking the link target.

## Checks and review

In the dedicated checkout preview, added the real Oxford Shirt variation through its product page and checked the resulting order table. At 320, 375, 390, 667, 768 and 1024px, the four option labels remain one line, the table has no horizontal overflow, and its values remain paired with labels. The cart icon is 20×20px at 320, 375, 390 and 667×375, returning to 24×24px at 768×1024 and 1024×768. Its target remains 44×44px. Browser screenshots of the 390px summary and header were visually reviewed. A real device and order submission remain unverified. Owner rendered acceptance is pending.

## Owner review follow-up: arbitrary attribute names

The owner wants complete merchant attribute names and values, including longer names, without truncation. A fixed column share can still split a label awkwardly, so the phone layout below 600px now uses a single-column definition list: each label occupies its own row, immediately followed by its value. A small gap before the next label keeps each pair distinct. The earlier inline fallback below 375px is removed. The wider two-column layout remains.

Browser checks on the real Oxford Shirt summary at 320, 375 and 390px showed all four label/value pairs in order without table overflow. A temporary longer multiword label and a 71-character unbroken label both remained fully visible at 320 and 390px; the unbroken label wraps within its own row. At 600 and 1024px the existing two-column layout remains and the table did not overflow. Checkout totals may wrap naturally at very narrow widths; no text is hidden. Physical phone review remains pending.

## Second owner review follow-up: compact pairs when they fit

The owner prefers each label and value on one line when space allows, with only longer pairs wrapping. The phone definition list now flows each native `dt` and `dd` inline, with a block break and small gap after each pair. This retains full text and lets the browser wrap an individual pair naturally without forcing every value below its label. At 320, 375 and 390px, all four real Oxford Shirt pairs stayed on one line. Replacing the first label temporarily with a long multiword name or a 71-character unbroken name caused only that pair to wrap; the other three remained inline and the table did not overflow. At 600px the existing two-column grid remains. Very long names can occupy more than two lines to keep all text visible. Physical phone review remains pending.
