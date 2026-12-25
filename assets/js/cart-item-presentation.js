/**
 * Match responsive Cart images and mark titles that overflow their two-line space.
 * The full product name remains in the native link for assistive technology.
 *
 * @package Alice
 */

const titleSelector =
	'.site-main--cart .wp-block-woocommerce-cart .wc-block-cart-items__row .wc-block-components-product-name';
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
		const usesTwoLines = window.matchMedia( '(max-width: 1359px)' ).matches;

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
	attributeFilter: [ 'sizes', 'srcset' ],
	childList: true,
	characterData: true,
	subtree: true,
} );

window.addEventListener( 'resize', queueCartItems );
queueCartItems();
