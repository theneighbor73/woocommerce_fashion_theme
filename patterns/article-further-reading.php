<?php
/**
 * Title: Article Further Reading
 * Slug: alice-theme/article-further-reading
 * Categories: text
 * Description: An optional closing note for author-selected story and product links. Replace the guidance with your own linked text.
 * Post Types: post
 * Text Domain: alice-theme
 */
?>
<!-- wp:group {"className":"article-further-reading","layout":{"type":"default"}} -->
<div class="wp-block-group article-further-reading">
	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'Further reading', 'alice-theme' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Add a related story link and a short note about why it belongs with this article.', 'alice-theme' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'If a product is mentioned in the article, add its link here with a little context. Remove this paragraph when there is no relevant product.', 'alice-theme' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
