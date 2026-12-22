<?php
/**
 * The Journal landing page (/journal/) and the rubric pages (/journal/category/<slug>/), design
 * “Jyotirmaya” (design/Jounral-mainpage). Rubrics are the six journal_category terms below; each
 * month's issue in “The Sky This Month” carries its key dates in the Journal issue box.
 */

defined( 'ABSPATH' ) || exit;

/** Latest Posts on page one of /journal/; later pages show nine each. */
const OAC_JOURNAL_LATEST = 5;

/**
 * The six rubrics, in the order of the tiles: slug => name, Devanagari, gloss, tile text.
 * `wp oac-journal rubrics` creates the terms from this list.
 */
function oac_journal_rubrics() {
	return array(
		'sky-this-month' => array( 'The Sky This Month', 'आकाश', 'Akasha, the sky', 'Transits, eclipses and the dates of each month' ),
		'festivals-muhurta' => array( 'Festivals & Muhurta', 'उत्सव', 'Utsava, festival', 'How festival dates are found, and the choice of time' ),
		'ask-dr-ravi-rao' => array( 'Ask Dr. Ravi Rao', 'प्रश्नोत्तर', 'Prashnottara, question and answer', 'Short answers on video from our teacher' ),
		'star-stories' => array( 'Star Stories', 'नक्षत्र कथा', 'Nakshatra Katha, story of a star', 'The myths of the stars, and where to find them' ),
		'jyotisha-explained' => array( 'Jyotisha Explained', 'व्याख्या', 'Vyakhya, explanation', 'Key ideas of Jyotisha in plain words' ),
		'school-news' => array( 'School News', 'समाचार', 'Samachara, news', 'Courses, languages, certificates and events' ),
	);
}

function oac_journal_rubric_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'journal_category' );
	$link = $term ? get_term_link( $term ) : '';
	return $link && ! is_wp_error( $link ) ? $link : home_url( '/journal/category/' . $slug . '/' );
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

/* ---------- the Journal issue box (editor) ---------- */

function oac_journal_issue_fields() {
	return array(
		'jr_kicker' => array( 'Kicker above the title', 'e.g. January 2027 · पौष Pausha. Shown when the post leads The Sky This Month.' ),
		'jr_button' => array( 'Button text', 'e.g. Read the January issue. Default: Read the issue.' ),
		'jr_month_image' => array( 'Image ID for The Sky This Month', 'Media Library ID of the picture beside the issue on /journal/. Default: the featured image.' ),
		'jr_read_minutes' => array( 'Read time (minutes)', 'Leave empty to count it from the text.' ),
		'jr_days' => array( 'Key dates', 'One line per date: day | month | icon | title | line. Icons: sun, moon, mars, mercury, jupiter, venus, saturn, rahu, ketu, new-moon, full-moon.' ),
	);
}

function oac_journal_issue_box() {
	add_meta_box( 'oac-journal-issue', 'Journal issue', 'oac_journal_issue_box_html', OAC_JOURNAL_TYPE, 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'oac_journal_issue_box' );

function oac_journal_issue_box_html( $post ) {
	wp_nonce_field( 'oac_journal_issue', 'oac_journal_issue_nonce' );
	echo '<p>Used when this post is the newest in <b>The Sky This Month</b>; read time is used on every card.</p>';
	foreach ( oac_journal_issue_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p><label for="' . esc_attr( $key ) . '"><b>' . esc_html( $field[0] ) . '</b></label><br>';
		if ( 'jr_days' === $key ) {
			echo '<textarea class="widefat" rows="7" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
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
	foreach ( array_keys( oac_journal_issue_fields() ) as $key ) {
		$value = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
		if ( in_array( $key, array( 'jr_month_image', 'jr_read_minutes' ), true ) ) {
			$value = absint( $value ) ?: '';
		} else {
			$value = 'jr_days' === $key ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		}
		'' === $value ? delete_post_meta( $post_id, $key ) : update_post_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_' . OAC_JOURNAL_TYPE, 'oac_journal_issue_save' );

/* ---------- assets ---------- */

function oac_journal_landing_assets() {
	if ( ! is_post_type_archive( OAC_JOURNAL_TYPE ) && ! is_tax( array( 'journal_category', 'journal_tag' ) ) ) {
		return;
	}
	$css = '/assets/css/pages/journal-home.css';
	wp_enqueue_style( 'oac-journal-home', get_theme_file_uri( $css ), array( 'oac-theme' ), oac_asset_version( $css ) );
	wp_enqueue_style( 'oac-mockup-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Hanken+Grotesk:wght@400;500;600;700&family=Noto+Serif+Devanagari:wght@400;500;600&display=swap', array(), null );
}
add_action( 'wp_enqueue_scripts', 'oac_journal_landing_assets', 21 );

