<?php
/**
 * Title: Not Found Home Link
 * Slug: alice-theme/not-found-home-link
 * Categories: buttons
 * Description: A native button linking to the site's home page.
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */

$home_url = esc_url( home_url( '/' ) );
$button_attributes = array(
	'url'       => $home_url,
	'className' => 'is-style-alice-primary',
);
$button_attributes_json = wp_json_encode( $button_attributes );
?>
<!-- wp:buttons {"className":"not-found__actions","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons not-found__actions">
	<!-- wp:button <?php echo $button_attributes_json; // JSON block attributes. ?> -->
	<div class="wp-block-button is-style-alice-primary"><a class="wp-block-button__link wp-element-button" href="<?php echo $home_url; ?>"><?php esc_html_e( 'Go to homepage', 'alice-theme' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
