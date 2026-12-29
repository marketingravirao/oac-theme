<?php
/**
 * SEO title and SEO description for Pages (with the homepage) and Courses.
 * An empty SEO title keeps the usual page title; an empty SEO description prints no meta tag.
 * Library articles and Journal posts have their own fields (lib_seo_*, jr_*).
 */
defined( 'ABSPATH' ) || exit;

function oac_seo_post_types() {
	return array( 'page', 'course' );
}

function oac_seo_box() {
	add_meta_box( 'oac-seo', 'SEO', 'oac_seo_box_html', oac_seo_post_types(), 'normal', 'low' );
}
add_action( 'add_meta_boxes', 'oac_seo_box' );

function oac_seo_box_html( $post ) {
	wp_nonce_field( 'oac_seo', 'oac_seo_nonce' );
	$fields = array(
		'oac_seo_title' => array( 'SEO title', 'The <title> for search engines and the browser tab. Empty: the page name, as now.' ),
		'oac_seo_description' => array( 'SEO description', 'The meta description for search engines. Empty: no description.' ),
	);
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p><label for="' . esc_attr( $key ) . '"><b>' . esc_html( $field[0] ) . '</b></label><br>';
		if ( 'oac_seo_description' === $key ) {
			echo '<textarea class="widefat" rows="3" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input class="widefat" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '<small>' . esc_html( $field[1] ) . '</small></p>';
	}
}

function oac_seo_save( $post_id ) {
	if ( ! isset( $_POST['oac_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['oac_seo_nonce'] ), 'oac_seo' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id )
		|| ! in_array( get_post_type( $post_id ), oac_seo_post_types(), true ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'oac_seo_title', 'oac_seo_description' ) as $key ) {
		$value = isset( $_POST[ $key ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) : '';
		'' === $value ? delete_post_meta( $post_id, $key ) : update_post_meta( $post_id, $key, wp_slash( $value ) );
	}
}
add_action( 'save_post', 'oac_seo_save' );

/** The page or course being shown, or 0 (account views have their own titles). */
function oac_seo_current_id() {
	if ( get_query_var( 'oac_account_view' ) || ! is_singular( oac_seo_post_types() ) ) {
		return 0;
	}
	return (int) get_queried_object_id();
}

function oac_seo_document_title( $title ) {
	$id = oac_seo_current_id();
	$seo = $id ? trim( (string) get_post_meta( $id, 'oac_seo_title', true ) ) : '';
	return '' !== $seo ? $seo : $title;
}
add_filter( 'pre_get_document_title', 'oac_seo_document_title', 20 );

function oac_seo_head() {
	$id = oac_seo_current_id();
	$description = $id ? trim( (string) get_post_meta( $id, 'oac_seo_description', true ) ) : '';
	if ( '' !== $description ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	}
}
add_action( 'wp_head', 'oac_seo_head', 5 );
