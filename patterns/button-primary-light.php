<?php
/**
 * Title: Primary Button — Light Surface
 * Slug: alice-theme/button-primary-light
 * Categories: buttons
 * Description: An editable primary button for a light surface.
 * Keywords: button, primary, light
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>
<!-- wp:buttons {"layout":{"type":"flex"}} -->
<div class="wp-block-buttons">
	<!-- wp:button {"className":"is-style-alice-primary"} -->
	<div class="wp-block-button is-style-alice-primary"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop the collection', 'alice-theme' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
