<?php
/**
 * Title: Editorial Hero Image Gallery
 * Slug: linciel/editorial-hero-image-gallery
 * Inserter: no
 * Categories: banner, call-to-action
 * Description: Compatibility pattern for saved Editorial Hero Image Gallery references.
 * Viewport Width: 1600
 * Keywords: hero, fashion, editorial, gallery, banner
 * Text Domain: linciel
 */

// Preserve the old slug and H1 semantics for saved templates while keeping one hero implementation.
ob_start();
include get_theme_file_path( '/patterns/editorial-landing-hero.php' );
$editorial_landing_hero = ob_get_clean();

echo str_replace(
	array( '"level":2,"className":"editorial-hero-image-gallery__title"', '<h2 class="wp-block-heading editorial-hero-image-gallery__title">', '</h2>' ),
	array( '"level":1,"className":"editorial-hero-image-gallery__title"', '<h1 class="wp-block-heading editorial-hero-image-gallery__title">', '</h1>' ),
	$editorial_landing_hero
); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme pattern markup.
