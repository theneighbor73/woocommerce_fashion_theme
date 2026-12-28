<?php
/**
 * Title: General Site Search
 * Slug: linciel-theme/general-search-form
 * Categories: posts
 * Description: A native search form for finding content across the site.
 * Inserter: no
 * Text Domain: linciel
 *
 * @package Linciel
 */

$search_attributes = array(
	'label'         => __( 'Search the site', 'linciel' ),
	'showLabel'     => true,
	'placeholder'  => __( 'Enter a search term', 'linciel' ),
	'buttonText'    => __( 'Search', 'linciel' ),
	'buttonPosition' => 'button-inside',
	'buttonUseIcon' => true,
	'className'     => 'general-search__form',
);

$search_attributes_json = wp_json_encode( $search_attributes );
?>
<!-- wp:search <?php echo $search_attributes_json; // JSON block attributes. ?> /-->
