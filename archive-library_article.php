<?php
/**
 * Knowledge Library home (/knowledge-library/), design v9 (24 Dec 2026).
 * Header, How It Works, Explore (the nine topics, each opens its rubric page), Featured Reading,
 * the Nakshatra Collection, Myths & Sacred Stories, All Articles (search, sort, filters:
 * assets/js/library-home.js) and the courses. Only published articles have cards.
 */
defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;
$cards = array_map( 'oac_library_card_data', $wp_query->posts ); // newest first
// Featured reading and the stories follow the order they were written in (oldest first).
$oldest_first = array_reverse( $cards );
$topics = oac_library_topics();
$courses = oac_library_seed_courses();
?>
<main <?php echo oac_lx_main_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php
	echo oac_lx_hero( array( // phpcs:ignore WordPress.Security.EscapeOutput
		'crumbs' => array( array( 'Home', home_url( '/' ) ), array( 'Knowledge Library', '' ) ),
		'deva' => 'ज्ञान',
		'gloss' => 'Jnana, knowledge',
		'title' => 'Knowledge Library',
		'subtitle' => 'Explore the depth and diversity of Jyotisha',
		'lead' => 'Discover the sky behind the calculations, the sacred stories behind the symbols, the classical texts behind the teachings, and the principles behind the art of prediction.',
		'lead2' => 'The Knowledge Library brings together classical wisdom, Sanskrit terminology, sacred narratives and practical astrological knowledge. A growing educational resource for students, practitioners and everyone seeking a deeper understanding of Jyotisha.',
		'access' => oac_lx_access_line(),
		'go' => array( array( 'Explore the topics ↓', '#explore' ), array( 'All articles ↓', '#all' ) ),
		'labels' => array( array( 'कृत्तिका', 'Krittika', '48%', '15%' ), array( 'रोहिणी', 'Rohini', '24%', '88%' ) ),
		'credit' => 'Giuseppe Donatiello · <a href="https://commons.wikimedia.org/wiki/File:Iades_and_Pleiades_(32446251210).jpg" rel="noopener">CC0</a>',
		'plaque_deva' => 'ज्योतिष',
		'plaque_text' => 'Jyotisha, the science of the heavenly lights',
		'label' => 'The night sky in Taurus: the blue cluster of the Pleiades at the top right and the red star Aldebaran among the Hyades at the bottom left.',
		'jump' => array(
			array( 'How It Works', '#how' ), array( 'Explore', '#explore' ), array( 'Featured', '#featured' ), array( 'Nakshatras', '#nakshatra-collection' ),
			array( 'Sacred Stories', '#sacred-stories' ), array( 'All Articles', '#all' ), array( 'Courses', '#courses' ),
		),
	) );
	?>

	<section class="c-sec c-light lx-sec lx-how2" id="how" aria-labelledby="how-h">
		<div class="c-jy-mid lx-vmid"><div class="wrap lx-fr">
			<?php echo oac_lx_head( 'विधि', 'Vidhi, the way it works', 'How the Library <i>Works</i>', 'how-h' ); // phpcs:ignore ?>
			<ul class="lx-how-l lx-how3">
				<li><span class="lx-hn">1</span><b>Included with Your Course</b><p>Access the Knowledge Library as part of your course enrolment, with six months of access and no separate subscription required.</p></li>
				<li><span class="lx-hn">2</span><b>Knowledge That Complements Your Studies</b><p>Each course unlocks a collection of articles related to its curriculum, helping you deepen your understanding beyond the lessons.</p></li>
				<li><span class="lx-hn">3</span><b>Open to Everyone</b><p>Explore selected articles in full and preview the entire collection before enrolling.</p></li>
			</ul>
		</div></div>
	</section>

	<?php echo oac_lx_topics( 'explore', 'exp-h', 'Explore the <i>Library</i>', 'Nine paths into Jyotisha, from the principles of the chart and the sky behind it to the sacred stories, the classical texts and the language of the tradition.' ); // phpcs:ignore ?>

	<?php
	$featured = array_values( array_filter( $oldest_first, static function ( $card ) {
		return (bool) get_post_meta( $card['id'], 'lib_featured', true );
	} ) );
	if ( $featured ) :
		$all_free = count( array_filter( $featured, static function ( $c ) {
			return 'free' === $c['access'];
		} ) ) === count( $featured );
		$featured = array_slice( $featured, 0, 3 );
		?>
		<section class="c-sec c-light lx-sec" id="featured-sec" aria-labelledby="feat-h">
			<div class="c-jy-mid lx-vmid"><div class="wrap lx-fr">
				<?php echo oac_lx_head( 'आरम्भ', 'Arambha, beginning', 'Featured <i>Reading</i>', 'feat-h', $all_free ? ( 3 === count( $featured ) ? 'Three articles free to read in full: a good place to begin.' : 'Articles free to read in full: a good place to begin.' ) : 'A good place to begin.', 'featured' ); // phpcs:ignore ?>
				<ul class="lx-grid lx-g3"><?php foreach ( $featured as $card ) { echo oac_lx_card( $card ); } // phpcs:ignore ?></ul>
			</div></div>
		</section>
	<?php endif; ?>

	<?php
	$overview = get_page_by_path( 'the-27-nakshatras', OBJECT, OAC_LIBRARY_TYPE );
	$live_children = array();
	if ( $overview ) {
		foreach ( get_children( array( 'post_parent' => $overview->ID, 'post_type' => OAC_LIBRARY_TYPE, 'post_status' => 'publish' ) ) as $child ) {
			if ( ! post_password_required( $child ) ) {
				$live_children[ $child->post_name ] = $child;
			}
		}
	}
	$soon = oac_library_nakshatras_soon();
	?>
	<section class="c-sec c-dark dk lx-sec" id="nakshatra-collection" aria-labelledby="nak-h">
		<div class="c-jy-mid lx-vmid"><div class="wrap lx-fr">
			<?php echo oac_lx_head( 'नक्षत्र', 'Nakshatra, lunar mansion', 'The Nakshatra <i>Collection</i>', 'nak-h', 'The twenty-seven mansions of the Moon, each with its stars, its deity and its story. Begin with the overview; the mansions open one by one as their articles are published.' ); // phpcs:ignore ?>
			<?php if ( $overview && oac_library_is_live( $overview ) ) : ?>
				<div class="lx-ovw"><a class="lx-ov" href="<?php echo esc_url( get_permalink( $overview ) ); ?>"><span class="deva" lang="sa">नक्षत्र</span><span><b>The 27 Nakshatras</b><small>The overview · <?php echo esc_html( oac_library_level_line( $overview ) ); ?></small></span></a></div>
			<?php endif; ?>
			<ol class="lx-nak">
				<?php
				foreach ( oac_library_nakshatras() as $i => $nakshatra ) :
					list( $name, $deva, $deity ) = $nakshatra;
					$slug = sanitize_title( $name );
					$image_file = 'library/nak-' . $slug . '.webp';
					$picture = is_readable( get_theme_file_path( '/assets/images/' . $image_file ) )
						? '<div class="lx-npic lx-hasimg"><img src="' . esc_url( oac_library_asset( $image_file ) ) . '" alt="' . esc_attr( $name . ': the illustration of the nakshatra' ) . '" loading="lazy" decoding="async"></div>'
						: '<div class="lx-npic"><span class="deva" lang="sa">' . esc_html( $deva ) . '</span></div>';
					$inner = $picture . '<b class="lx-nm">' . esc_html( $name ) . '</b><small>' . (int) ( $i + 1 ) . ' · ' . esc_html( $deity ) . '</small>';
					if ( isset( $live_children[ $slug ] ) ) :
						?>
						<li class="lx-on"><a href="<?php echo esc_url( get_permalink( $live_children[ $slug ] ) ); ?>"><?php echo $inner; // phpcs:ignore ?><em>Read the article</em></a></li>
					<?php elseif ( in_array( $slug, $soon, true ) ) : ?>
						<li class="lx-soon"><?php echo $inner; // phpcs:ignore ?><em>Coming soon</em></li>
					<?php else : ?>
						<li><?php echo $inner; // phpcs:ignore ?></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ol>
			<p class="lx-note">Under each name: its number and its deity.</p>
		</div></div>
	</section>

	<?php
	// The stories: myths that carry a story text for this block.
	$stories = array_values( array_filter( $oldest_first, static function ( $card ) {
		return in_array( 'myths', $card['topics'], true ) && '' !== trim( (string) get_post_meta( $card['id'], 'lib_story_text', true ) );
	} ) );
	if ( $stories ) :
		?>
		<section class="c-sec c-light lx-sec" id="sacred-stories" aria-labelledby="myth-h">
			<div class="c-jy-mid lx-vmid"><div class="wrap lx-fr">
				<?php echo oac_lx_head( 'कथा', 'Katha, story', 'Myths &amp; Sacred <i>Stories</i>', 'myth-h', 'The narratives the tradition tells about the grahas, the stars and the measures of time, and what Jyotisha takes from them.' ); // phpcs:ignore ?>
				<div class="lx-stories">
					<?php foreach ( $stories as $card ) : ?>
						<a class="lx-story<?php echo $card['mine'] ? ' lx-has' : ''; ?>" href="<?php echo esc_url( $card['url'] ); ?>" data-level="<?php echo esc_attr( implode( ' ', $card['levels'] ) ); ?>">
							<div class="lx-sfig"><?php echo oac_lx_arch( $card['image'] ); // phpcs:ignore ?><div class="c-sill"></div></div>
							<div class="lx-stx">
								<small><?php echo esc_html( get_post_meta( $card['id'], 'lib_story_source', true ) ?: 'Myths & Sacred Stories' ); ?></small>
								<h3><?php echo esc_html( $card['title'] ); ?></h3>
								<span class="deva" lang="sa"><?php echo esc_html( get_post_meta( $card['id'], 'lib_title_deva', true ) ); ?></span>
								<p><?php echo esc_html( wp_strip_all_tags( get_post_meta( $card['id'], 'lib_story_text', true ) ) ); ?></p>
								<?php echo oac_lx_meta( $card ); // phpcs:ignore ?>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div></div>
		</section>
	<?php endif; ?>

	<section class="c-sec c-light lx-sec lx-cat" id="all" aria-labelledby="all-h">
		<div class="c-jy-mid lx-vmid"><div class="wrap lx-fr">
			<?php echo oac_lx_head( 'ग्रन्थ', 'Grantha, a written work', 'All <i>Articles</i>', 'all-h' ); // phpcs:ignore ?>
			<div class="lx-tools">
				<label class="lx-search"><span class="vh">Search articles and Sanskrit terms</span><svg viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="8.5" cy="8.5" r="6"/><path d="M13 13l5 5"/></svg><input type="search" placeholder="Search by title or term: Lagna, Rahu, Tithi…" autocomplete="off"></label>
				<label class="lx-sort"><span>Sort</span><select><option value="new">Newest first</option><option value="az">A to Z</option></select></label>
			</div>
			<div class="lx-filters" role="group" aria-label="Filter the articles">
				<div class="lx-frow"><span class="lx-fl">Topic</span><button type="button" class="lx-chip on" data-f="topic" data-v="" aria-pressed="true">All topics</button><?php foreach ( $topics as $topic ) : ?><button type="button" class="lx-chip" data-f="topic" data-v="<?php echo esc_attr( $topic->slug ); ?>" aria-pressed="false"><?php echo esc_html( html_entity_decode( $topic->name ) ); ?></button><?php endforeach; ?></div>
				<div class="lx-frow"><span class="lx-fl">Course</span><button type="button" class="lx-chip on" data-f="level" data-v="" aria-pressed="true">All courses</button><?php foreach ( $courses as $level => $course ) : ?><button type="button" class="lx-chip" data-f="level" data-v="<?php echo (int) $level; ?>" aria-pressed="false"><?php echo esc_html( $course[1] ); ?></button><?php endforeach; ?></div>
				<div class="lx-frow"><span class="lx-fl">Access</span><button type="button" class="lx-chip on" data-f="access" data-v="" aria-pressed="true">All</button><button type="button" class="lx-chip" data-f="access" data-v="free" aria-pressed="false">Free to Read</button><button type="button" class="lx-chip" data-f="access" data-v="course" aria-pressed="false">Included with a course</button></div>
			</div>
			<p class="lx-count" aria-live="polite"><?php echo esc_html( count( $cards ) . ( 1 === count( $cards ) ? ' article' : ' articles' ) ); ?></p>
			<ul class="lx-grid lx-g3 lx-all"><?php foreach ( $cards as $card ) { echo oac_lx_card( $card ); } // phpcs:ignore ?></ul>
			<p class="lx-none" hidden>No article matches yet. Try another word or clear the filters.</p>
		</div></div>
	</section>

	<?php echo oac_lx_courses(); // phpcs:ignore ?>
</main>
<?php
get_footer();
