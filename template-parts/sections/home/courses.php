<?php
$levels = array(
	array( 'number' => '१', 'level' => 'Level 1, Foundations', 'title' => 'Predictive Astrologer', 'copy' => 'The 27 nakshatras, the signs, planets, ascendants and houses, with horary astrology and birth numbers.', 'price' => '₹9,500', 'lessons' => '13 lessons', 'style' => 'c-s1' ),
	array( 'number' => '२', 'level' => 'Level 2, Practice', 'title' => 'Professional Astrologer', 'copy' => 'Read the twelve houses in depth, match charts for marriage and judge life patterns in Kundli reading.', 'price' => '₹12,500', 'lessons' => '13 lessons', 'style' => 'c-s2' ),
	array( 'number' => '३', 'level' => 'Level 3, Application', 'title' => 'Master of Astrology', 'copy' => 'Cast horoscopes, calculate planetary positions and study Panchanga, Muhurta and Vimshottari Dasha.', 'price' => '₹15,000', 'lessons' => '13 lessons', 'style' => 'c-s3' ),
	array( 'number' => '४', 'level' => 'Level 4, Mastery', 'title' => 'Guru of Astrology', 'copy' => 'Refine readings through transits, divisional charts, Ashtakavarga and the Jaimini system.', 'price' => '₹25,000', 'lessons' => '13 lessons', 'style' => 'c-s4' ),
);
?>
<section class="c-sec c-light" id="path">
	<div class="wrap">
		<div class="c-gate">
				<div class="c-center">
					<span class="deva" lang="sa">मार्ग</span>
					<h2><?php esc_html_e( 'Your Educational Path', 'oac-theme' ); ?></h2>
					<p class="c-intro"><?php esc_html_e( 'Four levels, one path. Each course gives you 6 months of access to its lessons.', 'oac-theme' ); ?></p>
				</div>
				<div class="c-folios">
					<?php foreach ( $levels as $course ) : ?>
						<article class="c-folio <?php echo esc_attr( $course['style'] ); ?>">
							<div class="c-mini" aria-hidden="true">
								<div class="c-mini-chart">
									<svg viewBox="0 0 400 300" role="img" aria-label="<?php echo esc_attr( $course['title'] ); ?>">
										<rect x="124" y="50" width="152" height="152" fill="rgba(10,15,44,.55)" stroke="#d7b46c"/>
										<path d="M124 50h152v152H124zm0 0l152 152M276 50L124 202M200 50l76 76-76 76-76-76z" fill="none" stroke="#d7b46c"/>
										<path d="M200 50l38 38-38 38-38-38z" fill="#d2563e" opacity=".85"/>
										<g fill="#e9cf95" font-family="Georgia" text-anchor="middle" font-size="16">
											<text x="200" y="118">Su Me</text><text x="162" y="130">Mo</text><text x="200" y="173">Sa</text><text x="238" y="130">Ju</text>
										</g>
									</svg>
								</div>
							</div>
							<div class="c-num"><span class="deva" lang="sa"><?php echo esc_html( $course['number'] ); ?></span><em><?php echo esc_html( $course['level'] ); ?></em></div>
							<h3><?php echo esc_html( $course['title'] ); ?></h3>
							<p><?php echo esc_html( $course['copy'] ); ?></p>
							<div class="c-pr"><b><?php echo esc_html( $course['price'] ); ?></b><span><?php echo esc_html( $course['lessons'] ); ?></span></div>
							<?php $course_post = get_page_by_title( $course['title'], OBJECT, 'course' ); ?>
							<div class="c-act">
								<?php if ( $course_post && function_exists( 'oac_course_action' ) ) : ?>
									<?php echo oac_course_action( $course_post->ID, is_user_logged_in() ? __( 'Add to Cart', 'oac-theme' ) : __( 'Sign in to Add', 'oac-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php else : ?>
									<a class="btn" href="<?php echo esc_url( home_url( '/our-courses/' ) ); ?>"><?php esc_html_e( 'Enrol', 'oac-theme' ); ?></a>
								<?php endif; ?>
								<a class="lk" href="<?php echo esc_url( $course_post ? get_permalink( $course_post ) : home_url( '/our-courses/' ) ); ?>"><?php esc_html_e( 'Course details', 'oac-theme' ); ?></a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<div class="c-thr">
					<div><h3>Complete Path</h3><p class="mut">All four levels, 15% off</p><b class="big">₹52,700</b></div>
					<p class="mut">Study the full 52-lesson programme from foundations through advanced practice.</p>
					<div><a class="btn" href="<?php echo esc_url( home_url( '/our-courses/' ) ); ?>">Enrol in Complete Path</a></div>
				</div>
		</div>
	</div>
</section>
