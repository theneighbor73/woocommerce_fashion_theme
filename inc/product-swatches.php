<?php
/**
 * Selected attribute captions for WooCommerce's native variation selectors.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add a caption to the native attribute label.
 *
 * @param string   $content Rendered block.
 * @param array    $parsed  Parsed block.
 * @param WP_Block $block   Block instance.
 * @return string
 */
function linciel_theme_variation_caption( $content, $parsed, $block ) {
	$name = $block->context['woocommerce/attributeName'] ?? '';
	if ( '' === $name || ! function_exists( 'wc_get_product' ) ) {
		return $content;
	}

	$product = wc_get_product( get_the_ID() );
	$value   = $product ? $product->get_variation_default_attribute( $name ) : '';
	$term    = $value && taxonomy_exists( $name ) ? get_term_by( 'slug', $value, $name ) : false;
	$label   = $term && ! is_wp_error( $term ) ? $term->name : $value;
	$prompt  = __( 'Select an option', 'linciel' );
	$context = wp_json_encode( array( 'placeholder' => $prompt ) );

	return $content . sprintf(
		'<span class="linciel-variation-caption" data-wp-interactive="linciel-theme/product-swatches" data-wp-context="%1$s" data-wp-text="state.selectedLabel">%2$s</span>',
		esc_attr( $context ),
		esc_html( $label ?: $prompt )
	);
}
add_filter( 'render_block_woocommerce/add-to-cart-with-options-variation-selector-attribute-name', 'linciel_theme_variation_caption', 10, 3 );

/**
 * Load the caption binding alongside the native product controls.
 */
function linciel_theme_enqueue_variation_captions() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script_module(
			'linciel-theme/product-swatches',
			get_theme_file_uri( '/assets/js/product-swatches.js' ),
			array( '@wordpress/interactivity' ),
			linciel_theme_get_asset_version( 'assets/js/product-swatches.js' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'linciel_theme_enqueue_variation_captions' );

/**
 * Keep card previews out of the native product gallery image block.
 *
 * @param string $content Rendered image block.
 * @param array  $parsed  Parsed block.
 * @return string
 */
function linciel_theme_card_previews_outside_gallery( $content, $parsed ) {
	$classes = $parsed['attrs']['className'] ?? '';
	if ( in_array( 'linciel-product-gallery-image', explode( ' ', $classes ), true ) ) {
		return $content;
	}

	return linciel_theme_render_product_card_previews( $content, $parsed );
}
remove_filter( 'render_block_woocommerce/product-image', 'linciel_theme_render_product_card_previews', 10 );
add_filter( 'render_block_woocommerce/product-image', 'linciel_theme_card_previews_outside_gallery', 10, 2 );

/**
 * Retain the original product controls on WooCommerce versions without the
 * newer gallery or purchase block.
 *
 * @param array $block Parsed block.
 * @return array
 */
function linciel_theme_product_detail_block_fallback( $block ) {
	if ( ! class_exists( 'WooCommerce' ) || ! isset( $block['blockName'] ) ) {
		return $block;
	}

	$fallbacks = array(
		'woocommerce/product-gallery'      => '<!-- wp:woocommerce/product-image-gallery /-->',
		'woocommerce/add-to-cart-with-options' => '<!-- wp:woocommerce/add-to-cart-form {"quantitySelectorStyle":"stepper"} /-->',
	);
	$name      = $block['blockName'];

	if ( isset( $fallbacks[ $name ] ) && ! WP_Block_Type_Registry::get_instance()->is_registered( $name ) ) {
		$parsed = parse_blocks( $fallbacks[ $name ] );
		return $parsed[0];
	}

	return $block;
}
add_filter( 'render_block_data', 'linciel_theme_product_detail_block_fallback' );

/**
 * Add an accessible zoom button to the native gallery viewer.
 *
 * @param string $content Rendered gallery viewer.
 * @return string
 */
function linciel_theme_gallery_zoom_button( $content ) {
	$end = strrpos( $content, '</div>' );
	if ( false === $end ) {
		return $content;
	}

	$button = sprintf(
		'<button type="button" class="linciel-product-gallery-zoom" aria-label="%s" data-wp-interactive="woocommerce/product-gallery" data-wp-on--click="actions.openDialog"><span aria-hidden="true"></span></button>',
		esc_attr__( 'Zoom product image', 'linciel' )
	);

	return substr_replace( $content, $button, $end, 0 );
}
add_filter( 'render_block_woocommerce/product-gallery-large-image', 'linciel_theme_gallery_zoom_button' );
