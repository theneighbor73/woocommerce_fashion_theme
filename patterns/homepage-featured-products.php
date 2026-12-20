<?php

/**
 * Title: Homepage Featured Products
 * Slug: alice-theme/homepage-featured-products
 * Categories: featured
 * Description: A native WooCommerce product collection for the homepage.
 * Viewport Width: 1600
 * Keywords: homepage, products, shop
 * Text Domain: alice-theme
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"homepage-section homepage-featured-products","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull homepage-section homepage-featured-products">
	<!-- wp:group {"align":"wide","className":"homepage-section__inner","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide homepage-section__inner">
		<!-- wp:group {"className":"homepage-section__heading-row","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group homepage-section__heading-row">
			<!-- wp:group {"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"className":"homepage-eyebrow"} -->
				<p class="homepage-eyebrow"><?php esc_html_e('A considered edit', 'alice-theme'); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":2,"className":"homepage-section__title"} -->
				<h2 class="wp-block-heading homepage-section__title"><?php esc_html_e('Selected for everyday', 'alice-theme'); ?></h2>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"className":"homepage-section__action is-style-alice-action-text-link"} -->
			<p class="homepage-section__action is-style-alice-action-text-link"><a href="/shop/"><?php esc_html_e('Shop all products', 'alice-theme'); ?> →</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"woocommerceAttributes":[],"woocommerceStockStatus":["instock","outofstock","onbackorder"],"taxQuery":{},"isProductCollectionBlock":true,"perPage":4,"pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"tagName":"div","dimensions":{"widthType":"fill","fixedWidth":""},"displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"convertedFromProducts":false,"queryContextIncludes":["collection"],"collection":"woocommerce/product-collection/new-arrivals","className":"homepage-products-grid"} -->
		<div class="wp-block-woocommerce-product-collection homepage-products-grid">
			<!-- wp:woocommerce/product-template {"className":"alice-scroll-card-list"} -->
			<!-- wp:woocommerce/product-image {"showSaleBadge":true,"imageSizing":"single"} -->
			<div class="is-loading"></div>
			<!-- /wp:woocommerce/product-image -->
			<!-- wp:woocommerce/product-price {"textAlign":"left","fontSize":"small"} -->
			<div class="is-loading"></div>
			<!-- /wp:woocommerce/product-price -->
			<!-- wp:post-title {"textAlign":"left","level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
			<!-- /wp:woocommerce/product-template -->
		</div>
		<!-- /wp:woocommerce/product-collection -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
