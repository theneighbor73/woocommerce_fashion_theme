/**
 * Distinguish touch scrolling from taps on large content cards.
 *
 * @package Linciel
 */

const cardSelector = [
	'.linciel-scroll-card',
	'.linciel-scroll-card-list > *',
	'.site-main--cart .wp-block-product-new .wc-block-grid__products > *',
].join( ', ' );
const scrollThreshold = 8;

let activeTouch = null;

// WooCommerce may focus a new product programmatically after touch pagination.
// Keep the focus ring for keyboard navigation, without moving or clearing focus.
const markPointerInput = () => {
	document.documentElement.dataset.lincielCardInput = 'pointer';
};
document.addEventListener( 'pointerdown', markPointerInput, { capture: true, passive: true } );
document.addEventListener( 'touchstart', markPointerInput, { capture: true, passive: true } );
document.addEventListener( 'keydown', ( event ) => {
	if ( ! event.metaKey && ! event.altKey && ! event.ctrlKey ) {
		document.documentElement.dataset.lincielCardInput = 'keyboard';
	}
}, { capture: true } );

function findCardAtPoint( x, y ) {
	const element = document.elementFromPoint( x, y );

	return element instanceof Element ? element.closest( cardSelector ) : null;
}

function findTouch( touchList, identifier ) {
	if ( undefined === identifier ) {
		return null;
	}

	for ( let index = 0; index < touchList.length; index++ ) {
		if ( touchList[ index ].identifier === identifier ) {
			return touchList[ index ];
		}
	}

	return null;
}

function clearTouchState() {
	if ( ! activeTouch ) {
		return;
	}

	activeTouch.pressedCard?.classList.remove( 'is-touch-pressed' );
	activeTouch.hoverCard?.classList.remove( 'is-touch-scroll-hover' );
	activeTouch = null;
}

function updateScrollHover() {
	if ( ! activeTouch?.hasScrolled ) {
		return;
	}

	const card = findCardAtPoint( activeTouch.x, activeTouch.y );

	if ( card === activeTouch.hoverCard ) {
		return;
	}

	activeTouch.hoverCard?.classList.remove( 'is-touch-scroll-hover' );
	activeTouch.hoverCard = card;
	activeTouch.hoverCard?.classList.add( 'is-touch-scroll-hover' );
}

document.addEventListener(
	'touchstart',
	( event ) => {
		if ( activeTouch || event.touches.length !== 1 ) {
			clearTouchState();
			return;
		}

		if (
			event.target instanceof Element &&
			event.target.closest( 'button, input, select, textarea, [role="button"], .wp-block-button' )
		) {
			return;
		}

		const touch = event.changedTouches[ 0 ];
		const card = findCardAtPoint( touch.clientX, touch.clientY );

		if ( ! card ) {
			return;
		}

		activeTouch = {
			identifier: touch.identifier,
			startX: touch.clientX,
			startY: touch.clientY,
			x: touch.clientX,
			y: touch.clientY,
			pressedCard: card,
			hoverCard: null,
			hasScrolled: false,
		};
		card.classList.add( 'is-touch-pressed' );
	},
	{ passive: true }
);

document.addEventListener(
	'touchmove',
	( event ) => {
		if ( ! activeTouch ) {
			return;
		}

		const touch = findTouch( event.touches, activeTouch.identifier );

		if ( ! touch ) {
			return;
		}

		activeTouch.x = touch.clientX;
		activeTouch.y = touch.clientY;

		if ( ! activeTouch.hasScrolled ) {
			const distance = Math.hypot(
				touch.clientX - activeTouch.startX,
				touch.clientY - activeTouch.startY
			);

			if ( distance < scrollThreshold ) {
				return;
			}

			activeTouch.hasScrolled = true;
			activeTouch.pressedCard?.classList.remove( 'is-touch-pressed' );
		}

		updateScrollHover();
	},
	{ passive: true }
);

document.addEventListener(
	'touchend',
	( event ) => {
		if ( findTouch( event.changedTouches, activeTouch?.identifier ) ) {
			clearTouchState();
		}
	},
	{ passive: true }
);

document.addEventListener( 'touchcancel', clearTouchState, { passive: true } );
document.addEventListener( 'scroll', updateScrollHover, { capture: true, passive: true } );
