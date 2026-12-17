<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function oac_asset_version( $relative_path ) {
	$file_path = get_theme_file_path( $relative_path );

	// Deployments can preserve timestamps even when stylesheet contents change.
	if ( '.css' === substr( $relative_path, -4 ) && is_readable( $file_path ) ) {
		$hash = hash_file( 'sha256', $file_path );
		if ( false !== $hash ) {
			return substr( $hash, 0, 16 );
		}
	}

	return file_exists( $file_path ) ? (string) filemtime( $file_path ) : wp_get_theme()->get( 'Version' );
}

function oac_upload_url( $relative_path ) {
	$uploads = wp_get_upload_dir();

	return trailingslashit( $uploads['baseurl'] ) . ltrim( $relative_path, '/' );
}
