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
				<!-- wp:group {"tagName":"article","className":"blog-post-card alice-scroll-card","layout":{"type":"constrained"}} -->
				<article class="wp-block-group blog-post-card alice-scroll-card">
					<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","scale":"cover"} /-->
					<!-- wp:post-title {"isLink":true,"level":3} /-->
					<!-- wp:group {"className":"blog-post-card__meta","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"flex-start"}} -->
					<div class="wp-block-group blog-post-card__meta">
						<!-- wp:post-author-name {"className":"blog-post-card__author"} /-->
						<!-- wp:post-date {"format":"M j, Y","className":"blog-post-card__date"} /-->
					</div>
					<!-- /wp:group -->
					<!-- wp:post-excerpt {"excerptLength":22,"moreText":"","showMoreOnNewLine":false,"className":"blog-post-card__excerpt"} /-->
				</article>
				<!-- /wp:group -->
			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->
	</section>
	<!-- /wp:group -->
	<!-- wp:paragraph {"className":"single-post-discovery__all is-style-alice-action-text-link"} -->
	<p class="single-post-discovery__all is-style-alice-action-text-link"><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php esc_html_e( 'All stories', 'alice-theme' ); ?> →</a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
