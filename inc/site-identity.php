<?php
/**
 * Site icon and header logo fallbacks.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Use the bundled favicon when the merchant has not configured a Site Icon.
 *
 * @param string $url Site Icon URL returned by WordPress.
 * @return string
 */
function linciel_theme_site_icon_fallback( $url ) {
	if ( '' !== $url || get_option( 'site_icon' ) ) {
		return $url;
	}

	$icon_path = 'assets/images/site-icon/fallback-favicon.png';

	if ( ! file_exists( get_theme_file_path( $icon_path ) ) ) {
		return $url;
	}

	return get_theme_file_uri( $icon_path );
}
add_filter( 'get_site_icon_url', 'linciel_theme_site_icon_fallback' );

/**
 * Provide the theme logo when the header Site Logo block has no merchant logo.
 *
 * @param string $block_content Rendered Site Logo block markup.
 * @param array  $block         Parsed block data.
 * @return string
 */
function linciel_theme_render_header_site_logo_fallback( $block_content, $block ) {
	$class_names = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );

	if ( ! in_array( 'site-header__logo', $class_names, true ) || has_custom_logo() ) {
		return $block_content;
	}

	$width = absint( $block['attrs']['width'] ?? 144 );
	$width = $width > 0 ? $width : 144;
	$classes = array_merge( array( 'wp-block-site-logo' ), $class_names );
	$site_name = get_bloginfo( 'name' );

	if ( '' === $site_name ) {
		$site_name = __( 'Home', 'linciel' );
	}

	return sprintf(
		'<div class="%1$s"><a class="custom-logo-link" href="%2$s" rel="home"><img class="custom-logo" src="%3$s" alt="%4$s" width="%5$d" /></a></div>',
		esc_attr( implode( ' ', $classes ) ),
		esc_url( home_url( '/' ) ),
		esc_url( get_theme_file_uri( '/assets/images/logo/fallback-site-logo.png' ) ),
		esc_attr( $site_name ),
		$width
	);
}
add_filter( 'render_block_core/site-logo', 'linciel_theme_render_header_site_logo_fallback', 10, 2 );
