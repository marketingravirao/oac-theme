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
require_once __DIR__ . '/pages.php';
require_once __DIR__ . '/article.php';
require_once __DIR__ . '/blocks.php';
require_once __DIR__ . '/seo.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/cli.php';
}

function oac_library_assets() {
	$home = is_post_type_archive( OAC_LIBRARY_TYPE );
	if ( $home || oac_library_is_rubric() ) {
		// The Library home and the rubric pages: the design's markup, styled under .lx-page.
		$css = '/assets/css/pages/library-home.css';
		wp_enqueue_style( 'oac-mockup-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Hanken+Grotesk:wght@400;500;600;700&family=Noto+Serif+Devanagari:wght@400;500;600&display=swap', array(), null );
		wp_enqueue_style( 'oac-library-home', get_theme_file_uri( $css ), array( 'oac-theme' ), oac_asset_version( $css ) );
		if ( $home ) {
			$js = '/assets/js/library-home.js';
			wp_enqueue_script( 'oac-library-home', get_theme_file_uri( $js ), array(), oac_asset_version( $js ), true );
			wp_script_add_data( 'oac-library-home', 'strategy', 'defer' );
		}
		return;
	}
	if ( ! is_singular( OAC_LIBRARY_TYPE ) ) {
		return;
	}
	$css = '/assets/css/pages/library.css';
	wp_enqueue_style( 'oac-library', get_theme_file_uri( $css ), array( 'oac-theme' ), oac_asset_version( $css ) );
	$js = '/assets/js/library.js';
	wp_enqueue_script( 'oac-library', get_theme_file_uri( $js ), array(), oac_asset_version( $js ), true );
	wp_script_add_data( 'oac-library', 'strategy', 'defer' );
}
add_action( 'wp_enqueue_scripts', 'oac_library_assets', 20 );
