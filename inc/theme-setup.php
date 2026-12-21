<?php
/**
 * Theme supports and editor setup.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme supports and editor styles.
 *
 * @return void
 */
function alice_theme_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_editor_style(
		array(
			'assets/css/variables.css',
			'assets/css/theme.css',
			'assets/css/site-header.css',
			'assets/css/buttons.css',
			'assets/css/editorial-hero-image-gallery.css',
			'assets/css/content.css',
			'assets/css/site-footer.css',
			'assets/css/product-cards.css',
			'assets/css/pagination.css',
			'assets/css/catalog.css',
			'assets/css/front-page.css',
			'assets/css/search-404.css',
			'assets/css/editor.css',
		)
	);
}
add_action( 'after_setup_theme', 'alice_theme_setup' );

/**
 * Keep native layout and formatting controls available in unsynced patterns.
 *
 * @param array                   $settings Block editor settings.
 * @param WP_Block_Editor_Context $context  Current editor context.
 * @return array
 */
function alice_theme_show_pattern_layout_groups( $settings, $context ) {
	if ( ! in_array( $context->name, array( 'core/edit-site', 'core/edit-post' ), true ) ) {
		return $settings;
	}

	$settings['disableContentOnlyForUnsyncedPatterns'] = true;

	return $settings;
}
add_filter( 'block_editor_settings_all', 'alice_theme_show_pattern_layout_groups', 10, 2 );

/**
 * Set the configured Blog posts page to show eight posts per page.
 *
 * @param WP_Query $query The main WordPress query.
 * @return void
 */
function alice_theme_blog_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() || $query->is_feed() || ! absint( get_option( 'page_for_posts' ) ) ) {
		return;
	}

	$query->set( 'posts_per_page', 8 );
}
add_action( 'pre_get_posts', 'alice_theme_blog_posts_per_page' );

/**
 * Register the catalog composition without depending on cached theme file discovery.
 *
 * @return void
 */
function alice_theme_register_catalog_patterns() {
	$patterns = array(
		'catalog-filters'           => __( 'Catalog Filters', 'alice-theme' ),
		'catalog-no-results'        => __( 'Catalog No Results', 'alice-theme' ),
		'catalog-product-card'      => __( 'Catalog Product Card', 'alice-theme' ),
		'product-search-no-results' => __( 'Product Search No Results', 'alice-theme' ),
	);

	foreach ( $patterns as $slug => $title ) {
		if ( WP_Block_Patterns_Registry::get_instance()->is_registered( 'alice-theme/' . $slug ) ) {
			continue;
		}

		$pattern_file = get_theme_file_path( '/patterns/' . $slug . '.php' );
		if ( ! is_readable( $pattern_file ) ) {
			continue;
		}

		ob_start();
		include $pattern_file;
		$content = ob_get_clean();

		register_block_pattern(
			'alice-theme/' . $slug,
			array(
				'title'      => $title,
				'content'    => $content,
				'categories' => array( 'woocommerce' ),
				'inserter'   => false,
			)
		);
	}
}
add_action( 'init', 'alice_theme_register_catalog_patterns' );
