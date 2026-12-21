<?php
/**
 * Title: About Editorial Story
 * Slug: alice-theme/about-editorial-story
 * Categories: featured
 * Description: Two photographic chapters for an editorial brand story.
 * Viewport Width: 1600
 * Keywords: about, story, editorial
 * Text Domain: alice-theme
 */
$about_opening_image  = esc_url( get_theme_file_uri( '/assets/images/editorial-hero-image-gallery/desktop-hero-image1.png' ) );
$about_portrait_image = esc_url( get_theme_file_uri( '/assets/images/homepage-collection-feature/collection-feature-2.jpg' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"about-story about-story--opening","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull about-story about-story--opening">
	<!-- wp:group {"className":"about-story__intro","layout":{"type":"default"}} -->
	<div class="wp-block-group about-story__intro">
		<!-- wp:paragraph {"className":"about-story__eyebrow"} -->
		<p class="about-story__eyebrow">01 / An introduction</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"className":"about-story__title"} -->
		<h1 class="wp-block-heading about-story__title">Our story</h1>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->
	<!-- wp:image {"url":"<?php echo $about_opening_image; ?>","alt":"<?php echo esc_attr__( 'Model in a white shirt standing beside a sunlit window', 'alice-theme' ); ?>","sizeSlug":"full","className":"about-story__opening-image"} -->
	<figure class="wp-block-image size-full about-story__opening-image"><img src="<?php echo $about_opening_image; ?>" alt="<?php esc_attr_e( 'Model in a white shirt standing beside a sunlit window', 'alice-theme' ); ?>" /></figure>
	<!-- /wp:image -->
	<!-- wp:group {"className":"about-story__opening-copy","layout":{"type":"default"}} -->
	<div class="wp-block-group about-story__opening-copy">
		<!-- wp:heading {"level":2,"className":"about-story__statement"} -->
		<h2 class="wp-block-heading about-story__statement">A wardrobe that leaves room for you.</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"about-story__body"} -->
		<p class="about-story__body">Alice begins with a simple idea: getting dressed should feel considered, intuitive, and entirely your own. We are drawn to pieces that find their place in the everyday and make familiar moments feel new.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"about-story about-story--perspective","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull about-story about-story--perspective">
	<!-- wp:group {"className":"about-story__perspective-inner","layout":{"type":"default"}} -->
	<div class="wp-block-group about-story__perspective-inner">
		<!-- wp:image {"url":"<?php echo $about_portrait_image; ?>","alt":"<?php echo esc_attr__( 'Model in a dark look seated against a warm neutral backdrop', 'alice-theme' ); ?>","sizeSlug":"full","className":"about-story__portrait"} -->
		<figure class="wp-block-image size-full about-story__portrait"><img src="<?php echo $about_portrait_image; ?>" alt="<?php esc_attr_e( 'Model in a dark look seated against a warm neutral backdrop', 'alice-theme' ); ?>" /></figure>
		<!-- /wp:image -->
		<!-- wp:group {"className":"about-story__perspective-copy","layout":{"type":"default"}} -->
		<div class="wp-block-group about-story__perspective-copy">
			<!-- wp:paragraph {"className":"about-story__eyebrow"} -->
			<p class="about-story__eyebrow">02 / Our point of view</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"className":"about-story__chapter-title"} -->
			<h2 class="wp-block-heading about-story__chapter-title">The way we see it</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"about-story__body"} -->
			<p class="about-story__body">We return to clean lines, thoughtful proportions, and a sense of ease. A piece can move between plans and seasons, taking on new meaning each time it is worn.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"about-story__body"} -->
			<p class="about-story__body">That is the story we want to keep making space for: one shaped by the people who wear it.</p>
			<!-- /wp:paragraph -->
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
