# Checkout phone summary labels and cart artwork

Issue #234 · branch `codex/234-checkout-variation-labels` · preview http://localhost:8085/checkout/

## Goal and scope

Keep Oxford Shirt variation labels readable beside their values in the classic checkout summary at phone widths. Match the checkout header cart artwork to the 20px phone size established in the ongoing header sprint, while retaining its 44px target. Presentation only; native WooCommerce order and payment behavior stays intact.

## Reproduction and change

At 390px, the summary's product cell is about 162px wide and its variation list about 138px. The existing `fit-content(45%)` label track was only about 59px, so “Shrinkable:” and “Washable:” wrapped onto two lines. The label track now allows up to 65% of the variation width, giving those labels about 72px and leaving room for their values. The existing inline pair layout remains at 320px. The checkout cart icon mask now measures 20px in phone portrait and short landscape, matching the other phone header artwork without shrinking the link target.

## Checks and review

In the dedicated checkout preview, added the real Oxford Shirt variation through its product page and checked the resulting order table. At 320, 375, 390, 667, 768 and 1024px, the four option labels remain one line, the table has no horizontal overflow, and its values remain paired with labels. The cart icon is 20×20px at 320, 375, 390 and 667×375, returning to 24×24px at 768×1024 and 1024×768. Its target remains 44×44px. Browser screenshots of the 390px summary and header were visually reviewed. A real device and order submission remain unverified. Owner rendered acceptance is pending.
