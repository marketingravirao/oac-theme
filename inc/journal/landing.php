<?php
/**
 * The Journal landing page (/journal/) and the rubric pages (/journal/category/<slug>/), design
 * “Jyotirmaya” (design/Jounral-mainpage). Rubrics are the six journal_category terms below; each
 * month's issue in “The Sky This Month” carries its key dates in the Journal issue box.
 */

defined( 'ABSPATH' ) || exit;

/** Latest Posts on page one of /journal/; later pages show nine each. */
const OAC_JOURNAL_LATEST = 5;

/** The rubric of school news (“The Courtyard”): never in Latest Posts or Read Next. */
const OAC_JOURNAL_NEWS = 'courtyard';

/**
 * The six rubrics, in the order of the tiles: slug => name, Devanagari, gloss, tile text.
 * `wp oac-journal rubrics` creates the terms from this list.
 */
function oac_journal_rubrics() {
	return array(
		'sky-this-month' => array( 'The Sky This Month', 'आकाश', 'Akasha, the sky', 'Transits, eclipses and the dates of each month' ),
		'festivals-muhurta' => array( 'Festivals & Muhurta', 'उत्सव', 'Utsava, festival', 'How festival dates are found, and the choice of time' ),
		'ask-dr-ravi-rao' => array( 'Ask Dr. Ravi Rao', 'प्रश्नोत्तर', 'Prashnottara, question and answer', 'Short answers on video from our teacher' ),
		'star-stories' => array( 'Star Stories', 'नक्षत्र कथा', 'Nakshatra Katha, the story of a star', 'The myths of the stars, and where to find them' ),
		'jyotisha-explained' => array( 'Jyotisha Explained', 'व्याख्या', 'Vyakhya, explanation', 'Key ideas of Jyotisha in plain words' ),
		'courtyard' => array( 'The Courtyard', 'प्राङ्गण', 'Prangana, courtyard', 'News of the school: courses, languages and events' ),
	);
}

function oac_journal_rubric_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'journal_category' );
	$link = $term ? get_term_link( $term ) : '';
	return $link && ! is_wp_error( $link ) ? $link : home_url( '/journal/category/' . $slug . '/' );
}

/**
 * The address of a published Journal post by its slug, or '' while it is not published. The
 * “Coming soon” items below link to their post as soon as one with their slug is published.
 */
