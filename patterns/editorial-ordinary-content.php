<?php
/**
 * Title: Editorial Ordinary Content Example
 * Slug: linciel-theme/editorial-ordinary-content
 * Categories: featured
 * Description: Editable heading, paragraph, image and list showing ordinary editorial content.
 * Keywords: editorial, text, image, list
 * Text Domain: linciel
 */
$editorial_example_image = esc_url( get_theme_file_uri( '/assets/images/editorial-ordinary-content/editorial-content-example.png' ) );
?>
<!-- wp:group {"align":"full","className":"linciel-editorial-ordinary-content","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull linciel-editorial-ordinary-content">
	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'The story continues', 'linciel' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Add your own editorial copy, images and lists here.', 'linciel' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:image {"url":"<?php echo $editorial_example_image; ?>","alt":"<?php esc_attr_e( 'Fashion designer measuring a model in a sunlit studio', 'linciel' ); ?>","sizeSlug":"large"} -->
	<figure class="wp-block-image size-large"><img src="<?php echo $editorial_example_image; ?>" alt="<?php esc_attr_e( 'Fashion designer measuring a model in a sunlit studio', 'linciel' ); ?>" /></figure>
	<!-- /wp:image -->
	<!-- wp:list -->
	<ul class="wp-block-list"><!-- wp:list-item -->
	<li><?php esc_html_e( 'First detail', 'linciel' ); ?></li>
	<!-- /wp:list-item -->
	<!-- wp:list-item -->
	<li><?php esc_html_e( 'Second detail', 'linciel' ); ?></li>
	<!-- /wp:list-item --></ul>
	<!-- /wp:list -->
	<!-- wp:paragraph -->
	<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
