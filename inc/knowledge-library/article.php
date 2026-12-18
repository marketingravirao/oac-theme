<?php
/**
 * Knowledge Library article: splits the blocks into their places (myth, text, invitation),
 * builds the contents strip and shows guests a preview of a course article.
 */
defined( 'ABSPATH' ) || exit;

/** array( 'myth' => block|null, 'invite' => block|null, 'body' => blocks[] ). */
function oac_library_article_parts( $post ) {
	$parts = array( 'myth' => null, 'invite' => null, 'body' => array() );
	foreach ( parse_blocks( get_post( $post )->post_content ) as $block ) {
		if ( null === $block['blockName'] && '' === trim( $block['innerHTML'] ) ) {
			continue;
		}
		if ( 'oac-library/myth' === $block['blockName'] && ! $parts['myth'] ) {
			$parts['myth'] = $block;
		} elseif ( 'oac-library/invite' === $block['blockName'] && ! $parts['invite'] ) {
			$parts['invite'] = $block;
		} else {
			$parts['body'][] = $block;
		}
	}
	return $parts;
}

/** Contents strip entries from the section blocks. */
function oac_library_toc( $body ) {
	$toc = array();
	foreach ( $body as $block ) {
		if ( 'oac-library/section' !== $block['blockName'] ) {
			continue;
		}
		$attrs = $block['attrs'];
		$heading = wp_strip_all_tags( $attrs['heading'] ?? '' );
		$anchor = ! empty( $attrs['anchor'] ) ? sanitize_title( $attrs['anchor'] ) : sanitize_title( $heading );
		$toc[] = array( 'anchor' => $anchor, 'label' => ! empty( $attrs['tocLabel'] ) ? $attrs['tocLabel'] : $heading );
	}
	return $toc;
}

/**
 * Renders the article text. With $preview, stops before the second section
 * (guests see the opening of a course article).
 */
function oac_library_render_body( $body, $preview = false ) {
	oac_library_next_figure( true );
	$html = '';
	$sections = 0;
	foreach ( $body as $block ) {
		if ( 'oac-library/section' === $block['blockName'] && ++$sections > 1 && $preview ) {
			break;
		}
		$html .= render_block( $block );
	}
	return oac_library_live_links( $html );
}

function oac_library_render_part( $block ) {
	return $block ? oac_library_live_links( render_block( $block ) ) : '';
}

/** Key terms of the article, in their order. */
function oac_library_key_terms( $post ) {
	$terms = wp_get_object_terms( get_post( $post )->ID, 'library_term', array( 'orderby' => 'term_order' ) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/** URL of the Sanskrit Glossary when it is published, else ''. */
function oac_library_glossary_url() {
	$found = oac_library_resolve( home_url( '/' . OAC_LIBRARY_BASE . '/glossary/' ) );
	return $found && $found['post'] ? $found['url'] : '';
}

/** Lesson numbers to highlight, from “1-3, 5”. */
function oac_library_lesson_numbers( $spec ) {
	$numbers = array();
	foreach ( preg_split( '/\s*,\s*/', (string) $spec, -1, PREG_SPLIT_NO_EMPTY ) as $part ) {
		if ( preg_match( '/^(\d+)\s*[-–]\s*(\d+)$/', $part, $m ) ) {
			$numbers = array_merge( $numbers, range( (int) $m[1], (int) $m[2] ) );
		} elseif ( ctype_digit( $part ) ) {
			$numbers[] = (int) $part;
		}
	}
	return $numbers;
}

/** Lesson titles of a course post (ACF curriculum). */
function oac_library_lessons( $course_post ) {
	if ( ! $course_post || ! function_exists( 'get_field' ) ) {
		return array();
	}
	$rows = get_field( 'course_curriculum', $course_post->ID );
	return is_array( $rows ) ? array_values( array_filter( array_map( static function ( $row ) {
		return trim( (string) ( $row['module_title'] ?? '' ) );
	}, $rows ) ) ) : array();
}

/** Read Next and Also lists: published articles link, unpublished ones are shown without a link. */
function oac_library_related( $post, $key ) {
	$items = array();
	foreach ( (array) get_post_meta( get_post( $post )->ID, $key, true ) as $id ) {
		$item = get_post( (int) $id );
		if ( $item && OAC_LIBRARY_TYPE === $item->post_type && 'trash' !== $item->post_status ) {
			$items[] = $item;
		}
	}
	return $items;
}

function oac_library_is_live( $post ) {
	return 'publish' === get_post_status( $post ) && ! post_password_required( $post );
}

/** Reading time: the stored value, or the words of the text at 230 a minute. */
function oac_library_read_minutes( $post ) {
	$post = get_post( $post );
	$stored = (int) get_post_meta( $post->ID, 'lib_read_minutes', true );
	if ( $stored ) {
		return $stored;
	}
	$words = str_word_count( wp_strip_all_tags( preg_replace( '/<svg.*?<\/svg>/s', '', $post->post_content ) ) );
	return max( 1, (int) round( $words / 230 ) );
}
