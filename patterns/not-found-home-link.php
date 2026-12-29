<?php
/**
 * Title: Not Found Home Link
 * Slug: linciel-theme/not-found-home-link
 * Categories: text
 * Description: A prose link back to the site's home page.
 * Inserter: no
 * Text Domain: linciel
 *
 * @package Linciel
 */

$home_url = esc_url( home_url( '/' ) );
?>
<!-- wp:paragraph {"className":"not-found__home-link"} -->
<p class="not-found__home-link"><?php esc_html_e( 'You can also return to the', 'linciel' ); ?> <a href="<?php echo $home_url; ?>"><?php esc_html_e( 'homepage', 'linciel' ); ?></a>.</p>
<!-- /wp:paragraph -->
