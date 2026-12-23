<?php
/**
 * Connect saved catalog toolbar typography to the WooCommerce controls.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Emit only changed variation values so the existing responsive and sitewide
 * typography remains the default until a merchant edits a control.
 */
function alice_theme_enqueue_merchant_catalog_typography() {
	$groups = array(
		'count'   => array( 'core/paragraph', 'alice-theme-catalog-results-count' ),
		'trigger' => array( 'core/button', 'alice-theme-catalog-filter-trigger' ),
	);
	$properties = array(
		'fontFamily'    => array( 'font-family', 'font' ),
		'fontStyle'     => array( 'font-style', 'style' ),
		'fontSize'      => array( 'font-size', 'size' ),
		'fontWeight'    => array( 'font-weight', 'weight' ),
		'lineHeight'    => array( 'line-height', 'line-height' ),
		'letterSpacing' => array( 'letter-spacing', 'tracking' ),
	);
	$context      = array( 'transforms' => array( 'resolve-variables' ) );
	$base_context = array_merge( $context, array( 'origin' => 'base' ) );
	$declarations = array();

	foreach ( $groups as $group => $style ) {
		$size_path    = array( 'blocks', $style[0], 'variations', $style[1], 'typography', 'fontSize' );
		$size_changed = wp_get_global_styles( $size_path, $context ) !== wp_get_global_styles( $size_path, $base_context );

		foreach ( $properties as $key => $property ) {
			$path  = array( 'blocks', $style[0], 'variations', $style[1], 'typography', $key );
			$value = wp_get_global_styles( $path, $context );
			$base  = wp_get_global_styles( $path, $base_context );

			if ( ! is_scalar( $value ) || '' === trim( (string) $value ) || ( $value === $base && ! ( 'lineHeight' === $key && $size_changed ) ) ) {
				continue;
			}

			$filtered = safecss_filter_attr( $property[0] . ': ' . $value . ';' );
			if ( ! preg_match( '/^' . preg_quote( $property[0], '/' ) . '\\s*:\\s*([^;{}]+)\\s*;?$/i', $filtered, $matches ) ) {
				continue;
			}

			$declarations[] = '--alice-merchant-catalog-' . $group . '-' . $property[1] . ': ' . rtrim( $matches[1], '; ' ) . ';';
		}
	}

	if ( $declarations ) {
		wp_register_style( 'alice-theme-merchant-catalog-typography', false, array(), alice_theme_get_asset_version( 'assets/css/catalog.css' ) );
		wp_enqueue_style( 'alice-theme-merchant-catalog-typography' );
		wp_add_inline_style( 'alice-theme-merchant-catalog-typography', ':root { ' . implode( ' ', $declarations ) . ' }' );
	}
}
add_action( 'enqueue_block_assets', 'alice_theme_enqueue_merchant_catalog_typography', 30 );
