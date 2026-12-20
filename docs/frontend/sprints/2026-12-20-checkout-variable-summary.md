# Checkout variable product summary

**State:** Owner review

**Scope:** Classic WooCommerce checkout order summary, including variable and simple products at narrow and wide widths. Preserve native cart data, totals, shipping and payment behavior.

**Problem:** The native variation labels and values wrap and indent unevenly. The price sits halfway down a tall product row.

## Direction

The owner approved grouping variation details under the product name and aligning the price with the name. Use the native definition list and existing Alice typography and color roles. At the narrowest widths, show each label and value together where space allows.

## Rendered review

[Checkout preview](http://localhost:8081/checkout/) · [Smart Pants](http://localhost:8081/smart-pants/)

Select a size on Smart Pants, add it to the cart, and open checkout. Browser review used a selected Medium variation and a mixed cart with Easy Utility Pants.

- At 600, 768, 900, 1024 and 1280 pixels, labels and values align in columns and the price aligns with the product name.
- At 375 pixels, the columns remain readable. At 320 pixels, the initial grid broke words, so the variation pairs now flow inline on separate lines. Rechecked the mixed cart at 320 pixels.
- Native totals and free shipping remained visible. No payment or order was submitted. Block checkout was not exercised in this focused classic-table change.

## Outcome

Awaiting owner review of the rendered result.
