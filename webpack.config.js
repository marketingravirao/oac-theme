/**
 * Build for the Knowledge Library React code: the block editor UI.
 * npm run build → assets/library/build/editor.js (+ .asset.php with the WordPress dependencies).
 */
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: {
		editor: path.resolve( __dirname, 'src/library/editor/index.js' ),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'assets/library/build' ),
	},
};
