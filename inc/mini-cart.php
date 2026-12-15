<?php
/**
 * Focused Mini-Cart presentation integration.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Size native Mini-Cart product images for the Alice thumbnail slot.
 *
 * WooCommerce's Interactivity state hard-codes a 64px `sizes` value whenever
 * a responsive thumbnail source is present. The drawer displays an 88px
 * image, or 80px at widths below 340px, so keep the native source set while
 * correcting its responsive hint.
 *
 * @param string $block_content Rendered filled Mini-Cart contents.
 * @return string
 */
function alice_theme_mini_cart_image_sizes( $block_content ) {
	$processor = new WP_HTML_Tag_Processor( $block_content );

	while ( $processor->next_tag( 'img' ) ) {
		$processor->set_attribute( 'sizes', '(max-width: 339px) 80px, 88px' );
		$processor->remove_attribute( 'data-wp-bind--sizes' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_woocommerce/filled-mini-cart-contents-block', 'alice_theme_mini_cart_image_sizes' );
