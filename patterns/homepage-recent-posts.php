<?php

/**
 * Title: Homepage Recent Posts
 * Slug: alice-theme/homepage-recent-posts
 * Categories: featured
 * Description: A compact native Query Loop for recent journal posts.
 * Viewport Width: 1600
 * Keywords: homepage, journal, posts
 * Text Domain: alice-theme
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"homepage-section homepage-recent-posts","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull homepage-section homepage-recent-posts">
	<!-- wp:group {"align":"wide","className":"homepage-section__inner","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide homepage-section__inner">
		<!-- wp:group {"className":"homepage-section__heading-row","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group homepage-section__heading-row">
			<!-- wp:group {"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"className":"homepage-eyebrow"} -->
				<p class="homepage-eyebrow"><?php esc_html_e('From the journal', 'alice-theme'); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":2,"className":"homepage-section__title"} -->
				<h2 class="wp-block-heading homepage-section__title"><?php esc_html_e('Notes on getting dressed', 'alice-theme'); ?></h2>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"className":"homepage-section__action is-style-alice-action-text-link"} -->
			<p class="homepage-section__action is-style-alice-action-text-link"><a href="/blog/"><?php esc_html_e('Read all stories', 'alice-theme'); ?> →</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:query {"queryId":0,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
		<div class="wp-block-query">
			<!-- wp:post-template {"layout":{"type":"grid","columnCount":3},"className":"alice-scroll-card-list"} -->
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
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
