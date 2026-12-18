<?php
get_header();

// Order the core programme by level, then retain menu order for other published courses.
$path = array_column( oac_learning_path(), null, 'slug' );
$levels = array_flip( array_keys( $path ) );
$catalogue = oac_home_course_posts();
$questions = array(
	__( 'Where should I start if I am new to astrology?', 'oac-theme' ) => __( 'Start with Predictive Astrologer. You will learn how the signs, planets and houses fit together in a birth chart before making your first predictions.', 'oac-theme' ),
	__( 'I can already read a chart. Which level should I choose?', 'oac-theme' ) => __( 'Choose Professional Astrologer to practise interpreting the houses. If you are comfortable with interpretation and want to learn when events may happen, explore Master of Astrology. Guru of Astrology brings these methods together with specialised techniques.', 'oac-theme' ),
	__( 'Can I study at my own pace?', 'oac-theme' ) => __( 'Yes. Each of the four levels includes six months of access to recorded lessons. You can watch and revisit them on a computer, tablet or phone.', 'oac-theme' ),
	__( 'Can I try a lesson before enrolling?', 'oac-theme' ) => __( 'Yes. The demo lesson on our homepage lets you preview a recorded class with Dr. Ravi Rao.', 'oac-theme' ),
	__( 'How do I earn a certificate?', 'oac-theme' ) => __( 'Finish the lessons and pass the multiple-choice test at the end of your course to receive a digital certificate.', 'oac-theme' ),
);
usort( $catalogue, static function ( $a, $b ) use ( $levels ) {
	return ( $levels[ oac_study_slug( $a->ID ) ] ?? PHP_INT_MAX ) <=> ( $levels[ oac_study_slug( $b->ID ) ] ?? PHP_INT_MAX );
} );
?>
<div class="oac-study">
<main id="courses-page" class="c-std catalogue">
	<section class="ph" aria-labelledby="courses-title">
		<div class="site-width catalogue-hero">
			<div class="ph-copy">
				<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oac-theme' ); ?>">
					<ol class="crumbs">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'oac-theme' ); ?></a></li>
						<li aria-current="page"><?php esc_html_e( 'Our Courses', 'oac-theme' ); ?></li>
					</ol>
				</nav>
				<div class="ph-lv"><span class="deva" lang="sa">ज्योतिष</span><em><?php esc_html_e( 'Vedic astrology with Dr. Ravi Rao', 'oac-theme' ); ?></em></div>
				<h1 id="courses-title"><?php esc_html_e( 'Our', 'oac-theme' ); ?> <i><?php esc_html_e( 'Courses', 'oac-theme' ); ?></i></h1>
				<p class="ph-sub"><?php esc_html_e( 'Learn to read a birth chart, interpret the houses and time events. Start with the foundations or choose the level that builds on what you already know.', 'oac-theme' ); ?></p>
				<div class="ph-buy">
					<a class="pill" href="#course-list"><?php esc_html_e( 'Explore courses', 'oac-theme' ); ?><span aria-hidden="true">&darr;</span></a>
					<a class="hero-2nd" href="<?php echo esc_url( home_url( '/#how' ) ); ?>"><?php esc_html_e( 'Watch a demo lesson', 'oac-theme' ); ?></a>
				</div>
			</div>
			<div class="catalogue-sky c-mini c-s3" aria-hidden="true"><?php oac_course_illustration( 'home-moon' ); ?></div>
		</div>
		<div class="ph-band" aria-hidden="true"></div>
	</section>

	<section class="c-sec c-dark dk" id="course-list" aria-labelledby="catalogue-title">
		<div class="site-width">
			<div class="c-center">
				<span class="deva" lang="sa">मार्ग</span>
				<h2 id="catalogue-title"><?php esc_html_e( 'Choose your level', 'oac-theme' ); ?></h2>
				<?php if ( ! $catalogue ) : ?>
					<p class="c-intro"><?php esc_html_e( 'Our courses are being prepared. Please check back soon.', 'oac-theme' ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $catalogue ) : ?>
				<div class="c-folios">
					<?php foreach ( $catalogue as $course ) :
						$id = $course->ID;
						$slug = oac_study_slug( $id );
						$card = $path[ $slug ] ?? null;
						$level = $card ? $levels[ $slug ] + 1 : 0;
						$url = get_permalink( $id );
						$title = $card['title'] ?? get_the_title( $id );
						$summary = $card['description'] ?? oac_course_field( 'course_tagline', $id );
						if ( ! $summary ) {
							$summary = wp_trim_words( wp_strip_all_tags( ( oac_course_data( $id )['description'] ?? '' ) ?: get_the_excerpt( $id ) ), 32 );
						}
						$label = $card['level'] ?? ( oac_course_field( 'course_badge', $id ) ?: oac_course_field( 'course_level', $id ) );
						$duration = $card ? __( '6 months of access', 'oac-theme' ) : oac_course_field( 'course_duration', $id );
						$lessons = $card['lessons'] ?? '';
						$image = $card ? '' : oac_course_cover_url( $id );
						?>
						<article class="c-folio c-s<?php echo (int) $level; ?>">
							<?php if ( $level || $image ) : ?>
								<a class="c-mini" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
									<?php if ( $level ) : ?>
										<?php oac_course_illustration( 'level-' . $level ); ?>
									<?php else : ?>
										<img class="c-sky" loading="lazy" src="<?php echo esc_url( $image ); ?>" alt="">
									<?php endif; ?>
								</a>
							<?php endif; ?>
							<div class="c-num">
								<?php if ( $level ) : ?><span class="deva" lang="sa"><?php echo esc_html( $card['numeral'] ); ?></span><?php endif; ?>
								<?php if ( $label ) : ?><em><?php echo esc_html( $label ); ?></em><?php endif; ?>
								<?php if ( oac_course_field( 'course_featured', $id ) ) : ?><small><?php esc_html_e( 'Featured', 'oac-theme' ); ?></small><?php endif; ?>
							</div>
							<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></h3>
							<p><?php echo esc_html( $summary ); ?></p>
							<div class="catalogue-meta"><?php echo esc_html( implode( ' · ', array_filter( array( $lessons, $duration ) ) ) ); ?></div>
							<div class="catalogue-buy">
								<?php echo oac_course_cost( $id ); ?>
								<div class="c-act">
									<?php echo oac_course_action( $id ); ?>
									<a class="lk" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Course details for %s', 'oac-theme' ), $title ) ); ?>"><?php esc_html_e( 'Course details', 'oac-theme' ); ?></a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="c-sec c-light" id="course-faq" aria-labelledby="catalogue-faq-title">
		<div class="site-width catalogue-faq">
			<div>
				<span class="deva" lang="sa">प्रश्न</span>
				<h2 id="catalogue-faq-title"><?php esc_html_e( 'Before you enrol', 'oac-theme' ); ?></h2>
				<a class="lk" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Ask us a question', 'oac-theme' ); ?> &rarr;</a>
			</div>
			<div>
				<?php foreach ( $questions as $question => $answer ) : ?>
					<details>
						<summary><?php echo esc_html( $question ); ?></summary>
						<p><?php echo esc_html( $answer ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>
</div>
<?php get_footer(); ?>
