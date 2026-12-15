<?php
/**
 * Title: Blog Post Archive Loop
 * Slug: alice-theme/blog-post-archive
 * Categories: posts
 * Description: Two-column latest-first journal cards with native pagination.
 * Inserter: no
 * Text Domain: alice-theme
 */
?>
<!-- wp:query {"query":{"perPage":8,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query blog-post-archive">
	<!-- wp:post-template {"layout":{"type":"grid","columnCount":2},"className":"alice-scroll-card-list"} -->
		<!-- wp:group {"tagName":"article","className":"blog-post-card alice-scroll-card","layout":{"type":"constrained"}} -->
		<article class="wp-block-group blog-post-card alice-scroll-card">
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","scale":"cover"} /-->
			<!-- wp:post-title {"isLink":true,"level":2} /-->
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
	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'No posts are available in this archive yet.', 'alice-theme' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
	<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} -->
		<!-- wp:query-pagination-previous /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next /-->
	<!-- /wp:query-pagination -->
</div>
<!-- /wp:query -->
