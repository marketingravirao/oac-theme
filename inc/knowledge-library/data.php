<?php
/**
 * Knowledge Library: fixed vocabulary from the design (topics, sections, courses, nakshatras).
 * These seed the taxonomies once; after that the terms are edited in the WordPress admin.
 */
defined( 'ABSPATH' ) || exit;

const OAC_LIBRARY_TYPE = 'library_article';
const OAC_LIBRARY_BASE = 'knowledge-library';

/** The nine topics of the Library home (anchor = term slug). */
function oac_library_seed_topics() {
	return array(
		array( 'foundations', 'Foundations of Jyotisha', 'मूल', 'Mula, root', 'The fundamental principles of Vedic astrology' ),
		array( 'celestial-wisdom', 'Celestial Wisdom', 'खगोल', 'Khagola, the celestial sphere', 'The sky, the planets and the rhythms of cosmic time' ),
		array( 'nakshatras', 'The 27 Nakshatras', 'नक्षत्र', 'Nakshatra, lunar mansion', 'The lunar mansions of Jyotisha' ),
		array( 'myths', 'Myths & Sacred Stories', 'कथा', 'Katha, story', 'The sacred narratives behind astrological knowledge' ),
		array( 'art-of-prediction', 'The Art of Prediction', 'फलित ज्योतिष', 'Phalita Jyotisha, predictive astrology', 'Classical methods of interpretation and prediction' ),
		array( 'branches', 'Branches of Jyotisha', 'शाखा', 'Shakha, branch', 'The specialised fields of Vedic astrology' ),
		array( 'path-of-the-astrologer', 'The Path of the Astrologer', 'दैवज्ञ', 'Daivajna, the astrologer', 'Knowledge, responsibility and the qualities of a Daivajna' ),
		array( 'texts-sages-tradition', 'Texts, Sages & Tradition', 'परम्परा', 'Parampara, lineage', 'The sources and lineage of Jyotisha' ),
		array( 'language-of-jyotisha', 'The Language of Jyotisha', 'शब्द', 'Shabda, word', 'Sanskrit terms and their meanings' ),
	);
}

/**
 * Rubric pages (/knowledge-library/<topic>/): the intro line under the title (also the meta description)
 * and the figure of the topic card. The intro can be changed on the topic's edit screen (“Intro”).
 */
function oac_library_topic_extras() {
	return array(
		'foundations' => array( 'The building blocks in which every chart is written: the twelve rashis, the nine grahas and the twelve bhavas, and the principles that join them.', 'about/niche-1.webp' ),
		'celestial-wisdom' => array( 'The real sky behind the horoscope: the ecliptic, the movement of the grahas, the measures of time and the astronomy on which every calculation of Jyotisha rests.', 'about/niche-3.webp' ),
		'nakshatras' => array( 'The twenty-seven mansions of the Moon, each with its stars, its deity and its ruling graha. Begin with the overview, then read the mansions one by one.', 'library/niche-2.webp' ),
		'myths' => array( 'The stories the Vedas and the Puranas tell about the Moon, the grahas and the hours of the day, and what Jyotisha keeps from each of them.', 'about/niche-6.webp' ),
		'art-of-prediction' => array( 'Phalita Jyotisha, the predictive side of the science: the dashas that time events, the divisional charts, the transits and the classical methods of judging a chart.', 'library/niche-4.webp' ),
		'branches' => array( 'The specialised fields of Jyotisha, beginning with the Panchanga and the choice of the right moment for an important beginning.', 'library/niche-5.webp' ),
		'path-of-the-astrologer' => array( 'What it means to be a Daivajna: the knowledge, the responsibility and the qualities the tradition asks of an astrologer.', 'about/niche-deepa.webp' ),
		'texts-sages-tradition' => array( 'The classical texts, the sages and the lineage through which Jyotisha has been handed down.', 'niche-8.webp' ),
		'language-of-jyotisha' => array( 'The Sanskrit words of Jyotisha, what they mean and the ideas they carry.', 'niche-10.webp' ),
	);
}

/**
 * Nakshatras whose single article is being written: their tile says “Coming soon” (no link)
 * until the article is published. Slugs as in oac_library_nakshatras().
 */
function oac_library_nakshatras_soon() {
	return array( 'ashwini', 'bharani', 'krittika', 'rohini', 'mrigashira', 'ardra', 'jyeshtha' );
}

/** URL sections: /knowledge-library/<section>/<article>/. */
function oac_library_seed_sections() {
	return array(
		'disciplines' => 'Disciplines',
		'foundations' => 'Foundations',
		'mythology' => 'Mythology',
		'classical-texts' => 'Classical Texts',
		'techniques' => 'Techniques',
	);
}

