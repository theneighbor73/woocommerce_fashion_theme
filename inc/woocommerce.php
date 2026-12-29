<?php
/**
 * Guarded WooCommerce presentation integration.
 *
 * @package Linciel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve sale catalog URLs as WooCommerce product archive requests.
 *
 * This keeps the existing public URL while letting WooCommerce's main product
 * query and archive template power the sale catalog and its native toolbar.
 *
 * @param array $query_vars Parsed request query variables.
 * @return array
 */
function linciel_theme_sales_archive_request( $query_vars ) {
	if (
		! is_array( $query_vars ) ||
		! function_exists( 'wc_get_product_ids_on_sale' )
	) {
		return $query_vars;
	}

	$route_path = linciel_theme_sales_archive_request_path();
	if ( '' === $route_path ) {
		return $query_vars;
	}

	$paged = 0;
	if ( preg_match( '#^(.+)/page/([1-9][0-9]*)$#', $route_path, $pagination_match ) ) {
		$route_path = $pagination_match[1];
		$paged      = (int) $pagination_match[2];
	}

	$shop_paths = array( 'shop' );
	$shop_page  = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
	if ( $shop_page > 0 ) {
		$shop_page_path = get_page_uri( $shop_page );
		if ( is_string( $shop_page_path ) && '' !== $shop_page_path ) {
			$shop_paths[] = trim( $shop_page_path, '/' );
		}
	}

	$shop_paths = array_unique( $shop_paths );
	foreach ( $shop_paths as $shop_path ) {
		$shop_sale_path     = trim( $shop_path, '/' ) . '/sales';
		$sales_route_suffix = '/' . $shop_sale_path;
		$is_shop_sale_route = $route_path === $shop_sale_path
			|| (
				strlen( $route_path ) > strlen( $sales_route_suffix ) &&
				substr( $route_path, -strlen( $sales_route_suffix ) ) === $sales_route_suffix
			);
		if ( $is_shop_sale_route ) {
			return linciel_theme_sales_archive_query( $query_vars, '', '', $paged );
		}
	}

	$permalink_structure = wc_get_permalink_structure();
	$category_bases      = array_unique(
		array_filter(
			array(
				'product-category',
				$permalink_structure['category_rewrite_slug'] ?? '',
			)
		)
	);
	$tag_bases           = array_unique(
		array_filter(
			array(
				'product-tag',
				$permalink_structure['tag_rewrite_slug'] ?? '',
			)
		)
	);

	foreach ( $category_bases as $category_base ) {
		$term_path = linciel_theme_sales_archive_term_path( $route_path, $category_base );
		if ( $term_path ) {
			return linciel_theme_sales_archive_query( $query_vars, 'product_cat', $term_path, $paged );
		}
	}

	foreach ( $tag_bases as $tag_base ) {
		$term_path = linciel_theme_sales_archive_term_path( $route_path, $tag_base );
		if ( $term_path ) {
			return linciel_theme_sales_archive_query( $query_vars, 'product_tag', $term_path, $paged );
		}
	}

	// Also support product categories whose configured permalink has no base.
	$term_path = linciel_theme_sales_archive_term_path( $route_path, '' );
	if ( $term_path && get_term_by( 'slug', basename( $term_path ), 'product_cat' ) ) {
		return linciel_theme_sales_archive_query( $query_vars, 'product_cat', $term_path, $paged );
	}

	return $query_vars;
}
add_filter( 'request', 'linciel_theme_sales_archive_request' );

/**
 * Get the current route path without the site's home URL prefix.
 *
 * @return string
 */
function linciel_theme_sales_archive_request_path() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return '';
	}

	$request_uri  = wp_unslash( $_SERVER['REQUEST_URI'] );
	$request_path = wp_parse_url( $request_uri, PHP_URL_PATH );
	$home_path    = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( ! is_string( $request_path ) ) {
		return '';
	}

	$request_path = trim( rawurldecode( $request_path ), '/' );
	$home_path    = is_string( $home_path ) ? trim( $home_path, '/' ) : '';
	if ( '' !== $home_path && ( $request_path === $home_path || 0 === strpos( $request_path, $home_path . '/' ) ) ) {
		$request_path = ltrim( substr( $request_path, strlen( $home_path ) ), '/' );
	}

	return $request_path;
}

/**
 * Build the main WooCommerce archive query for a Sales route.
 *
 * @param array  $query_vars Parsed request query variables.
 * @param string $taxonomy   Product taxonomy to preserve, when applicable.
 * @param string $term_path  Product category or tag path, when applicable.
 * @param int    $paged      Requested archive page, when present in the route.
 * @return array
 */
function linciel_theme_sales_archive_query( $query_vars, $taxonomy = '', $term_path = '', $paged = 0 ) {
	unset(
		$query_vars['error'],
		$query_vars['pagename'],
		$query_vars['page_id'],
		$query_vars['name'],
		$query_vars['attachment'],
		$query_vars['attachment_id'],
		$query_vars['product_cat'],
		$query_vars['product_tag']
	);
	$query_vars['post_type']           = 'product';
	$query_vars['linciel_sales_catalog'] = '1';
	if ( $paged > 0 ) {
		$query_vars['paged'] = $paged;
	}
	if ( in_array( $taxonomy, array( 'product_cat', 'product_tag' ), true ) && '' !== $term_path ) {
		$query_vars[ $taxonomy ] = $term_path;
	}

	return $query_vars;
}

