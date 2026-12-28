<?php
/**
 * Phone presentation of the native WooCommerce account destinations.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Show a compact disclosure for the native account destinations on phones.
 *
 * WooCommerce keeps rendering its own navigation and endpoint content. The
 * mobile list uses the same endpoint, URL, and current-item helpers, so store
 * extensions and configured destinations remain available.
 */
function linciel_theme_mobile_account_navigation() {
	if ( ! function_exists( 'wc_get_account_menu_items' ) || ! function_exists( 'wc_is_current_account_menu_item' ) || ! function_exists( 'wc_get_account_endpoint_url' ) ) {
		return;
	}

	$items         = wc_get_account_menu_items();
	$current_label = '';

	foreach ( $items as $endpoint => $label ) {
		if ( wc_is_current_account_menu_item( $endpoint ) ) {
			$current_label = $label;
			break;
		}
	}

	if ( '' === $current_label ) {
		$current_label = isset( $items['dashboard'] ) ? $items['dashboard'] : __( 'My account', 'linciel-theme' );
	}
	?>
	<nav class="linciel-account-mobile-navigation" aria-label="<?php esc_attr_e( 'Account pages', 'linciel-theme' ); ?>">
		<details class="linciel-account-mobile-navigation__disclosure">
			<summary>
				<span class="linciel-account-mobile-navigation__eyebrow"><?php esc_html_e( 'Account sections', 'linciel-theme' ); ?></span>
				<span class="linciel-account-mobile-navigation__current"><?php echo esc_html( $current_label ); ?></span>
			</summary>
			<ul>
				<?php foreach ( $items as $endpoint => $label ) : ?>
					<li class="linciel-account-mobile-navigation__item<?php echo 'customer-logout' === $endpoint ? ' linciel-account-mobile-navigation__item--logout' : ''; ?>">
						<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo wc_is_current_account_menu_item( $endpoint ) ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</details>
	</nav>
	<?php
}
add_action( 'woocommerce_before_account_navigation', 'linciel_theme_mobile_account_navigation' );
