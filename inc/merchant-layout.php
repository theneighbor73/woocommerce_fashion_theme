<?php
/**
 * Merchant-editable shared layout and spacing.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register contextual Group styles for the shared layout controls.
 */
function linciel_theme_register_layout_styles() {
	$styles = array(
		'linciel-theme-section-spacing' => array(
			'label'   => __( 'Section spacing', 'linciel' ),
			'padding' => array( 'top' => '4rem', 'bottom' => '4rem' ),
		),
		'linciel-theme-page-margins'    => array(
			'label'   => __( 'Page margins', 'linciel' ),
			'padding' => array( 'left' => '1.5rem', 'right' => '1.5rem' ),
		),
	);

	foreach ( $styles as $name => $style ) {
		register_block_style(
			'core/group',
			array(
				'name'       => $name,
				'label'      => $style['label'],
				'style_data' => array( 'spacing' => array( 'padding' => $style['padding'] ) ),
			)
		);
	}
}
add_action( 'init', 'linciel_theme_register_layout_styles' );

/**
 * Accept CSS lengths from the native style editor without allowing declarations.
 *
 * @param mixed $value Saved CSS value.
 * @return string
 */
function linciel_theme_layout_length( $value ) {
	if ( ! is_string( $value ) || ! preg_match( '/^[a-zA-Z0-9%.,() +*\/_-]+$/', $value ) ) {
		return '';
	}

	$filtered = safecss_filter_attr( 'width: ' . $value . ';' );
	return preg_match( '/^width\s*:\s*([^;{}]+)\s*;?$/i', $filtered, $matches ) ? trim( $matches[1] ) : '';
}

/**
 * Connect saved layout settings to the shared responsive theme tokens.
 *
 * Unchanged theme defaults retain their responsive CSS values. Native block
 * spacing continues to use WordPress's own global and per-block styles.
 */
function linciel_theme_enqueue_merchant_layout() {
	$declarations = array();

	foreach ( array( 'contentSize' => 'content', 'wideSize' => 'wide' ) as $setting => $role ) {
		$path  = array( 'layout', $setting );
		$value = wp_get_global_settings( $path );
		$base  = wp_get_global_settings( $path, array( 'origin' => 'base' ) );
		if ( $value !== $base && '' !== ( $length = linciel_theme_layout_length( $value ) ) ) {
			$declarations[] = '--linciel-merchant-' . $role . '-width: ' . $length . ';';
		}
	}

	$context = array( 'transforms' => array( 'resolve-variables' ) );
	foreach ( array( 'linciel-theme-section-spacing', 'linciel-theme-page-margins' ) as $variation ) {
		$edges  = 'linciel-theme-section-spacing' === $variation ? array( 'top', 'bottom' ) : array( 'left', 'right' );
		$values = array();
		$change = false;
		foreach ( $edges as $edge ) {
			$path  = array( 'blocks', 'core/group', 'variations', $variation, 'spacing', 'padding', $edge );
			$value = wp_get_global_styles( $path, $context );
			$base  = wp_get_global_styles( $path, array_merge( $context, array( 'origin' => 'base' ) ) );
			$values[ $edge ] = linciel_theme_layout_length( $value );
			$change = $change || $value !== $base;
		}
		if ( ! $change || in_array( '', $values, true ) ) {
			continue;
		}

		if ( 'linciel-theme-section-spacing' === $variation ) {
			$declarations[] = '--linciel-merchant-section-start: ' . $values['top'] . ';';
			$declarations[] = '--linciel-merchant-section-end: ' . $values['bottom'] . ';';
		} else {
			// Shared page rulers remain centered even if the editor unlinks sides.
			$declarations[] = '--linciel-merchant-page-margin: max(' . $values['left'] . ', ' . $values['right'] . ');';
		}
	}

	if ( $declarations ) {
		wp_register_style( 'linciel-theme-merchant-layout', false, array(), linciel_theme_get_asset_version( 'assets/css/theme.css' ) );
		wp_enqueue_style( 'linciel-theme-merchant-layout' );
		wp_add_inline_style( 'linciel-theme-merchant-layout', ':root { ' . implode( ' ', $declarations ) . ' }' );
	}
}
add_action( 'enqueue_block_assets', 'linciel_theme_enqueue_merchant_layout', 30 );