/**
 * Extract a taxonomy term path from a route ending in `/sales/`.
 *
 * @param string $route_path Route path without leading or trailing slashes.
 * @param string $base       Taxonomy route base, or an empty string for root category routes.
 * @return string
 */
function linciel_theme_sales_archive_term_path( $route_path, $base ) {
	$suffix = '/sales';
	if ( strlen( $route_path ) <= strlen( $suffix ) || substr( $route_path, -strlen( $suffix ) ) !== $suffix ) {
		return '';
	}

	$term_path = substr( $route_path, 0, -strlen( $suffix ) );
	if ( '' !== $base ) {
		$base_prefix = trim( $base, '/' ) . '/';
		$base_position = strrpos( $term_path, $base_prefix );
		if ( false === $base_position ) {
			return '';
		}
		$term_path = substr( $term_path, $base_position + strlen( $base_prefix ) );
	}

	return trim( $term_path, '/' );
}

/**
 * Get the product category or tag represented by the current Sales route.
 *
 * @return WP_Term|null
 */
function linciel_theme_sales_archive_route_term() {
	$route_path = linciel_theme_sales_archive_request_path();
	if ( '' === $route_path || ! function_exists( 'wc_get_permalink_structure' ) ) {
		return null;
	}

	$permalink_structure = wc_get_permalink_structure();
	$routes              = array(
		'product_cat' => array( 'product-category', $permalink_structure['category_rewrite_slug'] ?? '' ),
		'product_tag' => array( 'product-tag', $permalink_structure['tag_rewrite_slug'] ?? '' ),
	);

	foreach ( $routes as $taxonomy => $bases ) {
		foreach ( array_unique( array_filter( $bases ) ) as $base ) {
			$term_path = linciel_theme_sales_archive_term_path( $route_path, $base );
			if ( $term_path ) {
				$term = get_term_by( 'slug', basename( $term_path ), $taxonomy );
				return $term instanceof WP_Term ? $term : null;
			}
		}
	}

	$term_path = linciel_theme_sales_archive_term_path( $route_path, '' );
	if ( $term_path ) {
		$term = get_term_by( 'slug', basename( $term_path ), 'product_cat' );
		return $term instanceof WP_Term ? $term : null;
	}

	return null;
}

/**
 * Register the sales route flag as a public query variable.
 *
 * @param array $query_vars Public query variables.
 * @return array
 */
function linciel_theme_sales_archive_query_var( $query_vars ) {
	$query_vars[] = 'linciel_sales_catalog';
	return $query_vars;
}
add_filter( 'query_vars', 'linciel_theme_sales_archive_query_var' );

/**
 * Restrict the Sales archive's main WooCommerce query to sale products.
 *
 * @param WP_Query $query Main WooCommerce product query.
 */
function linciel_theme_sales_archive_products( $query ) {
	if (
		! $query instanceof WP_Query ||
		! $query->is_main_query() ||
		'1' !== (string) $query->get( 'linciel_sales_catalog' ) ||
		! function_exists( 'wc_get_product_ids_on_sale' )
	) {
		return;
	}

	$sale_product_ids = wc_get_product_ids_on_sale();
	$query->set( 'post__in', $sale_product_ids ? $sale_product_ids : array( 0 ) );
}
add_action( 'woocommerce_product_query', 'linciel_theme_sales_archive_products', 20 );

/**
 * Give the Sales archive its own catalog heading.
 *
 * @param string $title Archive title.
 * @return string
 */
function linciel_theme_sales_archive_title( $title ) {
	if ( function_exists( 'get_query_var' ) && '1' === (string) get_query_var( 'linciel_sales_catalog' ) ) {
		$route_term = linciel_theme_sales_archive_route_term();
		if ( $route_term instanceof WP_Term ) {
			return $route_term->name;
		}

		return __( 'Sales', 'linciel' );
	}

	return $title;
}
add_filter( 'get_the_archive_title', 'linciel_theme_sales_archive_title' );

/**
 * Give the Sales archive a matching browser document title.
 *
 * @param array $title_parts Document title parts.
 * @return array
 */
function linciel_theme_sales_document_title_parts( $title_parts ) {
	if ( function_exists( 'get_query_var' ) && '1' === (string) get_query_var( 'linciel_sales_catalog' ) ) {
		$route_term           = linciel_theme_sales_archive_route_term();
		$title_parts['title'] = $route_term instanceof WP_Term ? $route_term->name : __( 'Sales', 'linciel' );
	}

	return $title_parts;
}
add_filter( 'document_title_parts', 'linciel_theme_sales_document_title_parts' );

/**
 * Label the current WooCommerce breadcrumb as Sales on the Sales archive.
 *
 * @param array $crumbs WooCommerce breadcrumb items.
 * @return array
 */
function linciel_theme_sales_archive_breadcrumb( $crumbs ) {
	if ( function_exists( 'get_query_var' ) && '1' === (string) get_query_var( 'linciel_sales_catalog' ) && ! empty( $crumbs ) ) {
		$crumbs[] = array( __( 'Sales', 'linciel' ), '' );
	}

	return $crumbs;
}
add_filter( 'woocommerce_get_breadcrumb', 'linciel_theme_sales_archive_breadcrumb' );

