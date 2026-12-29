import { store } from '@wordpress/interactivity';

const heroStates = new WeakMap();
const reducedMotionQuery = window.matchMedia
	? window.matchMedia( '(prefers-reduced-motion: reduce)' )
	: null;
const chapterSnapQuery = window.matchMedia
	? window.matchMedia( '(min-width: 740px) and (max-width: 1439px) and (min-height: 501px) and (orientation: landscape) and (prefers-reduced-motion: no-preference), (min-width: 1440px) and (min-height: 592px) and (prefers-reduced-motion: no-preference)' )
	: null;
let frameRequested = false;
let resizeFrameRequested = false;
let chaptersInitialized = false;
let immersiveChapters = [];
let settledChapters = new WeakSet();
let chapterSettleTimer = 0;
let chapterAnimationFrame = 0;
let chapterAnimating = false;

function cancelChapterAnimation() {
	window.cancelAnimationFrame( chapterAnimationFrame );
	chapterAnimationFrame = 0;
	chapterAnimating = false;
}

function refreshSettledChapters() {
	immersiveChapters.forEach( ( chapter ) => {
		const top = chapter.getBoundingClientRect().top;
		if ( top < -window.innerHeight || top > window.innerHeight ) {
			settledChapters.delete( chapter );
		}
	} );
}

function settleNearbyChapter() {
	if ( ! chapterSnapQuery?.matches || chapterAnimating ) {
		return;
	}

	const edge = parseFloat( window.getComputedStyle( document.documentElement ).getPropertyValue( '--md-sys-layout-margin' ) ) || 16;
	const approachRange = Math.min( 140, window.innerHeight * 0.18 );
	const overshootRange = Math.min( 48, window.innerHeight * 0.06 );
	const chapter = immersiveChapters.find( ( candidate ) => {
		const distance = candidate.getBoundingClientRect().top - edge;
		return ! settledChapters.has( candidate ) && distance >= -overshootRange && distance <= approachRange;
	} );
	if ( ! chapter ) {
		return;
	}

	settledChapters.add( chapter );
	const start = window.scrollY;
	const destination = start + chapter.getBoundingClientRect().top - edge;
	const distance = destination - start;
	if ( Math.abs( distance ) < 2 ) {
		return;
	}

	chapterAnimating = true;
	let startedAt;
	const animate = ( now ) => {
		if ( ! chapterSnapQuery.matches ) {
			cancelChapterAnimation();
			return;
		}

		if ( undefined === startedAt ) {
			startedAt = now;
		}
		const progress = Math.min( 1, ( now - startedAt ) / 420 );
		const eased = 1 - ( 1 - progress ) ** 3;
		window.scrollTo( 0, start + distance * eased );
		if ( progress < 1 ) {
			chapterAnimationFrame = window.requestAnimationFrame( animate );
		} else {
			chapterAnimationFrame = 0;
			chapterAnimating = false;
		}
	};
	chapterAnimationFrame = window.requestAnimationFrame( animate );
}

function queueChapterUpdate() {
	if ( ! chapterSnapQuery?.matches || chapterAnimating ) {
		return;
	}

	refreshSettledChapters();
	window.clearTimeout( chapterSettleTimer );
	chapterSettleTimer = window.setTimeout( settleNearbyChapter, 140 );
}

function resetChapterMotion() {
	window.clearTimeout( chapterSettleTimer );
	cancelChapterAnimation();
	settledChapters = new WeakSet();
	queueChapterUpdate();
}

function cancelChapterMotionOnKey( event ) {
	if ( [ 'ArrowUp', 'ArrowDown', 'PageUp', 'PageDown', 'Home', 'End', ' ' ].includes( event.key ) ) {
		cancelChapterAnimation();
	}
}

function initializeImmersiveChapters() {
	if ( chaptersInitialized || ! chapterSnapQuery ) {
		return;
	}

	immersiveChapters = Array.from( document.querySelectorAll( '.homepage-brand-editorial' ) );
	if ( ! immersiveChapters.length ) {
		return;
	}

	document.body.classList.add( 'is-immersive-enhanced' );
	chaptersInitialized = true;
	window.addEventListener( 'scroll', queueChapterUpdate, { passive: true } );
	window.addEventListener( 'resize', resetChapterMotion, { passive: true } );
	window.addEventListener( 'wheel', cancelChapterAnimation, { passive: true } );
	window.addEventListener( 'touchstart', cancelChapterAnimation, { passive: true } );
	window.addEventListener( 'pointerdown', cancelChapterAnimation, { passive: true } );
	window.addEventListener( 'keydown', cancelChapterMotionOnKey );
	chapterSnapQuery.addEventListener( 'change', resetChapterMotion );
	queueChapterUpdate();
}

function syncHeroSlides( hero, heroState ) {
	heroState.slides.forEach( ( slide, index ) => {
		const isActive = index === heroState.activeSlide;
		slide.classList.toggle( 'is-active', isActive );

		if ( isActive ) {
			slide.removeAttribute( 'aria-hidden' );
		} else {
			slide.setAttribute( 'aria-hidden', 'true' );
		}
	} );
}

