<?php
/**
 * Theme asset versioning and enqueueing.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a theme asset version from its modification time, with a theme-version fallback.
 *
 * @param string $relative_path Theme-relative asset path.
 * @return string
 */
function alice_theme_get_asset_version( $relative_path ) {
	$filepath = get_theme_file_path( $relative_path );

	if ( file_exists( $filepath ) ) {
		$modified = filemtime( $filepath );
		if ( false !== $modified ) {
			return (string) $modified;
		}
	}

	$theme_version = wp_get_theme()->get( 'Version' );

	return is_string( $theme_version ) && '' !== $theme_version ? $theme_version : '0.1.0';
}

/**
 * Check whether a view uses the collection or brand pattern, including in a copied template.
 *
 * @param string $content Serialized block content.
 * @return bool
 */
function alice_theme_content_has_collection_or_brand( $content ) {
	return false !== strpos( $content, 'homepage-composition' )
		|| false !== strpos( $content, 'homepage-collection-editorial' )
		|| false !== strpos( $content, 'homepage-collection-features' )
		|| false !== strpos( $content, 'homepage-brand-editorial' );
}

/**
 * Find portable homepage sections in the current page and its assigned template.
 *
 * @return bool
 */
function alice_theme_view_has_collection_or_brand() {
	if ( is_front_page() ) {
		return true;
	}

	if ( ! is_singular() ) {
		return false;
	}

	$post = get_queried_object();
	if ( $post instanceof WP_Post && alice_theme_content_has_collection_or_brand( $post->post_content ) ) {
		return true;
	}

	if ( is_page() ) {
		$slug = get_page_template_slug();
		if ( $slug ) {
			$id = false !== strpos( $slug, '//' ) ? $slug : get_stylesheet() . '//' . $slug;
			$template = get_block_template( $id );
			return $template && alice_theme_content_has_collection_or_brand( $template->content );
		}
	}

	return false;
}

/**
 * Enqueue theme styles and progressive visual enhancements.
 *
 * @return void
 */
