<?php
/**
 * Title: Catalog Filter Controls
 * Slug: linciel-theme/catalog-filter-controls
 * Categories: woocommerce
 * Description: Shared native controls inside the catalog filter drawer.
 * Inserter: no
 * Text Domain: linciel
 *
 * @package Linciel
 */
?>
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'Filter & sort', 'linciel' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:heading {"level":3} -->
	<h3 class="wp-block-heading"><?php esc_html_e( 'Sort by', 'linciel' ); ?></h3>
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
				<!-- wp:button {"className":"wc-block-product-filter-clear-button is-style-linciel-secondary"} -->
				<div class="wp-block-button wc-block-product-filter-clear-button is-style-linciel-secondary"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Clear filters', 'linciel' ); ?></a></div>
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
			<details class="wp-block-details" open><summary><?php esc_html_e( 'Price', 'linciel' ); ?></summary>
				<!-- wp:woocommerce/product-filter-price-slider -->
				<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
				<!-- /wp:woocommerce/product-filter-price-slider -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:woocommerce/product-filter-price -->

		<?php
		$catalog_attributes = array(
			'size'     => __( 'Size', 'linciel' ),
			'color'    => __( 'Color', 'linciel' ),
			'material' => __( 'Material', 'linciel' ),
		);
		foreach ( $catalog_attributes as $attribute_slug => $attribute_label ) :
			?>
			<!-- wp:woocommerce/product-filter-attribute {"queryType":"or","selectType":"multiple","className":"catalog-filter-attribute--<?php echo esc_attr( $attribute_slug ); ?>"} -->
			<div class="wp-block-woocommerce-product-filter-attribute catalog-filter-attribute--<?php echo esc_attr( $attribute_slug ); ?>">
				<!-- wp:details {"showContent":true} -->
				<details class="wp-block-details" open><summary><?php echo esc_html( $attribute_label ); ?></summary>
					<!-- wp:woocommerce/product-filter-chips -->
					<div class="wp-block-woocommerce-product-filter-chips wc-block-product-filter-chips"></div>
					<!-- /wp:woocommerce/product-filter-chips -->
				</details>
				<!-- /wp:details -->
			</div>
			<!-- /wp:woocommerce/product-filter-attribute -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
