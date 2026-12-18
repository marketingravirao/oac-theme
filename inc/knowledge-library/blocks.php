<?php
/**
 * Knowledge Library blocks (React editor UI in src/library, PHP render templates in blocks/*).
 */
defined( 'ABSPATH' ) || exit;

function oac_library_register_blocks() {
	$asset_file = get_theme_file_path( '/assets/library/build/editor.asset.php' );
	if ( is_readable( $asset_file ) ) {
		$asset = require $asset_file;
		wp_register_script( 'oac-library-editor', get_theme_file_uri( '/assets/library/build/editor.js' ), $asset['dependencies'], $asset['version'], true );
		wp_register_style( 'oac-library-editor', get_theme_file_uri( '/assets/library/build/editor.css' ), array(), $asset['version'] );
	}
	foreach ( glob( __DIR__ . '/blocks/*/block.json' ) as $block_json ) {
		register_block_type( dirname( $block_json ) );
	}
}
add_action( 'init', 'oac_library_register_blocks' );

function oac_library_block_category( $categories, $context ) {
	if ( isset( $context->post ) && OAC_LIBRARY_TYPE === $context->post->post_type ) {
		array_unshift( $categories, array( 'slug' => 'oac-library', 'title' => 'Knowledge Library' ) );
	} else {
		$categories[] = array( 'slug' => 'oac-library', 'title' => 'Knowledge Library' );
	}
	return $categories;
}
add_filter( 'block_categories_all', 'oac_library_block_category', 10, 2 );

/** Library blocks only in Library articles; Library articles keep to text, list and Library blocks. */
function oac_library_allowed_blocks( $allowed, $context ) {
	if ( empty( $context->post ) ) {
		return $allowed;
	}
	$ours = array_map( static function ( $file ) {
		return 'oac-library/' . basename( dirname( $file ) );
	}, glob( __DIR__ . '/blocks/*/block.json' ) );
	if ( OAC_LIBRARY_TYPE === $context->post->post_type ) {
		return array_merge( $ours, array( 'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/quote' ) );
	}
	if ( true === $allowed ) {
		$allowed = array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() );
	}
	return is_array( $allowed ) ? array_values( array_diff( $allowed, $ours ) ) : $allowed;
}
add_filter( 'allowed_block_types_all', 'oac_library_allowed_blocks', 10, 2 );

/** The sidebar panel (article settings) loads with the block editor of Library articles. */
function oac_library_editor_assets() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || OAC_LIBRARY_TYPE !== $screen->post_type || ! wp_script_is( 'oac-library-editor', 'registered' ) ) {
		return;
	}
	wp_enqueue_script( 'oac-library-editor' );
	wp_enqueue_style( 'oac-library-editor' );
	wp_add_inline_script( 'oac-library-editor', 'window.oacLibraryEditor=' . wp_json_encode( array(
		'courses' => array_map( static function ( $c ) {
			return $c[1];
		}, oac_library_seed_courses() ),
	) ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'oac_library_editor_assets' );
