<?php
/**
 * One Journal post, design “Jyotirmaya”: hero with the rubric plaque, a brass band of links to the
 * sections, the article with Method & Sources folded under “Read more” and the copyright line,
 * Read Next and the courses. The extra fields come from
 * the Journal post box (inc/journal/landing.php); every one of them has a plain default.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$item = get_post();
	$meta = static function ( $key ) use ( $item ) {
		return trim( (string) get_post_meta( $item->ID, $key, true ) );
	};
	$journal_url = get_post_type_archive_link( OAC_JOURNAL_TYPE );
	$category = oac_journal_primary_category( $item );
	$rubric = $category ? ( oac_journal_rubrics()[ $category->slug ] ?? null ) : null;
	$rubric_name = $category ? oac_journal_term_name( $category ) : 'Journal';
	$deva = $rubric ? $rubric[1] : 'ज्योतिर्मय';
	$gloss = $rubric ? $rubric[2] : 'Jyotirmaya, full of light';
	$image_id = (int) $meta( 'jr_month_image' ) ?: get_post_thumbnail_id( $item );
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : get_theme_file_uri( '/assets/images/journal/journal-hero-lamp.jpg' );
	$head = array_map( 'trim', explode( '|', $meta( 'jr_head' ) ) );
	$method = $meta( 'jr_method' );
	// School news (The Courtyard) has its own design: no Sanskrit labels, its framed blocks come from
	// the post itself (custom HTML) and close with their own copyright line; articles always get one here.
	$is_news = oac_journal_is_news( $item );
	// A news post written as framed blocks (<section> … .lx-fr) is printed as it is; plain text gets one frame.
	$news_blocks = $is_news && false !== strpos( $item->post_content, 'lx-fr' );
	$related = oac_journal_related( $item, 3 );

	$crumbs = array( array( 'Home', home_url( '/' ) ), array( 'Journal', $journal_url ) );
	if ( $category ) {
		$crumbs[] = array( $rubric_name, get_term_link( $category ) );
	}

	$band = $news_blocks ? oac_journal_news_band( $item ) : oac_journal_band( $item );
	if ( $method ) {
		$band[] = array( 'Method & Sources', '#method' );
	}
	if ( $related ) {
		$band[] = array( 'Read Next', '#more' );
	}
	?>
	<main id="primary" class="jr-page">
		<section class="ph lb-ph lx-ph jr-ph jr-post-ph<?php echo $is_news ? ' jn-ph' : ''; ?>" aria-labelledby="jr-title">
			<div class="ph-in">
				<div class="ph-copy">
					<nav aria-label="Breadcrumb"><ol class="crumbs">
						<?php foreach ( $crumbs as $crumb ) : ?><li><a href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a></li><?php endforeach; ?>
					</ol></nav>
					<?php if ( $is_news ) : ?>
						<div class="ph-lv"><em><?php echo esc_html( $rubric_name ); ?> · School news</em></div>
					<?php else : ?>
						<div class="ph-lv"><span class="deva" lang="sa"><?php echo esc_html( $deva ); ?></span><em><?php echo esc_html( $gloss ); ?></em></div>
					<?php endif; ?>
					<h1 id="jr-title"><?php echo $meta( 'jr_h1' ) ? oac_journal_inline( $meta( 'jr_h1' ) ) : esc_html( get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput -- kses in the helper ?><?php if ( $meta( 'jr_h1_sub' ) ) : ?><span class="vh">: </span><span class="lb-h1s"><?php echo esc_html( $meta( 'jr_h1_sub' ) ); ?></span><?php endif; ?></h1>
					<?php $lead = $meta( 'jr_lead' ) ?: ( has_excerpt() ? get_the_excerpt() : '' ); ?>
					<?php if ( $lead ) : ?><p class="ph-sub"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
					<p class="jr-pmeta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time> · <?php echo esc_html( oac_journal_minutes( $item ) . ' ' . ( $meta( 'jr_read_unit' ) ?: 'min read' ) ); ?> · By Online Astrology Classes</p>
				</div>
				<div class="ph-fit"<?php echo $image_id ? ' role="img" aria-label="' . esc_attr( get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ?: get_the_title() ) . '"' : ''; ?>>
					<div class="ph-fig lb-phw">
						<div class="ph-line"></div>
						<div class="ph-win"><img class="ph-photo" src="<?php echo esc_url( $image_url ); ?>" alt="" style="object-position:<?php echo esc_attr( $meta( 'jr_image_position' ) ?: '50% 40%' ); ?>" fetchpriority="high"></div>
						<?php $plaque_style = $meta( 'jr_plaque_bottom' ) ? ' style="bottom:' . (int) $meta( 'jr_plaque_bottom' ) . 'px"' : ''; ?>
						<?php if ( $is_news ) : ?>
							<div class="ph-plq jn-plq"<?php echo $plaque_style; // phpcs:ignore WordPress.Security.EscapeOutput -- an integer ?>><b><?php echo esc_html( $rubric_name ); ?></b><small>School news</small></div>
						<?php else : ?>
							<div class="ph-plq"<?php echo $plaque_style; // phpcs:ignore WordPress.Security.EscapeOutput -- an integer ?>><span class="deva" lang="sa"><?php echo esc_html( $deva ); ?></span><b><?php echo esc_html( $rubric_name ); ?></b></div>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<?php if ( $band ) : ?>
				<div class="ph-band ph-band-nav"><nav class="ph-jump" aria-label="On this page"><ul>
					<?php foreach ( $band as $link ) : ?><li><a href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a></li><?php endforeach; ?>
				</ul></nav></div>
			<?php else : ?>
				<div class="ph-band"></div>
			<?php endif; ?>
		</section>

		<?php if ( $news_blocks ) : ?>
			<?php the_content(); ?>
		<?php else : ?>
		<section class="c-sec c-light lx-sec<?php echo $is_news ? ' jn-sec' : ''; ?>" id="article" aria-labelledby="ar-h">
			<div class="wrap lx-fr">
				<div class="lx-hd"><?php if ( ! $is_news ) : ?><span class="deva" lang="sa"><?php echo esc_html( $head[0] ?: $deva ); ?></span><small><?php echo esc_html( $head[1] ?? $gloss ); ?></small><?php endif; ?><h2 id="ar-h"><?php echo ! empty( $head[2] ) ? oac_journal_inline( $head[2] ) : ( $is_news ? ( $meta( 'jr_h1' ) ? oac_journal_inline( $meta( 'jr_h1' ) ) : esc_html( get_the_title() ) ) : esc_html( $rubric_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- kses in the helper ?></h2></div>
				<article class="jr-art"><?php the_content(); ?></article>
				<?php if ( $method ) : ?>
					<details class="jr-more-src" id="method">
						<summary class="btn"><span class="o">Read more: Method &amp; Sources</span><span class="c">Close Method &amp; Sources</span></summary>
						<div class="jr-art jr-meth"><?php echo wp_kses_post( $method ); ?></div>
					</details>
				<?php endif; ?>
				<?php if ( $is_news ) : ?>
					<p class="jn-copy">© <?php echo esc_html( get_the_date( 'Y' ) ); ?> Online Astrology Classes. This article and our original illustrations may not be reproduced without written permission. Short quotations with a link to this page are welcome. Images from other sources are credited separately.</p>
				<?php else : ?>
					<p class="jr-copy"><small>© <?php echo esc_html( get_the_date( 'Y' ) ); ?> Online Astrology Classes. This article and our original illustrations may not be reproduced without written permission. Short quotations with a link to this page are welcome. Images from other sources are credited separately.</small></p>
				<?php endif; ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( $related ) : ?>
			<section class="c-sec c-light lx-sec" id="more" aria-labelledby="mo-h">
				<div class="wrap lx-fr">
					<div class="lx-hd"><?php if ( ! $is_news ) : ?><span class="deva" lang="sa">आगे पढ़ें</span><small>Read next</small><?php endif; ?><h2 id="mo-h">Read <i>Next</i></h2></div>
					<ul class="lx-grid lx-g3 jr-grid">
						<?php foreach ( $related as $other ) : ?>
							<?php get_template_part( 'template-parts/journal/jr-card', null, array( 'post' => $other ) ); ?>
						<?php endforeach; ?>
					</ul>
					<div class="jr-more"><a class="btn" href="<?php echo esc_url( $journal_url ); ?>">Back to the Journal</a></div>
				</div>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/journal/jr-courses' ); ?>
	</main>
	<?php
endwhile;

get_footer();
