<?php
/**
 * Knowledge Library module: the library_article post type, its taxonomies, blocks,
 * templates (archive-library_article.php, single-library_article.php) and assets.
 */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/content-model.php';
require_once __DIR__ . '/access.php';
require_once __DIR__ . '/render.php';
require_once __DIR__ . '/article.php';
require_once __DIR__ . '/blocks.php';
require_once __DIR__ . '/seo.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/cli.php';
}

function oac_library_assets() {
	$home = is_post_type_archive( OAC_LIBRARY_TYPE );
	if ( ! $home && ! is_singular( OAC_LIBRARY_TYPE ) ) {
		return;
	}
	$css = '/assets/css/pages/library.css';
	wp_enqueue_style( 'oac-library', get_theme_file_uri( $css ), array( 'oac-theme' ), oac_asset_version( $css ) );
	if ( $home ) {
		$asset_file = get_theme_file_path( '/assets/library/build/catalogue.asset.php' );
		if ( is_readable( $asset_file ) ) {
			$asset = require $asset_file;
			wp_enqueue_script( 'oac-library-catalogue', get_theme_file_uri( '/assets/library/build/catalogue.js' ), $asset['dependencies'], $asset['version'], true );
		}
		return;
	}
	$js = '/assets/js/library.js';
	wp_enqueue_script( 'oac-library', get_theme_file_uri( $js ), array(), oac_asset_version( $js ), true );
	wp_script_add_data( 'oac-library', 'strategy', 'defer' );
}
add_action( 'wp_enqueue_scripts', 'oac_library_assets', 20 );
