<?php
/**
 * Inserter variations for native WordPress blocks.
 *
 * @package Linciel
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
function linciel_theme_action_text_link_variation( $variations, $block_type ) {
	if ( 'core/paragraph' !== $block_type->name ) {
		return $variations;
	}

	$variations[] = array(
		'name'        => 'linciel-action-text-link',
		'title'       => __( 'Action Text Link', 'linciel' ),
		'description' => __( 'Insert a quiet text link with an editable label and destination.', 'linciel' ),
		'category'    => 'design',
		'icon'        => 'button',
		'keywords'    => array( __( 'action', 'linciel' ), __( 'link', 'linciel' ) ),
		'scope'       => array( 'inserter' ),
		'attributes'  => array(
			'className' => 'linciel-action-text-link',
			'content'   => '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Explore more →', 'linciel' ) . '</a>',
		),
	);

	return $variations;
}
add_filter( 'get_block_type_variations', 'linciel_theme_action_text_link_variation', 10, 2 );