function alice_theme_enqueue_assets() {
	wp_enqueue_style(
		'alice-reference-tokens',
		get_theme_file_uri( '/assets/css/variables.css' ),
		array(),
		alice_theme_get_asset_version( 'assets/css/variables.css' )
	);

	wp_enqueue_style(
		'alice-theme',
		get_theme_file_uri( '/assets/css/theme.css' ),
		array( 'alice-reference-tokens' ),
		alice_theme_get_asset_version( 'assets/css/theme.css' )
	);

	wp_enqueue_style(
		'alice-theme-site-header',
		get_theme_file_uri( '/assets/css/site-header.css' ),
		array( 'alice-theme' ),
		alice_theme_get_asset_version( 'assets/css/site-header.css' )
	);

	wp_enqueue_style(
		'alice-theme-buttons',
		get_theme_file_uri( '/assets/css/buttons.css' ),
		array( 'alice-theme-site-header' ),
		alice_theme_get_asset_version( 'assets/css/buttons.css' )
	);

	wp_enqueue_style(
		'alice-theme-editorial-hero-image-gallery',
		get_theme_file_uri( '/assets/css/editorial-hero-image-gallery.css' ),
		array( 'alice-theme-buttons' ),
		alice_theme_get_asset_version( 'assets/css/editorial-hero-image-gallery.css' )
	);

	wp_enqueue_style(
		'alice-theme-content',
		get_theme_file_uri( '/assets/css/content.css' ),
		array( 'alice-theme-editorial-hero-image-gallery' ),
		alice_theme_get_asset_version( 'assets/css/content.css' )
	);

	wp_enqueue_style(
		'alice-theme-editorial-story',
		get_theme_file_uri( '/assets/css/editorial-story.css' ),
		array( 'alice-theme-content' ),
		alice_theme_get_asset_version( 'assets/css/editorial-story.css' )
	);

	$assigned_page_template = is_page() ? get_page_template_slug() : '';
	$is_sales_catalog_page  = is_page( 'sales' )
		|| ( is_string( $assigned_page_template ) && 'page-sales' === basename( $assigned_page_template, '.html' ) );

	$is_blog_breadcrumb_route = is_home() || is_category() || is_tag() || is_date() || is_author() || is_singular( 'post' );
	$is_product_breadcrumb_route = is_search()
		|| $is_sales_catalog_page
		|| ( function_exists( 'is_product' ) && is_product() )
		|| ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) );

	if ( $is_blog_breadcrumb_route || $is_product_breadcrumb_route ) {
		wp_enqueue_style(
			'alice-theme-breadcrumbs',
			get_theme_file_uri( '/assets/css/breadcrumbs.css' ),
			array( 'alice-theme-content' ),
			alice_theme_get_asset_version( 'assets/css/breadcrumbs.css' )
		);
	}

	wp_enqueue_style(
		'alice-theme-site-footer',
		get_theme_file_uri( '/assets/css/site-footer.css' ),
		array( 'alice-theme-content' ),
		alice_theme_get_asset_version( 'assets/css/site-footer.css' )
	);

	wp_enqueue_style(
		'alice-theme-product-cards',
		get_theme_file_uri( '/assets/css/product-cards.css' ),
		array( 'alice-theme-site-footer' ),
		alice_theme_get_asset_version( 'assets/css/product-cards.css' )
	);

	wp_enqueue_style(
		'alice-theme-pagination',
		get_theme_file_uri( '/assets/css/pagination.css' ),
		array( 'alice-theme-product-cards' ),
		alice_theme_get_asset_version( 'assets/css/pagination.css' )
	);

	$is_cart     = function_exists( 'is_cart' ) && is_cart();
	$is_checkout = function_exists( 'is_checkout' ) && is_checkout();

	if ( $is_cart || $is_checkout ) {
		wp_enqueue_style(
			'alice-theme-purchase-journey',
			get_theme_file_uri( '/assets/css/purchase-journey.css' ),
			array( 'alice-theme-product-cards' ),
			alice_theme_get_asset_version( 'assets/css/purchase-journey.css' )
		);
	}

	if ( $is_checkout ) {
		wp_enqueue_style(
			'alice-theme-checkout',
			get_theme_file_uri( '/assets/css/checkout.css' ),
			array( 'alice-theme-purchase-journey' ),
			alice_theme_get_asset_version( 'assets/css/checkout.css' )
		);
	}

	$is_account = function_exists( 'is_account_page' ) && is_account_page();

	if ( $is_account ) {
		wp_enqueue_style(
			'alice-theme-account',
			get_theme_file_uri( '/assets/css/account.css' ),
			array( 'alice-theme-buttons' ),
			alice_theme_get_asset_version( 'assets/css/account.css' )
		);
	}

	if ( ( function_exists( 'is_product' ) && is_product() ) || $is_cart ) {
		wp_enqueue_style(
			'alice-theme-quantity-stepper',
			get_theme_file_uri( '/assets/css/quantity-stepper.css' ),
			array( 'alice-theme-product-cards' ),
			alice_theme_get_asset_version( 'assets/css/quantity-stepper.css' )
		);
	}

	if ( $is_cart ) {
		wp_enqueue_style(
			'alice-theme-cart',
			get_theme_file_uri( '/assets/css/cart.css' ),
			array( 'alice-theme-product-cards', 'alice-theme-quantity-stepper', 'alice-theme-purchase-journey' ),
			alice_theme_get_asset_version( 'assets/css/cart.css' )
		);

		wp_enqueue_script_module(
			'alice-theme-cart-recommendation-images',
			get_theme_file_uri( '/assets/js/cart-recommendation-images.js' ),
			array(),
			alice_theme_get_asset_version( 'assets/js/cart-recommendation-images.js' )
		);

	}

	wp_enqueue_script_module(
		'alice-theme-cart-item-presentation',
		get_theme_file_uri( '/assets/js/cart-item-presentation.js' ),
		array(),
		alice_theme_get_asset_version( 'assets/js/cart-item-presentation.js' )
	);

	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style(
			'alice-theme-single-product',
			get_theme_file_uri( '/assets/css/single-product.css' ),
			array( 'alice-theme-product-cards', 'alice-theme-quantity-stepper' ),
			alice_theme_get_asset_version( 'assets/css/single-product.css' )
		);
	}

	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() || $is_sales_catalog_page ) ) {
		wp_enqueue_script_module(
			'alice-theme-catalog-drawer',
			get_theme_file_uri( '/assets/js/catalog-drawer.js' ),
			array( '@wordpress/interactivity', 'woocommerce/product-filters' ),
			alice_theme_get_asset_version( 'assets/js/catalog-drawer.js' )
		);
		wp_enqueue_style(
			'alice-theme-catalog',
			get_theme_file_uri( '/assets/css/catalog.css' ),
			array( 'alice-theme-pagination' ),
			alice_theme_get_asset_version( 'assets/css/catalog.css' )
		);
	}

	$is_editorial_pattern_page = is_page_template( array(
		'portable-editorial',
		'portable-editorial.html',
		'editorial-content',
		'editorial-content.html',
	) );

	if ( ! $is_editorial_pattern_page && is_page() ) {
		$template_slug = get_page_template_slug();
		if ( $template_slug ) {
			$template_id = false !== strpos( $template_slug, '//' ) ? $template_slug : get_stylesheet() . '//' . $template_slug;
			$template = get_block_template( $template_id );
			$is_editorial_pattern_page = $template && ( false !== strpos( $template->content, 'site-main--portable' ) || false !== strpos( $template->content, 'site-main--editorial' ) );
		}
	}

	$has_collection_or_brand = alice_theme_view_has_collection_or_brand();

	if ( is_front_page() || $is_editorial_pattern_page || $has_collection_or_brand ) {
		wp_enqueue_style(
			'alice-theme-front-page',
			get_theme_file_uri( '/assets/css/front-page.css' ),
			array( 'alice-theme-product-cards' ),
			alice_theme_get_asset_version( 'assets/css/front-page.css' )
		);
	}

	if ( is_search() || is_404() ) {
		wp_enqueue_style(
			'alice-theme-search-404',
			get_theme_file_uri( '/assets/css/search-404.css' ),
			array( 'alice-theme-content' ),
			alice_theme_get_asset_version( 'assets/css/search-404.css' )
		);
	}

	wp_enqueue_script_module(
		'alice-theme-header-interactivity',
		get_theme_file_uri( '/assets/js/header-interactivity.js' ),
		array( '@wordpress/interactivity' ),
		alice_theme_get_asset_version( 'assets/js/header-interactivity.js' )
	);

	wp_enqueue_script_module(
		'alice-theme-scroll-card-interactions',
		get_theme_file_uri( '/assets/js/scroll-card-interactions.js' ),
		array(),
		alice_theme_get_asset_version( 'assets/js/scroll-card-interactions.js' )
	);

	if ( alice_theme_view_contains_editorial_hero_image_gallery() || $is_editorial_pattern_page || $has_collection_or_brand ) {
		wp_enqueue_script_module(
			'alice-theme-editorial-hero-image-gallery-interactivity',
			get_theme_file_uri( '/assets/js/editorial-hero-image-gallery-interactivity.js' ),
			array( '@wordpress/interactivity' ),
			alice_theme_get_asset_version( 'assets/js/editorial-hero-image-gallery-interactivity.js' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'alice_theme_enqueue_assets' );

/**
 * Share the effective Global Styles font choices with Alice's component tokens.
 * WordPress merges theme defaults and merchant edits before returning these values.
 */
function alice_theme_enqueue_merchant_typefaces() {
	$roles = array(
		'display' => array( 'elements', 'heading', 'typography', 'fontFamily' ),
		'body'    => array( 'typography', 'fontFamily' ),
	);
	$declarations = array();

	foreach ( $roles as $role => $path ) {
		$font = wp_get_global_styles( $path, array( 'transforms' => array( 'resolve-variables' ) ) );
		if ( ! is_string( $font ) || '' === trim( $font ) ) {
			continue;
		}

		$filtered = safecss_filter_attr( 'font-family: ' . $font . ';' );
		if ( ! preg_match( '/^font-family\s*:\s*([^;{}]+)\s*;?$/i', $filtered, $matches ) ) {
			continue;
		}
		$declarations[] = '--alice-merchant-' . $role . '-font: ' . rtrim( $matches[1], '; ' ) . ';';
	}

	if ( ! $declarations ) {
		return;
	}

	wp_register_style( 'alice-theme-merchant-typefaces', false, array(), alice_theme_get_asset_version( 'assets/css/theme.css' ) );
	wp_enqueue_style( 'alice-theme-merchant-typefaces' );
	wp_add_inline_style( 'alice-theme-merchant-typefaces', ':root { ' . implode( ' ', $declarations ) . ' }' );
}
add_action( 'enqueue_block_assets', 'alice_theme_enqueue_merchant_typefaces' );
/**
 * Bridge merchant Text metrics into Alice's body type role.
 * Only values different from theme defaults are emitted, preserving the approved baseline.
 */
function alice_theme_enqueue_merchant_text_metrics() {
	$properties = array(
		'fontSize'      => array( 'font-size', 'size' ),
		'fontWeight'    => array( 'font-weight', 'weight' ),
		'fontStyle'     => array( 'font-style', 'style' ),
		'lineHeight'    => array( 'line-height', 'line-height' ),
		'letterSpacing' => array( 'letter-spacing', 'tracking' ),
	);
	$declarations = array();
	$context = array( 'transforms' => array( 'resolve-variables' ) );

	foreach ( $properties as $key => $property ) {
		$path = array( 'typography', $key );
		$value = wp_get_global_styles( $path, $context );
		$base = wp_get_global_styles( $path, array( 'origin' => 'base', 'transforms' => array( 'resolve-variables' ) ) );

		if ( ! is_string( $value ) || '' === trim( $value ) || $value === $base ) {
			continue;
		}

		$filtered = safecss_filter_attr( $property[0] . ': ' . $value . ';' );
		if ( ! preg_match( '/^' . preg_quote( $property[0], '/' ) . '\s*:\s*([^;{}]+)\s*;?$/i', $filtered, $matches ) ) {
			continue;
		}

		$declarations[] = '--alice-merchant-text-' . $property[1] . ': ' . rtrim( $matches[1], '; ' ) . ';';
	}

	if ( ! $declarations ) {
		return;
	}

	wp_register_style( 'alice-theme-merchant-text-metrics', false, array(), alice_theme_get_asset_version( 'assets/css/theme.css' ) );
	wp_enqueue_style( 'alice-theme-merchant-text-metrics' );
	wp_add_inline_style( 'alice-theme-merchant-text-metrics', ':root { ' . implode( ' ', $declarations ) . ' }' );
}
add_action( 'enqueue_block_assets', 'alice_theme_enqueue_merchant_text_metrics' );


/**
 * Make the scoped product styles available to the block editor.
 */
function alice_theme_add_single_product_editor_style() {
	add_editor_style( 'assets/css/single-product.css' );
}
add_action( 'after_setup_theme', 'alice_theme_add_single_product_editor_style', 20 );

/**
 * Make editorial story patterns available in the block editor.
 */
function alice_theme_add_editorial_story_editor_style() {
	add_editor_style( 'assets/css/editorial-story.css' );
}
add_action( 'after_setup_theme', 'alice_theme_add_editorial_story_editor_style', 20 );

/**
 * Provide contextual native styles for editorial chapter Groups in the editor.
 */
function alice_theme_enqueue_editorial_chapter_styles() {
	$script = 'assets/js/editorial-chapter-styles.js';

	wp_enqueue_script(
		'alice-theme-editorial-chapter-styles',
		get_theme_file_uri( '/' . $script ),
		array( 'wp-blocks', 'wp-data', 'wp-i18n', 'wp-block-editor' ),
		alice_theme_get_asset_version( $script ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'alice_theme_enqueue_editorial_chapter_styles' );

/**
 * Keep shared Global Styles variations out of regular post editing.
 *
 * @return void
 */
function alice_theme_enqueue_global_styles_editor_curation() {
	if ( ! function_exists( 'get_current_screen' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->base, array( 'post', 'site-editor' ), true ) ) {
		return;
	}

	$script = 'assets/js/global-styles-editor-curation.js';
	$handle = 'alice-theme-global-styles-editor-curation';

	wp_enqueue_script(
		$handle,
		get_theme_file_uri( '/' . $script ),
		array( 'wp-blocks', 'wp-data', 'wp-dom-ready' ),
		alice_theme_get_asset_version( $script ),
		true
	);
	wp_localize_script(
		$handle,
		'aliceThemeGlobalStylesCuration',
		array( 'siteEditor' => 'site-editor' === $screen->base )
	);
}
add_action( 'enqueue_block_editor_assets', 'alice_theme_enqueue_global_styles_editor_curation' );

/**
 * Share saved Title appearance styles with existing and saved templates.
 */
function alice_theme_enqueue_appearance_metrics() {
	$groups = array(
		'alice-theme-card-title'      => 'card-title',
		'alice-theme-page-title'      => 'page-title',
		'alice-theme-search-title'    => 'search-title',
		'alice-theme-editorial-title' => 'editorial-title',
		'alice-theme-header-navigation' => 'header-navigation',
		'alice-theme-supporting-copy' => 'supporting-copy',
		'alice-theme-eyebrow' => 'eyebrow',
		'alice-theme-card-price' => 'card-price',
		'alice-theme-detail-price' => 'detail-price',
	);
	$properties = array(
		'fontFamily'    => array( 'font-family', 'font' ),
		'fontStyle'     => array( 'font-style', 'style' ),
		'fontSize'      => array( 'font-size', 'size' ),
		'fontWeight'    => array( 'font-weight', 'weight' ),
		'lineHeight'    => array( 'line-height', 'line-height' ),
		'letterSpacing' => array( 'letter-spacing', 'tracking' ),
	);
	$declarations = array();
	$context = array( 'transforms' => array( 'resolve-variables' ) );

	foreach ( $groups as $variation => $group ) {
		$block = 'core/post-title';
		if ( 'alice-theme-header-navigation' === $variation ) {
			$block = 'core/navigation';
		} elseif ( in_array( $variation, array( 'alice-theme-supporting-copy', 'alice-theme-eyebrow' ), true ) ) {
			$block = 'core/paragraph';
		} elseif ( in_array( $variation, array( 'alice-theme-card-price', 'alice-theme-detail-price' ), true ) ) {
			$block = 'woocommerce/product-price';
		}
		foreach ( $properties as $key => $property ) {
			$path = array( 'blocks', $block, 'variations', $variation, 'typography', $key );
			$value = wp_get_global_styles( $path, $context );
			$base = wp_get_global_styles( $path, array( 'origin' => 'base', 'transforms' => array( 'resolve-variables' ) ) );
			if ( ! is_string( $value ) || '' === trim( $value ) || $value === $base ) {
				continue;
			}
			$filtered = safecss_filter_attr( $property[0] . ': ' . $value . ';' );
			if ( ! preg_match( '/^' . preg_quote( $property[0], '/' ) . '\s*:\s*([^;{}]+)\s*;?$/i', $filtered, $matches ) ) {
				continue;
			}
			$declarations[] = '--alice-merchant-' . $group . '-' . $property[1] . ': ' . rtrim( $matches[1], '; ' ) . ';';
		}
	}
	if ( ! $declarations ) {
		return;
	}
	wp_register_style( 'alice-theme-merchant-titles', false, array(), alice_theme_get_asset_version( 'assets/css/theme.css' ) );
	wp_enqueue_style( 'alice-theme-merchant-titles' );
	wp_add_inline_style( 'alice-theme-merchant-titles', ':root { ' . implode( ' ', $declarations ) . ' }' );
}
add_action( 'enqueue_block_assets', 'alice_theme_enqueue_appearance_metrics' );
