const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const CopyWebpackPlugin = require( 'copy-webpack-plugin' );

module.exports = {
	...defaultConfig,
	entry: {
		index:  [ './src/index.js', './src/index.scss' ],
		editor: [ './src/editor.js', './src/editor.scss' ],
	},
	plugins: [
		...defaultConfig.plugins,
		new CopyWebpackPlugin( {
			patterns: [
				{
					from: 'src/js/lightbox.js',
					to: 'js/lightbox.js',
				},
			],
		} ),
	],
};
