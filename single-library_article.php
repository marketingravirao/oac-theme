<?php
/**
 * Knowledge Library article.
 * Header, contents strip, myth, the text (a preview for readers without access), invitation,
 * key terms, where it is studied, read next.
 */
defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$article = get_post();
	$id = $article->ID;
	$meta = static function ( $key ) use ( $id ) {
		return get_post_meta( $id, $key, true );
	};
	$parts = oac_library_article_parts( $article );
	$can_read = oac_library_can_read( $article );
	$toc = oac_library_toc( $parts['body'] );
	$topics = oac_library_topics_of( $article );
	$topic = $topics ? $topics[0] : null;
	$levels = oac_library_levels_of( $article );
	$course = $levels ? oac_library_course_card( $levels[0] ) : null;
	$terms = oac_library_key_terms( $article );

	$crumbs = array( array( 'Home', home_url( '/' ) ), array( 'Knowledge Library', oac_library_home_url() ) );
	if ( $topic ) {
		$crumbs[] = array( html_entity_decode( $topic->name ), oac_library_topic_url( $topic ) );
	}
	foreach ( array_reverse( get_post_ancestors( $article ) ) as $ancestor ) {
		if ( oac_library_is_live( $ancestor ) ) {
			$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
	}
	$crumbs[] = array( get_the_title(), '' );

	$marks = array();
	if ( $course ) {
		$marks[] = 'Studied in ' . $course['title'];
	}
	$marks[] = oac_library_read_minutes( $article ) . ' min read';
	$links = array();
	if ( $parts['myth'] ) {
		$links[] = array( 'Begin with the myth ↓', '#myth' );
	}
	if ( $terms ) {
		$links[] = array( 'Key terms ↓', '#terms' );
	}
	$header = $meta( 'lib_header' );
	// Contents in the hero band. Sections past the preview point a guest to the locked panel.
	$nav = array();
	foreach ( $toc as $i => $entry ) {
		$nav[] = array( $entry['label'], ( $can_read || 0 === $i ) ? '#' . $entry['anchor'] : '#members' );
	}
	?>
	<main id="main" class="library library--article">
		<?php
		get_template_part( 'template-parts/library/hero', null, array(
			'crumbs' => $crumbs,
			'deva' => $topic ? get_term_meta( $topic->term_id, 'lib_deva', true ) : '',
			'eyebrow' => $topic ? html_entity_decode( $topic->name ) : '',
			'eyebrow_url' => $topic ? oac_library_topic_url( $topic ) : '',
			'title' => get_the_title(),
			'subtitle' => $meta( 'lib_subtitle' ),
			'title_deva' => $meta( 'lib_title_deva' ),
			'lead' => $meta( 'lib_lead' ),
			'marks' => $marks,
			'links' => $links,
			'window' => $header,
			'svg' => 'diagram' === $header ? $meta( 'lib_header_svg' ) : '',
			'position' => $meta( 'lib_header_position' ),
			'image' => 'photo' === $header ? oac_library_image_url( $meta( 'lib_header_image' ), 'large' ) : '',
			'image_position' => $meta( 'lib_header_image_position' ),
			'labels' => $meta( 'lib_header_labels' ),
			'credit' => $meta( 'lib_header_credit' ),
			'plaque_deva' => $meta( 'lib_plaque_deva' ),
			'plaque_text' => $meta( 'lib_plaque_text' ),
			'label' => $meta( 'lib_header_label' ),
			'nav' => $nav,
		) );
		?>

		<?php echo oac_library_render_part( $parts['myth'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output ?>

		<section class="library-section library-section--light" aria-label="Article">
			<div class="library-container">
				<div class="library-text-wrap">
					<i class="library-rail" aria-hidden="true"></i><i class="library-rail library-rail--right" aria-hidden="true"></i>
					<article class="library-text">
						<?php echo oac_library_render_body( $parts['body'], ! $can_read ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output ?>
						<?php if ( ! $can_read ) : ?>
							<div class="library-locked library-text__members" id="members">
								<span class="library-deva library-locked__deva" lang="sa">अध्ययन</span>
								<h2 class="library-locked__title">Included with the course</h2>
								<p class="library-locked__text">
									<?php if ( $course ) : ?>
										The rest of this article is part of <?php echo esc_html( $course['title'] ); ?>. Students of the course read it in full, with six months of access to the course and its articles.
									<?php else : ?>
										The rest of this article is included with our courses.
									<?php endif; ?>
								</p>
								<div class="library-locked__actions">
									<?php if ( $course ) : ?><a class="library-button" href="<?php echo esc_url( $course['url'] . '#enrol' ); ?>">Enrol in <?php echo esc_html( $course['title'] ); ?></a><?php endif; ?>
									<?php if ( ! is_user_logged_in() ) : ?>
										<a class="library-link" href="<?php echo esc_url( add_query_arg( 'redirect_to', rawurlencode( get_permalink() ), home_url( '/login/' ) ) ); ?>">Already enrolled? Sign in</a>
									<?php else : ?>
										<a class="library-link" href="<?php echo esc_url( oac_library_home_url( 'all' ) ); ?>">Articles free to read</a>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>
						<p class="library-copy"><small>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Online Astrology Classes. This article and our original illustrations may not be reproduced without written permission. Short quotations with a link to this page are welcome. Images from other sources are credited separately.</small></p>
					</article>
				</div>
				<?php echo oac_library_render_part( $parts['invite'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output ?>
			</div>
		</section>

		<?php if ( $terms ) : $glossary = oac_library_glossary_url(); ?>
			<section class="library-section library-section--dark" id="terms" aria-labelledby="terms-title">
				<div class="library-container">
					<div class="library-heading">
						<span class="library-deva library-heading__deva" lang="sa">शब्द</span>
						<h2 class="library-heading__title" id="terms-title">Key Terms</h2>
						<p class="library-heading__intro"><?php echo esc_html( $meta( 'lib_terms_intro' ) ?: 'The Sanskrit words of this article. Each one opens in the Sanskrit Glossary.' ); ?></p>
					</div>
					<ul class="library-terms">
						<?php
						foreach ( $terms as $term ) :
							$inner = '<span class="library-term__word"><b class="library-term__name">' . esc_html( $term->name ) . '</b><span class="library-deva library-term__deva" lang="sa">' . esc_html( get_term_meta( $term->term_id, 'lib_deva', true ) ) . '</span></span><span class="library-term__definition">' . esc_html( $term->description ) . '</span>';
							?>
							<li class="library-terms__item">
								<?php if ( $glossary ) : ?>
									<a class="library-term" href="<?php echo esc_url( $glossary . '#' . $term->slug ); ?>"><?php echo $inner; // phpcs:ignore ?><i class="library-term__arrow" aria-hidden="true">→</i></a>
								<?php else : ?>
									<div class="library-term library-term--static" data-href="<?php echo esc_attr( '/' . OAC_LIBRARY_BASE . '/glossary/#' . $term->slug ); ?>"><?php echo $inner; // phpcs:ignore ?></div>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
					<p class="library-terms__all"><?php echo $glossary ? '<a class="library-link" href="' . esc_url( $glossary ) . '">Open the Sanskrit Glossary</a>' : '<span data-href="/' . esc_attr( OAC_LIBRARY_BASE ) . '/glossary/">Open the Sanskrit Glossary</span>'; ?></p>
				</div>
			</section>
		<?php endif; ?>

		<?php
		if ( $course ) :
			$lessons = oac_library_lessons( $course['post'] );
			$highlight = oac_library_lesson_numbers( $meta( 'lib_lessons' ) );
			?>
			<section class="library-section library-section--light" id="course" aria-labelledby="course-title">
				<div class="library-container">
					<div class="library-gate">
						<div class="library-heading">
							<span class="library-deva library-heading__deva" lang="sa">अध्ययन</span>
							<h2 class="library-heading__title" id="course-title">Where It Is <i>Studied</i></h2>
							<p class="library-heading__intro"><?php echo esc_html( $meta( 'lib_course_intro' ) ?: 'This subject is taught in ' . $course['title'] . ', in recorded video lessons.' ); ?></p>
						</div>
						<div class="library-course">
							<article class="library-folio library-folio--level-<?php echo (int) $course['level_number']; ?>">
								<div class="library-folio__window"><?php oac_course_illustration( 'level-' . (int) $course['level_number'] ); ?></div>
								<div class="library-folio__level"><span class="library-deva library-folio__numeral" lang="sa"><?php echo esc_html( $course['numeral'] ); ?></span><em class="library-folio__level-name"><?php echo esc_html( $course['level'] ); ?></em></div>
								<h3 class="library-folio__title"><?php echo esc_html( $course['title'] ); ?></h3>
								<p class="library-folio__text"><?php echo esc_html( $course['description'] ); ?></p>
								<div class="library-folio__price-row"><b class="library-folio__price"><?php echo esc_html( $course['price_only'] ); ?></b><span class="library-folio__lessons"><?php echo esc_html( $lessons ? count( $lessons ) . ' lessons' : $course['lessons'] ); ?></span></div>
								<p class="library-folio__gst"><?php echo esc_html( oac_study_tax( 0 ) ); ?></p>
								<div class="library-folio__actions"><a class="library-button" href="<?php echo esc_url( $course['url'] . '#enrol' ); ?>">Enrol</a><a class="library-link" href="<?php echo esc_url( $course['url'] ); ?>">Course details</a></div>
							</article>
							<div class="library-lessons">
								<h3 class="library-lessons__title">Course contents</h3>
								<?php if ( $lessons ) : ?>
									<p class="library-lessons__sub"><?php echo (int) count( $lessons ); ?> video lessons<?php if ( $highlight ) : ?><span class="library-lessons__key">✦ the lessons on the subject of this article</span><?php endif; ?></p>
									<ol class="library-lessons__list">
										<?php foreach ( $lessons as $i => $lesson ) : $on = in_array( $i + 1, $highlight, true ); ?>
											<li class="library-lessons__item<?php echo $on ? ' library-lessons__item--on' : ''; ?>"><b class="library-lessons__number"><?php echo (int) ( $i + 1 ); ?></b><span><?php echo esc_html( $lesson ); ?></span><?php if ( $on ) : ?><i class="library-lessons__mark" aria-label="on the subject of this article">✦</i><?php endif; ?></li>
										<?php endforeach; ?>
									</ol>
								<?php endif; ?>
								<?php if ( $course['level_number'] > 1 && ( $first = oac_library_course_card( 1 ) ) ) : ?>
									<p class="library-lessons__note">New to Jyotisha? Begin with <?php echo esc_html( $first['title'] ); ?>, the first course, which needs no prior knowledge.</p>
									<a class="library-link" href="<?php echo esc_url( $first['url'] ); ?>"><?php echo esc_html( $first['title'] ); ?></a>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$related = oac_library_related( $article, 'lib_related' );
		$also = oac_library_related( $article, 'lib_also' );
		if ( $related || $also ) :
			?>
			<section class="library-section library-section--dark" id="related" aria-labelledby="related-title">
				<div class="library-container">
					<div class="library-heading">
						<span class="library-deva library-heading__deva" lang="sa">सम्बन्ध</span>
						<h2 class="library-heading__title" id="related-title">Read <i>Next</i></h2>
						<p class="library-heading__intro"><?php echo esc_html( $meta( 'lib_related_intro' ) ?: 'More from the Knowledge Library.' ); ?></p>
					</div>
					<?php if ( $related ) : ?>
						<div class="library-related">
							<?php
							foreach ( $related as $item ) :
								$niche = oac_library_image_url( get_post_meta( $item->ID, 'lib_niche', true ), 'medium_large' );
								$inner = ( 'square' === get_post_meta( $item->ID, 'lib_niche_shape', true )
									? '<div class="library-square">' . ( $niche ? '<img class="library-square__image" src="' . esc_url( $niche ) . '" alt="" loading="lazy" decoding="async">' : '' ) . '</div>'
									: oac_library_arch( $niche ) . '<div class="library-sill"></div>' )
									. '<h3 class="library-related__title">' . esc_html( get_the_title( $item ) ) . '</h3>'
									. '<span class="library-deva library-related__deva" lang="sa">' . esc_html( get_post_meta( $item->ID, 'lib_title_deva', true ) ) . '</span>'
									. '<p class="library-related__text">' . esc_html( wp_strip_all_tags( get_the_excerpt( $item ) ) ) . '</p>';
								if ( oac_library_is_live( $item ) ) :
									?>
									<a class="library-related__card" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo $inner; // phpcs:ignore ?></a>
								<?php else : ?>
									<div class="library-related__card library-related__card--off"><?php echo $inner; // phpcs:ignore ?></div>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( $also ) : ?>
						<div class="library-inscription"><span>Also in the Library</span></div>
						<ul class="library-also">
							<?php
							foreach ( $also as $item ) :
								$item_topics = oac_library_topics_of( $item );
								$inner = '<small class="library-also__topic">' . esc_html( $item_topics ? html_entity_decode( $item_topics[0]->name ) : 'Knowledge Library' ) . '</small><b class="library-also__title">' . esc_html( get_the_title( $item ) ) . '</b>';
								?>
								<li class="library-also__item"><?php echo oac_library_is_live( $item ) ? '<a class="library-also__card" href="' . esc_url( get_permalink( $item ) ) . '">' . $inner . '</a>' : '<span class="library-also__card library-also__card--off">' . $inner . '</span>'; // phpcs:ignore ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
