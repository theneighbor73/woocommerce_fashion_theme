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
 * Register one merchant-editable typography style for card titles.
 * Product and article card titles share Alice's title-medium type role.
 */
function alice_theme_register_card_title_style() {
	register_block_style(
		'core/post-title',
		array(
			'name'       => 'alice-theme-card-title',
			'label'      => __( 'Card titles', 'alice-theme' ),
			'style_data' => array(
				'typography' => array(
					'fontFamily'    => 'var:preset|font-family|sans',
					'fontStyle'     => 'normal',
					'fontSize'      => '1rem',
					'fontWeight'    => '500',
					'lineHeight'    => '1.5',
					'letterSpacing' => '0.009375rem',
				),
			),
		)
	);
}
add_action( 'init', 'alice_theme_register_card_title_style' );