function updateActiveSlides() {
	document.querySelectorAll( '.editorial-hero-image-gallery' ).forEach( ( hero ) => {
		const heroState = heroStates.get( hero );

		if ( ! heroState ) {
			return;
		}

		const heroTop = hero.getBoundingClientRect().top + window.scrollY;
		const scrollInterval = heroState.scrollInterval;
		const scrolledThroughHero = Math.max( 0, window.scrollY - heroTop );
		// Keep each image active through 95% of its scroll interval.
		const nextSlide = Math.min(
			heroState.slides.length - 1,
			Math.floor( scrolledThroughHero / scrollInterval + 0.05 )
		);

		if ( heroState.activeSlide !== nextSlide ) {
			heroState.activeSlide = nextSlide;
			syncHeroSlides( hero, heroState );
		}
	} );
}

function queueHeroUpdate() {
	if ( frameRequested ) {
		return;
	}

	frameRequested = true;
	window.requestAnimationFrame( () => {
		frameRequested = false;
		updateActiveSlides();
	} );
}

function resizeHeroes() {
	document.querySelectorAll( '.editorial-hero-image-gallery' ).forEach( ( hero ) => {
		const heroState = heroStates.get( hero );

		if ( ! heroState ) {
			return;
		}

		const stageHeight = Math.max( 1, window.innerHeight );
		const usesCompactHeroTiming = Boolean( hero.closest( 'body.home .site-main--home, .site-main--portable, .site-main--editorial' ) );
		heroState.scrollInterval = stageHeight * ( usesCompactHeroTiming ? 0.2 : 1 );
		hero.style.setProperty( '--editorial-hero-image-gallery-stage-height', `${ stageHeight }px` );
		hero.style.setProperty(
			'--editorial-hero-image-gallery-scroll-height',
			`${ stageHeight + heroState.slides.length * heroState.scrollInterval }px`
		);
	} );

	queueHeroUpdate();
}

function queueHeroResize() {
	if ( resizeFrameRequested ) {
		return;
	}

	resizeFrameRequested = true;
	window.requestAnimationFrame( () => {
		resizeFrameRequested = false;
		resizeHeroes();
	} );
}

function initializeHeroes() {
	initializeImmersiveChapters();

	if ( reducedMotionQuery?.matches ) {
		return;
	}

	let initializedHero = false;

	document.querySelectorAll( '.editorial-hero-image-gallery' ).forEach( ( hero ) => {
		if ( heroStates.has( hero ) ) {
			return;
		}

		const stage = hero.querySelector( '.editorial-hero-image-gallery__stage' );
		const slides = Array.from( hero.querySelectorAll( '.editorial-hero-image-gallery__slides .wp-block-image' ) );

		if ( ! stage || slides.length < 2 ) {
			return;
		}

		const heroState = {
			activeSlide: 0,
			slides,
			stage,
		};

		heroStates.set( hero, heroState );
		hero.classList.add( 'is-enhanced' );
		syncHeroSlides( hero, heroState );
		initializedHero = true;
	} );

	if ( initializedHero ) {
		resizeHeroes();
	}
}

function disableHeroEnhancements() {
	document.querySelectorAll( '.editorial-hero-image-gallery' ).forEach( ( hero ) => {
		const heroState = heroStates.get( hero );

		if ( ! heroState ) {
			return;
		}

		hero.classList.remove( 'is-enhanced' );
		hero.style.removeProperty( '--editorial-hero-image-gallery-stage-height' );
		hero.style.removeProperty( '--editorial-hero-image-gallery-scroll-height' );
		heroState.slides.forEach( ( slide ) => {
			slide.classList.remove( 'is-active' );
			slide.removeAttribute( 'aria-hidden' );
		} );
		heroStates.delete( hero );
	} );
}

// Keep the image at least 15% taller than the supporting copy as fonts and content change.
function initializeBrandImageBalance() {
	const copies = document.querySelectorAll( '.homepage-brand-editorial .homepage-brand-editorial__copy' );
	if ( ! copies.length ) {
		return;
	}

	const update = ( copy ) => {
		const section = copy.closest( '.homepage-brand-editorial' );
		if ( section ) {
			section.style.setProperty( '--homepage-brand-editorial-min-image-height', `${ Math.ceil( copy.getBoundingClientRect().height / 0.85 ) }px` );
		}
	};

	if ( 'ResizeObserver' in window ) {
		const observer = new ResizeObserver( ( entries ) => {
			entries.forEach( ( entry ) => update( entry.target ) );
		} );
		copies.forEach( ( copy ) => observer.observe( copy ) );
	} else {
		copies.forEach( update );
		window.addEventListener( 'resize', () => copies.forEach( update ), { passive: true } );
	}
}

// Brand sections can appear on a page without a hero gallery.
if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', () => {
		initializeImmersiveChapters();
		initializeBrandImageBalance();
	}, { once: true } );
} else {
	initializeImmersiveChapters();
	initializeBrandImageBalance();
}

if ( reducedMotionQuery ) {
	reducedMotionQuery.addEventListener( 'change', ( event ) => {
		if ( event.matches ) {
			disableHeroEnhancements();
			return;
		}

		initializeHeroes();
	} );
}

store( 'linciel/editorial-hero-image-gallery', {
	callbacks: {
		initialize: initializeHeroes,
	},
	actions: {
		queueUpdate: queueHeroUpdate,
		resizeHeroes: queueHeroResize,
	},
} );
