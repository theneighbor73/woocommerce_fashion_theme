/**
 * Hide shared Global Styles variations from the regular post editor's local Styles panel.
 *
 * @package Linciel
 */
( function ( wp ) {
	'use strict';

	if ( ! wp || ! wp.blocks || ! wp.domReady ) {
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
	};

	wp.domReady( function () {
		Object.keys( styles ).forEach( function ( blockName ) {
			styles[ blockName ].forEach( function ( styleName ) {
				wp.blocks.unregisterBlockStyle( blockName, styleName );
			} );
		} );
	} );
} )( window.wp );
