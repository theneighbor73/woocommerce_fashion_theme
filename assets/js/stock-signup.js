import { getContext, store } from '@wordpress/interactivity';

// Match WooCommerce's attribute labels to their submitted attribute keys.
const normalizeAttribute = ( name ) => name.replace( /^attribute_(pa_)?/, '' ).replace( /-/g, ' ' ).toLowerCase();

store( 'alice-theme/stock-signup', {
	state: {
		get disableNotify() {
			return ! getContext( 'alice-theme/stock-signup' ).emailHasAt;
		},
		get variationId() {
			return getContext( 'woocommerce/products' )?.variationId || '';
		},
		get hideForm() {
			const id = getContext( 'woocommerce/products' )?.variationId;
			return ! getContext( 'alice-theme/stock-signup' ).eligibleIds.includes( Number( id ) );
		},
		get attributeValue() {
			const context = getContext( 'alice-theme/stock-signup' );
			return context.selectedAttributes.find(
				( item ) => normalizeAttribute( item.attribute ) === normalizeAttribute( context.attributeName )
			)?.value || '';
		},
	},
	actions: {
		updateEmail( event ) {
			getContext( 'alice-theme/stock-signup' ).emailHasAt = event.target.value.includes( '@' );
		},
	},
	callbacks: {
		syncAttributes() {
			const selection = getContext( 'woocommerce/add-to-cart-with-options' );
			getContext( 'alice-theme/stock-signup' ).selectedAttributes =
				( selection?.selectedAttributes || [] ).map( ( item ) => ( { ...item } ) );
		},
	},
} );
