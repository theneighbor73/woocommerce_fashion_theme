/**
 * Match responsive Cart images and mark Cart and Mini-Cart titles that overflow.
 * The full product name remains in the native link for assistive technology.
 *
 * @package Linciel
 */

const titleSelector =
	'.site-main--cart .wp-block-woocommerce-cart .wc-block-cart-items__row .wc-block-components-product-name, .wc-block-mini-cart__drawer .wc-block-cart-items__row .wc-block-components-product-name:not([hidden])';
const imageSelector =
	'.site-main--cart .wp-block-woocommerce-cart .wc-block-cart-items__row .wc-block-cart-item__image img';
const imageSizes = '(max-width: 374px) 80px, (max-width: 1359px) 104px, 80px';
const observedTitles = new WeakSet();
let updateQueued = false;

const resizeObserver = new ResizeObserver( queueCartItems );

function updateCartItems() {
	updateQueued = false;

	document.querySelectorAll( imageSelector ).forEach( ( image ) => {
		if ( image.srcset && image.sizes !== imageSizes ) {
			image.sizes = imageSizes;
		}
	} );

	document.querySelectorAll( titleSelector ).forEach( ( title ) => {
		if ( ! observedTitles.has( title ) ) {
			resizeObserver.observe( title );
			observedTitles.add( title );
		}

		const metadata = title.closest( '.wc-block-cart-item__wrap' )
			?.querySelector( '.wc-block-components-product-metadata' );
		const hasMetadata = metadata && metadata.textContent.trim();
		const usesTwoLines =
			title.closest( '.wc-block-mini-cart__drawer' ) ||
			window.matchMedia( '(max-width: 1359px)' ).matches;

		title.classList.toggle( 'has-product-metadata', Boolean( hasMetadata ) );

		title.classList.toggle(
			'is-truncated',
			Boolean( usesTwoLines && ! hasMetadata && title.scrollHeight > title.clientHeight + 1 )
		);
	} );
}

function queueCartItems() {
	if ( updateQueued ) {
		return;
	}

	updateQueued = true;
	window.requestAnimationFrame( updateCartItems );
}

new MutationObserver( queueCartItems ).observe( document.body, {
	attributes: true,
	attributeFilter: [ 'hidden', 'sizes', 'srcset' ],
	childList: true,
	characterData: true,
	subtree: true,
} );

window.addEventListener( 'resize', queueCartItems );
queueCartItems();
