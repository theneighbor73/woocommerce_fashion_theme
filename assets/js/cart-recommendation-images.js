/**
 * Use portrait product images when the empty Cart recommendations receive
 * WooCommerce's square catalog thumbnails after a client-side Cart update.
 *
 * @package Linciel
 */

const recommendationSelector = '.site-main--cart .wp-block-product-new';
const squareIntermediateImage = /-(\d+)x(\d+)(?=\.[^./]+$)/;
const productCardPreviewNamespace = 'linciel-product-card';

function getRecommendation( root ) {
	return root instanceof Element
		? root.matches( recommendationSelector )
			? root
			: root.closest( recommendationSelector ) || root.querySelector( recommendationSelector )
		: root.querySelector?.( recommendationSelector );
}

function useUncroppedImage( image ) {
	if ( ! image.matches( '.attachment-woocommerce_thumbnail' ) ) {
		return;
	}

	const source = image.getAttribute( 'src' );
	if ( ! source ) {
		return;
	}

	const url = new URL( source, window.location.href );
	const match = url.pathname.match( squareIntermediateImage );
	if ( ! match || match[ 1 ] !== match[ 2 ] ) {
		return;
	}

	const originalUrl = new URL( url.href );
	originalUrl.pathname = originalUrl.pathname.replace( squareIntermediateImage, '' );
	url.pathname = url.pathname.replace( squareIntermediateImage, '-600x800' );
	const removeFallback = () => image.removeEventListener( 'error', useOriginalImage );
	const useOriginalImage = () => {
		removeFallback();
		image.removeAttribute( 'srcset' );
		image.removeAttribute( 'sizes' );
		image.removeAttribute( 'width' );
		image.removeAttribute( 'height' );
		image.src = originalUrl.href;
	};
	const clearFallback = () => removeFallback();
	image.addEventListener( 'error', useOriginalImage, { once: true } );
	image.addEventListener( 'load', clearFallback, { once: true } );
	image.srcset = `${ url.href } 600w`;
	image.sizes = '(max-width: 839px) 50vw, 25vw';
	image.width = 600;
	image.height = 800;
	image.src = url.href;
}

function updateCartRecommendationImages( root ) {
	const recommendation = getRecommendation( root );

	if ( ! recommendation ) {
		return;
	}

	if ( root instanceof HTMLImageElement ) {
		useUncroppedImage( root );
		return;
	}

	recommendation.querySelectorAll( 'img' ).forEach( useUncroppedImage );
}

async function updateCartRecommendationColorPreviews( root ) {
	const recommendation = getRecommendation( root );
	if ( ! recommendation ) {
		return;
	}

	const cards = [ ...recommendation.querySelectorAll( '.wc-block-grid__product' ) ].filter( ( card ) => ! card.querySelector( '.linciel-product-card__alternate, .linciel-product-card__swatches' ) && ! card.dataset.lincielPreviewRequested );
	const productIds = cards.map( ( card ) => {
		const addToCart = card.querySelector( '.wc-block-grid__product-add-to-cart [data-product_id]' );
		const productId = Number( addToCart?.dataset.product_id );
		if ( productId ) {
			card.dataset.lincielPreviewRequested = 'true';
		}
		return productId;
	} ).filter( Boolean );

	if ( ! productIds.length ) {
		return;
	}

	const endpoint = new URL( '/wp-json/wc/store/v1/products', window.location.origin );
	endpoint.searchParams.set( 'include', productIds.join( ',' ) );
	endpoint.searchParams.set( 'per_page', String( productIds.length ) );

	try {
		const response = await fetch( endpoint, { credentials: 'same-origin' } );
		if ( ! response.ok ) {
			return;
		}

		const products = await response.json();
		const productsById = new Map( products.map( ( product ) => [ product.id, product ] ) );
		cards.forEach( ( card ) => {
			const addToCart = card.querySelector( '.wc-block-grid__product-add-to-cart [data-product_id]' );
			const product = productsById.get( Number( addToCart?.dataset.product_id ) );
			const markup = product?.extensions?.[ productCardPreviewNamespace ]?.preview_markup;
			const image = card.querySelector( '.wc-block-grid__product-image' );
			if ( ! markup || ! image || ! card.isConnected ) {
				return;
			}

			const template = document.createElement( 'template' );
			template.innerHTML = markup;
			image.append( template.content );
		} );
	} catch {
		cards.forEach( ( card ) => {
			delete card.dataset.lincielPreviewRequested;
		} );
	}
}

updateCartRecommendationImages( document );
updateCartRecommendationColorPreviews( document );

const observer = new MutationObserver( ( mutations ) => {
	mutations.forEach( ( mutation ) => {
		if ( mutation.type === 'attributes' ) {
			const target = mutation.target;
			if ( target instanceof HTMLImageElement ) {
				const recommendation = target.closest( recommendationSelector );
				if ( recommendation ) {
					useUncroppedImage( target );
				}
			}
			return;
		}

		mutation.addedNodes.forEach( ( node ) => {
			if ( node instanceof Element ) {
				updateCartRecommendationImages( node );
				updateCartRecommendationColorPreviews( node );
			}
		} );
	} );
} );

observer.observe( document.body, {
	attributes: true,
	attributeFilter: [ 'src', 'srcset' ],
	childList: true,
	subtree: true,
} );
