const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: {
		theme: './assets/js/theme/index.js',
		'display-settings': './assets/js/display-settings/index.js',
		'editor-ui': './assets/js/editor/index.js',
		'navigation-overlay': './assets/js/navigation-overlay/index.js',
		styles: './assets/sass/styles.scss',
		editor: './assets/sass/editor-styles.scss',
		admin: './assets/sass/admin.scss',
		'gravity-forms': './assets/sass/plugins/gravity-forms.scss',
		woocommerce: './assets/sass/plugins/woocommerce.scss',
	},
};
