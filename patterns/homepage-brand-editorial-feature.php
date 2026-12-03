<?php
/**
 * Title: Homepage Brand Editorial Feature
 * Slug: alice-theme/homepage-brand-editorial-feature
 * Categories: featured
 * Description: An image-led brand story feature for the homepage.
 * Viewport Width: 1600
 * Keywords: homepage, editorial, brand
 * Text Domain: alice-theme
 */
$brand_feature_image = esc_url( get_theme_file_uri( '/assets/images/homepage-brand-editorial-feature/brand-editorial-feature-landscape.jpg' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"homepage-section homepage-brand-editorial","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull homepage-section homepage-brand-editorial">
	<!-- wp:group {"align":"wide","className":"homepage-section__inner homepage-brand-editorial__inner","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide homepage-section__inner homepage-brand-editorial__inner">
		<!-- wp:image {"url":"<?php echo $brand_feature_image; ?>","alt":"<?php echo esc_attr__( 'Model wearing a taupe outfit in warm natural light', 'alice-theme' ); ?>","sizeSlug":"large","className":"homepage-brand-editorial__image"} -->
		<figure class="wp-block-image size-large homepage-brand-editorial__image"><img src="<?php echo $brand_feature_image; ?>" alt="<?php esc_attr_e( 'Model wearing a taupe outfit in warm natural light', 'alice-theme' ); ?>" /></figure>
		<!-- /wp:image -->
		<!-- wp:group {"className":"homepage-brand-editorial__copy","layout":{"type":"constrained"}} -->
		<div class="wp-block-group homepage-brand-editorial__copy">
			<!-- wp:paragraph {"className":"homepage-eyebrow"} -->
			<p class="homepage-eyebrow"><?php esc_html_e( 'Designed with intention', 'alice-theme' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"className":"homepage-section__title"} -->
			<h2 class="wp-block-heading homepage-section__title"><?php esc_html_e( 'A little more about how we make and choose.', 'alice-theme' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Thoughtful choices, considered details, and pieces designed for everyday life.', 'alice-theme' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-alice-secondary"} -->
				<div class="wp-block-button is-style-alice-secondary"><a class="wp-block-button__link wp-element-button" href="/about/"><?php esc_html_e( 'Our story', 'alice-theme' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
