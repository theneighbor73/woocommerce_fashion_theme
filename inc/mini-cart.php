<?php
/**
 * Focused Mini-Cart presentation integration.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Size native Mini-Cart product images for the Linciel thumbnail slot.
 *
 * WooCommerce's Interactivity state hard-codes a 64px `sizes` value whenever
 * a responsive thumbnail source is present. The drawer displays an 88px
 * image, or 80px at widths below 340px, so keep the native source set while
 * correcting its responsive hint.
 *
 * @param string $block_content Rendered filled Mini-Cart contents.
 * @return string
 */
function linciel_theme_mini_cart_image_sizes( $block_content ) {
	$processor = new WP_HTML_Tag_Processor( $block_content );

	while ( $processor->next_tag( 'img' ) ) {
		$processor->set_attribute( 'sizes', '(max-width: 339px) 80px, 88px' );
		$processor->remove_attribute( 'data-wp-bind--sizes' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_woocommerce/filled-mini-cart-contents-block', 'linciel_theme_mini_cart_image_sizes' );

/**
 * Add the native cart quantity to the checkout header's Cart link.
 *
 * @param string $content Rendered HTML block.
 * @return string
 */
function linciel_theme_checkout_cart_link_count( $content ) {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $content;
	}

	$processor = new WP_HTML_Tag_Processor( $content );
	if ( ! $processor->next_tag( array( 'tag_name' => 'A', 'class_name' => 'site-header__cart-link' ) ) ) {
		return $content;
	}

	$count = WC()->cart->get_cart_contents_count();
	$processor->set_attribute( 'href', wc_get_cart_url() );
	$processor->set_attribute(
		'aria-label',
		sprintf(
			/* translators: %d: quantity of items in the cart. */
			_n( 'Cart, %d item', 'Cart, %d items', $count, 'linciel' ),
			$count
		)
	);
	$content = $processor->get_updated_html();

	if ( $count > 0 ) {
		$badge   = '<span class="site-header__cart-count" aria-hidden="true">' . esc_html( $count ) . '</span>';
		$content = str_replace( '</a>', $badge . '</a>', $content );
	}

	return $content;
}
add_filter( 'render_block_core/html', 'linciel_theme_checkout_cart_link_count' );
