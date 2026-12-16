<?php
/**
 * Title: Catalog Filters
 * Slug: alice-theme/catalog-filters
 * Categories: woocommerce
 * Description: Native price and attribute filters for product archives.
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>
<!-- wp:woocommerce/product-filters {"className":"catalog-filters catalog-filters--drawer"} -->
<div class="wp-block-woocommerce-product-filters wc-block-product-filters catalog-filters catalog-filters--drawer">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'Filter & sort', 'alice-theme' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:heading {"level":3} -->
	<h3 class="wp-block-heading"><?php esc_html_e( 'Sort by', 'alice-theme' ); ?></h3>
	<!-- /wp:heading -->
	<!-- wp:woocommerce/catalog-sorting {"className":"catalog-sorting"} /-->
	<!-- wp:woocommerce/product-filter-active -->
	<div class="wp-block-woocommerce-product-filter-active">
		<!-- wp:woocommerce/product-filter-removable-chips -->
		<div class="wp-block-woocommerce-product-filter-removable-chips wc-block-product-filter-removable-chips"></div>
		<!-- /wp:woocommerce/product-filter-removable-chips -->
		<!-- wp:woocommerce/product-filter-clear-button -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"wc-block-product-filter-clear-button is-style-alice-secondary"} -->
				<div class="wp-block-button wc-block-product-filter-clear-button is-style-alice-secondary"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Clear filters', 'alice-theme' ); ?></a></div>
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
			<!-- wp:details {"showContent":true} -->
			<details class="wp-block-details" open><summary><?php esc_html_e( 'Price', 'alice-theme' ); ?></summary>
				<!-- wp:woocommerce/product-filter-price-slider -->
				<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
				<!-- /wp:woocommerce/product-filter-price-slider -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:woocommerce/product-filter-price -->

		<?php
		$catalog_attributes = array(
			'size'     => __( 'Size', 'alice-theme' ),
			'color'    => __( 'Color', 'alice-theme' ),
			'material' => __( 'Material', 'alice-theme' ),
		);
		foreach ( $catalog_attributes as $attribute_slug => $attribute_label ) :
			?>
			<!-- wp:woocommerce/product-filter-attribute {"queryType":"or","selectType":"multiple","className":"catalog-filter-attribute--<?php echo esc_attr( $attribute_slug ); ?>"} -->
			<div class="wp-block-woocommerce-product-filter-attribute catalog-filter-attribute--<?php echo esc_attr( $attribute_slug ); ?>">
				<!-- wp:details {"showContent":true} -->
				<details class="wp-block-details" open><summary><?php echo esc_html( $attribute_label ); ?></summary>
					<!-- wp:woocommerce/product-filter-checkbox-list -->
					<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
					<!-- /wp:woocommerce/product-filter-checkbox-list -->
				</details>
				<!-- /wp:details -->
			</div>
			<!-- /wp:woocommerce/product-filter-attribute -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:woocommerce/product-filters -->
