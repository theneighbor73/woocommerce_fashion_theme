<?php
/**
 * Curated styles for native WordPress blocks.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register reusable presentation styles for the native Button block.
 *
 * @return void
 */
function linciel_theme_register_button_styles() {
	$styles = array(
		'linciel-theme-primary-light'   => __( 'Primary — Light', 'linciel' ),
		'linciel-theme-secondary-light' => __( 'Secondary — Light', 'linciel' ),
		'linciel-theme-primary-dark'    => __( 'Primary — Dark', 'linciel' ),
		'linciel-theme-secondary-dark'  => __( 'Secondary — Dark', 'linciel' ),
	);

	foreach ( $styles as $name => $label ) {
		register_block_style(
			'core/button',
			array(
				'name'  => $name,
				'label' => $label,
			)
		);
	}

	$filled_styles = array(
		'linciel-theme-sub-primary'   => array(
			'label'      => __( 'Sub-primary', 'linciel' ),
			'background' => 'primary',
		),
		'linciel-theme-sub-secondary' => array(
			'label'      => __( 'Sub-secondary', 'linciel' ),
			'background' => 'muted',
		),
	);

	foreach ( $filled_styles as $name => $style ) {
		register_block_style(
			'core/button',
			array(
				'name'       => $name,
				'label'      => $style['label'],
				'style_data' => array(
					'color' => array(
						'background' => 'var:preset|color|' . $style['background'],
						'text'       => 'var:preset|color|canvas',
					),
				),
			)
		);
	}
}
add_action( 'init', 'linciel_theme_register_button_styles' );

/**
 * Register distinct merchant-editable typography styles for Title blocks.
 * The style names are persistent identifiers for saved merchant choices.
 */
function linciel_theme_register_title_styles() {
	$styles = array(
		'linciel-theme-card-title' => array(
			'label' => __( 'Card titles', 'linciel' ),
			'font' => 'sans',
			'size' => '1rem',
			'weight' => '500',
			'line' => '1.5',
			'tracking' => '0.009375rem',
		),
		'linciel-theme-page-title' => array(
			'label' => __( 'Page titles', 'linciel' ),
			'font' => 'serif',
			'size' => '2rem',
			'weight' => '400',
			'line' => '1.25',
			'tracking' => '0',
		),
		'linciel-theme-search-title' => array(
			'label' => __( 'Search result titles', 'linciel' ),
			'font' => 'serif',
			'size' => '1.5rem',
			'weight' => '400',
			'line' => '1.333333',
			'tracking' => '0',
		),
		'linciel-theme-editorial-title' => array(
			'label' => __( 'Editorial titles', 'linciel' ),
			'font' => 'serif',
			'size' => '3.5625rem',
			'weight' => '400',
			'line' => '1.122807',
			'tracking' => '-0.015625rem',
		),
	);
	foreach ( $styles as $name => $style ) {
		register_block_style(
			'core/post-title',
			array(
				'name'       => $name,
				'label'      => $style['label'],
				'style_data' => array(
					'typography' => array(
						'fontFamily'    => 'var:preset|font-family|' . $style['font'],
						'fontStyle'     => 'normal',
						'fontSize'      => $style['size'],
						'fontWeight'    => $style['weight'],
						'lineHeight'    => $style['line'],
						'letterSpacing' => $style['tracking'],
					),
				),
			)
		);
	}
}
add_action( 'init', 'linciel_theme_register_title_styles' );

/**
 * Register shared typography appearances for native and WooCommerce blocks.
 */
function linciel_theme_register_typography_appearance_styles() {
	$groups = array(
		'core/navigation' => array(
			'linciel-theme-header-navigation' => array( __( 'Header navigation', 'linciel' ), 'sans', '0.875rem', '500', '1.428571', '0.00625rem' ),
		),
		'core/paragraph' => array(
			'linciel-theme-supporting-copy' => array( __( 'Supporting copy', 'linciel' ), 'sans', '0.875rem', '400', '1.428571', '0.015625rem' ),
			'linciel-theme-eyebrow' => array( __( 'Eyebrow', 'linciel' ), 'sans', '0.6875rem', '700', '1.454545', '0.03125rem' ),
		),
		'woocommerce/product-price' => array(
			'linciel-theme-card-price' => array( __( 'Card price', 'linciel' ), 'sans', '0.75rem', '400', '1.333333', '0.025rem' ),
			'linciel-theme-detail-price' => array( __( 'Detail price', 'linciel' ), 'sans', '1.375rem', '400', '1.272727', '0' ),
		),
	);
	foreach ( $groups as $block => $styles ) {
		foreach ( $styles as $name => $style ) {
			register_block_style(
				$block,
				array(
					'name' => $name,
					'label' => $style[0],
					'style_data' => array(
						'typography' => array(
							'fontFamily' => 'var:preset|font-family|' . $style[1],
							'fontStyle' => 'normal',
							'fontSize' => $style[2],
							'fontWeight' => $style[3],
							'lineHeight' => $style[4],
							'letterSpacing' => $style[5],
						),
					),
				)
			);
		}
	}
}
add_action( 'init', 'linciel_theme_register_typography_appearance_styles' );
