<?php
/**
 * Knowledge Library: shared rendering helpers (links, images, cards, figure numbers).
 */
defined( 'ABSPATH' ) || exit;

/* ---------- links: a Library page that is not published is never linked ---------- */

/**
 * Resolves a Library address. Returns null for addresses outside the Library,
 * otherwise array( 'post' => WP_Post|null (published only), 'url' => live URL with the fragment ).
 */
function oac_library_resolve( $href ) {
	static $cache = array();
	if ( isset( $cache[ $href ] ) ) {
		return $cache[ $href ];
	}
	$parts = wp_parse_url( $href );
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! $parts || ( ! empty( $parts['host'] ) && $parts['host'] !== $host && 'onlineastrologyclasses.com' !== $parts['host'] ) ) {
		return $cache[ $href ] = null;
	}
	$path = trim( $parts['path'] ?? '', '/' );
	$home_path = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( $home_path && 0 === strpos( $path, $home_path . '/' ) ) {
		$path = substr( $path, strlen( $home_path ) + 1 );
	}
	if ( OAC_LIBRARY_BASE !== $path && 0 !== strpos( $path, OAC_LIBRARY_BASE . '/' ) ) {
		return $cache[ $href ] = null;
	}
	$fragment = isset( $parts['fragment'] ) ? '#' . $parts['fragment'] : '';
	$rest = trim( substr( $path, strlen( OAC_LIBRARY_BASE ) ), '/' );
	if ( '' === $rest ) {
		return $cache[ $href ] = array( 'post' => null, 'url' => oac_library_home_url() . $fragment, 'home' => true );
	}
	if ( in_array( $rest, oac_library_rubric_slugs(), true ) ) {
		// A rubric page: always live.
		return $cache[ $href ] = array( 'post' => null, 'url' => oac_library_topic_url( $rest ) . $fragment, 'home' => true );
	}
	$segments = explode( '/', $rest );
	$post = null;
	if ( count( $segments ) > 1 ) {
		$post = get_page_by_path( implode( '/', array_slice( $segments, 1 ) ), OBJECT, OAC_LIBRARY_TYPE );
	}
	if ( ! $post ) {
		$post = get_page_by_path( $rest, OBJECT, OAC_LIBRARY_TYPE );
	}
	$live = $post && 'publish' === $post->post_status && ! post_password_required( $post );
	return $cache[ $href ] = array( 'post' => $live ? $post : null, 'url' => $live ? get_permalink( $post ) . $fragment : '', 'home' => false );
}

/** True when the address is a Library page that is not (yet) published. */
function oac_library_is_unpublished( $href ) {
	$found = oac_library_resolve( $href );
	return $found && empty( $found['home'] ) && ! $found['post'];
}

/**
 * Rewrites links in rendered HTML: links to unpublished Library pages become
 * <span data-href> (they turn into links again when the page is published).
 */
function oac_library_live_links( $html ) {
	if ( false === strpos( $html, OAC_LIBRARY_BASE ) ) {
		return $html;
	}
	return preg_replace_callback(
		'#<a\s([^>]*?)href="([^"]*)"([^>]*)>(.*?)</a>#s',
		static function ( $m ) {
			$href = html_entity_decode( $m[2] );
			$found = oac_library_resolve( $href );
			if ( null === $found ) {
				return $m[0];
			}
			if ( ! empty( $found['home'] ) || $found['post'] ) {
				return '<a ' . $m[1] . 'href="' . esc_url( $found['url'] ) . '"' . $m[3] . '>' . $m[4] . '</a>';
			}
			return '<span class="library-soon" data-href="' . esc_attr( $href ) . '">' . $m[4] . '</span>';
		},
		$html
	);
}

/** A link when the target is live, otherwise a non-link carrying data-href. */
function oac_library_link( $href, $inner, $class = '', $tag_off = 'span' ) {
	$found = oac_library_resolve( $href );
	$live = null === $found || ! empty( $found['home'] ) || $found['post'];
	$class_attr = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	if ( $live && $href ) {
		return '<a' . $class_attr . ' href="' . esc_url( $found ? $found['url'] : $href ) . '">' . $inner . '</a>';
	}
	return '<' . $tag_off . $class_attr . ' data-href="' . esc_attr( $href ) . '">' . $inner . '</' . $tag_off . '>';
}

/* ---------- images ---------- */

function oac_library_image_url( $id, $size = 'large' ) {
	$id = (int) $id;
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_image_url( $id, $size );
	return $src ?: (string) wp_get_attachment_url( $id );
}

/** Library artwork shipped with the theme. */
function oac_library_asset( $file ) {
	return get_theme_file_uri( '/assets/images/' . ltrim( $file, '/' ) );
}

/** The arched niche with a figure, as on the homepage. */
function oac_library_arch( $src, $alt = '', $extra = '' ) {
	$img = $src ? '<img class="library-arch__figure" src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async">' : '';
	return '<div class="library-arch' . ( $extra ? ' ' . esc_attr( $extra ) : '' ) . '"><div class="library-arch__slot">' . $img . '</div></div>';
}

/* ---------- topics, courses, articles ---------- */

