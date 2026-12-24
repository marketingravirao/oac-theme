<?php
/**
 * Knowledge Library access: an article is open when it is free, or when the signed-in student
 * has an active course among the article's courses (checked here, on the server). Editors see all.
 */
defined( 'ABSPATH' ) || exit;

/** Level (1–4) of each library_course term, keyed by term slug. */
function oac_library_course_levels() {
	static $levels = null;
	if ( null !== $levels ) {
		return $levels;
	}
	$levels = array();
	$terms = get_terms( array( 'taxonomy' => 'library_course', 'hide_empty' => false ) );
	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		$levels[ $term->slug ] = (int) get_term_meta( $term->term_id, 'lib_level', true );
	}
	return $levels;
}

/** The article's course terms, in the order given. */
function oac_library_courses_of( $post ) {
	$terms = wp_get_object_terms( get_post( $post )->ID, 'library_course', array( 'orderby' => 'term_order' ) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/** Levels of the article's courses, e.g. array( 2 ). */
function oac_library_levels_of( $post ) {
	$map = oac_library_course_levels();
	$levels = array();
	foreach ( oac_library_courses_of( $post ) as $term ) {
		if ( ! empty( $map[ $term->slug ] ) ) {
			$levels[] = $map[ $term->slug ];
		}
	}
	return array_values( array_unique( $levels ) );
}

/**
 * Levels the signed-in student owns (active, unexpired access), from oac-commerce.
 * Course posts are matched to levels through their slug.
 */
function oac_library_student_levels() {
	static $levels = null;
	if ( null !== $levels ) {
		return $levels;
	}
	$levels = array();
	if ( ! is_user_logged_in() || ! class_exists( '\OAC\Commerce\Account' ) || ! class_exists( '\OAC\Commerce\Mappings' ) ) {
		return $levels;
	}
	$by_slug = array();
	foreach ( oac_library_seed_courses() as $level => $course ) {
		$by_slug[ $course[0] ] = $level;
	}
	$keys = array();
	foreach ( \OAC\Commerce\Mappings::all() as $key => $row ) {
		$post_id = (int) ( $row['post'] ?? 0 );
		$slug = $post_id ? oac_study_slug( $post_id ) : '';
		if ( $slug && isset( $by_slug[ $slug ] ) ) {
			$keys[ $key ] = $by_slug[ $slug ];
		}
	}
	if ( ! $keys ) {
		return $levels;
	}
	foreach ( \OAC\Commerce\Account::course_states( array_keys( $keys ) ) as $key => $state ) {
		if ( 'owned' === $state && isset( $keys[ $key ] ) ) {
			$levels[] = $keys[ $key ];
		}
	}
	sort( $levels );
	return $levels = array_values( array_unique( $levels ) );
}

function oac_library_is_free( $post ) {
	return 'free' === get_post_meta( get_post( $post )->ID, 'lib_access', true );
}

/** True when one of the article's levels is among the student's. */
function oac_library_in_my_courses( $post ) {
	return (bool) array_intersect( oac_library_levels_of( $post ), oac_library_student_levels() );
}

function oac_library_can_read( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return false;
	}
	return oac_library_is_free( $post ) || current_user_can( 'edit_post', $post->ID ) || oac_library_in_my_courses( $post );
}

/**
 * The REST API (/wp-json/wp/v2/library_article) must not hand out what the article page withholds:
 * for a reader without access, the article text is removed. Title, excerpt and card fields stay,
 * as on the Library home. Editors (and the block editor) still get everything.
 */
function oac_library_rest_guard( $response, $post ) {
	if ( oac_library_can_read( $post ) ) {
		return $response;
	}
	$data = $response->get_data();
	if ( isset( $data['content'] ) ) {
		$data['content'] = array( 'rendered' => '', 'protected' => true, 'block_version' => 0 );
	}
	$response->set_data( $data );
	return $response;
}
add_filter( 'rest_prepare_' . OAC_LIBRARY_TYPE, 'oac_library_rest_guard', 10, 2 );

/** Feeds (e.g. /?post_type=library_article&feed=rss2) carry only the excerpt of a paid article. */
function oac_library_feed_guard( $content ) {
	$post = get_post();
	if ( $post && OAC_LIBRARY_TYPE === $post->post_type && ! oac_library_can_read( $post ) ) {
		return wpautop( esc_html( wp_strip_all_tags( get_the_excerpt( $post ) ) ) );
	}
	return $content;
}
add_filter( 'the_content_feed', 'oac_library_feed_guard', 99 );

/** Signed-in students with at least one course get the student state on Library pages. */
function oac_library_body_class( $classes ) {
	if ( is_post_type_archive( OAC_LIBRARY_TYPE ) || is_singular( OAC_LIBRARY_TYPE ) || oac_library_is_rubric() ) {
		$classes[] = 'library-body';
		$classes[] = oac_library_student_levels() ? 'library-body--student' : 'library-body--guest';
	}
	return $classes;
}
add_filter( 'body_class', 'oac_library_body_class' );
