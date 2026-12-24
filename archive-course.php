<?php
/**
 * Our Courses (/our-courses/). Design: design/courses/our-courses-package+++ (23 December 2026).
 * The text is approved as written. Course IDs, links, prices, the GST line and the cart buttons
 * are printed from OAC Commerce; styles are in assets/css/pages/our-courses.css.
 */
get_header();

// Order the core programme by level, then retain menu order for other published courses.
$path = array_column( oac_learning_path(), null, 'slug' );
$levels = array_flip( array_keys( $path ) );
$catalogue = oac_home_course_posts();
usort( $catalogue, static function ( $a, $b ) use ( $levels ) {
	return ( $levels[ oac_study_slug( $a->ID ) ] ?? PHP_INT_MAX ) <=> ( $levels[ oac_study_slug( $b->ID ) ] ?? PHP_INT_MAX );
} );

// Card text of the four levels that is not in path.json.
$cards = array(
	'predictive-astrologer' => array(
		'feature' => 'Start Here',
		'outcome' => 'Build a solid foundation in Jyotisha and begin to interpret birth charts.',
		'topics' => array( 'The 27 Nakshatras', 'Signs, Planets and Houses', 'Birth Numbers', 'Horary Astrology', 'Magical Astrology' ),
	),
	'professional-astrologer' => array(
		'outcome' => 'Develop deeper skills in chart interpretation and study key areas of traditional astrological consultation.',
		'topics' => array( 'The Sky and Its History', 'The Houses and Their Judgement', 'Marriage Matching', 'Longevity and Balarishta' ),
	),
	'master-of-astrology' => array(
		'outcome' => 'Learn to calculate a horoscope, work with planetary periods and assess the timing of events.',
		'topics' => array( 'Panchanga and Muhurta', 'Casting the Horoscope', 'Vimshottari Dasha, Yogini Dasha and Shadbala', 'Mundane Astrology', 'The Tajika System' ),
	),
	'guru-of-astrology' => array(
		'outcome' => 'Refine your interpretation with advanced predictive methods and specialised branches of Jyotisha.',
		'topics' => array( 'Transits and the Kakshya', 'The Divisional Charts', 'Ashtakavarga', 'Medical Astrology', 'Jaimini Astrology' ),
	),
);

