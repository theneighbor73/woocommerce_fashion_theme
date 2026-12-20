<?php
/**
 * Inserter variations for native WordPress blocks.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Offer a ready-to-edit action link in the Blocks inserter.
 *
 * @param array         $variations Existing block variations.
 * @param WP_Block_Type $block_type Block type being queried.
 * @return array
 */
function alice_theme_action_text_link_variation( $variations, $block_type ) {
	if ( 'core/paragraph' !== $block_type->name ) {
		return $variations;
	}

	$variations[] = array(
		'name'        => 'alice-action-text-link',
		'title'       => __( 'Action Text Link', 'alice-theme' ),
		'description' => __( 'Insert a quiet text link with an editable label and destination.', 'alice-theme' ),
		'category'    => 'design',
		'icon'        => 'button',
		'keywords'    => array( __( 'action', 'alice-theme' ), __( 'link', 'alice-theme' ) ),
		'scope'       => array( 'inserter' ),
		'attributes'  => array(
			'className' => 'alice-action-text-link',
			'content'   => '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Explore more →', 'alice-theme' ) . '</a>',
		),
	);

	return $variations;
}
add_filter( 'get_block_type_variations', 'alice_theme_action_text_link_variation', 10, 2 );
