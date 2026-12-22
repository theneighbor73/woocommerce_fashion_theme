<?php
/**
 * Curated styles for native WordPress blocks.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register reusable presentation styles for the native Button block.
 *
 * @return void
 */
function alice_theme_register_button_styles() {
	$styles = array(
		'alice-theme-primary-light'   => __( 'Primary — Light', 'alice-theme' ),
		'alice-theme-secondary-light' => __( 'Secondary — Light', 'alice-theme' ),
		'alice-theme-primary-dark'    => __( 'Primary — Dark', 'alice-theme' ),
		'alice-theme-secondary-dark'  => __( 'Secondary — Dark', 'alice-theme' ),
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
		'alice-theme-sub-primary'   => array(
			'label'      => __( 'Sub-primary', 'alice-theme' ),
			'background' => 'primary',
		),
		'alice-theme-sub-secondary' => array(
			'label'      => __( 'Sub-secondary', 'alice-theme' ),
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
add_action( 'init', 'alice_theme_register_button_styles' );

/**
 * Register distinct merchant-editable typography styles for Title blocks.
 * The style names are persistent identifiers for saved merchant choices.
 */
function alice_theme_register_title_styles() {
	$styles = array(
		'alice-theme-card-title' => array(
			'label' => __( 'Card titles', 'alice-theme' ),
			'font' => 'sans',
			'size' => '1rem',
			'weight' => '500',
			'line' => '1.5',
			'tracking' => '0.009375rem',
		),
		'alice-theme-page-title' => array(
			'label' => __( 'Page titles', 'alice-theme' ),
			'font' => 'serif',
			'size' => '2rem',
			'weight' => '400',
			'line' => '1.25',
			'tracking' => '0',
		),
		'alice-theme-search-title' => array(
			'label' => __( 'Search result titles', 'alice-theme' ),
			'font' => 'serif',
			'size' => '1.5rem',
			'weight' => '400',
			'line' => '1.333333',
			'tracking' => '0',
		),
		'alice-theme-editorial-title' => array(
			'label' => __( 'Editorial titles', 'alice-theme' ),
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
add_action( 'init', 'alice_theme_register_title_styles' );
