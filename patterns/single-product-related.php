<?php
/**
 * Title: Related products
 * Slug: alice-theme/single-product-related
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '';
?>

<!-- wp:group {"tagName":"section","className":"alice-product-detail__related","layout":{"type":"default"}} -->
<section class="wp-block-group alice-product-detail__related">
	<!-- wp:heading {"anchor":"related-products"} -->
	<h2 class="wp-block-heading" id="related-products"><?php esc_html_e( 'Related products', 'alice-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","dimensions":{"widthType":"fill"},"displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"queryContextIncludes":["collection"],"collection":"woocommerce/product-collection/related"} -->
	<div class="wp-block-woocommerce-product-collection">
		<!-- wp:woocommerce/product-template {"className":"alice-scroll-card-list"} -->
			<!-- wp:woocommerce/product-image {"showSaleBadge":true,"imageSizing":"thumbnail"} -->
			<div class="is-loading"></div>
			<!-- /wp:woocommerce/product-image -->
			<!-- wp:post-title {"textAlign":"left","level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
			<!-- wp:woocommerce/product-price {"textAlign":"left","fontSize":"small"} -->
			<div class="is-loading"></div>
			<!-- /wp:woocommerce/product-price -->
		<!-- /wp:woocommerce/product-template -->
	</div>
	<!-- /wp:woocommerce/product-collection -->

	<!-- wp:group {"className":"alice-product-detail__related-empty","layout":{"type":"default"}} -->
	<div class="wp-block-group alice-product-detail__related-empty">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'No related products are available right now.', 'alice-theme' ); ?></p>
		<!-- /wp:paragraph -->
		<?php if ( $shop_url ) : ?>
			<!-- wp:paragraph -->
			<p><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Browse the shop', 'alice-theme' ); ?></a></p>
			<!-- /wp:paragraph -->
		<?php endif; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
