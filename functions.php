<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( '/inc/helpers.php' );
require_once get_theme_file_path( '/inc/setup.php' );
require_once get_theme_file_path( '/inc/assets.php' );
require_once get_theme_file_path( '/inc/components.php' );
require_once get_theme_file_path( '/inc/courses.php' );
require_once get_theme_file_path( '/inc/enquiry.php' );
require_once get_theme_file_path( '/inc/seo.php' );
require_once get_theme_file_path( '/inc/complete-path.php' );
require_once get_theme_file_path( '/inc/knowledge-library/library.php' );
require_once get_theme_file_path( '/inc/journal/journal.php' );

// No public author pages: they go to the homepage.
add_action( 'template_redirect', function () {
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

// No list of users in the site map.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
