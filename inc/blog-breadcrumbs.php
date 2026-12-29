<?php
/**
 * Blog breadcrumb presentation.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'render_block', 'linciel_theme_render_blog_breadcrumbs_slot', 10, 3 );

/**
 * Replace the native placeholder Group block with the current breadcrumb trail.
 *
 * @param string   $block_content Rendered block markup.
 * @param array    $block         Parsed block data.
 * @param WP_Block $instance      Rendered block instance.
 * @return string
 */
function linciel_theme_render_blog_breadcrumbs_slot( $block_content, $block, $instance ) {
	if ( empty( $block['blockName'] ) || 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) ) {
		return $block_content;
	}

	$classes = preg_split( '/\s+/', trim( $block['attrs']['className'] ) );

	if ( ! in_array( 'blog-breadcrumbs-slot', $classes, true ) ) {
		return $block_content;
	}

	return linciel_theme_render_blog_breadcrumbs();
}

/**
 * Add one breadcrumb item to the current trail.
 *
 * @param array  $crumbs  Breadcrumb items by reference.
 * @param string $label   Visible crumb label.
 * @param string $url     Link URL, or an empty string for the current item.
 * @param bool   $current Whether this is the current location.
 * @return void
 */
function linciel_theme_add_blog_breadcrumb( &$crumbs, $label, $url = '', $current = false ) {
	$crumbs[] = array(
		'label'   => (string) $label,
		'url'     => (string) $url,
		'current' => (bool) $current,
	);
}

/**
 * Add linked parent terms from the root down to the given term.
 *
 * @param array  $crumbs   Breadcrumb items by reference.
 * @param object $term     Current taxonomy term.
 * @param string $taxonomy Taxonomy name.
 * @return void
 */
function linciel_theme_add_blog_breadcrumb_term_ancestors( &$crumbs, $term, $taxonomy ) {
	$ancestors = array_reverse( get_ancestors( $term->term_id, $taxonomy, 'taxonomy' ) );

	foreach ( $ancestors as $ancestor_id ) {
		$ancestor = get_term( $ancestor_id, $taxonomy );

		if ( ! $ancestor || is_wp_error( $ancestor ) ) {
			continue;
		}

		$url = get_term_link( $ancestor );

		if ( is_wp_error( $url ) ) {
			continue;
		}

		linciel_theme_add_blog_breadcrumb( $crumbs, $ancestor->name, $url );
	}
}

/**
 * Get the most specific assigned category for a post.
 *
 * @param int $post_id Post ID.
 * @return WP_Term|null
 */
function linciel_theme_get_blog_breadcrumb_category( $post_id ) {
	$categories = get_the_category( $post_id );

	if ( ! is_array( $categories ) || empty( $categories ) ) {
		return null;
	}

	usort(
		$categories,
		static function ( $first, $second ) {
			$first_depth  = count( get_ancestors( $first->term_id, 'category', 'taxonomy' ) );
			$second_depth = count( get_ancestors( $second->term_id, 'category', 'taxonomy' ) );

			if ( $first_depth !== $second_depth ) {
				return $second_depth <=> $first_depth;
			}

			return $first->term_id <=> $second->term_id;
		}
	);

	return $categories[0] instanceof WP_Term ? $categories[0] : null;
}

/**
 * Get the configured posts index URL, falling back to the site home.
 *
 * @return string
 */
function linciel_theme_get_blog_breadcrumb_index_url() {
	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( $posts_page_id > 0 ) {
		$posts_page_url = get_permalink( $posts_page_id );

		if ( is_string( $posts_page_url ) && '' !== $posts_page_url ) {
			return $posts_page_url;
		}
	}

	return home_url( '/' );
}

/**
 * Render the current blog location as a breadcrumb trail.
 *
 * @return string
 */
function linciel_theme_render_blog_breadcrumbs() {
	$is_blog_index = is_home();
	$is_post       = is_singular( 'post' );
	$is_blog_route = $is_blog_index || $is_post || is_category() || is_tag() || is_date() || is_author();

	if ( ! $is_blog_route ) {
		return '';
	}

	$crumbs = array();

	if ( $is_blog_index ) {
		$posts_page_id = (int) get_option( 'page_for_posts' );

		if ( $posts_page_id > 0 ) {
			linciel_theme_add_blog_breadcrumb( $crumbs, __( 'Home', 'linciel' ), home_url( '/' ) );
		}

		linciel_theme_add_blog_breadcrumb(
			$crumbs,
			_x( 'Journal', 'blog breadcrumb', 'linciel' ),
			'',
			true
		);
	} else {
		linciel_theme_add_blog_breadcrumb( $crumbs, __( 'Home', 'linciel' ), home_url( '/' ) );
		linciel_theme_add_blog_breadcrumb(
			$crumbs,
			_x( 'Journal', 'blog breadcrumb', 'linciel' ),
			linciel_theme_get_blog_breadcrumb_index_url()
		);
	}

	if ( $is_post ) {
		$post_id  = get_queried_object_id();
		$category = linciel_theme_get_blog_breadcrumb_category( $post_id );

		if ( $category ) {
			linciel_theme_add_blog_breadcrumb_term_ancestors( $crumbs, $category, 'category' );
			$category_url = get_term_link( $category );

			if ( ! is_wp_error( $category_url ) ) {
				linciel_theme_add_blog_breadcrumb( $crumbs, $category->name, $category_url );
			}
		}

		linciel_theme_add_blog_breadcrumb( $crumbs, get_the_title( $post_id ), '', true );
	} elseif ( is_category() || is_tag() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			if ( is_category() ) {
				linciel_theme_add_blog_breadcrumb_term_ancestors( $crumbs, $term, 'category' );
			}

			linciel_theme_add_blog_breadcrumb( $crumbs, $term->name, '', true );
		}
	} elseif ( is_date() ) {
		$year  = (int) get_query_var( 'year' );
		$month = (int) get_query_var( 'monthnum' );
		$day   = (int) get_query_var( 'day' );

		if ( $year > 0 ) {
			linciel_theme_add_blog_breadcrumb(
				$crumbs,
				(string) $year,
				$month > 0 || $day > 0 ? get_year_link( $year ) : '',
				0 === $month && 0 === $day
			);
		}

		if ( $month > 0 ) {
			$month_label = wp_date( 'F', mktime( 0, 0, 0, $month, 1, $year ) );
			linciel_theme_add_blog_breadcrumb(
				$crumbs,
				$month_label,
				$day > 0 ? get_month_link( $year, $month ) : '',
				0 === $day
			);
		}

		if ( $day > 0 ) {
			linciel_theme_add_blog_breadcrumb( $crumbs, (string) $day, '', true );
		}
	} elseif ( is_author() ) {
		$author_name = get_the_author_meta( 'display_name', get_queried_object_id() );
		linciel_theme_add_blog_breadcrumb( $crumbs, $author_name, '', true );
	}

	if ( empty( $crumbs ) ) {
		return '';
	}

	$output = '<nav class="blog-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'linciel' ) . '">';
	$output .= '<ol class="blog-breadcrumbs__list">';

	foreach ( $crumbs as $index => $crumb ) {
		$output .= '<li class="blog-breadcrumbs__item">';

		if ( 0 < $index ) {
			$output .= '<span class="blog-breadcrumbs__separator" aria-hidden="true">/</span>';
		}

		if ( $crumb['current'] ) {
			$output .= '<span aria-current="page">' . esc_html( $crumb['label'] ) . '</span>';
		} else {
			$output .= '<a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['label'] ) . '</a>';
		}

		$output .= '</li>';
	}

	$output .= '</ol></nav>';

	return $output;
}
