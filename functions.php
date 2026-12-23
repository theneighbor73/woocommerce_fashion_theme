<?php
/**
 * Alice theme bootstrap.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( '/inc/theme-setup.php' );
require_once get_theme_file_path( '/inc/site-identity.php' );
require_once get_theme_file_path( '/inc/assets.php' );
require_once get_theme_file_path( '/inc/merchant-layout.php' );
require_once get_theme_file_path( '/inc/merchant-catalog-typography.php' );
require_once get_theme_file_path( '/inc/block-rendering.php' );
require_once get_theme_file_path( '/inc/blog-breadcrumbs.php' );
require_once get_theme_file_path( '/inc/block-styles.php' );
require_once get_theme_file_path( '/inc/block-variations.php' );
require_once get_theme_file_path( '/inc/interactivity.php' );
require_once get_theme_file_path( '/inc/woocommerce.php' );
require_once get_theme_file_path( '/inc/back-in-stock.php' );
require_once get_theme_file_path( '/inc/mini-cart.php' );
require_once get_theme_file_path( '/inc/product-swatches.php' );
