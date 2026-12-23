# Product review tab contrast — temporary sprint record

**State** Owner review

On Oxford Shirt, the inactive Reviews tab had 2.68:1 contrast. WooCommerce applied 0.65 opacity to the tab container, reducing the contrast of Alice's text color. WCAG AA requires 4.5:1 for this text.

The minimal product details tabs now retain full opacity. The existing text and selected underline continue to distinguish the states.

## Rendered review

At [Oxford Shirt](http://localhost:8083/oxford-shirt/), checked at 1280 and 375 pixels wide. The inactive tab has opacity 1 and text color #666. Axe no longer reports the contrast violation. Keyboard activation selected Reviews and retained visible focus at both widths. Native WooCommerce mini-cart and variation-selector ARIA findings remain in the [quality report](https://github.com/theneighbor73/woocommerce_fashion_theme/issues/223).

Owner acceptance and separate merge authorization remain pending.
