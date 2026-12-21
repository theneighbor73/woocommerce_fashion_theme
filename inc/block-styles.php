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
 * Add fixed overlay-position choices to the native Group block.
 *
 * @return void
 */
function alice_theme_register_editorial_hero_image_gallery_overlay_styles() {
	$positions = array(
		'top-left'     => __( 'Top left', 'alice-theme' ),
		'top-right'    => __( 'Top right', 'alice-theme' ),
		'center-left'  => __( 'Center left', 'alice-theme' ),
		'center-right' => __( 'Center right', 'alice-theme' ),
		'bottom-left'  => __( 'Bottom left', 'alice-theme' ),
		'bottom-right' => __( 'Bottom right', 'alice-theme' ),
	);

	foreach ( $positions as $position => $label ) {
		register_block_style(
			'core/group',
			array(
				'name'  => 'hero-overlay-' . $position,
				'label' => $label,
			)
		);
	}
}
add_action( 'init', 'alice_theme_register_editorial_hero_image_gallery_overlay_styles' );

/**
 * Register the portrait chapter's image placement styles for its inner Group.
 *
 * @return void
 */
function alice_theme_register_editorial_portrait_styles() {
	$styles = array(
		'alice-theme-image-left'  => __( 'Image left', 'alice-theme' ),
		'alice-theme-image-right' => __( 'Image right', 'alice-theme' ),
	);

	foreach ( $styles as $name => $label ) {
		register_block_style( 'core/group', array( 'name' => $name, 'label' => $label ) );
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