/**
 * Add a presentation switch for the native My Account forms.
 *
 * Native radio controls let visitors switch views with a keyboard, even when
 * JavaScript is unavailable. WooCommerce continues to process both forms.
 */
function linciel_theme_account_form_switch() {
	if ( ! function_exists( 'is_account_page' ) || ! is_account_page() || is_user_logged_in() || 'yes' !== get_option( 'woocommerce_enable_myaccount_registration' ) ) {
		return;
	}

	// Keep the signup view open when WooCommerce redisplays a failed submission.
	$is_registration = isset( $_POST['register'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Display state only.
	?>
	<fieldset class="linciel-account-switch">
		<legend class="screen-reader-text"><?php esc_html_e( 'Account form', 'linciel' ); ?></legend>
		<input type="radio" name="linciel_account_view" id="linciel-account-login" value="login" <?php checked( ! $is_registration ); ?>>
		<label for="linciel-account-login"><?php esc_html_e( 'Log in', 'linciel' ); ?></label>
		<input type="radio" name="linciel_account_view" id="linciel-account-signup" value="signup" <?php checked( $is_registration ); ?>>
		<label for="linciel-account-signup"><?php esc_html_e( 'Sign up', 'linciel' ); ?></label>
	</fieldset>
	<?php
}
add_action( 'woocommerce_before_customer_login_form', 'linciel_theme_account_form_switch' );


/**
 * Shorten the address action labels while the native address template renders.
 *
 * @param string $translation Translated WooCommerce text.
 * @param string $text        Original WooCommerce text.
 * @return string
 */
function linciel_theme_account_address_action_label( $translation, $text ) {
	if ( 'Edit %s' === $text ) {
		return __( 'Edit', 'linciel' );
	}

	if ( 'Add %s' === $text ) {
		return __( 'Add', 'linciel' );
	}

	return $translation;
}

/**
 * Limit the label adjustment to the native account address template.
 *
 * @param string $template_name WooCommerce template name.
 */
function linciel_theme_account_address_labels_start( $template_name ) {
	if ( 'myaccount/my-address.php' === $template_name && function_exists( 'is_account_page' ) && is_account_page() ) {
		add_filter( 'gettext_woocommerce', 'linciel_theme_account_address_action_label', 10, 2 );
	}
}

/**
 * Restore normal translations after the address template renders.
 *
 * @param string $template_name WooCommerce template name.
 */
function linciel_theme_account_address_labels_end( $template_name ) {
	if ( 'myaccount/my-address.php' === $template_name ) {
		remove_filter( 'gettext_woocommerce', 'linciel_theme_account_address_action_label', 10 );
	}
}
add_action( 'woocommerce_before_template_part', 'linciel_theme_account_address_labels_start' );
add_action( 'woocommerce_after_template_part', 'linciel_theme_account_address_labels_end' );


/**
 * Show only the native View action in the account order list.
 *
 * @param array $actions Order actions keyed by action slug.
 * @return array
 */
function linciel_theme_account_order_actions( $actions ) {
	if ( ! is_array( $actions ) ) {
		return array();
	}

	return array_intersect_key( $actions, array( 'view' => true ) );
}
add_filter( 'woocommerce_my_account_my_orders_actions', 'linciel_theme_account_order_actions', 1000 );

/**
 * Use the uncropped, responsive product image source in the native Cart block.
 *
 * WooCommerce uses its square catalog thumbnail for Cart item images by
 * default. The Cart presentation uses a portrait frame, so use the Store API's
 * full-aspect image source and source set while retaining native image data.
 *
 * @param array $product_images Native Store API Cart item images.
 * @return array
 */
function linciel_theme_cart_item_image_sources( $product_images ) {
	if ( ! is_array( $product_images ) ) {
		return $product_images;
	}

	foreach ( $product_images as $product_image ) {
		if ( ! is_object( $product_image ) || empty( $product_image->src ) ) {
			continue;
		}

		$product_image->thumbnail = esc_url_raw( $product_image->src );

		if ( ! empty( $product_image->srcset ) ) {
			$product_image->thumbnail_srcset = $product_image->srcset;
		}

		$product_image->thumbnail_sizes = '(max-width: 599px) 64px, 80px';
	}

	return $product_images;
}
add_filter( 'woocommerce_store_api_cart_item_images', 'linciel_theme_cart_item_image_sources', 10, 1 );

/**
 * Give native empty-Cart product recommendations uncropped responsive images.
 *
 * WooCommerce's Product New block uses square catalog thumbnails, while
 * Linciel's product cards use a portrait frame. Keep the native product markup
 * and use its uncropped responsive image source only in the empty Cart loop.
 *
 * @param string     $image_markup    Native product image markup.
 * @param WC_Product $product         Product whose image is being rendered.
 * @param string     $size            Requested image size.
 * @param array      $attr            Image attributes.
 * @param bool       $placeholder     Whether a placeholder was requested.
 * @param string     $original_markup Native image markup before filtering.
 * @return string
 */
function linciel_theme_empty_cart_recommendation_product_image( $image_markup, $product, $size, $attr, $placeholder, $original_markup ) {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() || ! function_exists( 'WC' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $image_markup;
	}

	$woocommerce = WC();
	if ( ! $woocommerce || ! $woocommerce->cart || ! $woocommerce->cart->is_empty() || ! is_object( $product ) || ! method_exists( $product, 'get_image_id' ) ) {
		return $image_markup;
	}

	$image_id = (int) $product->get_image_id();
	if ( ! $image_id ) {
		return $image_markup;
	}

	$image = wp_get_attachment_image_src( $image_id, 'woocommerce_single' );
	$srcset = wp_get_attachment_image_srcset( $image_id, 'woocommerce_single' );
	if ( ! $image || ! $srcset ) {
		return $image_markup;
	}

	$processor = new WP_HTML_Tag_Processor( $image_markup );
	if ( ! $processor->next_tag( 'IMG' ) ) {
		return $image_markup;
	}

	$processor->set_attribute( 'src', esc_url( $image[0] ) );
	$processor->set_attribute( 'srcset', $srcset );
	$processor->set_attribute( 'sizes', '(max-width: 839px) 50vw, 25vw' );
	$processor->set_attribute( 'width', (string) $image[1] );
	$processor->set_attribute( 'height', (string) $image[2] );

	$card_previews = linciel_theme_product_card_preview_markup( $product );
	return $processor->get_updated_html() . $card_previews['alternate_image'] . $card_previews['variation_images'] . $card_previews['swatches'];
}
add_filter( 'woocommerce_product_get_image', 'linciel_theme_empty_cart_recommendation_product_image', 10, 6 );

/**
 * Enable Linciel's shared card styling and touch feedback on empty-Cart recommendations.
 *
 * The Product New block uses a legacy product grid rather than Product
 * Collection markup, so add the existing scroll-card list marker to its list.
 *
 * @param string $block_content Rendered native Product New block.
 * @param array  $block         Parsed block data.
 * @return string
 */
function linciel_theme_empty_cart_recommendation_scroll_cards( $block_content, $block ) {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() || ! function_exists( 'WC' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$woocommerce = WC();
	if ( ! $woocommerce || ! $woocommerce->cart || ! $woocommerce->cart->is_empty() ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );
	while ( $processor->next_tag( array( 'tag_name' => 'UL' ) ) ) {
		$classes = $processor->get_attribute( 'class' );
		if ( ! is_string( $classes ) || ! in_array( 'wc-block-grid__products', explode( ' ', $classes ), true ) ) {
			continue;
		}

		$processor->set_attribute( 'class', trim( $classes . ' linciel-scroll-card-list linciel-product-card-grid' ) );
		break;
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_woocommerce/product-new', 'linciel_theme_empty_cart_recommendation_scroll_cards', 10, 2 );

/**
 * Let administrators know when store features are unavailable.
 *
 * @return void
 */
function linciel_theme_woocommerce_admin_notice() {
	if ( class_exists( 'WooCommerce' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="notice notice-warning">
		<p><?php echo esc_html__( 'Linciel provides the general WordPress theme layout without WooCommerce. Install and activate WooCommerce to use the store features.', 'linciel' ); ?></p>
	</div>
	<?php
}
add_action( 'admin_notices', 'linciel_theme_woocommerce_admin_notice' );

/**
 * Set the product page size for catalog archives.
 *
 * WooCommerce's inherited Product Collection reads this archive page size
 * through loop_shop_per_page. Keep non-archive product collections unchanged.
 *
 * @param int $products_per_page Products per archive page.
 * @return int
 */
function linciel_theme_catalog_products_per_page( $products_per_page ) {
	if ( ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ) {
		return 26;
	}

	return $products_per_page;
}
add_filter( 'loop_shop_per_page', 'linciel_theme_catalog_products_per_page', 20 );

/**
 * Use a larger source for the product gallery's selectable image previews.
 *
 * WooCommerce's default gallery thumbnail is typically 100px square, while
 * Linciel renders previews up to 128px wide in a portrait ratio.
 *
 * @param string|array $size Gallery thumbnail image size.
 * @return string|array
 */
function linciel_theme_product_gallery_thumbnail_size( $size ) {
	return 'woocommerce_single';
}
add_filter( 'woocommerce_gallery_thumbnail_size', 'linciel_theme_product_gallery_thumbnail_size' );

/**
 * Label the native catalog drawer without changing its shopping actions.
 */
function linciel_theme_catalog_drawer_labels( $block_content, $block ) {
	if ( ! in_array( 'catalog-filters--drawer', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $block_content;
	}
	$block_content = str_replace( array( 'actions.openOverlay', 'actions.closeOverlayOnEscape', 'actions.closeOverlay' ), array( 'linciel-theme/catalog-drawer::actions.open', 'linciel-theme/catalog-drawer::actions.escape', 'linciel-theme/catalog-drawer::actions.close' ), $block_content );
	$block_content = str_replace( 'class="wc-block-product-filters__overlay-wrapper"', 'class="wc-block-product-filters__overlay-wrapper" data-wp-on--click="linciel-theme/catalog-drawer::actions.closeOnBackdrop"', $block_content );
	$block_content = str_replace( esc_html__( 'Filter products', 'linciel' ), esc_html__( 'Filter & sort', 'linciel' ), $block_content );
	$block_content = str_replace( esc_html__( 'Apply', 'linciel' ), esc_html__( 'Show results', 'linciel' ), $block_content );
	return $block_content;
}
add_filter( 'render_block_woocommerce/product-filters', 'linciel_theme_catalog_drawer_labels', 10, 2 );

/**
 * Refresh native toolbar forms and empty states during archive filter navigation.
 *
 * WC 10.8's sorting form is not a router region. Without this presentation
 * boundary its hidden inputs retain filters from the initial page request.
 * Stable wrappers also let controls return after a zero-result response.
 *
 * @param string $block_content Rendered native toolbar block.
 * @param array  $block         Parsed block data.
 * @return string
 */
function linciel_theme_catalog_toolbar_region( $block_content, $block ) {
	$regions = array(
		'woocommerce/catalog-sorting'       => 'catalog-sorting',
		'woocommerce/product-results-count' => 'catalog-results-count',
	);
	$marker = $regions[ $block['blockName'] ?? '' ] ?? '';
	if ( '' === $marker || ! in_array( $marker, explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $block_content;
	}

	return '<div class="catalog-toolbar__control" data-wp-interactive="linciel-theme/catalog-toolbar" data-wp-router-region="linciel-theme-' . esc_attr( $marker ) . '">' . $block_content . '</div>';
}
add_filter( 'render_block_woocommerce/catalog-sorting', 'linciel_theme_catalog_toolbar_region', 10, 2 );
add_filter( 'render_block_woocommerce/product-results-count', 'linciel_theme_catalog_toolbar_region', 10, 2 );

/**
 * Get a merchant-configured WooCommerce visual color for a global attribute term.
 *
 * @param string $taxonomy Global product attribute taxonomy.
 * @param string $slug     Attribute term slug.
 * @return string|null
 */
function linciel_theme_product_card_color_value( $taxonomy, $slug ) {
	$visual_attribute_meta = '\\Automattic\\WooCommerce\\Internal\\ProductAttributes\\VisualAttributeTermMeta';
	if ( ! class_exists( $visual_attribute_meta ) || ! is_callable( array( $visual_attribute_meta, 'is_visual_attribute_taxonomy' ) ) || ! is_callable( array( $visual_attribute_meta, 'get_term_visual' ) ) || ! $visual_attribute_meta::is_visual_attribute_taxonomy( $taxonomy ) ) {
		return null;
	}

	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( ! $term || is_wp_error( $term ) ) {
		return null;
	}

	$visual = $visual_attribute_meta::get_term_visual( (int) $term->term_id );
	if ( ! isset( $visual['type'], $visual['value'] ) || 'color' !== $visual['type'] ) {
		return null;
	}

	return sanitize_hex_color( $visual['value'] );
}

/**
 * Build the shared gallery and color previews for a product card.
 *
 * @param WC_Product $product Product to inspect.
 * @return array Alternate gallery image, swatch and variation-preview markup.
 */
function linciel_theme_product_card_preview_markup( $product ) {
	$alternate_image_markup  = '';
	$swatches_markup         = '';
	$variation_images_markup = '';

	if ( ! is_object( $product ) || ! method_exists( $product, 'get_image_id' ) ) {
		return array(
			'alternate_image'  => $alternate_image_markup,
			'swatches'          => $swatches_markup,
			'variation_images' => $variation_images_markup,
		);
	}

	$featured_image_id  = $product->get_image_id();
	$alternate_image_id = 0;
	foreach ( $product->get_gallery_image_ids() as $gallery_image_id ) {
		if ( (int) $gallery_image_id !== (int) $featured_image_id ) {
			$alternate_image_id = absint( $gallery_image_id );
			break;
		}
	}

	if ( $alternate_image_id && $featured_image_id ) {
		$featured_src    = wp_get_attachment_image_url( $featured_image_id, 'woocommerce_single' );
		$alternate_src   = wp_get_attachment_image_url( $alternate_image_id, 'woocommerce_single' );
		$alternate_image = false;
		if ( $featured_src !== $alternate_src ) {
			$alternate_image = wp_get_attachment_image(
				$alternate_image_id,
				'woocommerce_single',
				false,
				array(
					'class'       => 'linciel-product-card__alternate',
					'alt'         => '',
					'aria-hidden' => 'true',
					'loading'     => 'lazy',
					'decoding'    => 'async',
				)
			);
		}

		if ( $alternate_image ) {
			$alternate_image_markup = $alternate_image;
		}
	}

	if ( ! method_exists( $product, 'is_type' ) || ! $product->is_type( 'variable' ) ) {
		return array(
			'alternate_image'  => $alternate_image_markup,
			'swatches'          => $swatches_markup,
			'variation_images' => $variation_images_markup,
		);
	}

	$variation_attributes = $product->get_variation_attributes();
	$color_attribute_name = '';
	$color_options        = array();
	$visual_attribute_meta = '\\Automattic\\WooCommerce\\Internal\\ProductAttributes\\VisualAttributeTermMeta';
	foreach ( $variation_attributes as $attribute_key => $options ) {
		$attribute_name  = preg_replace( '/^attribute_/', '', $attribute_key );
		$attribute_label = strtolower( $attribute_name . ' ' . wc_attribute_label( $attribute_name, $product ) );
		if ( preg_match( '/color|colour|couleur/', $attribute_label ) && class_exists( $visual_attribute_meta ) && is_callable( array( $visual_attribute_meta, 'is_visual_attribute_taxonomy' ) ) && $visual_attribute_meta::is_visual_attribute_taxonomy( $attribute_name ) ) {
			$color_attribute_name = $attribute_name;
			$color_options        = is_array( $options ) ? $options : array( $options );
			break;
		}
	}

	if ( '' === $color_attribute_name || ! is_array( $color_options ) ) {
		return array(
			'alternate_image'  => $alternate_image_markup,
			'swatches'          => $swatches_markup,
			'variation_images' => $variation_images_markup,
		);
	}

	$variation_image_ids = array();
	foreach ( $product->get_children() as $variation_id ) {
		$variation = wc_get_product( $variation_id );
		if ( ! $variation || ! $variation->is_type( 'variation' ) ) {
			continue;
		}

		$attributes  = $variation->get_variation_attributes();
		$color_value = '';
		foreach ( $attributes as $attribute_name => $attribute_value ) {
			if ( preg_replace( '/^attribute_/', '', $attribute_name ) === $color_attribute_name ) {
				$color_value = $attribute_value;
				break;
			}
		}
		$image_id = $variation->get_image_id();
		if ( '' !== $color_value && $image_id ) {
			$variation_image_ids[ strtolower( $color_value ) ] = $image_id;
		}
	}

	$swatches         = '';
	$variation_images = '';
	foreach ( array_slice( array_unique( $color_options ), 0, 6 ) as $index => $option ) {
		$value = $option;
		if ( taxonomy_exists( $color_attribute_name ) ) {
			$term = is_numeric( $option )
				? get_term( absint( $option ), $color_attribute_name )
				: get_term_by( 'slug', $option, $color_attribute_name );
			if ( $term && ! is_wp_error( $term ) ) {
				$value = $term->name;
			}
		}

		$color = linciel_theme_product_card_color_value( $color_attribute_name, $option );
		if ( ! $color ) {
			continue;
		}

		$preview_index = (string) $index;
		$variation_src = isset( $variation_image_ids[ strtolower( $option ) ] )
			? wp_get_attachment_image_url( $variation_image_ids[ strtolower( $option ) ], 'woocommerce_single' )
			: false;
		$has_preview  = $variation_src && $variation_src !== wp_get_attachment_image_url( $featured_image_id, 'woocommerce_single' );
		$swatch_class = $has_preview ? 'linciel-product-card__swatch-item has-preview' : 'linciel-product-card__swatch-item';

		$swatches .= sprintf(
			'<li class="%1$s"%2$s><span class="linciel-product-card__swatch" style="--linciel-product-card-swatch-color:%3$s" title="%4$s"><span class="screen-reader-text">%5$s</span></span></li>',
			esc_attr( $swatch_class ),
			$has_preview ? ' data-preview-index="' . esc_attr( $preview_index ) . '"' : '',
			esc_attr( $color ),
			esc_attr( $value ),
			esc_html( $value )
		);

		if ( $has_preview ) {
			$variation_image = wp_get_attachment_image(
				$variation_image_ids[ strtolower( $option ) ],
				'woocommerce_single',
				false,
				array(
					'class'              => 'linciel-product-card__variation-preview',
					'data-preview-index' => $preview_index,
					'alt'                => '',
					'aria-hidden'        => 'true',
					'loading'             => 'lazy',
					'decoding'            => 'async',
				)
			);

			if ( $variation_image ) {
				$variation_images .= $variation_image;
			}
		}
	}

	if ( '' !== $swatches ) {
		$swatches_markup = '<ul class="linciel-product-card__swatches" aria-label="' . esc_attr__( 'Available colors', 'linciel' ) . '">' . $swatches . '</ul>';
	}
	if ( '' !== $variation_images ) {
		$variation_images_markup = '<div class="linciel-product-card__variation-images" aria-hidden="true">' . $variation_images . '</div>';
	}

	return array(
		'alternate_image'  => $alternate_image_markup,
		'swatches'          => $swatches_markup,
		'variation_images' => $variation_images_markup,
	);
}

/**
 * Expose visual color previews for recommendations rendered by the Cart client.
 *
 * @param WC_Product $product Product included in a Store API response.
 * @return array Public card-preview markup for this product.
 */
function linciel_theme_product_card_store_api_data( $product ) {
	$color_previews = linciel_theme_product_card_preview_markup( $product );

	return array(
		'preview_markup' => $color_previews['alternate_image'] . $color_previews['variation_images'] . $color_previews['swatches'],
	);
}

/**
 * Describe the public card-preview markup returned by the Product Store API.
 *
 * @return array Product card-preview response schema.
 */
function linciel_theme_product_card_store_api_schema() {
	return array(
		'properties' => array(
			'preview_markup' => array(
				'type' => 'string',
			),
		),
	);
}

/** Register visual card-preview data with WooCommerce's native Store API. */
function linciel_theme_register_product_card_store_api_data() {
	$schema_class = '\\Automattic\\WooCommerce\\StoreApi\\Schemas\\V1\\ProductSchema';
	if ( ! function_exists( 'woocommerce_store_api_register_endpoint_data' ) || ! class_exists( $schema_class ) ) {
		return;
	}

	woocommerce_store_api_register_endpoint_data(
		array(
			'endpoint'        => constant( $schema_class . '::IDENTIFIER' ),
			'namespace'       => 'linciel-product-card',
			'data_callback'   => 'linciel_theme_product_card_store_api_data',
			'schema_callback' => 'linciel_theme_product_card_store_api_schema',
			'schema_type'     => ARRAY_A,
		)
	);
}
add_action( 'init', 'linciel_theme_register_product_card_store_api_data', 20 );

/**
 * Add visual-only product gallery and color previews to native product images.
 *
 * The native product link, variation selection flow, price, and availability
 * remain owned by WooCommerce. No preview is rendered for unrecognized data.
 *
 * @param string $block_content Rendered product image block.
 * @param array  $block         Parsed block data and inherited query context.
 * @return string
 */
function linciel_theme_render_product_card_previews( $block_content, $block ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return $block_content;
	}

	$product_id = isset( $block['context']['postId'] ) ? absint( $block['context']['postId'] ) : get_the_ID();
	$product    = wc_get_product( $product_id );
	if ( ! $product ) {
		return $block_content;
	}

	$closing_anchor = strrpos( $block_content, '</a>' );
	if ( false === $closing_anchor ) {
		return $block_content;
	}

	$color_previews          = linciel_theme_product_card_preview_markup( $product );
	$alternate_image_markup  = $color_previews['alternate_image'];
	$swatches_markup         = $color_previews['swatches'];
	$variation_images_markup = $color_previews['variation_images'];
	if ( '' === $alternate_image_markup && '' === $swatches_markup && '' === $variation_images_markup ) {
		return $block_content;
	}

	if ( '' !== $alternate_image_markup ) {
		$block_content = substr_replace( $block_content, $alternate_image_markup, $closing_anchor, 0 );
	}

	if ( '' !== $swatches_markup || '' !== $variation_images_markup ) {
		$anchor_end    = strpos( $block_content, '</a>' );
		$block_content = substr_replace( $block_content, $variation_images_markup . $swatches_markup, $anchor_end + 4, 0 );
	}

	return $block_content;
}
add_filter( 'render_block_woocommerce/product-image', 'linciel_theme_render_product_card_previews', 10, 2 );

/**
 * Show WooCommerce availability on collection presets that omit its native block.
 *
 * @param string $block_content Rendered product template.
 * @return string
 */
function linciel_theme_render_product_template_stock_indicator( $block_content ) {
	if ( ! function_exists( 'wc_get_product' ) || false === strpos( $block_content, 'outofstock' ) ) {
		return $block_content;
	}

	return preg_replace_callback(
		'~(<li\\b[^>]*class="([^"]*\\boutofstock\\b[^"]*)"[^>]*>)(.*?)(</li>)~s',
		static function ( $matches ) {
			if ( false !== strpos( $matches[3], 'wc-block-components-product-stock-indicator' ) ) {
				$card_content = preg_replace_callback(
					'~(<div\b[^>]*class="[^"]*\bwc-block-components-product-stock-indicator\b[^"]*"[^>]*>).*?(</div>)~s',
					static function ( $indicator ) {
						return $indicator[1] . esc_html__( 'Sold out', 'linciel' ) . $indicator[2];
					},
					$matches[3]
				);
				return $matches[1] . $card_content . $matches[4];
			}

			$product_id = 0;
			if ( preg_match( '/\\bpost-([0-9]+)\\b/', $matches[2], $id_match ) ) {
				$product_id = absint( $id_match[1] );
			}

			$product = $product_id ? wc_get_product( $product_id ) : false;
			if ( ! $product || $product->is_in_stock() ) {
				return $matches[0];
			}

			$product_availability = $product->get_availability();
			$availability         = $product_availability['availability'] ?? '';
			if ( '' === $availability ) {
				return $matches[0];
			}

			$indicator = '<div class="wc-block-components-product-stock-indicator wp-block-woocommerce-product-stock-indicator wc-block-components-product-stock-indicator--out-of-stock">' . esc_html__( 'Sold out', 'linciel' ) . '</div>';
			return $matches[1] . $indicator . $matches[3] . $matches[4];
		},
		$block_content
	);
}
add_filter( 'render_block_woocommerce/product-template', 'linciel_theme_render_product_template_stock_indicator', 20 );

/**
 * Resolve the drawer's global attributes by slug on each render.
 *
 * Attribute IDs belong to the store and can differ between installations.
 * Missing attributes are omitted until the merchant creates them.
 *
 * @param mixed $pre_render Pre-rendered block output.
 * @param array $block      Parsed block.
 * @return mixed
 */
function linciel_theme_catalog_attribute_filter_render( $pre_render, $block ) {
	if ( null !== $pre_render || 'woocommerce/product-filter-attribute' !== ( $block['blockName'] ?? '' ) ) {
		return $pre_render;
	}

	$class_name = $block['attrs']['className'] ?? '';
	if ( ! preg_match( '/(?:^|\\s)catalog-filter-attribute--(size|color|material)(?:\\s|$)/', $class_name, $matches ) ) {
		return $pre_render;
	}

	if ( ! function_exists( 'wc_attribute_taxonomy_id_by_name' ) || ! wc_attribute_taxonomy_id_by_name( $matches[1] ) ) {
		return '';
	}

	return $pre_render;
}
add_filter( 'pre_render_block', 'linciel_theme_catalog_attribute_filter_render', 10, 2 );

/**
 * Supply the store's attribute ID to the native WooCommerce filter block.
 *
 * @param array $block Parsed block.
 * @return array
 */
function linciel_theme_catalog_attribute_filter_data( $block ) {
	if ( 'woocommerce/product-filter-attribute' !== ( $block['blockName'] ?? '' ) || ! function_exists( 'wc_attribute_taxonomy_id_by_name' ) ) {
		return $block;
	}

	$class_name = $block['attrs']['className'] ?? '';
	if ( preg_match( '/(?:^|\\s)catalog-filter-attribute--(size|color|material)(?:\\s|$)/', $class_name, $matches ) ) {
		$block['attrs']['attributeId'] = (int) wc_attribute_taxonomy_id_by_name( $matches[1] );
	}

	return $block;
}
add_filter( 'render_block_data', 'linciel_theme_catalog_attribute_filter_data' );

/**
 * Show selected terms beside each catalog attribute label.
 *
 * WooCommerce renders and updates the native filter controls and their
 * selected states. Read those states for the caption on each page render.
 *
 * @param string $content Rendered attribute filter.
 * @param array  $block   Parsed block.
 * @return string
 */
function linciel_theme_catalog_filter_caption( $content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';
	if ( ! preg_match( '/(?:^|\s)catalog-filter-attribute--(size|color|material)(?:\s|$)/', $class_name ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $content;
	}

	$tags     = new WP_HTML_Tag_Processor( $content );
	$selected = array();
	while ( $tags->next_tag( array( 'tag_name' => 'BUTTON', 'class_name' => 'wc-block-product-filter-chips__item' ) ) ) {
		if ( 'true' === $tags->get_attribute( 'aria-checked' ) ) {
			$label = $tags->get_attribute( 'aria-label' ) ?: $tags->get_attribute( 'title' );
			if ( is_string( $label ) && '' !== $label ) {
				$selected[] = $label;
			}
		}
	}

	if ( empty( $selected ) ) {
		return $content;
	}

	$caption = '<span class="linciel-catalog-filter-caption">' . esc_html( implode( ', ', $selected ) ) . '</span>';
	$summary_end = strpos( $content, '</summary>' );
	return false === $summary_end ? $content : substr_replace( $content, $caption, $summary_end, 0 );
}
add_filter( 'render_block_woocommerce/product-filter-attribute', 'linciel_theme_catalog_filter_caption', 10, 2 );

/**
 * Expose native typography controls on the catalog count and filter blocks.
 *
 * @param array  $args Block registration arguments.
 * @param string $name Block name.
 * @return array
 */
function linciel_theme_catalog_typography_support( $args, $name ) {
	if ( ! in_array( $name, array( 'woocommerce/product-results-count', 'woocommerce/product-filters' ), true ) ) {
		return $args;
	}

	$typography = $args['supports']['typography'] ?? array();
	$args['supports']['typography'] = array_merge(
		(array) $typography,
		array(
			'fontSize'                  => true,
			'lineHeight'                => true,
			'__experimentalFontFamily'  => true,
			'__experimentalFontWeight'  => true,
			'__experimentalFontStyle'   => true,
			'__experimentalLetterSpacing' => true,
		)
	);

	return $args;
}
add_filter( 'register_block_type_args', 'linciel_theme_catalog_typography_support', 10, 2 );

/**
 * Install the editor filter before WooCommerce registers its blocks.
 */
function linciel_theme_catalog_typography_editor_script() {
	$script = get_theme_file_path( '/assets/js/catalog-typography-editor.js' );
	if ( ! is_readable( $script ) ) {
		return;
	}

	$contents = file_get_contents( $script );
	if ( false !== $contents ) {
		wp_add_inline_script( 'wp-blocks', $contents, 'after' );
	}
}
add_action( 'enqueue_block_editor_assets', 'linciel_theme_catalog_typography_editor_script', 0 );

/**
 * Render the shared filter controls as children of Product Filters.
 *
 * A nested pattern otherwise renders outside the parent block's WooCommerce
 * context, leaving its attribute choices empty.
 *
 * @param array $block Parsed block.
 * @return array
 */
function linciel_theme_catalog_filter_controls_context( $block ) {
	if ( 'woocommerce/product-filters' !== ( $block['blockName'] ?? '' ) ) {
		return $block;
	}

	$children = array();
	$content  = array();
	$index    = 0;
	foreach ( $block['innerContent'] as $part ) {
		if ( null !== $part ) {
			$content[] = $part;
			continue;
		}

		$child = $block['innerBlocks'][ $index++ ];
		if ( 'core/pattern' === $child['blockName'] && 'linciel-theme/catalog-filter-controls' === ( $child['attrs']['slug'] ?? '' ) ) {
			$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'linciel-theme/catalog-filter-controls' );
			if ( ! empty( $pattern['content'] ) ) {
				foreach ( parse_blocks( $pattern['content'] ) as $control ) {
					$children[] = $control;
					$content[]  = null;
				}
				continue;
			}
		}

		$children[] = $child;
		$content[]  = null;
	}

	$block['innerBlocks']  = $children;
	$block['innerContent'] = $content;
	return $block;
}
add_filter( 'render_block_data', 'linciel_theme_catalog_filter_controls_context' );
