<?php
/**
 * Title: Catalog Filters
 * Slug: alice-theme/catalog-filters
 * Categories: woocommerce
 * Description: Native price and availability filters for product archives.
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>
<!-- wp:woocommerce/product-filters {"className":"catalog-filters catalog-filters--inline"} -->
<div class="wp-block-woocommerce-product-filters wc-block-product-filters catalog-filters catalog-filters--inline">
	<!-- wp:woocommerce/product-filter-active -->
	<div class="wp-block-woocommerce-product-filter-active">
		<!-- wp:woocommerce/product-filter-removable-chips -->
		<div class="wp-block-woocommerce-product-filter-removable-chips wc-block-product-filter-removable-chips"></div>
		<!-- /wp:woocommerce/product-filter-removable-chips -->
		<!-- wp:woocommerce/product-filter-clear-button -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"wc-block-product-filter-clear-button is-style-outline"} -->
				<div class="wp-block-button wc-block-product-filter-clear-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Clear filters', 'alice-theme' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		<!-- /wp:woocommerce/product-filter-clear-button -->
	</div>
	<!-- /wp:woocommerce/product-filter-active -->

	<!-- wp:group {"className":"catalog-filters__choices","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"top"}} -->
	<div class="wp-block-group catalog-filters__choices">
		<!-- wp:woocommerce/product-filter-price -->
		<div class="wp-block-woocommerce-product-filter-price">
			<!-- wp:details -->
			<details class="wp-block-details"><summary><?php esc_html_e( 'Price', 'alice-theme' ); ?></summary>
				<!-- wp:woocommerce/product-filter-price-slider -->
				<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
				<!-- /wp:woocommerce/product-filter-price-slider -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:woocommerce/product-filter-price -->

		<!-- wp:woocommerce/product-filter-status -->
		<div class="wp-block-woocommerce-product-filter-status">
			<!-- wp:details -->
			<details class="wp-block-details"><summary><?php esc_html_e( 'Availability', 'alice-theme' ); ?></summary>
				<!-- wp:woocommerce/product-filter-checkbox-list -->
				<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
				<!-- /wp:woocommerce/product-filter-checkbox-list -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:woocommerce/product-filter-status -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:woocommerce/product-filters -->
