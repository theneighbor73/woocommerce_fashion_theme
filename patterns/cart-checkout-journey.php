<?php
/**
 * Title: Cart and checkout journey
 * Slug: linciel-theme/cart-checkout-journey
 * Categories: woocommerce
 * Description: Icon-led orientation for the cart, checkout, and order confirmation steps.
 * Inserter: no
 * Text Domain: linciel
 *
 * @package Linciel
 */

$steps = array(
	array(
		'label' => __( 'Cart', 'linciel' ),
		'icon'  => get_theme_file_uri( 'assets/svg/icons/light/shopping-cart.svg' ),
		'class' => 'cart-checkout-journey__step--cart',
	),
	array(
		'label' => __( 'Checkout', 'linciel' ),
		'icon'  => get_theme_file_uri( 'assets/svg/icons/light/truck.svg' ),
		'class' => 'cart-checkout-journey__step--checkout',
	),
	array(
		'label' => __( 'Order received', 'linciel' ),
		'icon'  => get_theme_file_uri( 'assets/svg/icons/light/circle-check-light.svg' ),
		'class' => 'cart-checkout-journey__step--confirmation',
	),
);
?>
<!-- wp:html -->
<div class="cart-checkout-journey">
	<ol class="cart-checkout-journey__steps" aria-label="<?php esc_attr_e( 'Purchase journey', 'linciel' ); ?>">
		<?php foreach ( $steps as $step ) : ?>
			<li class="cart-checkout-journey__step <?php echo esc_attr( $step['class'] ); ?>">
				<img src="<?php echo esc_url( $step['icon'] ); ?>" alt="" width="24" height="24" />
				<span><?php echo esc_html( $step['label'] ); ?></span>
			</li>
		<?php endforeach; ?>
	</ol>
</div>
<!-- /wp:html -->
