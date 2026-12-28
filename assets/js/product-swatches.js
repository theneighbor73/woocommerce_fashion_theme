import { getContext, store } from '@wordpress/interactivity';

store( 'linciel-theme/product-swatches', {
	state: {
		get selectedLabel() {
			const caption = getContext();
			const selector = getContext( 'woocommerce/add-to-cart-with-options' );
			const option = selector?.variationAttributeOptions?.find(
				( item ) => item.value === selector.selectedValue
			);
			return option?.label || caption.placeholder;
		},
	},
} );
