<?php
/**
 * Title: Product Search Form
 * Slug: linciel-theme/product-search-form
 * Categories: woocommerce
 * Description: A native search form for finding products across the site.
 * Inserter: no
 * Text Domain: linciel
 *
 * @package Linciel
 */

$search_attributes = array(
	'label'         => __( 'Search products', 'linciel' ),
	'showLabel'     => true,
	'placeholder'  => __( 'Enter a product name', 'linciel' ),
	'buttonText'    => __( 'Search', 'linciel' ),
	'buttonPosition' => 'button-inside',
	'buttonUseIcon' => true,
	'className'     => 'product-search__form',
	'query'         => array( 'post_type' => 'product' ),
);

$search_attributes_json = wp_json_encode( $search_attributes );
?>
<!-- wp:search <?php echo $search_attributes_json; // JSON block attributes. ?> /-->
