<?php
/**
 * Title: Secondary Button — Dark Surface
 * Slug: alice-theme/button-secondary-dark
 * Categories: buttons
 * Description: A supporting action on a dark background.
 * Keywords: button, secondary, dark
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>
<!-- wp:group {"backgroundColor":"primary","className":"alice-theme-inverse-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alice-theme-inverse-surface has-primary-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:buttons {"layout":{"type":"flex"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-alice-theme-secondary-dark"} -->
		<div class="wp-block-button is-style-alice-theme-secondary-dark"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Learn more', 'alice-theme' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
