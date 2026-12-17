<?php
$courses = $args['courses'] ?? oac_home_course_posts();
?>
<section class="c-sec c-light" id="path">
	<div class="wrap">
		<div class="c-gate">
			<div class="c-center">
				<span class="deva" lang="sa">मार्ग</span>
				<h2><?php esc_html_e( 'Your Educational Path', 'oac-theme' ); ?></h2>
				<p class="c-intro"><?php echo esc_html( $courses ? __( 'Explore the courses and choose where to begin.', 'oac-theme' ) : __( 'New courses are being prepared. Please check back soon.', 'oac-theme' ) ); ?></p>
			</div>
			<div class="c-folios">
				<?php foreach ( $courses as $index => $course ) :
					$id = $course->ID;
					$data = oac_course_data( $id );
					$cover = oac_course_cover_url( $id );
					$level = oac_course_field( 'course_badge', $id ) ?: oac_course_field( 'course_level', $id );
					$summary = oac_course_field( 'course_tagline', $id ) ?: ( $data['description'] ?? '' );
					$lessons = oac_course_field( 'course_lesson_count', $id );
					$number = strtr( (string) ( $index + 1 ), array( '०','१','२','३','४','५','६','७','८','९' ) );
					?>
					<article class="c-folio c-s<?php echo ( $index % 4 ) + 1; ?>">
						<div class="slot c-mini" aria-hidden="true">
							<?php if ( $cover ) : ?>
								<img class="c-sky" style="object-fit:cover" loading="lazy" alt="" src="<?php echo esc_url( $cover ); ?>">
							<?php else : ?>
								<svg class="c-sky" viewBox="0 0 400 300"><path d="M100 50h200v200H100zm0 0l200 200M300 50L100 250M200 50l100 100-100 100-100-100z" fill="none" stroke="#d7b46c"/></svg>
							<?php endif; ?>
						</div>
						<div class="c-num"><span class="deva" lang="sa"><?php echo esc_html( $number ); ?></span><em><?php echo esc_html( ucfirst( str_replace( '-', ' ', (string) $level ) ) ); ?></em></div>
						<h3><?php echo esc_html( get_the_title( $id ) ); ?></h3>
						<p><?php echo esc_html( wp_trim_words( $summary ?: get_the_excerpt( $id ), 32 ) ); ?></p>
						<div class="c-pr"><?php echo oac_course_cost( $id ); ?><span><?php echo esc_html( $lessons ); ?></span></div>
						<div class="c-act">
							<?php echo oac_course_action( $id ); ?>
							<a class="lk" href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php esc_html_e( 'Course details', 'oac-theme' ); ?></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ( $courses ) : ?>
				<p class="c-center"><a class="lk" href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'View all courses', 'oac-theme' ); ?></a></p>
			<?php endif; ?>
		</div>
	</div>
</section>
