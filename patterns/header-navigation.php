<?php
/**
 * Title: Header Navigation
 * Slug: alice-theme/header-navigation
 * Categories: header
 * Description: Automatic product categories followed by the Header Navigation Menu.
 * Inserter: no
 * Text Domain: alice-theme
 */
?>
<!-- wp:group {"className":"site-header__navigation-sources","layout":{"type":"default"}} -->
<div class="wp-block-group site-header__navigation-sources">
	<!-- wp:woocommerce/product-categories {"hasCount":false,"showChildrenOnly":true,"className":"site-header__automatic-categories"} /-->
	<!-- wp:navigation {"className":"site-header__merchant-navigation","metadata":{"name":"Header Navigation Menu","ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"overlayMenu":"never","showSubmenuIcon":false,"submenuVisibility":"hover"} /-->
</div>
<!-- /wp:group -->