// Links to the level pages, for "Where to Begin".
$level_url = static function ( $slug ) {
	$course = get_page_by_path( $slug, OBJECT, 'course' );
	return $course ? get_permalink( $course ) : home_url( '/courses/' . $slug . '/' );
};
$complete = oac_complete_path();
$whatsapp = 'https://wa.me/918799310000';
?>
<div class="oac-courses oc page">
<main id="courses-page" class="c-std">
<section class="ph" aria-labelledby="h1">
<div class="ph-in">
<div class="ph-copy">
<nav aria-label="Breadcrumb"><ol class="crumbs">
<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li aria-current="page">Our Courses</li></ol></nav>
<div class="ph-lv"><span class="deva" lang="sa">ज्योतिष</span><em>Jyotisha · Vedic astrology with Dr. Ravi Rao</em></div>
<h1 id="h1">Our <i>Courses</i></h1>
<p class="ph-sub">Study Vedic astrology with Dr. Ravi Rao through four progressive levels, from the foundations of Jyotisha to advanced predictive techniques and professional practice. Learn for yourself, for your family, or to prepare for practice as an astrologer.</p>
<p class="ph-creed ph-cbox">The stars have always spoken.<br>Our mission is to teach the world to listen.</p>
<ul class="marks">
<li>4 Progressive Levels</li>
<li>51 Video Lessons</li>
<li>6 Months per Course</li></ul>
<div class="ph-buy"><a class="pill" href="#course-list">Explore courses<span aria-hidden="true">↓</span></a><a class="hero-2nd" href="<?php echo esc_url( home_url( '/#how' ) ); ?>">Watch a demo lesson</a></div>
</div>
<div class="oc-hall oc-pic"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/our-courses/our-courses-hero.jpg' ) ); ?>" alt="A stone staircase with four lamps rising to a pavilion under the Pole Star at sunset, with a flowering branch above" width="1254" height="1424" fetchpriority="high"></div></div>
<div class="ph-band ph-band-nav">
<nav class="ph-jump" aria-label="On this page">
<ul>
<li><a href="#course-list">Courses</a></li>
<li><a href="#where">Where to Begin</a></li>
<li><a href="#complete-path">Complete Path</a></li>
<li><a href="#included">What You Receive</a></li>
<li><a href="#live-sessions">Live Sessions</a></li>
<li><a href="#course-faq">Questions</a></li>
<li><a href="#contact">Contact</a></li></ul></nav></div></section>
<section class="c-sec c-dark dk" id="course-list">
<div class="wrap lx-fr">
<div class="lx-hd"><span class="deva" lang="sa">मार्ग</span><em class="oc-en">Marga · the path</em>
<h2>Choose Your <i>Level</i></h2>
<p><?php echo $catalogue ? 'Each of the four courses builds on the one before, from the alphabet of the chart to specialisation.' : 'Our courses are being prepared. Please check back soon.'; ?></p></div>
<?php if ( $catalogue ) : ?>
<div class="c-folios">
<?php foreach ( $catalogue as $course ) :
	$id = $course->ID;
	$slug = oac_study_slug( $id );
	$card = $path[ $slug ] ?? null;
	$extra = $cards[ $slug ] ?? array();
	$level = $card ? $levels[ $slug ] + 1 : 0;
	$url = get_permalink( $id );
	$title = $card['title'] ?? get_the_title( $id );
	$summary = $card['description'] ?? oac_course_field( 'course_tagline', $id );
	if ( ! $summary ) {
		$summary = wp_trim_words( wp_strip_all_tags( ( oac_course_data( $id )['description'] ?? '' ) ?: get_the_excerpt( $id ) ), 32 );
	}
	$label = $card['level'] ?? ( oac_course_field( 'course_badge', $id ) ?: oac_course_field( 'course_level', $id ) );
	$duration = $card ? '6 months of access' : oac_course_field( 'course_duration', $id );
	$lessons = $card['lessons'] ?? '';
	$image = $card ? '' : oac_course_cover_url( $id );
	$data = oac_course_data( $id );
	$on_sale = ! empty( $data['available'] );
	?>
