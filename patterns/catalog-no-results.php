<?php
/**
 * Title: Catalog No Results
 * Slug: linciel-theme/catalog-no-results
 * Categories: woocommerce
 * Description: Empty product results with recovery through the native filters above.
 * Inserter: no
 * Text Domain: linciel
 *
 * @package Linciel
 */
?>
<!-- wp:group {"className":"catalog-no-results","layout":{"type":"default"}} -->
<div class="wp-block-group catalog-no-results">
	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'No products found', 'linciel' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Try adjusting or clearing the filters above, or browse another category.', 'linciel' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
