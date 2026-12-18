<?php
/** The closing band of the Journal pages: from reading to studying. */

defined( 'ABSPATH' ) || exit;

$courses_url = get_post_type_archive_link( 'course' ) ?: home_url( '/our-courses/' );
?>
<section class="journal-section journal-section--dark journal-invite" aria-labelledby="journal-invite-title">
	<div class="journal-container journal-invite__inner">
		<span class="journal-deva journal-invite__deva" lang="sa">विद्या</span>
		<h2 class="journal-invite__title" id="journal-invite-title"><?php esc_html_e( 'From reading to', 'oac-theme' ); ?> <i><?php esc_html_e( 'understanding', 'oac-theme' ); ?></i></h2>
		<p class="journal-invite__text"><?php esc_html_e( 'The Journal opens single ideas. The courses teach Jyotisha as one system, in order, with Dr. Ravi Rao.', 'oac-theme' ); ?></p>
		<div class="journal-invite__actions">
			<a class="journal-button journal-button--light" href="<?php echo esc_url( $courses_url ); ?>"><?php esc_html_e( 'Explore the courses', 'oac-theme' ); ?></a>
			<a class="journal-invite__link" href="<?php echo esc_url( get_post_type_archive_link( 'library_article' ) ?: home_url( '/knowledge-library/' ) ); ?>"><?php esc_html_e( 'Visit the Knowledge Library', 'oac-theme' ); ?></a>
		</div>
	</div>
</section>
