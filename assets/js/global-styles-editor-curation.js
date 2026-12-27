/**
 * Keep shared Global Styles variations out of local content editing panels.
 *
 * @package Linciel
 */
( function ( wp, settings ) {
	'use strict';

	if ( ! wp || ! wp.blocks || ! wp.data || ! wp.domReady ) {
		return;
	}

	var styles = {
		'core/post-title': [
			'alice-theme-card-title',
			'alice-theme-page-title',
			'alice-theme-search-title',
			'alice-theme-editorial-title',
		],
		'core/navigation': [ 'alice-theme-header-navigation' ],
		'core/group': [ 'alice-theme-section-spacing', 'alice-theme-page-margins' ],
		'core/paragraph': [ 'alice-theme-supporting-copy', 'alice-theme-eyebrow' ],
		'woocommerce/product-price': [ 'alice-theme-card-price', 'alice-theme-detail-price' ],
	};
	var originalStyles = {};
	var isCurated = false;
	var isSiteEditor = settings && settings.siteEditor;

	function captureRegisteredStyles() {
		Object.keys( styles ).forEach( function ( blockName ) {
			var blockType = wp.blocks.getBlockType( blockName );
			var registered = blockType && Array.isArray( blockType.styles ) ? blockType.styles : [];

			originalStyles[ blockName ] = {};
			styles[ blockName ].forEach( function ( styleName ) {
				registered.some( function ( style ) {
					if ( style.name !== styleName ) {
						return false;
					}

					originalStyles[ blockName ][ styleName ] = Object.assign( {}, style );
					return true;
				} );
			} );
		} );
	}

	function isTemplateOrPatternEditor() {
		if ( ! settings || ! settings.siteEditor ) {
			return false;
		}

		var params = new URLSearchParams( window.location.search );
		var entityRoute = params.get( 'p' ) || '';

		return /^\/wp_(?:template|template_part|block)\//.test( entityRoute );
	}

	function updateStyleVisibility() {
		var shouldCurate = ! isSiteEditor || isTemplateOrPatternEditor();
		if ( shouldCurate === isCurated ) {
			return;
		}

		Object.keys( styles ).forEach( function ( blockName ) {
			styles[ blockName ].forEach( function ( styleName ) {
				if ( shouldCurate ) {
					wp.blocks.unregisterBlockStyle( blockName, styleName );
					return;
				}

				var style = originalStyles[ blockName ] && originalStyles[ blockName ][ styleName ];
				if ( style ) {
					wp.blocks.registerBlockStyle( blockName, style );
				}
			} );
		} );

		isCurated = shouldCurate;
	}

	wp.domReady( function () {
		captureRegisteredStyles();
		updateStyleVisibility();

		if ( isSiteEditor ) {
			wp.data.subscribe( updateStyleVisibility );
			window.addEventListener( 'popstate', updateStyleVisibility );
		}
	} );
} )( window.wp, window.aliceThemeGlobalStylesCuration );
