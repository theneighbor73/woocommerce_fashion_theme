/**
 * Hide shared Global Styles variation choices from local editing panels.
 *
 * @package Linciel
 */
( function ( wp, settings ) {
	'use strict';

	if ( ! wp || ! wp.data || ! wp.domReady || ! document.currentScript ) {
		return;
	}

	var hiddenClass = 'linciel-local-global-style-variations-hidden';
	var isSiteEditor = settings && settings.siteEditor;
	var scriptUrl = new URL( document.currentScript.src, window.location.href );
	var stylesheetUrl = new URL( '../css/global-styles-editor-curation.css', scriptUrl );
	stylesheetUrl.search = scriptUrl.search;

	function loadCurationStyles() {
		if ( document.getElementById( 'linciel-global-styles-editor-curation-css' ) ) {
			return;
		}

		var stylesheet = document.createElement( 'link' );
		stylesheet.id = 'linciel-global-styles-editor-curation-css';
		stylesheet.rel = 'stylesheet';
		stylesheet.href = stylesheetUrl.toString();
		document.head.appendChild( stylesheet );
	}

	function isTemplateOrPatternEditor() {
		if ( ! isSiteEditor ) {
			return false;
		}

		var params = new URLSearchParams( window.location.search );
		var entityRoute = params.get( 'p' ) || '';

		return /^\/wp_(?:template|template_part|block)\//.test( entityRoute );
	}

	function updateStyleVisibility() {
		var shouldHideLocalStyles = ! isSiteEditor || isTemplateOrPatternEditor();
		document.body.classList.toggle( hiddenClass, shouldHideLocalStyles );
	}

	loadCurationStyles();

	wp.domReady( function () {
		updateStyleVisibility();

		if ( isSiteEditor ) {
			wp.data.subscribe( updateStyleVisibility );
			window.addEventListener( 'popstate', updateStyleVisibility );
		}
	} );
} )( window.wp, window.lincielThemeGlobalStylesCuration );
