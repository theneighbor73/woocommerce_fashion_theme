<?php
/**
 * Title: Not Found Home Link
 * Slug: alice-theme/not-found-home-link
 * Categories: text
 * Description: A prose link back to the site's home page.
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */

$home_url = esc_url( home_url( '/' ) );
?>
<!-- wp:paragraph {"className":"not-found__home-link"} -->
<p class="not-found__home-link"><?php esc_html_e( 'You can also return to the', 'alice-theme' ); ?> <a href="<?php echo $home_url; ?>"><?php esc_html_e( 'homepage', 'alice-theme' ); ?></a>.</p>
<!-- /wp:paragraph -->
