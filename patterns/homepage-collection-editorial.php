<?php
/**
 * Title: Homepage Collection and Brand Editorial
 * Slug: alice-theme/homepage-collection-editorial
 * Categories: featured
 * Description: Collection cards and a brand story with aligned photography. Reorder the two sections in List View.
 * Viewport Width: 1600
 * Keywords: homepage, collection, editorial
 * Text Domain: alice-theme
 */
?>
<!-- wp:group {"align":"full","className":"homepage-composition","metadata":{"name":"Collection and brand editorial"},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull homepage-composition">
	<?php
	// Include the blocks so both section groups can be moved in List View.
	require get_theme_file_path( '/patterns/homepage-collection-features.php' );
	require get_theme_file_path( '/patterns/homepage-brand-editorial-feature.php' );
	?>
</div>
<!-- /wp:group -->
