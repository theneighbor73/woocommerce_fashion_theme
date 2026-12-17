<?php
/**
 * Place WooCommerce's native stock signup after the purchase block.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the registered WooCommerce signup outside the add-to-cart form.
 *
 * WooCommerce 11.3 skips its classic hook inside this block. Its internal
 * callback may change in future releases, so leave the block alone if absent.
 *
 * @param string $content Rendered purchase block.
 * @return string
 */
function alice_theme_append_stock_signup( $content ) {
	global $wp_filter;

	if ( ! function_exists( 'is_product' ) || ! is_product() ||
		! isset( $wp_filter['woocommerce_simple_add_to_cart'] ) ||
		! $wp_filter['woocommerce_simple_add_to_cart'] instanceof WP_Hook ) {
		return $content;
	}

	foreach ( $wp_filter['woocommerce_simple_add_to_cart']->callbacks as $callbacks ) {
		foreach ( $callbacks as $callback ) {
			$handler = $callback['function'];
			if ( ! is_array( $handler ) || ! is_object( $handler[0] ) ||
				! is_a( $handler[0], 'Automattic\WooCommerce\Internal\StockNotifications\Frontend\ProductPageIntegration' ) ||
				'maybe_render_form' !== $handler[1] ) {
				continue;
			}

			ob_start();
			$handler();
			return $content . ob_get_clean();
		}
	}

	return $content;
}
add_filter( 'render_block_woocommerce/add-to-cart-with-options', 'alice_theme_append_stock_signup' );
