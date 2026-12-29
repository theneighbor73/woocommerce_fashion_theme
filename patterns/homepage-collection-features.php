<?php
/**
 * Title: Collection Features
 * Slug: linciel-theme/homepage-collection-features
 * Categories: featured
 * Description: Three image-led routes into the Linciel collection.
 * Viewport Width: 1600
 * Keywords: homepage, collection, fashion
 * Text Domain: linciel
 */
$collection_image_one = esc_url( get_theme_file_uri( '/assets/images/homepage-collection-feature/collection-portrait-1.png' ) );
$collection_image_two = esc_url( get_theme_file_uri( '/assets/images/homepage-collection-feature/collection-portrait-2.png' ) );
$collection_image_three = esc_url( get_theme_file_uri( '/assets/images/homepage-collection-feature/collection-portrait-3.png' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"homepage-section homepage-collection-features","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull homepage-section homepage-collection-features">
	<!-- wp:group {"align":"wide","className":"homepage-section__inner","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide homepage-section__inner">
		<!-- wp:group {"className":"homepage-section__heading-row","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group homepage-section__heading-row">
			<!-- wp:group {"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"className":"homepage-eyebrow"} -->
				<p class="homepage-eyebrow"><?php esc_html_e( 'Find your everyday', 'linciel' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":2,"className":"homepage-section__title"} -->
				<h2 class="wp-block-heading homepage-section__title"><?php esc_html_e( 'Explore the collection', 'linciel' ); ?></h2>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"className":"homepage-section__action linciel-action-text-link"} -->
			<p class="homepage-section__action linciel-action-text-link"><a href="/shop/"><?php esc_html_e( 'Shop all collections', 'linciel' ); ?> →</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"className":"homepage-collection-grid","metadata":{"name":"Collection cards"},"layout":{"type":"default"}} -->
		<div class="wp-block-group homepage-collection-grid">
			<!-- wp:group {"className":"homepage-collection-card homepage-collection-card--light-text","metadata":{"name":"Everyday layers card"},"layout":{"type":"default"}} -->
			<div class="wp-block-group homepage-collection-card homepage-collection-card--light-text">
				<!-- wp:image {"url":"<?php echo $collection_image_one; ?>","alt":"<?php echo esc_attr__( 'Woman in a white shirt seated on a sofa', 'linciel' ); ?>","sizeSlug":"large","linkDestination":"custom","href":"/shop/","className":"homepage-collection-image linciel-scroll-card"} -->
				<figure class="wp-block-image size-large homepage-collection-image linciel-scroll-card"><a href="/shop/"><img src="<?php echo $collection_image_one; ?>" alt="<?php esc_attr_e( 'Woman in a white shirt seated on a sofa', 'linciel' ); ?>" /></a></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3,"className":"homepage-collection-title","textColor":"primary"} -->
				<h3 class="wp-block-heading homepage-collection-title has-primary-color has-text-color"><?php esc_html_e( 'Everyday layers', 'linciel' ); ?></h3>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"homepage-collection-card homepage-collection-card--light-text","metadata":{"name":"New season card"},"layout":{"type":"default"}} -->
			<div class="wp-block-group homepage-collection-card homepage-collection-card--light-text">
				<!-- wp:image {"url":"<?php echo $collection_image_two; ?>","alt":"<?php echo esc_attr__( 'Woman in a dark jacket standing at a cafe counter', 'linciel' ); ?>","sizeSlug":"large","linkDestination":"custom","href":"/shop/","className":"homepage-collection-image linciel-scroll-card"} -->
				<figure class="wp-block-image size-large homepage-collection-image linciel-scroll-card"><a href="/shop/"><img src="<?php echo $collection_image_two; ?>" alt="<?php esc_attr_e( 'Woman in a dark jacket standing at a cafe counter', 'linciel' ); ?>" /></a></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3,"className":"homepage-collection-title","textColor":"canvas"} -->
				<h3 class="wp-block-heading homepage-collection-title has-canvas-color has-text-color"><?php esc_html_e( 'New season', 'linciel' ); ?></h3>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"homepage-collection-card","metadata":{"name":"Made for every day card"},"layout":{"type":"default"}} -->
			<div class="wp-block-group homepage-collection-card">
				<!-- wp:image {"url":"<?php echo $collection_image_three; ?>","alt":"<?php echo esc_attr__( 'Man in a light sweatshirt seated outdoors', 'linciel' ); ?>","sizeSlug":"large","linkDestination":"custom","href":"/shop/","className":"homepage-collection-image linciel-scroll-card"} -->
				<figure class="wp-block-image size-large homepage-collection-image linciel-scroll-card"><a href="/shop/"><img src="<?php echo $collection_image_three; ?>" alt="<?php esc_attr_e( 'Man in a light sweatshirt seated outdoors', 'linciel' ); ?>" /></a></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3,"className":"homepage-collection-title","textColor":"canvas"} -->
				<h3 class="wp-block-heading homepage-collection-title has-canvas-color has-text-color"><?php esc_html_e( 'Made for every day', 'linciel' ); ?></h3>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
