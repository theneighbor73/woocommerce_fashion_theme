<?php
/**
 * Title: Not Found Introduction
 * Slug: alice-theme/not-found-intro
 * Categories: posts
 * Description: Localized heading and guidance for the not-found page.
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>
<!-- wp:heading {"level":1,"className":"not-found__title"} -->
<h1 class="wp-block-heading not-found__title"><?php esc_html_e( 'We couldn’t find that page', 'alice-theme' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"not-found__message"} -->
<p class="not-found__message"><?php esc_html_e( 'The page may have moved or the address may be incorrect. Search the site or head back to the homepage.', 'alice-theme' ); ?></p>
<!-- /wp:paragraph -->
