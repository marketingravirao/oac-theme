<?php
$rows = oac_course_field( 'course_faqs' );
$faqs = $rows ? array_column( $rows, 'answer', 'question' ) : oac_home_faqs();
?>
<section class="faq section" id="course-faq">
	<div class="site-width faq__grid">
		<div class="faq__heading" data-animate="fade-right">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => __( 'Good to know', 'oac-theme' ), 'title' => __( 'Frequently asked questions', 'oac-theme' ), 'animation' => 'words' ) ); ?>
			<p><?php esc_html_e( 'Helpful answers about learning with Online Astrology Classes.', 'oac-theme' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Still have a question? Contact us', 'oac-theme' ); ?> <span aria-hidden="true">→</span></a>
		</div>
		<div class="faq__list" data-faq-accordion data-animate-group="fade-up" data-stagger="0.06">
			<?php foreach ( $faqs as $question => $answer ) : ?>
				<?php get_template_part( 'template-parts/components/faq-item', null, array( 'question' => $question, 'answer' => $answer ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
