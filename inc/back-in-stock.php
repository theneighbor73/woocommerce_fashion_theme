<?php
/**
 * Place the native stock signup after the purchase block.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Append WooCommerce's registered signup renderer outside the purchase form.
 *
 * @param string $content Rendered purchase block.
 * @return string
 */
function linciel_theme_append_stock_signup( $content ) {
	global $wp_filter, $product;

	if ( ! function_exists( 'is_product' ) || ! is_product() ||
		! $product instanceof WC_Product ||
		! isset( $wp_filter['woocommerce_simple_add_to_cart'] ) ||
		! $wp_filter['woocommerce_simple_add_to_cart'] instanceof WP_Hook ) {
		return $content;
	}

	foreach ( $wp_filter['woocommerce_simple_add_to_cart']->callbacks as $callbacks ) {
		foreach ( $callbacks as $callback ) {
			$handler = $callback['function'];
			if ( ! is_array( $handler ) || ! isset( $handler[0], $handler[1] ) || ! is_object( $handler[0] ) ||
				! is_a( $handler[0], 'Automattic\WooCommerce\Internal\StockNotifications\Frontend\ProductPageIntegration' ) ||
				'maybe_render_form' !== $handler[1] ) {
				continue;
			}

			ob_start();
			$handler();
			$form = ob_get_clean();
			$form = linciel_theme_stock_signup_controls( $form );
			if ( '' === $form ) {
				return $content;
			}
			if ( ! $product->is_type( 'variable' ) ) {
				if ( str_contains( $form, 'wc_bis_email' ) ) {
					$form = '<div data-wp-interactive="linciel-theme/stock-signup" data-wp-context="{&quot;emailHasAt&quot;:false}">' . $form . '</div>';
				}
				return $content . $form;
			}

			$eligible = array();
			foreach ( $product->get_children() as $id ) {
				$variation = wc_get_product( $id );
				if ( $variation && 'publish' === $variation->get_status() && 'outofstock' === $variation->get_stock_status() ) {
					$eligible[] = $id;
				}
			}

			// Bind the native form to the variation ID maintained by WooCommerce.
			$tags = new WP_HTML_Tag_Processor( $form );
			if ( $tags->next_tag( array( 'class_name' => 'wc_bis_form' ) ) ) {
				$tags->set_attribute( 'hidden', true );
				$tags->set_attribute( 'data-wp-bind--hidden', 'state.hideForm' );
			}
			if ( $tags->next_tag( 'INPUT' ) ) {
				// Find the signup's product ID without changing the email input.
				do {
					if ( 'wc_bis_product_id' === $tags->get_attribute( 'name' ) ) {
						$tags->set_attribute( 'data-wp-bind--value', 'state.variationId' );
						break;
					}
				} while ( $tags->next_tag( 'INPUT' ) );
			}

			$context = wp_json_encode( array( 'eligibleIds' => $eligible, 'selectedAttributes' => array(), 'emailHasAt' => false ) );
			$products = wp_json_encode( array( 'productId' => $product->get_id(), 'variationId' => null ) );
			$attributes = '';
			foreach ( $product->get_variation_attributes() as $name => $values ) {
				$key = 'attribute_' . sanitize_title( $name );
				$attributes .= sprintf(
					'<input type="hidden" name="%1$s" value="" data-wp-context="%2$s" data-wp-bind--value="state.attributeValue">',
					esc_attr( $key ),
					esc_attr( wp_json_encode( array( 'attributeName' => $key ) ) )
				);
			}
			// Read the native selection from inside the purchase block's context.
			$end = strrpos( $content, '</form>' );
			if ( false === $end ) {
				return $content;
			}
			$content = substr_replace( $content, '<span hidden data-wp-interactive="linciel-theme/stock-signup" data-wp-watch="callbacks.syncAttributes"></span>', $end, 0 );
			$end = strrpos( $tags->get_updated_html(), '</form>' );
			$form = $tags->get_updated_html();
			if ( false !== $end ) {
				$form = substr_replace( $form, $attributes, $end, 0 );
			}
			return sprintf(
				'<div data-wp-interactive="linciel-theme/stock-signup" data-wp-context="%1$s"><div data-wp-context="%2$s">%3$s%4$s</div></div>',
				esc_attr( $context ),
				esc_attr( 'woocommerce/products::' . $products ),
				$content,
				$form
			);
		}
	}

	return $content;
}
add_filter( 'render_block_woocommerce/add-to-cart-with-options', 'linciel_theme_append_stock_signup' );

/**
 * Bind the signup button to the email field while leaving validation to WooCommerce.
 *
 * @param string $form Native signup markup.
 * @return string
 */
function linciel_theme_stock_signup_controls( $form ) {
	$tags = new WP_HTML_Tag_Processor( $form );
	$has_email = false;
	while ( $tags->next_tag( 'INPUT' ) ) {
		if ( 'wc_bis_email' === $tags->get_attribute( 'name' ) ) {
			$has_email = true;
			$tags->set_attribute( 'data-wp-on--input', 'actions.updateEmail' );
			$tags->set_attribute( 'data-wp-on--change', 'actions.updateEmail' );
			break;
		}
	}
	if ( $has_email && $tags->next_tag( 'BUTTON' ) ) {
		$tags->set_attribute( 'disabled', true );
		$tags->set_attribute( 'data-wp-bind--disabled', 'state.disableNotify' );
	}
	return $tags->get_updated_html();
}

/**
 * Load the presentation binding on product pages.
 */
function linciel_theme_enqueue_stock_signup() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script_module(
			'linciel-theme/stock-signup',
			get_theme_file_uri( '/assets/js/stock-signup.js' ),
			array( '@wordpress/interactivity' ),
			linciel_theme_get_asset_version( 'assets/js/stock-signup.js' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'linciel_theme_enqueue_stock_signup' );
