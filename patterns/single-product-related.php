<?php
/**
 * Title: Related products
 * Slug: alice-theme/single-product-related
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>

<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","dimensions":{"widthType":"fill"},"displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"queryContextIncludes":["collection"],"collection":"woocommerce/product-collection/related","className":"alice-product-detail__related"} -->
<div class="wp-block-woocommerce-product-collection alice-product-detail__related">
	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'Related products', 'alice-theme' ); ?></h2>
	<!-- /wp:heading -->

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
