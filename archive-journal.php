<?php
/**
 * The Journal: all articles, and (through taxonomy-journal_*.php) one category or one tag.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$journal_url = get_post_type_archive_link( OAC_JOURNAL_TYPE );
$term = ( is_tax( 'journal_category' ) || is_tax( 'journal_tag' ) ) ? get_queried_object() : null;
$paged = max( 1, (int) get_query_var( 'paged' ) );
$journal_posts = $GLOBALS['wp_query']->posts;
$featured = ( ! $term && 1 === $paged && $journal_posts ) ? array_shift( $journal_posts ) : null;
$categories = oac_journal_categories();

if ( $term ) {
	$title = oac_journal_term_name( $term );
	$eyebrow = 'journal_tag' === $term->taxonomy ? __( 'Articles tagged', 'oac-theme' ) : __( 'Category', 'oac-theme' );
	$intro = $term->description ? $term->description : sprintf(
		/* translators: %s: category or tag name */
		__( 'Journal articles on %s.', 'oac-theme' ),
		oac_journal_term_name( $term )
	);
} else {
	$title = __( 'The Journal', 'oac-theme' );
	$eyebrow = __( 'Jyotirmaya, full of light', 'oac-theme' );
	$intro = __( 'Insights into Vedic astrology, ancient wisdom and practical knowledge, with news from astronomy, the sky and Vastu.', 'oac-theme' );
}
?>
<main class="journal" id="primary">
	<section class="journal-hero" aria-labelledby="journal-title">
		<div class="journal-container journal-hero__inner">
			<div class="journal-hero__copy">
				<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oac-theme' ); ?>">
					<ol class="journal-crumbs">
						<li class="journal-crumbs__item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'oac-theme' ); ?></a></li>
						<?php if ( $term ) : ?>
							<li class="journal-crumbs__item"><a href="<?php echo esc_url( $journal_url ); ?>"><?php esc_html_e( 'Journal', 'oac-theme' ); ?></a></li>
							<li class="journal-crumbs__item" aria-current="page"><?php echo esc_html( oac_journal_term_name( $term ) ); ?></li>
						<?php else : ?>
							<li class="journal-crumbs__item" aria-current="page"><?php esc_html_e( 'Journal', 'oac-theme' ); ?></li>
						<?php endif; ?>
					</ol>
				</nav>
				<p class="journal-hero__eyebrow"><span class="journal-deva journal-hero__deva" lang="sa">ज्योतिर्मय</span><em class="journal-hero__gloss"><?php echo esc_html( $eyebrow ); ?></em></p>
				<h1 class="journal-hero__title" id="journal-title"><?php echo esc_html( $title ); ?></h1>
				<p class="journal-hero__lead"><?php echo esc_html( wp_strip_all_tags( $intro ) ); ?></p>
			</div>
			<div class="journal-hero__figure" aria-hidden="true">
				<span class="journal-hero__line"></span>
				<span class="journal-hero__window"><img class="journal-hero__niche" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/niche-deepa.webp' ) ); ?>" alt="" width="400" height="533" fetchpriority="high"></span>
				<span class="journal-hero__sill"></span>
			</div>
		</div>
	</section>

	<section class="journal-section journal-section--light journal-list" id="articles" aria-label="<?php esc_attr_e( 'Articles', 'oac-theme' ); ?>">
		<div class="journal-container">
			<?php if ( $categories ) : ?>
				<nav class="journal-filter" aria-label="<?php esc_attr_e( 'Journal categories', 'oac-theme' ); ?>">
					<span class="journal-filter__label"><?php esc_html_e( 'Topic', 'oac-theme' ); ?></span>
					<ul class="journal-filter__list">
						<li><a class="journal-chip<?php echo $term ? '' : ' journal-chip--on'; ?>" href="<?php echo esc_url( $journal_url ); ?>"<?php echo $term ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All articles', 'oac-theme' ); ?></a></li>
						<?php foreach ( $categories as $category ) : ?>
							<?php $on = $term && $term->term_id === $category->term_id; ?>
							<li><a class="journal-chip<?php echo $on ? ' journal-chip--on' : ''; ?>" href="<?php echo esc_url( get_term_link( $category ) ); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( oac_journal_term_name( $category ) ); ?> <span class="journal-chip__count"><?php echo (int) $category->count; ?></span></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<?php if ( $featured ) : ?>
				<div class="journal-list__featured">
					<?php get_template_part( 'template-parts/journal/card', null, array( 'post' => $featured, 'featured' => true, 'heading' => 'h2' ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $journal_posts ) : ?>
				<?php if ( $featured ) : ?>
					<h2 class="journal-list__heading"><?php esc_html_e( 'More from the', 'oac-theme' ); ?> <i><?php esc_html_e( 'Journal', 'oac-theme' ); ?></i></h2>
				<?php endif; ?>
				<div class="journal-grid">
					<?php foreach ( $journal_posts as $item ) : ?>
						<?php get_template_part( 'template-parts/journal/card', null, array( 'post' => $item, 'heading' => $featured ? 'h3' : 'h2' ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php elseif ( ! $featured ) : ?>
				<p class="journal-list__empty"><?php esc_html_e( 'New articles are on their way. Please look in again soon.', 'oac-theme' ); ?></p>
			<?php endif; ?>

			<?php
			$pagination = paginate_links(
				array(
					'type' => 'array',
					'mid_size' => 1,
					'prev_text' => __( '← Newer', 'oac-theme' ),
					'next_text' => __( 'Older →', 'oac-theme' ),
				)
			);
			if ( $pagination ) :
				?>
				<nav class="journal-pagination" aria-label="<?php esc_attr_e( 'Journal pages', 'oac-theme' ); ?>">
					<ul class="journal-pagination__list">
						<?php foreach ( $pagination as $link ) : ?>
							<li class="journal-pagination__item"><?php echo wp_kses_post( $link ); ?></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/journal/invite' ); ?>
</main>
<?php
get_footer();
