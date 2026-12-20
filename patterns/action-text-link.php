<?php
/**
 * Title: Action Text Link
 * Slug: alice-theme/action-text-link
 * Categories: call-to-action, text
 * Description: A quiet navigation link with an arrow. Edit the text and destination to suit the section.
 * Keywords: link, action, navigation
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>
<!-- wp:buttons -->
<div class="wp-block-buttons">
	<!-- wp:button {"className":"is-style-alice-action-text-link"} -->
	<div class="wp-block-button is-style-alice-action-text-link"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Explore more', 'alice-theme' ); ?> →</a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
