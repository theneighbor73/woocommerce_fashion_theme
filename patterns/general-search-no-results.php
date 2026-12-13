<?php
/**
 * Title: General Search No Results
 * Slug: alice-theme/general-search-no-results
 * Categories: posts
 * Description: Recovery copy for an empty general site search.
 * Inserter: no
 * Text Domain: alice-theme
 *
 * @package Alice
 */

$home_url = esc_url( home_url( '/' ) );
?>
<!-- wp:group {"className":"general-search__empty","layout":{"type":"default"}} -->
<div class="wp-block-group general-search__empty">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'No results found', 'alice-theme' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Try another search, or return to the homepage.', 'alice-theme' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:paragraph {"className":"general-search__home-link"} -->
	<p class="general-search__home-link"><a href="<?php echo $home_url; ?>"><?php esc_html_e( 'Return to the homepage', 'alice-theme' ); ?></a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
