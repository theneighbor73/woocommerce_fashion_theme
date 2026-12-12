<?php
/**
 * Title: Single Post Discovery
 * Slug: alice-theme/single-post-discovery
 * Categories: posts
 * Description: Two recent stories and a link to the configured posts index after an article.
 * Inserter: no
 * Text Domain: alice-theme
 */
?>
<!-- wp:group {"className":"single-post-discovery","layout":{"type":"default"}} -->
<div class="wp-block-group single-post-discovery">
	<!-- wp:group {"tagName":"section","className":"single-post-discovery__stories","layout":{"type":"default"}} -->
	<section class="wp-block-group single-post-discovery__stories">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'More stories', 'alice-theme' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:query {"query":{"perPage":2,"pages":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","sticky":"ignore","inherit":false,"excludeCurrent":true}} -->
		<div class="wp-block-query">
			<!-- wp:post-template {"className":"alice-scroll-card-list","layout":{"type":"grid","columnCount":2}} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","scale":"cover"} /-->
			<!-- wp:post-title {"isLink":true,"level":3} /-->
			<!-- wp:post-date /-->
			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->
	</section>
	<!-- /wp:group -->
	<!-- wp:paragraph {"className":"single-post-discovery__all"} -->
	<p class="single-post-discovery__all"><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php esc_html_e( 'All stories', 'alice-theme' ); ?></a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
