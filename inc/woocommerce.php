<?php
/**
 * Guarded WooCommerce presentation integration.
 *
 * @package Alice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Let administrators know when store features are unavailable.
 *
 * @return void
 */
function alice_theme_woocommerce_admin_notice() {
	if ( class_exists( 'WooCommerce' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="notice notice-warning">
		<p><?php echo esc_html__( 'Alice provides the general WordPress theme layout without WooCommerce. Install and activate WooCommerce to use the store features.', 'alice-theme' ); ?></p>
	</div>
	<?php
}
add_action( 'admin_notices', 'alice_theme_woocommerce_admin_notice' );
