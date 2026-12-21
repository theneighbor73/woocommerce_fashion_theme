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
 * Register placement styles on the parent blocks of the editorial chapters.
 *
 * @return void
 */
function alice_theme_register_editorial_portrait_styles() {
	$styles = array(
		'core/group'   => array(
			'alice-theme-image-left'  => __( 'Image left', 'alice-theme' ),
			'alice-theme-image-right' => __( 'Image right', 'alice-theme' ),
		),
		'core/columns' => array(
			'alice-theme-heading-left'  => __( 'Heading left', 'alice-theme' ),
			'alice-theme-heading-right' => __( 'Heading right', 'alice-theme' ),
		),
	);

	foreach ( $styles as $block => $choices ) {
		foreach ( $choices as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'       => $name,
					'label'      => $label,
					'is_default' => in_array( $name, array( 'alice-theme-image-left', 'alice-theme-heading-left' ), true ),
				)
			);
		}
	}
}
add_action( 'init', 'alice_theme_register_editorial_portrait_styles' );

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
