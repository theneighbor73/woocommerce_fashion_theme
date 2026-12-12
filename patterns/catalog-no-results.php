<?php
/**
 * Title: Catalog No Results
 * Slug: alice-theme/catalog-no-results
 * Categories: woocommerce
 * Description: Empty product results with recovery through the native filters above.
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>
<!-- wp:group {"className":"catalog-no-results","layout":{"type":"default"}} -->
<div class="wp-block-group catalog-no-results">
	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'No products found', 'alice-theme' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Try adjusting or clearing the filters above, or browse another category.', 'alice-theme' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
