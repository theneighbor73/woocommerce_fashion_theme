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
 * Find the published menu reserved for the default header.
 *
 * Navigation menus are WordPress posts. Use the oldest exact title match
 * when duplicate names exist, and keep the lookup scoped to this request.
 *
 * @return int Navigation post ID, or zero when no menu is available.
 */
function alice_theme_get_header_navigation_menu_id() {
	static $menu_id = null;

	if ( null !== $menu_id ) {
		return $menu_id;
	}

	$menu_id = 0;
	$menus   = get_posts(
		array(
			'post_type'        => 'wp_navigation',
			'post_status'      => 'publish',
			'title'            => 'Header Navigation Menu',
			'numberposts'      => -1,
			'orderby'          => 'ID',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);

	foreach ( $menus as $menu ) {
		if ( 'Header Navigation Menu' === $menu->post_title ) {
			// An empty Navigation block would fall back to other pages in core.
			$menu_id = has_blocks( $menu->post_content ) ? (int) $menu->ID : 0;
			break;
		}
	}

	return $menu_id;
}

/**
 * Render the optional native menu through the header's presentation adapter.
 *
 * @return string
 */
function alice_theme_render_header_navigation_menu() {
	$menu_id = alice_theme_get_header_navigation_menu_id();
	if ( ! $menu_id ) {
		return '';
	}

	return render_block(
		array(
			'blockName'    => 'core/navigation',
			'attrs'        => array(
				'ref'               => $menu_id,
				'className'         => 'site-header__merchant-navigation',
				'overlayMenu'       => 'never',
				'showSubmenuIcon'   => false,
				'submenuVisibility' => 'hover',
			),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	);
}

/**
 * Wrap the header's automatic categories and optional merchant menu.
 *
 * The class check leaves Product Categories blocks elsewhere untouched.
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

	if ( ! preg_match( '/<li[\s>]/i', $block_content ) ) {
		$block_content = '';
	}

	$block_content .= alice_theme_render_header_navigation_menu();
	if ( ! preg_match( '/<li[\s>]/i', $block_content ) ) {
		return '';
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
	$label    = esc_html__( 'Site navigation', 'alice-theme' );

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


/**
 * Adapt the default header Navigation block to the header's list presentation.
 * Leave other Navigation blocks and WordPress's saved menu data untouched.
 *
 * @param string $content Rendered block markup.
 * @param array  $block Parsed block.
 * @return string
 */
function alice_theme_adapt_header_navigation( $content, $block ) {
	$class_names = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );
	if ( ! in_array( 'site-header__merchant-navigation', $class_names, true ) ) {
		return $content;
	}

	// An unassigned Navigation block otherwise falls back to a list of pages.
	if ( empty( $block['attrs']['ref'] ) && empty( $block['innerBlocks'] ) ) {
		return '';
	}

	// The shared header already provides the navigation landmark.
	$content = preg_replace( '/^\s*<nav\b/i', '<div', $content, 1 );
	$content = preg_replace( '/<\/nav>\s*$/i', '</div>', $content, 1 );
	$processor = WP_HTML_Processor::create_fragment( $content );
	if ( null === $processor ) {
		return '';
	}

	while ( $processor->next_tag() ) {
		// Alice controls the disclosure for this block.
		foreach ( $processor->get_attribute_names_with_prefix( 'data-wp-' ) as $attribute ) {
			$processor->remove_attribute( $attribute );
		}

		if ( 'DIV' === $processor->get_tag() && $processor->has_class( 'site-header__merchant-navigation' ) ) {
			$processor->remove_attribute( 'aria-label' );
			// Native Navigation styles can override the shared header link styles.
			foreach ( array( 'wp-block-navigation', 'is-layout-flex', 'wp-block-navigation-is-layout-flex' ) as $class ) {
				$processor->remove_class( $class );
			}
		}

		if ( 'UL' === $processor->get_tag() ) {
			// The header owns the layout and disclosure styles for this list.
			foreach ( array( 'wp-block-navigation__container', 'wp-block-navigation__submenu-container', 'wp-block-navigation-submenu', 'wp-block-navigation', 'site-header__merchant-navigation' ) as $class ) {
				$processor->remove_class( $class );
			}
			$depth = count( array_keys( $processor->get_breadcrumbs(), 'UL', true ) ) - 1;
			$processor->add_class( 'site-header__navigation-list' );
			$processor->add_class( 'site-header__navigation-list--depth-' . min( 2, max( 0, $depth ) ) );
		} elseif ( 'LI' === $processor->get_tag() ) {
			foreach ( array( 'wp-block-navigation-item', 'wp-block-navigation-submenu', 'wp-block-navigation-link', 'has-child' ) as $class ) {
				$processor->remove_class( $class );
			}
			$processor->add_class( 'site-header__navigation-item' );
		} elseif ( 'A' === $processor->get_tag() ) {
			$processor->remove_class( 'wp-block-navigation-item__content' );
			if ( null === $processor->get_attribute( 'href' ) ) {
				// A submenu may have a label without a destination.
				$processor->set_attribute( 'href', '#' );
				$processor->set_attribute( 'data-header-submenu-only', 'true' );
			}
		} elseif ( 'SPAN' === $processor->get_tag() ) {
			$processor->remove_class( 'wp-block-navigation-item__label' );
		}
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/navigation', 'alice_theme_adapt_header_navigation', 10, 2 );
