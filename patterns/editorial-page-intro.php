<?php
/**
 * Title: Editorial Page Introduction
 * Slug: linciel-theme/editorial-page-intro
 * Categories: featured
 * Description: The page title, an eyebrow and a short description for an editorial page.
 * Keywords: editorial, introduction, title, eyebrow
 * Text Domain: linciel
 */
?>
<!-- wp:group {"align":"full","className":"linciel-editorial-intro","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull linciel-editorial-intro">
	<!-- wp:paragraph {"className":"editorial-story__eyebrow"} -->
	<p class="editorial-story__eyebrow"><?php esc_html_e( 'The edit', 'linciel' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:post-title {"level":1,"className":"linciel-editorial-intro__title"} /-->
	<!-- wp:paragraph {"className":"linciel-editorial-intro__description"} -->
	<p class="linciel-editorial-intro__description"><?php esc_html_e( 'Introduce this story with a short description.', 'linciel' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
