<?php
/**
 * Theme-owned block rendering compatibility.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the current URL for a saved Linciel theme asset URL.
 *
 * Unsynced patterns store absolute image URLs in the page content when inserted.
 * Rebuild only Linciel's bundled image and icon URLs so saved content follows the active
 * site URL after a local or tunnel hostname changes.
 *
 * @param string $url Saved theme asset URL.
 * @return string
 */
function linciel_theme_get_current_asset_url( $url ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return $url;
	}

	$parsed_url = wp_parse_url( $url );
	$theme_url  = wp_parse_url( get_theme_file_uri( '/' ) );

	if ( ! is_array( $parsed_url ) || empty( $parsed_url['path'] ) || ! is_array( $theme_url ) || empty( $theme_url['path'] ) ) {
		return $url;
	}

	$theme_path = trailingslashit( untrailingslashit( $theme_url['path'] ) );
	if ( 0 !== strpos( $parsed_url['path'], $theme_path ) ) {
		return $url;
	}

	$relative_path = substr( $parsed_url['path'], strlen( $theme_path ) );
	if ( 0 !== strpos( $relative_path, 'assets/images/' ) && 0 !== strpos( $relative_path, 'assets/svg/icons/' ) ) {
		return $url;
	}

	$current_url = get_theme_file_uri( '/' . $relative_path );
	if ( isset( $parsed_url['query'] ) ) {
		$current_url .= '?' . $parsed_url['query'];
	}
	if ( isset( $parsed_url['fragment'] ) ) {
		$current_url .= '#' . $parsed_url['fragment'];
	}

	return $current_url;
}

/**
 * Correct stale absolute URLs for Linciel bundled images and SVG icons in saved Image blocks.
 *
 * @param string $block_content Rendered block markup.
 * @return string
 */