function oac_journal_published_url( $slug ) {
	if ( ! $slug ) {
		return '';
	}
	$found = get_posts( array( 'post_type' => OAC_JOURNAL_TYPE, 'name' => $slug, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	return $found ? get_permalink( $found[0] ) : '';
}

/** A picture of the Journal design in the theme (assets/images/journal/). */
function oac_journal_image( $file ) {
	return get_theme_file_uri( '/assets/images/journal/' . $file );
}

/**
 * Latest Posts: cards of articles in preparation, shown after the published articles until the
 * block has five cards. slug => rubric, title, text, picture, arch (the picture in a small arch).
 * A card leaves the list by itself once a post with its slug is published.
 */
function oac_journal_coming_soon() {
	return array(
		'why-is-my-sign-different' => array( 'Ask Dr. Ravi Rao', 'Why Is My Sign Different in Indian Astrology?', 'Dr. Ravi Rao explains the ayanamsha: why the same birth date gives a different sign in the sidereal zodiac.', 'rao-frame.jpg', false ),
		'makara-sankranti-2027' => array( 'Festivals & Muhurta', 'Makara Sankranti 2027: Why the Fifteenth, and Why Not the Solstice', 'The Sun enters Makara late on 14 January, after sunset, so the festival falls on the 15th. And the solstice came three weeks earlier: that gap is the ayanamsha.', 'jr-makara.webp', true ),
		'tropical-or-sidereal' => array( 'Jyotisha Explained', 'Tropical or Sidereal? Two Zodiacs, One Sky', 'Western astrology counts the signs from the equinox, Jyotisha from the stars. A short guide to the difference and why it matters for every chart.', 'jr-gnomon.webp', false ),
	);
}

/** Ask Dr. Ravi Rao: the questions, in order. Each is a link once a post with its slug is published. slug => question, topic. */
function oac_journal_questions() {
	return array(
		'why-is-my-sign-different' => array( 'Why is my sign different in Indian astrology?', 'Ayanamsha' ),
		'what-are-the-nakshatras' => array( 'What are the Nakshatras?', 'Nakshatras' ),
		'siddhanta-samhita-hora' => array( 'Astrology and the astrologer: Siddhanta, Samhita, Hora', 'Tradition' ),
		'what-is-muhurta' => array( 'What is Muhurta?', 'Muhurta' ),
		'what-is-prashna' => array( 'What is Prashna?', 'Prashna' ),
		'mundane-astrology' => array( 'Mundane astrology: the charts of nations', 'Mundane' ),
		'fate-and-free-will' => array( 'Fate and free will', 'Philosophy' ),
		'books-for-students' => array( 'Which books should a student read?', 'Study' ),
	);
}

/** The welcome film in the arch of Ask Dr. Ravi Rao. */
const OAC_JOURNAL_WELCOME_VIDEO = '/wp-content/uploads/2026/12/01-welcome.mp4';

/** Star Stories: slug => Devanagari, gloss, title, text, where in the sky, picture. */
function oac_journal_star_stories() {
	return array(
		'full-moon-ardra-arudra-darshan' => array( 'आर्द्रा', 'Ardra, the moist one', 'Ardra and the Dance of Shiva', 'Rudra’s star and the night of Arudra Darshan.', 'In the sky: Betelgeuse, in Orion', 'jr-star-ardra.webp' ),
		'pushya-star-of-brihaspati' => array( 'पुष्य', 'Pushya, the nourisher', 'Pushya, Star of Brihaspati', 'Why the nourishing star belongs to the teacher of the gods.', 'In the sky: the stars of Cancer', 'jr-star-pushya.webp' ),
		'krittika-six-mothers-of-skanda' => array( 'कृत्तिका', 'Krittika, the cutters', 'The Six Mothers of Skanda', 'The Pleiades and the birth of the god of war.', 'In the sky: the Pleiades, in Taurus', 'jr-star-krittika.webp' ),
		'rohini-the-moons-beloved' => array( 'रोहिणी', 'Rohini, the red one', 'Rohini, the Moon’s Beloved', 'Soma, the daughters of Daksha and the waning Moon.', 'In the sky: Aldebaran, in Taurus', 'jr-star-rohini.webp' ),
	);
}

/** Earlier slugs of renamed rubrics: old slug => new slug (`wp oac-journal rubrics` renames them). */
function oac_journal_renamed_rubrics() {
	return array( 'school-news' => 'courtyard' );
}

/**
 * The issue shown in The Sky This Month on /journal/: the newest post of that rubric with key
 * dates (jr_days), so that other articles of the rubric do not take its place.
 */
function oac_journal_month_issue() {
	$found = get_posts( array(
		'post_type' => OAC_JOURNAL_TYPE,
		'posts_per_page' => 1,
		'meta_key' => 'jr_days',
		'meta_compare' => 'EXISTS',
		'tax_query' => array( array( 'taxonomy' => 'journal_category', 'field' => 'slug', 'terms' => 'sky-this-month' ) ),
	) );
	if ( ! $found ) {
		$found = oac_journal_rubric_posts( 'sky-this-month', 1 );
	}
	return $found ? $found[0] : null;
}

/** Published posts of a rubric, newest first. */
function oac_journal_rubric_posts( $slug, $count ) {
	return get_posts( array(
		'post_type' => OAC_JOURNAL_TYPE,
		'posts_per_page' => $count,
		'tax_query' => array( array( 'taxonomy' => 'journal_category', 'field' => 'slug', 'terms' => $slug ) ),
	) );
}

/** Devanagari runs in plain text wrapped for the Devanagari font: “January 2027 · पौष Pausha”. */
function oac_journal_deva_html( $text ) {
	$parts = preg_split( '/([\x{0900}-\x{097F}]+(?:\s+[\x{0900}-\x{097F}]+)*)/u', (string) $text, -1, PREG_SPLIT_DELIM_CAPTURE );
	$html = '';
	foreach ( $parts as $i => $part ) {
		$html .= $i % 2 ? '<span class="deva" lang="sa">' . esc_html( $part ) . '</span>' : esc_html( $part );
	}
	return $html;
}

/** “The Sky of January 2027” → the month in italics, as in the design. */
function oac_journal_title_html( $title ) {
	$html = esc_html( $title );
	return preg_replace( '/^(The Sky of )(\S+)/u', '$1<i>$2</i>', $html );
}

/** Read time: the editor's figure when set (Journal issue box), else counted from the text. */
function oac_journal_minutes( $post ) {
	$set = (int) get_post_meta( get_post( $post )->ID, 'jr_read_minutes', true );
	return $set > 0 ? $set : oac_journal_read_minutes( $post );
}

/* ---------- key dates of a monthly issue ---------- */

/** Icons of the key-dates strip: planet names in Devanagari, and the two Moon discs. */
function oac_journal_day_icons() {
	return array(
		'sun' => 'सूर्य', 'moon' => 'चन्द्र', 'mars' => 'मंगल', 'mercury' => 'बुध', 'jupiter' => 'गुरु',
		'venus' => 'शुक्र', 'saturn' => 'शनि', 'rahu' => 'राहु', 'ketu' => 'केतु',
		'new-moon' => '', 'full-moon' => '',
	);
}

/**
 * Key dates of an issue, from the meta field jr_days: one line per date,
 * “day | month | icon | title | line”, e.g. “7 | Jan | new-moon | Amavasya | New Moon on 8 Jan, 01:54 IST”.
 */
function oac_journal_days( $post ) {
	$days = array();
	$icons = oac_journal_day_icons();
	foreach ( preg_split( '/\R/', (string) get_post_meta( get_post( $post )->ID, 'jr_days', true ) ) as $line ) {
		$cells = array_map( 'trim', explode( '|', $line ) );
		if ( count( $cells ) < 4 || '' === $cells[0] ) {
			continue;
		}
		$days[] = array(
			'day' => $cells[0],
			'month' => $cells[1],
			'icon' => array_key_exists( strtolower( $cells[2] ), $icons ) ? strtolower( $cells[2] ) : '',
			'title' => $cells[3],
			'line' => $cells[4] ?? '',
		);
	}
	return $days;
}

function oac_journal_day_icon_html( $icon ) {
	if ( 'new-moon' === $icon ) {
		return '<div class="jr-ic"><svg width="38" height="38" viewBox="0 0 38 38" aria-hidden="true"><circle cx="19" cy="19" r="16" fill="#111833" stroke="#B08A45"/></svg></div>';
	}
	if ( 'full-moon' === $icon ) {
		return '<div class="jr-ic"><svg width="38" height="38" viewBox="0 0 38 38" aria-hidden="true"><circle cx="19" cy="19" r="16" fill="#F6F2EA" stroke="#B08A45"/><circle cx="19" cy="19" r="12" fill="#E8DFC9"/></svg></div>';
	}
	$deva = oac_journal_day_icons()[ $icon ] ?? '';
	return $deva ? '<div class="jr-ic jr-g"><span class="deva" lang="sa">' . esc_html( $deva ) . '</span></div>' : '<div class="jr-ic"></div>';
}

/* ---------- the Journal post box (editor) ---------- */

/** key => label, help, kind (text, number, lines, html). Every field is optional. */
function oac_journal_issue_fields() {
	return array(
		'jr_h1' => array( 'Title in the header', 'The title with <i>italic</i> words, e.g. Rahu and Ketu <i>Change Signs</i>. Default: the post title.', 'html' ),
		'jr_h1_sub' => array( 'Second line of the title', 'e.g. The Nodes Enter Capricorn and Cancer.', 'text' ),
		'jr_lead' => array( 'Lead paragraph in the header', 'Default: the excerpt. The excerpt is the text on the cards.', 'lines' ),
		'jr_head' => array( 'Heading above the article', 'Devanagari | gloss | heading, e.g. राहु केतु | Rahu and Ketu, the lunar nodes | The Nodes <i>Change Signs</i>.', 'html' ),
		'jr_band' => array( 'Links in the brass band', 'One line per section: anchor | label, e.g. s1 | Two Points. The anchor is the id of an H2 in the text. Default: every H2 with an id.', 'lines' ),
		'jr_method' => array( 'Method & Sources', 'HTML of the framed block after the article, e.g. <h3>Sources</h3><ul class="jr-src"><li>…</li></ul>. Empty: no block.', 'html-block' ),
		'jr_seo_title' => array( 'Search title', 'Title for search engines and sharing, without “| Jyotirmaya”. Default: the post title.', 'text' ),
		'jr_description' => array( 'Search description', 'Meta description for search engines and sharing. Default: the excerpt.', 'text' ),
		'jr_read_minutes' => array( 'Read time (minutes)', 'Leave empty to count it from the text.', 'number' ),
		'jr_read_unit' => array( 'Read time: words after the number', 'In the line under the title, e.g. min film for a video news item. Default: min read.', 'text' ),
		'jr_next' => array( 'Read Next', 'Optional: the addresses (slugs) of up to three articles, one per line, in order, e.g. sky-of-january-2027. Unpublished ones are skipped and the rest is filled automatically.', 'lines' ),
		'jr_pin' => array( 'Latest Posts: first card', 'Enter 1 to show this article first in Latest Posts, ahead of newer articles. Empty: newest first.', 'number' ),
		'jr_image_position' => array( 'Position of the header image', 'CSS object-position of the picture in the arch, e.g. 50% 60%. Default: 50% 40%.', 'text' ),
		'jr_card_position' => array( 'Position of the card image', 'CSS object-position of the picture on the cards, e.g. 66% 50%. Default: centred.', 'text' ),
		'jr_plaque_bottom' => array( 'Plaque: distance from the bottom (px)', 'Moves the blue rubric plaque in the arch up, e.g. 26, to keep part of the picture visible. Default: as designed.', 'number' ),
		'jr_og_image' => array( 'Image ID for sharing', 'Media Library ID of a 1200×630 picture for social networks. Default: the Journal image.', 'number' ),
		'jr_link_label' => array( 'The Courtyard: link text', 'For school news: the link in The Courtyard block, e.g. Watch the video. Default: Read the news.', 'text' ),
		'jr_month_image' => array( 'Image ID for the header', 'Media Library ID of the picture in the arch, and beside the issue in The Sky This Month. Default: the featured image (used on the cards).', 'number' ),
		'jr_kicker' => array( 'The Sky This Month: line above the title', 'e.g. January 2027 · पौष Pausha.', 'text' ),
		'jr_month_text' => array( 'The Sky This Month: text', 'Shown beside the issue on /journal/. Default: the excerpt.', 'lines' ),
		'jr_button' => array( 'The Sky This Month: button text', 'e.g. Read the January issue. Default: Read the issue.', 'text' ),
		'jr_days' => array( 'The Sky This Month: key dates', 'One line per date: day | month | icon | title | line. Icons: sun, moon, mars, mercury, jupiter, venus, saturn, rahu, ketu, new-moon, full-moon.', 'lines' ),
	);
}

function oac_journal_issue_box() {
	add_meta_box( 'oac-journal-issue', 'Journal post', 'oac_journal_issue_box_html', OAC_JOURNAL_TYPE, 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'oac_journal_issue_box' );

function oac_journal_issue_box_html( $post ) {
	wp_nonce_field( 'oac_journal_issue', 'oac_journal_issue_nonce' );
	foreach ( oac_journal_issue_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p><label for="' . esc_attr( $key ) . '"><b>' . esc_html( $field[0] ) . '</b></label><br>';
		if ( in_array( $field[2], array( 'lines', 'html-block' ), true ) ) {
			echo '<textarea class="widefat" rows="' . ( 'html-block' === $field[2] ? 8 : 5 ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input class="widefat" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '<small>' . esc_html( $field[1] ) . '</small></p>';
	}
}

function oac_journal_issue_save( $post_id ) {
	if ( ! isset( $_POST['oac_journal_issue_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['oac_journal_issue_nonce'] ), 'oac_journal_issue' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( oac_journal_issue_fields() as $key => $field ) {
		$value = oac_journal_sanitize_field( $field[2], isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '' );
		'' === $value ? delete_post_meta( $post_id, $key ) : update_post_meta( $post_id, $key, wp_slash( $value ) );
	}
}
add_action( 'save_post_' . OAC_JOURNAL_TYPE, 'oac_journal_issue_save' );

function oac_journal_sanitize_field( $kind, $value ) {
	switch ( $kind ) {
		case 'number':
			return absint( $value ) ?: '';
		case 'lines':
			return sanitize_textarea_field( $value );
		case 'html':
			return trim( oac_journal_kses_inline( $value ) );
		case 'html-block':
			return trim( wp_kses_post( $value ) );
		default:
			return sanitize_text_field( $value );
	}
}

/* ---------- post page helpers ---------- */

function oac_journal_kses_inline( $html ) {
	return wp_kses( (string) $html, array( 'i' => array(), 'em' => array(), 'b' => array(), 'strong' => array(), 'span' => array( 'class' => true, 'lang' => true ) ) );
}

/** A short field with inline emphasis, ready to print. */
function oac_journal_inline( $html ) {
	return oac_journal_kses_inline( $html );
}

/** Links of the brass band on a post: the jr_band lines, or every H2 of the text that has an id. */
function oac_journal_band( $post ) {
	$post = get_post( $post );
	$band = array();
	foreach ( preg_split( '/\R/', (string) get_post_meta( $post->ID, 'jr_band', true ) ) as $line ) {
		$cells = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 === count( $cells ) && '' !== $cells[0] && '' !== $cells[1] ) {
			$band[] = array( $cells[1], '#' . ltrim( $cells[0], '#' ) );
		}
	}
	if ( ! $band && preg_match_all( '/<h2[^>]*\sid="([^"]+)"[^>]*>(.*?)<\/h2>/is', $post->post_content, $found, PREG_SET_ORDER ) ) {
		foreach ( $found as $h2 ) {
			$band[] = array( wp_strip_all_tags( $h2[2] ), '#' . $h2[1] );
		}
	}
	return $band;
}

/* ---------- head: title, description, Open Graph, JSON-LD ---------- */

const OAC_JOURNAL_HOME_TITLE = 'Jyotirmaya Journal | The Sky This Month, Festivals and Vedic Astrology';
const OAC_JOURNAL_HOME_DESCRIPTION = 'The open journal of Online Astrology Classes: the sky of each month in the sidereal zodiac, festivals and muhurta, stories of the nakshatras and answers from Dr. Ravi Rao.';

function oac_journal_seo_title( $post ) {
	$post = get_post( $post );
	return ( trim( (string) get_post_meta( $post->ID, 'jr_seo_title', true ) ) ?: wp_strip_all_tags( get_the_title( $post ) ) ) . ' | Jyotirmaya';
}

function oac_journal_document_title( $title ) {
	if ( is_post_type_archive( OAC_JOURNAL_TYPE ) && get_query_var( 'oac_journal_all' ) ) {
		return 'All Posts | Jyotirmaya';
	}
	if ( is_post_type_archive( OAC_JOURNAL_TYPE ) && ! is_paged() ) {
		return OAC_JOURNAL_HOME_TITLE;
	}
	if ( is_singular( OAC_JOURNAL_TYPE ) ) {
		return oac_journal_seo_title( get_queried_object() );
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'oac_journal_document_title', 20 );

function oac_journal_head() {
	$single = is_singular( OAC_JOURNAL_TYPE );
	if ( ! $single && ! is_post_type_archive( OAC_JOURNAL_TYPE ) ) {
		return;
	}
	$post = $single ? get_queried_object() : null;
	$image = get_theme_file_uri( '/assets/images/journal/og-journal.jpg' );
	if ( $single ) {
		$own = (int) get_post_meta( $post->ID, 'jr_og_image', true );
		$image = ( $own ? wp_get_attachment_image_url( $own, 'full' ) : '' ) ?: $image;
		$description = get_post_meta( $post->ID, 'jr_description', true ) ?: wp_strip_all_tags( get_the_excerpt( $post ) );
		$title = oac_journal_seo_title( $post );
		$url = get_permalink( $post );
	} else {
		$description = OAC_JOURNAL_HOME_DESCRIPTION;
		$title = OAC_JOURNAL_HOME_TITLE;
		$url = get_post_type_archive_link( OAC_JOURNAL_TYPE );
		if ( get_query_var( 'oac_journal_all' ) ) {
			$title = 'All Posts | Jyotirmaya';
			$description = 'Every article of Jyotirmaya, the journal of Online Astrology Classes, newest first.';
			$url = home_url( '/journal/all/' );
		}
	}
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	if ( ! $single ) {
		// WordPress prints the canonical of a post itself; /journal/ and /journal/all/ need their own.
		printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( oac_journal_paged_url( $url ) ) );
	}
	$og = array(
		'og:type' => $single ? 'article' : 'website', 'og:site_name' => 'Online Astrology Classes', 'og:title' => $title,
		'og:description' => $description, 'og:url' => $url, 'og:image' => $image, 'og:locale' => 'en_GB',
	);
	foreach ( $og as $property => $content ) {
		printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
	if ( $single ) {
		$data = array(
			'@context' => 'https://schema.org',
			'@type' => 'BlogPosting',
			'headline' => wp_strip_all_tags( get_the_title( $post ) ),
			'description' => $description,
			'datePublished' => get_the_date( 'Y-m-d', $post ),
			'dateModified' => get_the_modified_date( 'Y-m-d', $post ),
			'author' => array( '@type' => 'Organization', 'name' => 'Online Astrology Classes' ),
			'publisher' => array( '@type' => 'Organization', 'name' => 'Online Astrology Classes' ),
			'isPartOf' => array( '@type' => 'Blog', 'name' => 'Jyotirmaya', 'url' => get_post_type_archive_link( OAC_JOURNAL_TYPE ) ),
			'mainEntityOfPage' => $url,
			'image' => get_the_post_thumbnail_url( $post, 'full' ) ?: $image,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		oac_journal_breadcrumb_json_ld( $post );
	}
}
add_action( 'wp_head', 'oac_journal_head', 5 );

/** The address of this page of a list: the base address, or …/page/N/ after page one. */
function oac_journal_paged_url( $url ) {
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	return $paged > 1 ? trailingslashit( $url ) . 'page/' . $paged . '/' : $url;
}

/**
 * BreadcrumbList of a post: Home › Journal › its rubric › the post.
 * Skipped when the post's own text already carries one (e.g. “When the Moon Meets the Royal Star”).
 */
function oac_journal_breadcrumb_json_ld( $post ) {
	$post = get_post( $post );
	if ( false !== strpos( (string) $post->post_content, 'BreadcrumbList' ) ) {
		return;
	}
	$crumbs = array(
		array( 'Home', home_url( '/' ) ),
		array( 'Journal', get_post_type_archive_link( OAC_JOURNAL_TYPE ) ),
	);
	$category = oac_journal_primary_category( $post );
	if ( $category ) {
		$link = get_term_link( $category );
		if ( ! is_wp_error( $link ) ) {
			$crumbs[] = array( oac_journal_term_name( $category ), $link );
		}
	}
	$crumbs[] = array( wp_strip_all_tags( get_the_title( $post ) ), get_permalink( $post ) );
	$items = array();
	foreach ( $crumbs as $i => $crumb ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb[0], 'item' => $crumb[1] );
	}
	$data = array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items );
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

/** Rubric pages (/journal/category/…/): description from the category description, Open Graph, canonical. */
function oac_journal_category_head() {
	if ( ! is_tax( 'journal_category' ) ) {
		return;
	}
	$term = get_queried_object();
	$url = get_term_link( $term );
	if ( is_wp_error( $url ) ) {
		return;
	}
	$url = oac_journal_paged_url( $url );
	$title = wp_get_document_title();
	$description = trim( wp_strip_all_tags( term_description( $term ) ) );
	if ( '' !== $description ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	}
	printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
	$og = array(
		'og:type' => 'website', 'og:site_name' => 'Online Astrology Classes', 'og:title' => $title,
		'og:description' => $description, 'og:url' => $url,
		'og:image' => get_theme_file_uri( '/assets/images/journal/og-journal.jpg' ), 'og:locale' => 'en_GB',
	);
	foreach ( array_filter( $og ) as $property => $content ) {
		printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
}
add_action( 'wp_head', 'oac_journal_category_head', 5 );

/** A rubric with no published posts yet: noindex, follow. Goes away by itself with its first post. */
function oac_journal_empty_category_robots( $robots ) {
	if ( is_tax( 'journal_category' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term && 0 === (int) $term->count ) {
			$robots['noindex'] = true;
			$robots['follow'] = true;
		}
	}
	return $robots;
}
add_filter( 'wp_robots', 'oac_journal_empty_category_robots' );

/* ---------- assets ---------- */

function oac_journal_landing_assets() {
	if ( ! is_post_type_archive( OAC_JOURNAL_TYPE ) && ! is_singular( OAC_JOURNAL_TYPE ) && ! is_tax( array( 'journal_category', 'journal_tag' ) ) ) {
		return;
	}
	$css = '/assets/css/pages/journal-home.css';
	wp_enqueue_style( 'oac-journal-home', get_theme_file_uri( $css ), array( 'oac-theme' ), oac_asset_version( $css ) );
	if ( is_singular( OAC_JOURNAL_TYPE ) || is_post_type_archive( OAC_JOURNAL_TYPE ) ) {
		$js = '/assets/js/journal.js';
		wp_enqueue_script( 'oac-journal', get_theme_file_uri( $js ), array(), oac_asset_version( $js ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
	if ( is_singular( OAC_JOURNAL_TYPE ) && oac_journal_is_news( get_queried_object() ) ) {
		// School news (The Courtyard): its own design on top of the Journal post styles.
		$news_css = '/assets/css/pages/news.css';
		wp_enqueue_style( 'oac-journal-news', get_theme_file_uri( $news_css ), array( 'oac-journal-home' ), oac_asset_version( $news_css ) );
		$news_js = '/assets/js/news.js';
		wp_enqueue_script( 'oac-journal-news', get_theme_file_uri( $news_js ), array(), oac_asset_version( $news_js ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
	wp_enqueue_style( 'oac-mockup-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Hanken+Grotesk:wght@400;500;600;700&family=Noto+Serif+Devanagari:wght@400;500;600&display=swap', array(), null );
}
add_action( 'wp_enqueue_scripts', 'oac_journal_landing_assets', 21 );

/** True for a post in the rubric The Courtyard (school news). */
function oac_journal_is_news( $post ) {
	$category = $post instanceof WP_Post ? oac_journal_primary_category( $post ) : null;
	return $category && OAC_JOURNAL_NEWS === $category->slug;
}

/**
 * The brass band of a school news post (before Read Next): the post's “Links in the brass band”
 * field if filled; otherwise, in a longer news item, every H2 with an id in its reading column;
 * otherwise every framed block of the post (a <section> with an id) with its title.
 */
function oac_journal_news_band( $post ) {
	$post = get_post( $post );
	if ( trim( (string) get_post_meta( $post->ID, 'jr_band', true ) ) ) {
		return oac_journal_band( $post );
	}
	$content = (string) $post->post_content;
	$band = array();
	if ( preg_match( '~<article[^>]*class="[^"]*\bjr-art\b[^"]*"[^>]*>(.*?)</article>~is', $content, $article )
		&& preg_match_all( '~<h2[^>]*\sid="([^"]+)"[^>]*>(.*?)</h2>~is', $article[1], $found, PREG_SET_ORDER ) ) {
		foreach ( $found as $h2 ) {
			$band[] = array( trim( wp_strip_all_tags( $h2[2] ) ), '#' . $h2[1] );
		}
		return $band;
	}
	if ( preg_match_all( '~<section[^>]*\sid="([^"]+)"[^>]*>.*?<h2[^>]*>(.*?)</h2>~is', $content, $found, PREG_SET_ORDER ) ) {
		foreach ( $found as $section ) {
			$band[] = array( trim( wp_strip_all_tags( $section[2] ) ), '#' . $section[1] );
		}
	}
	return $band;
}