/** The four courses, in level order; slugs match the course posts. */
function oac_library_seed_courses() {
	return array(
		1 => array( 'predictive-astrologer', 'Predictive Astrologer' ),
		2 => array( 'professional-astrologer', 'Professional Astrologer' ),
		3 => array( 'master-of-astrology', 'Master of Astrology' ),
		4 => array( 'guru-of-astrology', 'Guru of Astrology' ),
	);
}

/** The twenty-seven nakshatras: name, Devanagari, deity. Slugs are the lower-case names, hyphenated. */
function oac_library_nakshatras() {
	return array(
		array( 'Ashwini', 'अश्विनी', 'the Ashvins' ),
		array( 'Bharani', 'भरणी', 'Yama' ),
		array( 'Krittika', 'कृत्तिका', 'Agni' ),
		array( 'Rohini', 'रोहिणी', 'Prajapati' ),
		array( 'Mrigashira', 'मृगशिरा', 'Soma' ),
		array( 'Ardra', 'आर्द्रा', 'Rudra' ),
		array( 'Punarvasu', 'पुनर्वसु', 'Aditi' ),
		array( 'Pushya', 'पुष्य', 'Brihaspati' ),
		array( 'Ashlesha', 'आश्लेषा', 'the Sarpas (serpents)' ),
		array( 'Magha', 'मघा', 'the Pitris (ancestors)' ),
		array( 'Purva Phalguni', 'पूर्वफल्गुनी', 'Bhaga' ),
		array( 'Uttara Phalguni', 'उत्तरफल्गुनी', 'Aryaman' ),
		array( 'Hasta', 'हस्त', 'Savitri' ),
		array( 'Chitra', 'चित्रा', 'Tvashtri' ),
		array( 'Swati', 'स्वाति', 'Vayu' ),
		array( 'Vishakha', 'विशाखा', 'Indra and Agni' ),
		array( 'Anuradha', 'अनुराधा', 'Mitra' ),
		array( 'Jyeshtha', 'ज्येष्ठा', 'Indra' ),
		array( 'Mula', 'मूल', 'Nirriti' ),
		array( 'Purva Ashadha', 'पूर्वाषाढा', 'the Waters (Apah)' ),
		array( 'Uttara Ashadha', 'उत्तराषाढा', 'the Vishvedevas' ),
		array( 'Shravana', 'श्रवण', 'Vishnu' ),
		array( 'Dhanishtha', 'धनिष्ठा', 'the Vasus' ),
		array( 'Shatabhisha', 'शतभिषा', 'Varuna' ),
		array( 'Purva Bhadrapada', 'पूर्वभाद्रपदा', 'Aja Ekapada' ),
		array( 'Uttara Bhadrapada', 'उत्तरभाद्रपदा', 'Ahirbudhnya' ),
		array( 'Revati', 'रेवती', 'Pushan' ),
	);
}

/** Creates the seed terms once (and again only when the seed version changes); existing terms are never overwritten. */
function oac_library_seed_terms() {
	$version = '1';
	if ( get_option( 'oac_library_seeded' ) === $version ) {
		return;
	}
	foreach ( oac_library_seed_topics() as $order => $topic ) {
		list( $slug, $name, $deva, $gloss, $subtitle ) = $topic;
		$term = term_exists( $slug, 'library_topic' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'library_topic', array( 'slug' => $slug, 'description' => $subtitle ) );
			if ( is_wp_error( $term ) ) {
				continue;
			}
			update_term_meta( $term['term_id'], 'lib_deva', $deva );
			update_term_meta( $term['term_id'], 'lib_gloss', $gloss );
			update_term_meta( $term['term_id'], 'lib_order', $order + 1 );
		}
	}
	foreach ( oac_library_seed_sections() as $slug => $name ) {
		if ( ! term_exists( $slug, 'library_section' ) ) {
			wp_insert_term( $name, 'library_section', array( 'slug' => $slug ) );
		}
	}
	foreach ( oac_library_seed_courses() as $level => $course ) {
		if ( ! term_exists( $course[0], 'library_course' ) ) {
			$term = wp_insert_term( $course[1], 'library_course', array( 'slug' => $course[0] ) );
			if ( ! is_wp_error( $term ) ) {
				update_term_meta( $term['term_id'], 'lib_level', $level );
			}
		}
	}
	update_option( 'oac_library_seeded', $version );
}
add_action( 'init', 'oac_library_seed_terms', 20 );
