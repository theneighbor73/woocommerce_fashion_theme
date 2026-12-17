<?php
/**
 * Title: Product Search No Results
 * Slug: alice-theme/product-search-no-results
 * Categories: woocommerce
 * Description: Product-search empty state with a native retry form and inline Shop link.
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '';
?>
<!-- wp:group {"className":"catalog-no-results catalog-search-no-results","layout":{"type":"default"}} -->
<div class="wp-block-group catalog-no-results catalog-search-no-results">
	<!-- wp:search {"label":"Search products","showLabel":true,"placeholder":"Try another product search","buttonText":"Search","buttonPosition":"button-inside","buttonUseIcon":true,"className":"catalog-search-no-results__form","query":{"post_type":"product"}} /-->
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'No products found', 'alice-theme' ); ?></h2>
	<!-- /wp:heading -->
	<?php if ( $shop_url ) : ?>
		<!-- wp:paragraph {"className":"catalog-search-no-results__message"} -->
		<p class="catalog-search-no-results__message"><?php esc_html_e( 'Try a different product name, or', 'alice-theme' ); ?> <a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'browse all products', 'alice-theme' ); ?></a>.</p>
		<!-- /wp:paragraph -->
	<?php else : ?>
		<!-- wp:paragraph {"className":"catalog-search-no-results__message"} -->
		<p class="catalog-search-no-results__message"><?php esc_html_e( 'Try a different product name.', 'alice-theme' ); ?></p>
	<!-- /wp:paragraph -->
	<?php endif; ?>
</div>
<!-- /wp:group -->
