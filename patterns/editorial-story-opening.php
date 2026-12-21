<?php
/**
 * Title: Editorial Story — Wide Opening
 * Slug: alice-theme/editorial-story-opening
 * Categories: featured
 * Description: A wide photograph with an editorial statement and short body copy.
 * Viewport Width: 1600
 * Keywords: story, editorial, photography
 * Text Domain: alice-theme
 */
$editorial_opening_image = esc_url( get_theme_file_uri( '/assets/images/editorial-hero-image-gallery/desktop-hero-image1.png' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","layout":{"type":"default"},"className":"editorial-story editorial-story--opening is-style-alice-theme-heading-left"} -->
<section class="wp-block-group alignfull editorial-story editorial-story--opening is-style-alice-theme-heading-left">
	<!-- wp:group {"className":"editorial-story__chapter-label","layout":{"type":"default"}} -->
	<div class="wp-block-group editorial-story__chapter-label">
		<!-- wp:paragraph {"className":"editorial-story__eyebrow"} -->
		<p class="editorial-story__eyebrow">01 / An introduction</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:image {"url":"<?php echo $editorial_opening_image; ?>","alt":"<?php echo esc_attr__( 'Model in a white shirt standing beside a sunlit window', 'alice-theme' ); ?>","sizeSlug":"full","className":"editorial-story__opening-image"} -->
	<figure class="wp-block-image size-full editorial-story__opening-image"><img src="<?php echo $editorial_opening_image; ?>" alt="<?php esc_attr_e( 'Model in a white shirt standing beside a sunlit window', 'alice-theme' ); ?>" /></figure>
	<!-- /wp:image -->
	<!-- wp:group {"className":"editorial-story__opening-copy","layout":{"type":"default"}} -->
	<div class="wp-block-group editorial-story__opening-copy">
		<!-- wp:heading {"level":2,"className":"editorial-story__statement"} -->
		<h2 class="wp-block-heading editorial-story__statement">A wardrobe that leaves room for you.</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"editorial-story__body"} -->
		<p class="editorial-story__body">Alice begins with a simple idea: getting dressed should feel considered, intuitive, and entirely your own. We are drawn to pieces that find their place in the everyday and make familiar moments feel new.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