function linciel_theme_normalize_saved_image_urls( $block_content ) {
	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );
	while ( $processor->next_tag( array( 'tag_name' => 'img' ) ) ) {
		$src = $processor->get_attribute( 'src' );
		if ( is_string( $src ) ) {
			$current_src = linciel_theme_get_current_asset_url( $src );
			if ( $current_src !== $src ) {
				$processor->set_attribute( 'src', esc_url( $current_src ) );
			}
		}

		$srcset = $processor->get_attribute( 'srcset' );
		if ( is_string( $srcset ) ) {
			$sources         = explode( ',', $srcset );
			$normalized      = array();
			$srcset_modified = false;

			foreach ( $sources as $source ) {
				$parts = preg_split( '/\s+/', trim( $source ), 2 );
				if ( empty( $parts[0] ) ) {
					continue;
				}

				$current_src = linciel_theme_get_current_asset_url( $parts[0] );
				if ( $current_src !== $parts[0] ) {
					$parts[0]        = esc_url( $current_src );
					$srcset_modified = true;
				}

				$normalized[] = implode( ' ', $parts );
			}

			if ( $srcset_modified ) {
				$processor->set_attribute( 'srcset', implode( ', ', $normalized ) );
			}
		}
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/image', 'linciel_theme_normalize_saved_image_urls', 10, 1 );

/**
 * Account for the portrait viewport crop when selecting editorial hero sources.
 * These slides use cover, so their landscape source must fill the stage height.
 *
 * @param string $block_content Rendered hero Group markup.
 * @param array  $block         Parsed block.
 * @return string
 */
function linciel_set_editorial_hero_image_sizes( $block_content, $block ) {
	if ( false === strpos( $block_content, 'editorial-hero-image-gallery__slides' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );
	while ( $processor->next_tag( array( 'tag_name' => 'img' ) ) ) {
		$processor->set_attribute( 'sizes', '(orientation: portrait) 178svh, 100vw' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/gallery', 'linciel_set_editorial_hero_image_sizes', 20, 2 );

/**
 * Match the image slot to the Single Product grid and its outer margins.
 *
 * @return string Responsive sizes attribute for a product gallery image.
 */
function linciel_theme_product_gallery_sizes() {
	return '(min-width: 1424px) 775px, (min-width: 1024px) calc((100vw - 96px) * 7 / 12), (min-width: 840px) calc(100vw - 64px), (min-width: 600px) calc(100vw - 48px), calc(100vw - 32px)';
}

/**
 * Let the browser pick a source for Linciel's wider product gallery.
 *
 * @param array $attributes WooCommerce gallery image attributes.
 * @return array
 */
function linciel_theme_set_product_gallery_image_sizes( $attributes ) {
	if ( is_singular( 'product' ) ) {
		$attributes['sizes'] = linciel_theme_product_gallery_sizes();
	}

	return $attributes;
}
add_filter( 'woocommerce_gallery_image_html_attachment_image_params', 'linciel_theme_set_product_gallery_image_sizes' );

/**
 * Keep the same image slot when the selected variation changes the gallery.
 *
 * @param array      $variation_data WooCommerce variation data.
 * @param WC_Product $product        Parent product.
 * @return array
 */
function linciel_theme_set_variation_gallery_image_sizes( $variation_data, $product ) {
	if ( is_singular( 'product' ) && get_queried_object_id() === $product->get_id() && ! empty( $variation_data['image']['srcset'] ) ) {
		$variation_data['image']['sizes'] = linciel_theme_product_gallery_sizes();
	}

	return $variation_data;
}
add_filter( 'woocommerce_available_variation', 'linciel_theme_set_variation_gallery_image_sizes', 10, 2 );

/**
 * Get the configured posts page URL when rendering the posts index.
 *
 * @return string Posts page URL, or an empty string outside that context.
 */
function linciel_theme_blog_posts_page_url() {
	if ( is_admin() || ! is_home() ) {
		return '';
	}

	$posts_page_id = absint( get_option( 'page_for_posts' ) );
	if ( ! $posts_page_id ) {
		return '';
	}

	$posts_page_url = get_permalink( $posts_page_id );
	return $posts_page_url ? $posts_page_url : '';
}

/**
 * Use query-string pagination URLs for the configured posts index.
 *
 * @param string $link        Generated pagination URL.
 * @param int    $page_number Requested page number.
 * @return string
 */
function linciel_theme_blog_pagination_link( $link, $page_number ) {
	$posts_page_url = linciel_theme_blog_posts_page_url();
	if ( '' === $posts_page_url ) {
		return $link;
	}

	$page_number = absint( $page_number );
	return 1 >= $page_number ? $posts_page_url : add_query_arg( 'paged', $page_number, $posts_page_url );
}
add_filter( 'get_pagenum_link', 'linciel_theme_blog_pagination_link', 10, 2 );

/**
 * Rewrite numbered inherited-query pagination links for the posts index.
 *
 * Core builds numbered links by appending its pretty-permalink format to the
 * page-one URL, so those links need a block-scoped correction as well.
 *
 * @param string   $block_content Rendered pagination links.
 * @param array    $block         Parsed block data.
 * @param WP_Block $instance      Rendered block instance.
 * @return string
 */
function linciel_theme_blog_pagination_number_links( $block_content, $block, $instance ) {
	if ( empty( $instance->context['query']['inherit'] ) ) {
		return $block_content;
	}

	$posts_page_url = linciel_theme_blog_posts_page_url();
	if ( '' === $posts_page_url || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	global $wp_rewrite;
	if ( ! isset( $wp_rewrite->pagination_base ) ) {
		return $block_content;
	}

	$pagination_base = preg_quote( $wp_rewrite->pagination_base, '#' );
	$processor       = new WP_HTML_Tag_Processor( $block_content );
	while ( $processor->next_tag( array( 'tag_name' => 'A' ) ) ) {
		$href = $processor->get_attribute( 'href' );
		$path = is_string( $href ) ? wp_parse_url( $href, PHP_URL_PATH ) : false;
		if ( ! is_string( $path ) || ! preg_match( '#/' . $pagination_base . '/([0-9]+)/?$#', $path, $matches ) ) {
			continue;
		}

		$processor->set_attribute( 'href', esc_url( add_query_arg( 'paged', absint( $matches[1] ), $posts_page_url ) ) );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/query-pagination-numbers', 'linciel_theme_blog_pagination_number_links', 10, 3 );

/**
 * Limit native pagination numbers to a three-page window around the current page.
 *
 * @param string   $block_content Rendered pagination links.
 * @param array    $block         Parsed block data.
 * @param WP_Block $instance      Rendered block instance.
 * @return string
 */
function linciel_theme_limit_pagination_number_links( $block_content, $block, $instance ) {
	if ( ! preg_match_all( '/<(?:a|span)\b[^>]*aria-label="Page ([0-9]+)"[^>]*>.*?<\/(?:a|span)>/s', $block_content, $matches, PREG_SET_ORDER ) ) {
		return $block_content;
	}

	$current_page = 1;
	$page_numbers = array();
	foreach ( $matches as $match ) {
		$page_numbers[] = absint( $match[1] );
		if ( false !== strpos( $match[0], 'aria-current="page"' ) ) {
			$current_page = absint( $match[1] );
		}
	}

	$total_pages = max( $page_numbers );
	$start_page  = max( 1, min( $current_page - 1, $total_pages - 2 ) );
	$end_page    = min( $total_pages, $start_page + 2 );

	return preg_replace_callback(
		'/(<(?:a|span)\b[^>]*aria-label="Page ([0-9]+)"[^>]*>.*?<\/(?:a|span)>)/s',
		static function ( $match ) use ( $start_page, $end_page ) {
			$page_number = absint( $match[2] );
			return $page_number < $start_page || $page_number > $end_page ? '' : $match[1];
		},
		$block_content
	);
}
add_filter( 'render_block_core/query-pagination-numbers', 'linciel_theme_limit_pagination_number_links', 20, 3 );

/**
 * Ensure every rendered Query Pagination block has Linciel's decorative arrows.
 *
 * Product Collection supplies its own pagination markup and sets the native
 * paginationArrow attribute to none, so this adds the arrow spans after both
 * core and WooCommerce have rendered their final previous/next links.
 *
 * @param string   $block_content Rendered pagination markup.
 * @param array    $block         Parsed block data.
 * @param WP_Block $instance      Rendered block instance.
 * @return string
 */
function linciel_theme_add_query_pagination_arrows( $block_content, $block, $instance ) {
	$previous_arrow_class = 'wp-block-query-pagination-previous-arrow';
	$next_arrow_class     = 'wp-block-query-pagination-next-arrow';

	$block_content = preg_replace_callback(
		'#(<a\b(?=[^>]*\bclass="[^"]*\bwp-block-query-pagination-previous\b[^"]*")[^>]*>)(.*?)(</a>)#s',
		static function ( $matches ) use ( $previous_arrow_class ) {
			if ( false !== strpos( $matches[2], $previous_arrow_class ) ) {
				return $matches[0];
			}

			$arrow = '<span class="' . esc_attr( $previous_arrow_class ) . '" aria-hidden="true">←</span>';
			return $matches[1] . $arrow . $matches[2] . $matches[3];
		},
		$block_content,
		1
	);

	return preg_replace_callback(
		'#(<a\b(?=[^>]*\bclass="[^"]*\bwp-block-query-pagination-next\b[^"]*")[^>]*>)(.*?)(</a>)#s',
		static function ( $matches ) use ( $next_arrow_class ) {
			if ( false !== strpos( $matches[2], $next_arrow_class ) ) {
				return $matches[0];
			}

			$arrow = '<span class="' . esc_attr( $next_arrow_class ) . '" aria-hidden="true">→</span>';
			return $matches[1] . $matches[2] . $arrow . $matches[3];
		},
		$block_content,
		1
	);
}
add_filter( 'render_block_core/query-pagination', 'linciel_theme_add_query_pagination_arrows', 99, 3 );

/**
 * Check whether the page starts with the editorial introduction.
 *
 * The introduction uses the page title as its H1. Templates retain their title
 * for existing pages until the introduction is inserted at the start.
 *
 * @return bool
 */
function linciel_theme_page_starts_with_editorial_intro() {
	$page = get_queried_object();
	if ( ! $page instanceof WP_Post ) {
		return false;
	}

	foreach ( parse_blocks( $page->post_content ) as $block ) {
		if ( null === $block['blockName'] && '' === trim( $block['innerHTML'] ) ) {
			continue;
		}

		$classes = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );
		return 'core/group' === $block['blockName'] && in_array( 'linciel-editorial-intro', $classes, true );
	}

	return false;
}

/**
 * Remove the template title wrapper when the page supplies an introduction.
 *
 * @param string $content Rendered group.
 * @param array  $block   Parsed block.
 * @return string
 */
function linciel_theme_editorial_intro_template_group( $content, $block ) {
	$classes = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );
	if ( array_intersect( array( 'editorial-story__intro', 'linciel-editorial-template-intro' ), $classes ) && linciel_theme_page_starts_with_editorial_intro() ) {
		return '';
	}

	return $content;
}
add_filter( 'render_block_core/group', 'linciel_theme_editorial_intro_template_group', 10, 2 );

/**
 * Remove the landing template title when the page supplies an introduction.
 *
 * @param string $content Rendered title.
 * @param array  $block   Parsed block.
 * @return string
 */
function linciel_theme_editorial_intro_template_title( $content, $block ) {
	$classes = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );
	if ( in_array( 'portable-editorial__title', $classes, true ) && linciel_theme_page_starts_with_editorial_intro() ) {
		return '';
	}

	return $content;
}
add_filter( 'render_block_core/post-title', 'linciel_theme_editorial_intro_template_title', 10, 2 );