<article class="c-folio c-s<?php echo (int) $level; ?>"<?php echo $level ? ' id="level-' . (int) $level . '"' : ''; ?>>
<?php if ( $level ) : ?>
<div class="slot c-mini"><?php oac_course_illustration( 'level-' . $level ); ?></div>
<?php elseif ( $image ) : ?>
<div class="slot c-mini"><img class="c-sky" loading="lazy" src="<?php echo esc_url( $image ); ?>" alt=""></div>
<?php endif; ?>
<div class="c-num"><?php if ( $label ) : ?><em><?php echo esc_html( $label ); ?></em><?php endif; ?><?php if ( ! empty( $extra['feature'] ) ) : ?><span class="oc-feat"><?php echo esc_html( $extra['feature'] ); ?></span><?php endif; ?></div>
<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></h3>
<?php if ( ! empty( $extra['outcome'] ) ) : ?>
<p class="oc-out"><?php echo esc_html( $extra['outcome'] ); ?></p>
<?php endif; ?>
<p><?php echo esc_html( $summary ); ?></p>
<?php if ( ! empty( $extra['topics'] ) ) : ?>
<div class="oc-th"><small>You will study</small>
<ul>
<?php foreach ( $extra['topics'] as $topic ) : ?>
<li><?php echo esc_html( $topic ); ?></li>
<?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="c-pr"><?php if ( $on_sale ) : ?><b><?php echo esc_html( oac_format_inr( (int) $data['amount_minor'] ) ); ?></b><?php endif; ?><span><?php echo esc_html( implode( ' · ', array_filter( array( $lessons, $duration ) ) ) ); ?></span></div>
<?php if ( $on_sale ) : ?>
<div class="oc-gst"><?php echo esc_html( oac_study_tax( $id ) ); ?></div>
<?php endif; ?>
<div class="c-act"><?php echo oac_course_action( $id, '', 'btn' ); ?><a class="lk" href="<?php echo esc_url( $url ); ?>">Course details</a></div></article>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div></section>
<section class="c-sec c-light" id="where">
<div class="wrap lx-fr">
<div class="lx-hd"><span class="deva" lang="sa">आरम्भ</span><em class="oc-en">Arambha · beginning</em>
<h2>Where to <i>Begin</i></h2>
<p>Find the sentence that sounds like you.</p></div>
<ul class="oc-w">
<li>
<h3>I am new to astrology</h3>
<p>No prior knowledge is needed. You learn the nakshatras, signs, planets and houses, and practise your first predictions.</p><small>Level 1</small><a class="lk" href="<?php echo esc_url( $level_url( 'predictive-astrologer' ) ); ?>">Predictive Astrologer</a></li>
<li>
<h3>I can already read a chart</h3>
<p>You learn to read the chart as a whole: the sky behind it, the twelve houses, marriage matching and longevity.</p><small>Level 2</small><a class="lk" href="<?php echo esc_url( $level_url( 'professional-astrologer' ) ); ?>">Professional Astrologer</a></li>
<li>
<h3>I want to master predictive timing</h3>
<p>You cast a horoscope yourself, time events with the planetary periods and choose the right moment for a beginning.</p><small>Level 3</small><a class="lk" href="<?php echo esc_url( $level_url( 'master-of-astrology' ) ); ?>">Master of Astrology</a></li>
<li>
<h3>I want to specialise</h3>
<p>You refine your interpretation with transits, divisional charts, Ashtakavarga, medical astrology and the Jaimini system.</p><small>Level 4</small><a class="lk" href="<?php echo esc_url( $level_url( 'guru-of-astrology' ) ); ?>">Guru of Astrology</a></li></ul>
<p class="oc-hint">If you are confident in what an earlier course teaches, you may start with the next one.</p>
<div class="oc-cp dk" id="complete-path">
<div class="oc-cp-h">
<h3>Complete Path</h3>
<p>A full education in Jyotisha, in one enrolment. You begin with the language of the chart, learn to interpret it, then to calculate it and time its events, and finish with the specialised methods.</p>
<?php // The same link as the homepage: every Complete Path course on sale, chosen under Courses → Complete Path. No price here, on purpose. ?>
<?php if ( $complete['url'] ) : ?>
<div class="c-act"><a class="btn" href="<?php echo esc_url( $complete['url'] ); ?>">Enrol in Complete Path</a></div>
<?php else : ?>
<div class="c-act"><a class="btn" href="#contact">Ask us about it</a></div>
<?php endif; ?></div>
<div>
<ul class="oc-cp-l">
<li><b>Four levels in sequence</b>Each course prepares you for the next.</li>
<li><b>51 video lessons</b>13, 11, 16 and 11 lessons, level by level.</li>
<li><b>The whole Knowledge Library</b>The full articles of all four levels.</li>
<li><b>A certificate for each course</b>Issued once you pass its final multiple-choice test.</li>
<li><b>A pathway to a university diploma</b>From Jyotish-Yoga Sastra University, on individual request.</li></ul></div>
<p class="oc-cp-f">Not sure where to start? We will help you choose the right level. <a class="lk" href="<?php echo esc_url( $whatsapp ); ?>">Help me choose on WhatsApp</a></p></div></div></section>
<section class="c-sec c-dark dk" id="included">
<div class="wrap lx-fr">
<div class="lx-hd"><span class="deva" lang="sa">अध्ययन</span><em class="oc-en">Adhyayana · study</em>
<h2>What You <i>Receive</i></h2>
<p>Traditional knowledge, modern technology and a clear path of study.</p></div>
<ul class="oc-get">
<li>
<h3>Recorded Video Lessons</h3>
<p>51 lessons across the four courses with Dr. Ravi Rao, with example charts worked through in the lessons.</p></li>
<li>
<h3>Study at Your Own Pace</h3>
<p>Six months of access to each course, with no fixed timetable. Watch and revisit the lessons on a computer, tablet or phone.</p></li>
<li>
<h3>The Knowledge Library</h3>
<p>The full Library articles for your course are included for the same six months. The Complete Path opens the whole Library.</p></li>
<li>
<h3>A Digital Certificate</h3>
<p>Finish the lessons and pass the multiple-choice test at the end of your course to receive your certificate.</p></li>
<li>
<h3>AI-Powered Learning</h3>
<p>AI-powered technology helps bring Dr. Ravi Rao’s teaching to students in different languages.</p></li>
<li>
<h3>Multilingual Education</h3>
<p>The courses are in English now. Hindi, Gujarati, Telugu and Sanskrit are coming soon.</p></li></ul>
<div class="oc-dip"><div>
<h3>Pathway to a University Diploma</h3>
<p>A diploma from Jyotish-Yoga Sastra University is available on individual request, separately from our course certificates. Contact us and we will explain the requirements.</p></div><a class="btn" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Ask about the diploma</a></div>
<div class="oc-act"><a class="btn" href="#course-list">Choose a course</a><a class="lk" href="<?php echo esc_url( home_url( '/knowledge-library/' ) ); ?>">Explore the Knowledge Library</a></div></div></section>
<?php get_template_part( 'template-parts/sections/courses/sessions' ); ?>
<section class="c-sec c-dark dk" id="course-faq">
<div class="wrap lx-fr">
<div class="lx-hd"><span class="deva" lang="sa">प्रश्न</span><em class="oc-en">Prashna · questions</em>
<h2>Before You <i>Enrol</i></h2></div>
<div class="oc-q">
<details open><summary>Where should I start if I am new to astrology?</summary>
<p>Start with Predictive Astrologer. You will learn how the signs, planets and houses fit together in a birth chart before making your first predictions.</p></details>
<details><summary>I can already read a chart. Which level should I choose?</summary>
<p>Choose Professional Astrologer to practise interpreting the houses. If you are comfortable with interpretation and want to learn when events may happen, explore Master of Astrology. Guru of Astrology brings these methods together with specialised techniques.</p></details>
<details><summary>Can I study at my own pace?</summary>
<p>Yes. Each of the four levels includes six months of access to recorded lessons. You can watch and revisit them on a computer, tablet or phone.</p></details>
<details><summary>Can I try a lesson before enrolling?</summary>
<p>Yes. The demo lesson on our homepage lets you preview a recorded class with Dr. Ravi Rao.</p></details>
<details><summary>How do I earn a certificate?</summary>
<p>Finish the lessons and pass the multiple-choice test at the end of your course to receive a digital certificate.</p></details>
<details><summary>In which languages are the courses available?</summary>
<p>The courses are available in English now. Hindi, Gujarati, Telugu and Sanskrit are coming soon.</p></details>
<details><summary>Can I enrol in all four courses together?</summary>
<p>Yes. Choose the Complete Path and all four courses are placed in your cart in one enrolment. You can follow them in order, from Predictive Astrologer to Guru of Astrology, and the whole Knowledge Library is open to you.</p></details>
<details><summary>Can I earn a university diploma?</summary>
<p>A diploma from Jyotish-Yoga Sastra University is available on individual request. It is separate from the certificates of our courses. Contact us and we will explain the requirements.</p></details>
<details><summary>Can I enrol from outside India?</summary>
<p>Yes. The lessons are online, so you can study from any country. Prices are in Indian rupees, and the 18% GST applies to students based in India. International payments may be subject to additional transaction and currency conversion fees charged by the payment provider or issuing bank.</p></details></div>
<div class="oc-act"><a class="btn" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Ask us a question</a></div></div></section>
</main>
</div>
<?php get_footer(); ?>
