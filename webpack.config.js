const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: {
		theme: './assets/js/theme/index.js',
		styles: './assets/sass/styles.scss',
		editor: './assets/sass/editor-styles.scss',
	},
};
