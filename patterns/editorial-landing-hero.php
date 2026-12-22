<?php
/**
 * Title: Editorial Landing Hero
 * Slug: alice-theme/editorial-landing-hero
 * Categories: banner, call-to-action
 * Description: The editorial gallery with a section heading below the page introduction.
 * Viewport Width: 1600
 * Keywords: editorial, hero, gallery, landing
 * Text Domain: alice-theme
 */

// Reuse the gallery composition with a section heading beneath the page H1.
ob_start();
include get_theme_file_path( '/patterns/editorial-hero-image-gallery.php' );
$editorial_gallery = ob_get_clean();

echo str_replace(
	array( '"level":1,"className":"editorial-hero-image-gallery__title"', '<h1 class="wp-block-heading editorial-hero-image-gallery__title">', '</h1>' ),
	array( '"level":2,"className":"editorial-hero-image-gallery__title"', '<h2 class="wp-block-heading editorial-hero-image-gallery__title">', '</h2>' ),
	$editorial_gallery
); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme pattern markup.
