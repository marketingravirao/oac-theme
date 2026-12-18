<?php
/**
 * Knowledge Library home (/knowledge-library/).
 * Header, how the Library works, topics, featured reading, the nakshatra collection,
 * myths, the full catalogue (search, filters and sort run in React: src/library/catalogue) and the courses.
 */
defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;
$cards = array_map( 'oac_library_card_data', $wp_query->posts );
// Featured reading and the stories follow the order they were written in (oldest first).
$oldest_first = $cards;
usort( $oldest_first, static function ( $a, $b ) {
	return $a['date'] <=> $b['date'] ?: $a['id'] <=> $b['id'];
} );
$topics = oac_library_topics();
$student_levels = oac_library_student_levels();
$courses = oac_library_seed_courses();

$access = '';
if ( $student_levels ) {
	$names = array_map( static function ( $level ) use ( $courses ) {
		return $courses[ $level ][1] ?? '';
	}, $student_levels );
	$access = '<div class="library-access"><span class="library-access__dot" aria-hidden="true"></span><span>Your access: <b>' . esc_html( implode( ', ', $names ) ) . '</b></span><a class="library-link library-access__link" href="#all">Your articles</a></div>';
}
?>
<main id="main" class="library library--home">
	<?php
	get_template_part( 'template-parts/library/hero', null, array(
		'crumbs' => array( array( 'Home', home_url( '/' ) ), array( 'Knowledge Library', '' ) ),
		'deva' => 'ज्ञान',
		'eyebrow' => 'Jnana, knowledge',
		'title' => 'Knowledge Library',
		'subtitle' => 'Explore the depth and diversity of Jyotisha',
		'lead' => 'Discover the sky behind the calculations, the sacred stories behind the symbols, the classical texts behind the teachings, and the principles behind the art of prediction.',
		'lead2' => 'The Knowledge Library brings together classical wisdom, Sanskrit terminology, sacred narratives and practical astrological knowledge. A growing educational resource for students, practitioners and everyone seeking a deeper understanding of Jyotisha.',
		'access' => $access,
		'links' => array( array( 'Explore the topics ↓', '#explore' ), array( 'All articles ↓', '#all' ) ),
		'window' => 'photo',
		'image' => oac_library_asset( 'library/header-pleiades-hyades.jpg' ),
		'image_position' => '50% 56%',
		'labels' => array(
			array( 'deva' => 'कृत्तिका', 'text' => 'Krittika', 'left' => '48%', 'top' => '15%' ),
			array( 'deva' => 'रोहिणी', 'text' => 'Rohini', 'left' => '24%', 'top' => '88%' ),
		),
		'credit' => 'Giuseppe Donatiello · <a href="https://commons.wikimedia.org/wiki/File:Iades_and_Pleiades_(32446251210).jpg" rel="noopener">CC0</a>',
		'plaque_deva' => 'ज्योतिष',
		'plaque_text' => 'Jyotisha, the science of the heavenly lights',
		'label' => 'The night sky in Taurus: the blue cluster of the Pleiades at the top right and the red star Aldebaran among the Hyades at the bottom left.',
	) );
	?>

	<section class="library-how" aria-label="How the Library works">
		<div class="library-container library-how__inner">
			<h2 class="library-how__title">How the Library <i>Works</i></h2>
			<ul class="library-how__list">
				<li class="library-how__item"><b class="library-how__name">Included with Your Course</b><p class="library-how__text">Access the Knowledge Library as part of your course enrolment, with six months of access and no separate subscription required.</p></li>
				<li class="library-how__item"><b class="library-how__name">Knowledge That Complements Your Studies</b><p class="library-how__text">Each course unlocks a collection of articles related to its curriculum, helping you deepen your understanding beyond the lessons.</p></li>
				<li class="library-how__item"><b class="library-how__name">Open to Everyone</b><p class="library-how__text">Explore selected articles in full and preview the entire collection before enrolling.</p></li>
			</ul>
		</div>
	</section>

	<section class="library-section library-section--light library-section--compact" id="explore" aria-labelledby="explore-title">
		<div class="library-container">
			<div class="library-head"><span class="library-deva library-head__deva" lang="sa">विषय</span><small class="library-head__gloss">Vishaya, subject</small><h2 class="library-head__title" id="explore-title">Explore the <i>Library</i></h2></div>
			<ul class="library-tiles">
				<?php foreach ( $topics as $topic ) : ?>
					<li class="library-tiles__item"><a class="library-tile" href="#<?php echo esc_attr( $topic->slug ); ?>" data-library-topic="<?php echo esc_attr( $topic->slug ); ?>"><span class="library-tile__deva-line"><span class="library-deva library-tile__deva" lang="sa"><?php echo esc_html( get_term_meta( $topic->term_id, 'lib_deva', true ) ); ?></span><em class="library-tile__gloss"><?php echo esc_html( get_term_meta( $topic->term_id, 'lib_gloss', true ) ); ?></em></span><b class="library-tile__name"><?php echo esc_html( html_entity_decode( $topic->name ) ); ?></b><span class="library-tile__sub"><?php echo esc_html( $topic->description ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>

			<?php
			$featured = array_values( array_filter( $oldest_first, static function ( $card ) {
				return (bool) get_post_meta( $card['id'], 'lib_featured', true );
			} ) );
			if ( $featured ) :
				?>
				<div class="library-head library-head--spaced" id="featured"><span class="library-deva library-head__deva" lang="sa">आरम्भ</span><small class="library-head__gloss">Arambha, beginning</small><h2 class="library-head__title">Featured <i>Reading</i></h2><p class="library-head__intro"><?php echo esc_html( count( array_filter( $featured, static function ( $c ) { return 'free' === $c['access']; } ) ) === count( $featured ) ? 'Articles free to read in full: a good place to begin.' : 'A good place to begin.' ); ?></p></div>
				<ul class="library-grid">
					<?php
					foreach ( array_slice( $featured, 0, 3 ) as $card ) {
						echo oac_library_card_html( $card ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</ul>
			<?php endif; ?>
		</div>
	</section>

	<?php
	$overview = get_page_by_path( 'the-27-nakshatras', OBJECT, OAC_LIBRARY_TYPE );
	$live_children = array();
	if ( $overview ) {
		foreach ( get_children( array( 'post_parent' => $overview->ID, 'post_type' => OAC_LIBRARY_TYPE, 'post_status' => 'publish' ) ) as $child ) {
			$live_children[ $child->post_name ] = $child;
		}
	}
	?>
	<section class="library-section library-section--dark library-section--compact" id="nakshatra-collection" aria-labelledby="nakshatra-title">
		<div class="library-container">
			<div class="library-head library-head--row">
				<div><span class="library-deva library-head__deva" lang="sa">नक्षत्र</span><small class="library-head__gloss">Nakshatra, lunar mansion</small><h2 class="library-head__title" id="nakshatra-title">The Nakshatra <i>Collection</i></h2></div>
				<div>
					<p class="library-head__intro">The twenty-seven mansions of the Moon, each with its stars, its deity and its story. Begin with the overview; the mansions open one by one as their articles are published.</p>
					<?php
					$overview_inner = '<span class="library-deva library-overview__deva" lang="sa">नक्षत्र</span><span><b class="library-overview__title">The 27 Nakshatras</b><small class="library-overview__meta">The overview' . ( $overview ? ' · ' . esc_html( oac_library_level_line( $overview ) ) : '' ) . '</small></span>';
					echo $overview && oac_library_is_live( $overview ) ? '<a class="library-overview" href="' . esc_url( get_permalink( $overview ) ) . '">' . $overview_inner . '</a>' : '<div class="library-overview library-overview--off">' . $overview_inner . '</div>'; // phpcs:ignore
					?>
				</div>
			</div>
			<ol class="library-nakshatras">
				<?php
				foreach ( oac_library_nakshatras() as $i => $nakshatra ) :
					list( $name, $deva, $deity ) = $nakshatra;
					$slug = sanitize_title( $name );
					$image_file = 'library/nak-' . $slug . '.webp';
					$picture = is_readable( get_theme_file_path( '/assets/images/' . $image_file ) )
						? '<div class="library-nakshatra__picture library-nakshatra__picture--image"><img src="' . esc_url( oac_library_asset( $image_file ) ) . '" alt="' . esc_attr( $name . ': the illustration of the nakshatra' ) . '" loading="lazy" decoding="async"></div>'
						: '<div class="library-nakshatra__picture"><span class="library-deva" lang="sa">' . esc_html( $deva ) . '</span></div>';
					$inner = $picture . '<b class="library-nakshatra__name">' . esc_html( $name ) . '</b><small class="library-nakshatra__deity">' . (int) ( $i + 1 ) . ' · ' . esc_html( $deity ) . '</small>';
					if ( isset( $live_children[ $slug ] ) ) :
						?>
						<li class="library-nakshatra library-nakshatra--live"><a class="library-nakshatra__link" href="<?php echo esc_url( get_permalink( $live_children[ $slug ] ) ); ?>"><?php echo $inner; // phpcs:ignore ?><em class="library-nakshatra__read">Read the article</em></a></li>
					<?php else : ?>
						<li class="library-nakshatra"><?php echo $inner; // phpcs:ignore ?></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ol>
			<p class="library-nakshatras__note">Under each name: its number and its deity. A gold frame marks a mansion whose article is already in the Library.</p>
		</div>
	</section>

	<?php
	$stories = array_values( array_filter( $oldest_first, static function ( $card ) {
		return in_array( 'myths', $card['topics'], true );
	} ) );
	if ( $stories ) :
		?>
		<section class="library-section library-section--light library-section--compact" id="sacred-stories" aria-labelledby="stories-title">
			<div class="library-container">
				<div class="library-head"><span class="library-deva library-head__deva" lang="sa">कथा</span><small class="library-head__gloss">Katha, story</small><h2 class="library-head__title" id="stories-title">Myths &amp; Sacred <i>Stories</i></h2><p class="library-head__intro">The narratives the tradition tells about the grahas, the stars and the measures of time, and what Jyotisha takes from them.</p></div>
				<div class="library-stories">
					<?php foreach ( $stories as $card ) : ?>
						<a class="library-story<?php echo $card['mine'] ? ' library-story--mine' : ''; ?>" href="<?php echo esc_url( $card['url'] ); ?>">
							<div class="library-story__figure"><?php echo oac_library_arch( $card['image'] ); // phpcs:ignore ?><div class="library-sill"></div></div>
							<div class="library-story__body">
								<small class="library-story__source"><?php echo esc_html( get_post_meta( $card['id'], 'lib_story_source', true ) ?: 'Myths & Sacred Stories' ); ?></small>
								<h3 class="library-story__title"><?php echo esc_html( $card['title'] ); ?></h3>
								<span class="library-deva library-story__deva" lang="sa"><?php echo esc_html( get_post_meta( $card['id'], 'lib_title_deva', true ) ); ?></span>
								<p class="library-story__text"><?php echo esc_html( wp_strip_all_tags( get_post_meta( $card['id'], 'lib_story_text', true ) ?: $card['excerpt'] ) ); ?></p>
								<div class="library-card__meta"><span class="library-card__level"><?php echo esc_html( $card['levelLine'] ); ?></span><?php echo oac_library_badge( $card ); // phpcs:ignore ?></div>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$catalogue = array(
		'cards' => $cards,
		'topics' => array_map( static function ( $topic ) {
			return array( 'slug' => $topic->slug, 'name' => html_entity_decode( $topic->name ) );
		}, $topics ),
		'courses' => array_map( static function ( $level, $course ) {
			return array( 'level' => $level, 'name' => $course[1] );
		}, array_keys( $courses ), $courses ),
	);
	?>
	<section class="library-section library-section--light library-section--compact library-catalogue" id="all" aria-labelledby="all-title">
		<div class="library-container">
			<div class="library-head"><span class="library-deva library-head__deva" lang="sa">ग्रन्थ</span><small class="library-head__gloss">Grantha, a written work</small><h2 class="library-head__title" id="all-title">All <i>Articles</i></h2></div>
			<script type="application/json" id="library-catalogue-data"><?php echo wp_json_encode( $catalogue, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?></script>
			<div id="library-catalogue">
				<?php /* Server copy for readers without JavaScript and for search engines; React replaces it. */ ?>
				<ul class="library-grid"><?php foreach ( $cards as $card ) { echo oac_library_card_html( $card ); } // phpcs:ignore ?></ul>
				<p class="library-catalogue__count"><?php echo esc_html( count( $cards ) . ( 1 === count( $cards ) ? ' article' : ' articles' ) ); ?></p>
			</div>
		</div>
	</section>

	<section class="library-cta" aria-labelledby="cta-title">
		<div class="library-container library-cta__inner">
			<div>
				<h2 class="library-cta__title" id="cta-title">Turn Knowledge into <i>Understanding</i></h2>
				<p class="library-cta__text">Go beyond reading about Jyotisha. Learn its principles, master its classical methods and develop the skills to interpret horoscopes with depth and precision.</p>
				<?php $first = oac_library_course_card( 1 ); ?>
				<a class="library-button library-button--light library-cta__button" href="<?php echo esc_url( $first ? $first['url'] : home_url( '/courses/' ) ); ?>">Explore Our Courses</a>
			</div>
			<ul class="library-cta__courses">
				<?php foreach ( array_keys( $courses ) as $level ) : $card = oac_library_course_card( $level ); if ( ! $card ) { continue; } ?>
					<li><a class="library-cta__course" href="<?php echo esc_url( $card['url'] ); ?>"><small class="library-cta__level">Level <?php echo (int) $level; ?></small><b class="library-cta__name"><?php echo esc_html( $card['title'] ); ?></b><span class="library-cta__price"><?php echo esc_html( $card['price_live'] ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
</main>
<?php
get_footer();
