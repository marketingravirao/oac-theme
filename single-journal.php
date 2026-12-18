<?php
/**
 * One Journal article.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$journal_url = get_post_type_archive_link( OAC_JOURNAL_TYPE );
	$category = oac_journal_primary_category();
	$tags = get_the_terms( get_the_ID(), 'journal_tag' );
	$related = oac_journal_related( get_the_ID() );
	?>
	<main class="journal" id="primary">
		<article <?php post_class( 'journal-article' ); ?>>
			<header class="journal-hero journal-hero--article">
				<div class="journal-container journal-article__head">
					<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oac-theme' ); ?>">
						<ol class="journal-crumbs">
							<li class="journal-crumbs__item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'oac-theme' ); ?></a></li>
							<li class="journal-crumbs__item"><a href="<?php echo esc_url( $journal_url ); ?>"><?php esc_html_e( 'Journal', 'oac-theme' ); ?></a></li>
							<?php if ( $category ) : ?>
								<li class="journal-crumbs__item"><a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( oac_journal_term_name( $category ) ); ?></a></li>
							<?php endif; ?>
						</ol>
					</nav>
					<p class="journal-hero__eyebrow"><span class="journal-deva journal-hero__deva" lang="sa">ज्योतिर्मय</span><em class="journal-hero__gloss"><?php echo $category ? '<a href="' . esc_url( get_term_link( $category ) ) . '">' . esc_html( oac_journal_term_name( $category ) ) . '</a>' : esc_html__( 'The Journal', 'oac-theme' ); ?></em></p>
					<h1 class="journal-hero__title journal-article__title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="journal-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
					<p class="journal-article__meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<span class="journal-article__dot" aria-hidden="true">✦</span>
						<span><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min read', 'oac-theme' ), oac_journal_read_minutes() ) ); ?></span>
					</p>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="journal-article__cover">
					<span class="journal-article__frame"><?php the_post_thumbnail( 'large', array( 'class' => 'journal-article__image', 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '' ) ); ?></span>
					<?php $caption = get_the_post_thumbnail_caption(); ?>
					<?php if ( $caption ) : ?>
						<figcaption class="journal-article__caption"><?php echo esc_html( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<section class="journal-section journal-section--light journal-article__body">
				<div class="journal-container">
					<div class="journal-text">
						<?php the_content(); ?>
						<?php wp_link_pages( array( 'before' => '<nav class="journal-text__pages">', 'after' => '</nav>' ) ); ?>
					</div>
					<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
						<div class="journal-article__tags">
							<span class="journal-article__tags-label"><?php esc_html_e( 'Topics', 'oac-theme' ); ?></span>
							<ul class="journal-article__tag-list">
								<?php foreach ( $tags as $tag ) : ?>
									<li><a class="journal-chip" href="<?php echo esc_url( get_term_link( $tag ) ); ?>"><?php echo esc_html( oac_journal_term_name( $tag ) ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
					<p class="journal-article__back"><a class="journal-link" href="<?php echo esc_url( $journal_url ); ?>"><?php esc_html_e( '← All Journal articles', 'oac-theme' ); ?></a></p>
				</div>
			</section>
		</article>

		<?php if ( $related ) : ?>
			<section class="journal-section journal-section--light journal-related" aria-labelledby="journal-related-title">
				<div class="journal-container">
					<div class="journal-head">
						<span class="journal-deva journal-head__deva" lang="sa">सम्बन्ध</span>
						<h2 class="journal-head__title" id="journal-related-title"><?php esc_html_e( 'Keep', 'oac-theme' ); ?> <i><?php esc_html_e( 'reading', 'oac-theme' ); ?></i></h2>
					</div>
					<div class="journal-grid">
						<?php foreach ( $related as $item ) : ?>
							<?php get_template_part( 'template-parts/journal/card', null, array( 'post' => $item ) ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/journal/invite' ); ?>
	</main>
	<?php
endwhile;

get_footer();
