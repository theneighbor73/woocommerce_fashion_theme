<?php
/**
 * Title: Editorial Story — Portrait Chapter
 * Slug: alice-theme/editorial-story-perspective
 * Categories: featured
 * Description: A portrait photograph beside a narrow editorial text column.
 * Viewport Width: 1600
 * Keywords: story, editorial, photography
 * Text Domain: alice-theme
 */
$editorial_portrait_image = esc_url( get_theme_file_uri( '/assets/images/homepage-collection-feature/collection-feature-2.jpg' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"editorial-story editorial-story--perspective is-style-alice-theme-image-left","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull editorial-story editorial-story--perspective is-style-alice-theme-image-left">
	<!-- wp:group {"className":"editorial-story__perspective-inner","layout":{"type":"default"}} -->
	<div class="wp-block-group editorial-story__perspective-inner">
		<!-- wp:image {"url":"<?php echo $editorial_portrait_image; ?>","alt":"<?php echo esc_attr__( 'Model in a dark look seated against a warm neutral backdrop', 'alice-theme' ); ?>","sizeSlug":"full","className":"editorial-story__portrait"} -->
		<figure class="wp-block-image size-full editorial-story__portrait"><img src="<?php echo $editorial_portrait_image; ?>" alt="<?php esc_attr_e( 'Model in a dark look seated against a warm neutral backdrop', 'alice-theme' ); ?>" /></figure>
		<!-- /wp:image -->
		<!-- wp:group {"className":"editorial-story__perspective-copy","layout":{"type":"default"}} -->
		<div class="wp-block-group editorial-story__perspective-copy">
			<!-- wp:paragraph {"className":"editorial-story__eyebrow"} -->
			<p class="editorial-story__eyebrow">02 / Our point of view</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"className":"editorial-story__chapter-title"} -->
			<h2 class="wp-block-heading editorial-story__chapter-title">The way we see it</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"editorial-story__body"} -->
			<p class="editorial-story__body">We return to clean lines, thoughtful proportions, and a sense of ease. A piece can move between plans and seasons, taking on new meaning each time it is worn.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"editorial-story__body"} -->
			<p class="editorial-story__body">That is the story we want to keep making space for: one shaped by the people who wear it.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
