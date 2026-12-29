/* Enable the same native typography controls as the server registration. */
(function () {
	'use strict';

	wp.hooks.addFilter(
		'blocks.registerBlockType',
		'linciel-theme/catalog-typography',
		function (settings, name) {
			if (!['woocommerce/product-results-count', 'woocommerce/product-filters'].includes(name)) {
				return settings;
			}

			return {
				...settings,
				attributes: { ...settings.attributes },
				supports: {
					...settings.supports,
					typography: {
						...settings.supports?.typography,
						fontSize: true,
						lineHeight: true,
						__experimentalFontFamily: true,
						__experimentalFontWeight: true,
						__experimentalFontStyle: true,
						__experimentalLetterSpacing: true,
					},
				},
			};
		}
	);
}());
