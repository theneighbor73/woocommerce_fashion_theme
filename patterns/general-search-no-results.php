<?php
/**
 * Title: General Search No Results
 * Slug: linciel-theme/general-search-no-results
 * Categories: posts
 * Description: Recovery copy for an empty general site search.
 * Inserter: no
 * Text Domain: linciel
 *
 * @package Linciel
 */

$home_url = esc_url( home_url( '/' ) );
?>
<!-- wp:group {"className":"general-search__empty","layout":{"type":"default"}} -->
<div class="wp-block-group general-search__empty">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'No results found', 'linciel' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p class="general-search__home-link"><?php esc_html_e( 'Try another search, or', 'linciel' ); ?> <a href="<?php echo $home_url; ?>"><?php esc_html_e( 'return to the homepage', 'linciel' ); ?></a>.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