/** Topic terms of the article, first = main topic. */
function oac_library_topics_of( $post ) {
	$terms = wp_get_object_terms( get_post( $post )->ID, 'library_topic', array( 'orderby' => 'term_order' ) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/** All topics in their Library-home order. */
function oac_library_topics() {
	$terms = get_terms( array( 'taxonomy' => 'library_topic', 'hide_empty' => false ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort( $terms, static function ( $a, $b ) {
		return (int) get_term_meta( $a->term_id, 'lib_order', true ) <=> (int) get_term_meta( $b->term_id, 'lib_order', true );
	} );
	return $terms;
}

/** The learning-path entry (title, price, lessons…) of a level, with the course post. */
function oac_library_course_card( $level ) {
	$path = oac_learning_path();
	$card = $path[ $level - 1 ] ?? null;
	if ( ! $card ) {
		return null;
	}
	$post = get_page_by_path( $card['slug'], OBJECT, 'course' );
	$card['level_number'] = $level;
	$card['post'] = $post;
	$card['url'] = $post ? get_permalink( $post ) : home_url( '/courses/' . $card['slug'] . '/' );
	$card['price_live'] = oac_study_price( $post ? $post->ID : 0, $card['price'] );
	// Without the GST label, for layouts that print it on its own line.
	$card['price_only'] = oac_study_price( $post ? $post->ID : 0, $card['price'], false );
	return $card;
}

/** “Level 2 · Professional Astrologer” for the article's first course. */
function oac_library_level_line( $post ) {
	$levels = oac_library_levels_of( $post );
	if ( ! $levels ) {
		return '';
	}
	$courses = oac_library_seed_courses();
	$parts = array();
	foreach ( $levels as $level ) {
		$parts[] = 'Level ' . $level . ' · ' . ( $courses[ $level ][1] ?? '' );
	}
	return implode( ', ', $parts );
}

/** Everything a card on the Library home needs, also given to the React catalogue. */
function oac_library_card_data( $post ) {
	$post = get_post( $post );
	$topics = oac_library_topics_of( $post );
	$free = oac_library_is_free( $post );
	$keywords = trim( (string) get_post_meta( $post->ID, 'lib_keywords', true ) );
	$terms = wp_get_object_terms( $post->ID, 'library_term', array( 'fields' => 'names' ) );
	if ( ! is_wp_error( $terms ) && $terms ) {
		$keywords = trim( $keywords . ' ' . implode( ' ', $terms ) );
	}
	return array(
		'id' => $post->ID,
		'title' => trim( (string) get_post_meta( $post->ID, 'lib_card_title', true ) ) ?: get_the_title( $post ),
		'url' => get_permalink( $post ),
		'excerpt' => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'image' => oac_library_image_url( get_post_meta( $post->ID, 'lib_niche', true ), 'medium_large' ),
		'topics' => wp_list_pluck( $topics, 'slug' ),
		'topicName' => $topics ? html_entity_decode( $topics[0]->name ) : '',
		'levels' => oac_library_levels_of( $post ),
		'levelLine' => oac_library_level_line( $post ),
		'access' => $free ? 'free' : 'course',
		'mine' => ! $free && oac_library_in_my_courses( $post ),
		'terms' => $keywords,
		'date' => get_post_time( 'U', true, $post ),
	);
}

/** Server-rendered article card (same markup the React catalogue renders). */
function oac_library_card_html( $card ) {
	ob_start();
	?>
	<li class="library-card<?php echo $card['mine'] ? ' library-card--mine' : ''; ?>">
		<a class="library-card__link" href="<?php echo esc_url( $card['url'] ); ?>">
			<div class="library-card__thumb"><?php echo oac_library_arch( $card['image'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="library-card__body">
				<small class="library-card__topic"><?php echo esc_html( $card['topicName'] ); ?></small>
				<h3 class="library-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
				<p class="library-card__text"><?php echo esc_html( $card['excerpt'] ); ?></p>
				<div class="library-card__meta"><span class="library-card__level"><?php echo esc_html( $card['levelLine'] ); ?></span><?php echo oac_library_badge( $card ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</a>
	</li>
	<?php
	return ob_get_clean();
}

function oac_library_badge( $card ) {
	if ( 'free' === $card['access'] ) {
		return '<span class="library-badge library-badge--free">Free to Read</span>';
	}
	return $card['mine']
		? '<span class="library-badge library-badge--mine">In your course</span>'
		: '<span class="library-badge library-badge--locked">Included with the course</span>';
}

/* ---------- figures ---------- */

/** Figure numbers run through the article; a switched-off figure takes no number. */
function oac_library_next_figure( $reset = false ) {
	static $n = 0;
	if ( $reset ) {
		$n = 0;
		return 0;
	}
	return ++$n;
}

/** The small credit line under a picture: “Credit · Licence · Source”. */
function oac_library_credit_line( $credit, $source = '', $licence = '', $licence_url = '', $class = 'library-credit' ) {
	if ( ! $credit && ! $source ) {
		return '';
	}
	$parts = array();
	if ( $credit ) {
		$parts[] = esc_html( $credit );
	}
	if ( $licence ) {
		$parts[] = $licence_url ? '<a href="' . esc_url( $licence_url ) . '" rel="noopener license">' . esc_html( $licence ) . '</a>' : esc_html( $licence );
	}
	if ( $source ) {
		$parts[] = '<a href="' . esc_url( $source ) . '" rel="noopener">Source</a>';
	}
	return '<small class="' . esc_attr( $class ) . '">' . implode( ' · ', $parts ) . '</small>';
}

/** Attributes for an enlargeable picture (the lightbox reads them). */
function oac_library_zoom_attrs( $title, $credit, $licence, $source ) {
	$line = trim( $credit . ( $licence ? ' · ' . $licence : '' ) );
	return ' data-zoom-caption="' . esc_attr( $title ) . '" data-zoom-credit="' . esc_attr( $line ) . '" data-zoom-source="' . esc_attr( $source ) . '" tabindex="0" role="button"';
}

/** Inline text allowed in captions and headings (italics, links, Devanagari spans). */
function oac_library_inline( $html ) {
	return oac_library_sanitize_inline( $html );
}
