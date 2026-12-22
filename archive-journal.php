<?php
/**
 * The Journal, design “Jyotirmaya”. One template for:
 * - /journal/ (page one): hero, The Sky This Month, Latest Posts, the rubrics, The Courtyard (school news), courses;
 * - /journal/all/ (and /journal/page/N/): all articles, nine a page;
 * - a rubric (/journal/category/<slug>/) or a tag, through taxonomy-journal_*.php.
 * On the landing page every block is shown; items still in preparation say “Coming soon”.
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;
$journal_url = get_post_type_archive_link( OAC_JOURNAL_TYPE );
$term = is_tax( array( 'journal_category', 'journal_tag' ) ) ? get_queried_object() : null;
$paged = max( 1, (int) get_query_var( 'paged' ) );
$items = $wp_query->posts;
$all = (bool) get_query_var( 'oac_journal_all' );
$landing = ! $term && 1 === $paged && ! $all;
$rubrics = oac_journal_rubrics();
?>
<main id="primary" class="jr-page">
<?php
if ( $landing ) :
	$month = oac_journal_rubric_posts( 'sky-this-month', 1 );
	$month = $month ? $month[0] : null;
	$news = oac_journal_rubric_posts( OAC_JOURNAL_NEWS, 3 );
	// Latest Posts: the newest articles without this month's issue (it has its own block above),
	// an article marked “wide first card” (jr_pin) ahead of the rest; then cards of articles in
	// preparation, up to five cards in all. The first card is the wide one.
	if ( $month ) {
		$items = array_values( array_filter( $items, static function ( $item ) use ( $month ) {
			return $item->ID !== $month->ID;
		} ) );
	}
	usort( $items, static function ( $a, $b ) {
		return (int) (bool) get_post_meta( $b->ID, 'jr_pin', true ) <=> (int) (bool) get_post_meta( $a->ID, 'jr_pin', true )
			?: strcmp( $b->post_date, $a->post_date );
	} );
	$soon = array();
	foreach ( oac_journal_coming_soon() as $slug => $card ) {
		if ( count( $items ) + count( $soon ) < OAC_JOURNAL_LATEST && ! oac_journal_published_url( $slug ) ) {
			$soon[] = array( 'rubric' => $card[0], 'title' => $card[1], 'text' => $card[2], 'image' => $card[3], 'arch' => $card[4] );
		}
	}

	$band = array();
	$links = array();
	if ( $month ) {
		$band[] = array( 'This Month', '#this-month' );
		$links[] = array( 'This month’s sky ↓', '#this-month' );
	}
	$band[] = array( 'Latest', '#latest' );
	$links[] = array( 'Latest posts ↓', '#latest' );
	$band[] = array( 'Rubrics', '#rubrics' );
	$band[] = array( 'Ask Dr. Ravi Rao', '#ask' );
	$band[] = array( 'Star Stories', '#stars' );
	if ( $news ) {
		$band[] = array( 'The Courtyard', '#courtyard' );
	}
	$band[] = array( 'Courses', '#courses' );

	get_template_part( 'template-parts/journal/jr-hero', null, array(
		'crumbs' => array( array( 'Home', home_url( '/' ) ), array( 'Journal', '' ) ),
		'subtitle' => 'Illuminating Jyotisha',
		'lead' => 'The sky of each month as Jyotisha reads it: transits and eclipses, festivals and their dates, the stories of the stars and answers from Dr. Ravi Rao.',
		'lead2' => 'The journal of Online Astrology Classes is open to everyone. Every date is calculated in the sidereal zodiac with the Lahiri ayanamsha and checked against astronomical sources.',
		'links' => $links,
		'band' => $band,
	) );

	if ( $month ) :
		$image_id = (int) get_post_meta( $month->ID, 'jr_month_image', true ) ?: get_post_thumbnail_id( $month );
		$kicker = get_post_meta( $month->ID, 'jr_kicker', true );
		$days = oac_journal_days( $month );
		?>
		<section class="c-sec c-light lx-sec" id="this-month" aria-labelledby="tm-h">
			<div class="wrap lx-fr">
				<div class="lx-hd"><span class="deva" lang="sa">आकाश</span><small>Akasha, the sky</small><h2 id="tm-h">The Sky This <i>Month</i></h2><p>Each month opens with one issue: what the planets do, when the Moon is new and full, and which days the tradition marks.</p></div>
				<a class="jr-month" href="<?php echo esc_url( get_permalink( $month ) ); ?>">
					<div class="jr-mfig jr-sc">
						<?php if ( $image_id ) : ?>
							<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'jr-mscene', 'decoding' => 'async' ) ); ?>
						<?php endif; ?>
					</div>
					<div class="jr-mtx">
						<?php if ( $kicker ) : ?><span class="jr-kick"><?php echo oac_journal_deva_html( $kicker ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper ?></span><?php endif; ?>
						<h3><?php echo oac_journal_title_html( get_the_title( $month ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper ?></h3>
						<p><?php echo esc_html( get_post_meta( $month->ID, 'jr_month_text', true ) ?: oac_journal_excerpt( $month, 60 ) ); ?></p>
						<span class="jr-by">By Online Astrology Classes · <?php echo esc_html( oac_journal_minutes( $month ) ); ?> min read</span>
						<span class="btn"><?php echo esc_html( get_post_meta( $month->ID, 'jr_button', true ) ?: 'Read the issue' ); ?></span>
					</div>
				</a>
				<?php if ( $days ) : ?>
					<ol class="jr-days" aria-label="<?php echo esc_attr( 'Key dates: ' . get_the_title( $month ) ); ?>">
						<?php foreach ( $days as $day ) : ?>
							<li><span class="jr-dn"><?php echo esc_html( $day['day'] ); ?></span><span class="jr-dm"><?php echo esc_html( $day['month'] ); ?></span><?php echo oac_journal_day_icon_html( $day['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup ?><b><?php echo esc_html( $day['title'] ); ?></b><small><?php echo esc_html( $day['line'] ); ?></small></li>
						<?php endforeach; ?>
					</ol>
					<p class="jr-calc">Times are Indian Standard Time. Sidereal zodiac, Lahiri ayanamsha. Our own Panchanga calendar is in preparation.</p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="c-sec c-light lx-sec" id="latest" aria-labelledby="lt-h">
		<div class="wrap lx-fr">
			<div class="lx-hd"><span class="deva" lang="sa">नवीन</span><small>Navina, new</small><h2 id="lt-h">Latest <i>Posts</i></h2><p>New posts every week, all open to read.</p></div>
			<ul class="lx-grid lx-g3 jr-grid">
				<?php foreach ( $items as $i => $item ) : ?>
					<?php get_template_part( 'template-parts/journal/jr-card', null, array( 'post' => $item, 'lead' => 0 === $i ) ); ?>
				<?php endforeach; ?>
				<?php foreach ( $soon as $card ) : ?>
					<?php get_template_part( 'template-parts/journal/jr-soon-card', null, $card ); ?>
				<?php endforeach; ?>
			</ul>
			<div class="jr-more"><a class="btn" href="<?php echo esc_url( home_url( '/journal/all/' ) ); ?>">All posts</a></div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/journal/jr-rubrics' ); ?>
	<?php get_template_part( 'template-parts/journal/jr-ask' ); ?>
	<?php get_template_part( 'template-parts/journal/jr-stars' ); ?>

	<?php if ( $news ) : ?>
		<section class="c-sec c-light lx-sec" id="courtyard" aria-labelledby="nw-h">
			<div class="wrap lx-fr">
				<div class="lx-hd"><span class="deva" lang="sa">प्राङ्गण</span><small>Prangana, courtyard</small><h2 id="nw-h">The <i>Courtyard</i></h2><p>News of the school.</p></div>
				<ul class="jr-news">
					<?php foreach ( $news as $item ) : ?>
						<?php
						$video = (bool) preg_match( '/<iframe|<video|wp:embed|wp:video|\[video/i', $item->post_content );
						$label = get_post_meta( $item->ID, 'jr_link_label', true ) ?: ( $video ? 'Watch the video' : 'Read the news' );
						?>
						<li><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>"><?php echo esc_html( get_the_date( 'F Y', $item ) ); ?></time><div><h3><?php echo esc_html( get_the_title( $item ) ); ?></h3><p><?php echo esc_html( oac_journal_excerpt( $item, 30 ) ); ?></p></div><a class="lk" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/journal/jr-courses' ); ?>

<?php
else :
	// A rubric, a tag, or a later page of all posts.
	$rubric = $term && 'journal_category' === $term->taxonomy ? ( $rubrics[ $term->slug ] ?? null ) : null;
	if ( $term ) {
		$title = oac_journal_term_name( $term );
		$deva = $rubric ? $rubric[1] : 'ज्योतिर्मय';
		$gloss = $rubric ? $rubric[2] : ( 'journal_tag' === $term->taxonomy ? 'Posts on this topic' : 'Jyotirmaya, full of light' );
		$lead = $rubric ? $rubric[3] . '.' : wp_strip_all_tags( $term->description );
		$crumbs = array( array( 'Home', home_url( '/' ) ), array( 'Journal', $journal_url ), array( $title, '' ) );
	} else {
		$title = 'All Posts';
		$deva = 'ज्योतिर्मय';
		$gloss = 'Jyotirmaya, full of light';
		$lead = 'Every article of the journal, newest first.';
		$crumbs = array( array( 'Home', home_url( '/' ) ), array( 'Journal', $journal_url ), array( 'All posts', '' ) );
	}
	get_template_part( 'template-parts/journal/jr-hero', null, array(
		'crumbs' => $crumbs,
		'deva' => $deva,
		'gloss' => $gloss,
		'title' => $title,
		'lead' => $lead,
		'band' => array( array( 'Posts', '#posts' ), array( 'Rubrics', '#rubrics' ), array( 'Courses', '#courses' ) ),
	) );
	?>
	<section class="c-sec c-light lx-sec" id="posts" aria-labelledby="ps-h">
		<div class="wrap lx-fr">
			<div class="lx-hd"><span class="deva" lang="sa"><?php echo esc_html( $deva ); ?></span><small><?php echo esc_html( $gloss ); ?></small><h2 id="ps-h"><?php echo esc_html( $title ); ?></h2></div>
			<?php if ( $items ) : ?>
				<ul class="lx-grid lx-g3 jr-grid">
					<?php foreach ( $items as $item ) : ?>
						<?php get_template_part( 'template-parts/journal/jr-card', null, array( 'post' => $item ) ); ?>
					<?php endforeach; ?>
				</ul>
				<?php
				$pages = paginate_links( array( 'type' => 'array', 'mid_size' => 1, 'prev_text' => '← Newer', 'next_text' => 'Older →' ) );
				if ( $pages ) :
					?>
					<nav class="jr-pages" aria-label="Journal pages"><ul><?php foreach ( $pages as $link ) : ?><li><?php echo wp_kses_post( $link ); ?></li><?php endforeach; ?></ul></nav>
				<?php endif; ?>
			<?php else : ?>
				<div class="jr-empty">
					<p>Posts in preparation. New posts appear here as they are published.</p>
					<a class="btn" href="<?php echo esc_url( $journal_url ); ?>">Back to the Journal</a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/journal/jr-rubrics' ); ?>
	<?php get_template_part( 'template-parts/journal/jr-courses' ); ?>
<?php endif; ?>
</main>
<?php
get_footer();
