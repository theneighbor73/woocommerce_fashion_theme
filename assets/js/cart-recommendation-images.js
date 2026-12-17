/**
 * Use portrait product images when the empty Cart recommendations receive
 * WooCommerce's square catalog thumbnails after a client-side Cart update.
 *
 * @package Alice
 */

const recommendationSelector = '.site-main--cart .wp-block-product-new';
const squareIntermediateImage = /-(\d+)x(\d+)(?=\.[^./]+$)/;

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
	image.sizes = '(max-width: 699px) 50vw, 25vw';
	image.width = 600;
	image.height = 800;
	image.src = url.href;
}

function updateCartRecommendationImages( root ) {
	const recommendation = root instanceof Element
		? root.matches( recommendationSelector )
			? root
			: root.closest( recommendationSelector ) || root.querySelector( recommendationSelector )
		: root.querySelector?.( recommendationSelector );

	if ( ! recommendation ) {
		return;
	}

	if ( root instanceof HTMLImageElement ) {
		useUncroppedImage( root );
		return;
	}

	recommendation.querySelectorAll( 'img' ).forEach( useUncroppedImage );
}

updateCartRecommendationImages( document );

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
