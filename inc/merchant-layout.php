<?php
/**
 * Merchant-editable shared layout and spacing.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register contextual Group styles for the shared layout controls.
 */
function alice_theme_register_layout_styles() {
	$styles = array(
		'alice-theme-section-spacing' => array(
			'label'   => __( 'Section spacing', 'alice-theme' ),
			'padding' => array( 'top' => '4rem', 'bottom' => '4rem' ),
		),
		'alice-theme-page-margins'    => array(
			'label'   => __( 'Page margins', 'alice-theme' ),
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
add_action( 'init', 'alice_theme_register_layout_styles' );

/**
 * Accept CSS lengths from the native style editor without allowing declarations.
 *
 * @param mixed $value Saved CSS value.
 * @return string
 */
function alice_theme_layout_length( $value ) {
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
function alice_theme_enqueue_merchant_layout() {
	$declarations = array();

	foreach ( array( 'contentSize' => 'content', 'wideSize' => 'wide' ) as $setting => $role ) {
		$path  = array( 'layout', $setting );
		$value = wp_get_global_settings( $path );
		$base  = wp_get_global_settings( $path, array( 'origin' => 'base' ) );
		if ( $value !== $base && '' !== ( $length = alice_theme_layout_length( $value ) ) ) {
			$declarations[] = '--alice-merchant-' . $role . '-width: ' . $length . ';';
		}
	}

	$context = array( 'transforms' => array( 'resolve-variables' ) );
	foreach ( array( 'alice-theme-section-spacing', 'alice-theme-page-margins' ) as $variation ) {
		$edges  = 'alice-theme-section-spacing' === $variation ? array( 'top', 'bottom' ) : array( 'left', 'right' );
		$values = array();
		$change = false;
		foreach ( $edges as $edge ) {
			$path  = array( 'blocks', 'core/group', 'variations', $variation, 'spacing', 'padding', $edge );
			$value = wp_get_global_styles( $path, $context );
			$base  = wp_get_global_styles( $path, array_merge( $context, array( 'origin' => 'base' ) ) );
			$values[ $edge ] = alice_theme_layout_length( $value );
			$change = $change || $value !== $base;
		}
		if ( ! $change || in_array( '', $values, true ) ) {
			continue;
		}

		if ( 'alice-theme-section-spacing' === $variation ) {
			$declarations[] = '--alice-merchant-section-start: ' . $values['top'] . ';';
			$declarations[] = '--alice-merchant-section-end: ' . $values['bottom'] . ';';
		} else {
			// Shared page rulers remain centered even if the editor unlinks sides.
			$declarations[] = '--alice-merchant-page-margin: max(' . $values['left'] . ', ' . $values['right'] . ');';
		}
	}

	if ( $declarations ) {
		wp_register_style( 'alice-theme-merchant-layout', false, array(), alice_theme_get_asset_version( 'assets/css/theme.css' ) );
		wp_enqueue_style( 'alice-theme-merchant-layout' );
		wp_add_inline_style( 'alice-theme-merchant-layout', ':root { ' . implode( ' ', $declarations ) . ' }' );
	}
}
add_action( 'enqueue_block_assets', 'alice_theme_enqueue_merchant_layout', 30 );
