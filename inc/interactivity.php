<?php
/**
 * Interactivity API integration for theme-owned presentation behavior.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check parsed block content for an insertable editorial hero image gallery.
 *
 * @param array $blocks Parsed block list.
 * @return bool
 */
function alice_theme_blocks_contain_editorial_hero_image_gallery( $blocks ) {
	foreach ( $blocks as $block ) {
		$class_names = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );

		if ( 'core/group' === $block['blockName'] && in_array( 'editorial-hero-image-gallery', $class_names, true ) ) {
			return true;
		}

		if ( ! empty( $block['innerBlocks'] ) && alice_theme_blocks_contain_editorial_hero_image_gallery( $block['innerBlocks'] ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Determine whether the current view can contain the editorial hero image gallery.
 *
 * @return bool
 */
function alice_theme_view_contains_editorial_hero_image_gallery() {
	if ( is_front_page() ) {
		return true;
	}

	if ( ! is_singular() ) {
		return false;
	}

	$post = get_queried_object();

	return $post instanceof WP_Post && alice_theme_blocks_contain_editorial_hero_image_gallery( parse_blocks( $post->post_content ) );
}

/**
 * Enable native blocks that host the theme's Interactivity API directives.
 *
 * @param array  $args       Block registration arguments.
 * @param string $block_name Block name.
 * @return array
 */
function alice_theme_interactivity_block_support( $args, $block_name ) {
	if ( in_array( $block_name, array( 'core/template-part', 'core/group' ), true ) ) {
		$interactivity_support = isset( $args['supports']['interactivity'] ) ? (array) $args['supports']['interactivity'] : array();
		$args['supports']['interactivity'] = array_merge( $interactivity_support, array( 'interactive' => true ) );
	}

	return $args;
}
add_filter( 'register_block_type_args', 'alice_theme_interactivity_block_support', 10, 2 );

/**
 * Add scroll-driven slide directives to hero pattern instances.
 *
 * @param string $block_content Rendered block markup.
 * @param array  $block         Parsed block.
 * @return string
 */
function alice_theme_add_editorial_hero_image_gallery_interactivity( $block_content, $block ) {
	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );

	if (
		'core/group' === $block['blockName'] &&
		in_array( 'editorial-hero-image-gallery', explode( ' ', $block['attrs']['className'] ?? '' ), true )
	) {
		if ( ! $processor->next_tag() ) {
			return $block_content;
		}

		$processor->set_attribute( 'data-wp-interactive', 'alice/editorial-hero-image-gallery' );
		$processor->set_attribute( 'data-wp-init', 'callbacks.initialize' );
		$processor->set_attribute( 'data-wp-on-window--scroll', 'actions.queueUpdate' );
		$processor->set_attribute( 'data-wp-on-window--resize', 'actions.resizeHeroes' );
		return $processor->get_updated_html();
	}

	return $block_content;
}
add_filter( 'render_block', 'alice_theme_add_editorial_hero_image_gallery_interactivity', 10, 2 );

/**
 * Add scoped directives to the shared header template part.
 *
 * @param string $block_content Rendered template-part markup.
 * @param array  $block         Parsed template-part block.
 * @return string
 */
function alice_theme_add_header_interactivity( $block_content, $block ) {
	if (
		'header' !== ( $block['attrs']['slug'] ?? '' ) ||
		! function_exists( 'wp_interactivity_state' ) ||
		! class_exists( 'WP_HTML_Tag_Processor' )
	) {
		return $block_content;
	}

	wp_interactivity_state(
		'alice/header',
		array(
			'isHidden'    => false,
			'lastScrollY' => 0,
		)
	);

	$processor = new WP_HTML_Tag_Processor( $block_content );
	if ( $processor->next_tag( array( 'tag_name' => 'header', 'class_name' => 'site-header' ) ) ) {
		$processor->set_attribute( 'data-wp-interactive', 'alice/header' );
		$processor->set_attribute( 'data-wp-class--is-hidden', 'state.isHidden' );
		$processor->set_attribute( 'data-wp-on-window--scroll', 'actions.queueHeaderUpdate' );
		$processor->set_attribute( 'data-wp-on-window--resize', 'actions.queueHeaderUpdate' );
		$processor->set_attribute( 'data-wp-on--focusin', 'actions.revealHeader' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/template-part', 'alice_theme_add_header_interactivity', 10, 2 );

/**
 * Wrap the header's native WooCommerce category list in its menu controls.
 *
 * The class check keeps the header presentation enhancement from affecting
 * Product Categories blocks used elsewhere on the site.
 *
 * @param string $block_content Rendered block markup.
 * @param array  $block         Parsed block.
 * @return string
 */
function alice_theme_wrap_header_product_categories( $block_content, $block ) {
	$class_names = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );

	if (
		'woocommerce/product-categories' !== $block['blockName'] ||
		! in_array( 'site-header__categories-block', $class_names, true )
	) {
		return $block_content;
	}
	if ( false === strpos( $block_content, 'wc-block-product-categories-list--depth-0' ) ) {
		return $block_content;
	}

	$panel_id = wp_unique_id( 'site-header-category-panel-' );
	$context  = esc_attr(
		wp_json_encode(
			array(
				'lastTopLevelHref' => '',
				'lastTopLevelTap'  => 0,
				'lastPointerType'  => '',
			)
		)
	);
	$label    = esc_html__( 'Product categories', 'alice-theme' );

	return sprintf(
		'<details class="site-header__categories" open data-wp-interactive="alice/header-categories" ' .
			'data-wp-context="%1$s" data-wp-init="callbacks.initialize" ' .
			'data-wp-on--pointerdown="actions.handlePointerDown" data-wp-on--click="actions.handleClick" ' .
			'data-wp-on--focusout="actions.handleFocusOut" data-wp-on--pointerover="actions.handlePointerOver" ' .
			'data-wp-on-document--click="actions.handleDocumentClick" data-wp-on-document--keydown="actions.handleDocumentKeydown">' .
			'<summary class="site-header__categories-toggle" aria-controls="%2$s"><span class="screen-reader-text">%3$s</span></summary>' .
			'<nav class="site-header__category-navigation" id="%2$s" aria-label="%3$s">%4$s</nav>' .
		'</details>',
		$context,
		esc_attr( $panel_id ),
		$label,
		$block_content
	);
}
add_filter( 'render_block', 'alice_theme_wrap_header_product_categories', 10, 2 );
