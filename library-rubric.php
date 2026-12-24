<?php
/**
 * Knowledge Library rubric page: /knowledge-library/<topic>/ (design v9, 24 Dec 2026).
 * Header, the topic's articles (main or secondary topic; built from the library_topic taxonomy,
 * so a new article appears here by itself), the other topics and the courses.
 * Loaded through oac_library_rubric_template().
 */
defined( 'ABSPATH' ) || exit;

$topic = oac_library_current_rubric();
$name = html_entity_decode( $topic->name );
$deva = get_term_meta( $topic->term_id, 'lib_deva', true );
$gloss = get_term_meta( $topic->term_id, 'lib_gloss', true );
$cards = array_map( 'oac_library_card_data', oac_library_topic_articles( $topic ) );

// The heading of the articles block: the last word in italics, as in the design.
$words = explode( ' ', $name );
$last = array_pop( $words );
$title_html = ( $words ? esc_html( implode( ' ', $words ) ) . ' ' : '' ) . '<i>' . esc_html( $last ) . '</i>';

get_header();
?>
<main <?php echo oac_lx_main_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php
	echo oac_lx_hero( array( // phpcs:ignore WordPress.Security.EscapeOutput
		'class' => 'lx-rph',
		'crumbs' => array( array( 'Home', home_url( '/' ) ), array( 'Knowledge Library', oac_library_home_url() ), array( $name, '' ) ),
		'deva' => $deva,
		'gloss' => $gloss,
		'title' => $name,
		'subtitle' => $topic->description,
		'lead' => oac_library_topic_intro( $topic ),
		'go' => array( array( 'The articles ↓', '#articles' ), array( 'Knowledge Library', oac_library_home_url() ) ),
		'plaque_deva' => $deva,
		'plaque_text' => $gloss,
		'label' => 'The night sky in Taurus: the Pleiades and the Hyades.',
		'jump' => array( array( 'Articles', '#articles' ), array( 'Other Topics', '#topics' ), array( 'Courses', '#courses' ), array( 'Knowledge Library', oac_library_home_url() ) ),
	) );
	?>

	<section class="c-sec c-light lx-sec" id="articles-sec" aria-labelledby="art-h">
		<div class="c-jy-mid lx-vmid"><div class="wrap lx-fr">
			<?php echo oac_lx_head( $deva, $gloss, $title_html, 'art-h', '', 'articles' ); // phpcs:ignore ?>
			<?php if ( $cards ) : ?>
				<p class="lx-count"><?php echo esc_html( count( $cards ) . ( 1 === count( $cards ) ? ' article' : ' articles' ) ); ?></p>
				<ul class="lx-grid lx-g3"><?php foreach ( $cards as $card ) { echo oac_lx_card( $card ); } // phpcs:ignore ?></ul>
			<?php else : ?>
				<div class="lx-prep"><span class="deva" lang="sa"><?php echo esc_html( $deva ); ?></span><h3>Articles in preparation</h3><p>The first articles of this topic are being written. Meanwhile, explore the other topics of the Library.</p><a class="btn" href="<?php echo esc_url( oac_library_home_url( 'all' ) ); ?>">See all articles</a></div>
			<?php endif; ?>
		</div></div>
	</section>

	<?php echo oac_lx_topics( 'topics', 'top-h', 'Other <i>Topics</i>', '', $topic->slug ); // phpcs:ignore ?>

	<?php echo oac_lx_courses(); // phpcs:ignore ?>
</main>
<?php
get_footer();
