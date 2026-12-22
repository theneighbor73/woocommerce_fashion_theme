<?php
/**
 * Title: Editorial Page Introduction
 * Slug: alice-theme/editorial-page-intro
 * Categories: featured
 * Description: The page title, an eyebrow and a short description for an editorial page.
 * Keywords: editorial, introduction, title, eyebrow
 * Text Domain: alice-theme
 */
?>
<!-- wp:group {"align":"full","className":"alice-editorial-intro","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull alice-editorial-intro">
	<!-- wp:paragraph {"className":"editorial-story__eyebrow"} -->
	<p class="editorial-story__eyebrow"><?php esc_html_e( 'The edit', 'alice-theme' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:post-title {"level":1,"className":"alice-editorial-intro__title"} /-->
	<!-- wp:paragraph {"className":"alice-editorial-intro__description"} -->
	<p class="alice-editorial-intro__description"><?php esc_html_e( 'Introduce this story with a short description.', 'alice-theme' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
