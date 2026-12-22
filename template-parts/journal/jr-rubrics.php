<?php
/** “Explore the Journal”: the six rubric tiles on the dark panel between two vines. */

defined( 'ABSPATH' ) || exit;
?>
<section class="c-sec dk c-libsec" id="rubrics" aria-labelledby="rb-h">
	<div class="wrap">
		<div class="c-jy-mid c-lib-mid">
			<?php get_template_part( 'template-parts/journal/vine', null, array( 'side' => 'left' ) ); ?>
			<article class="c-lbx">
				<div class="c-center">
					<span class="deva" lang="sa">विषय</span><small class="lx-gl">Vishaya, subject</small>
					<h2 id="rb-h">Explore the <i>Journal</i></h2>
					<p class="c-lbx-lead">Six rubrics, from the sky of this month to the news of the school.</p>
				</div>
				<ul class="c-shelves">
					<?php foreach ( oac_journal_rubrics() as $slug => $rubric ) : ?>
						<li><a href="<?php echo esc_url( oac_journal_rubric_url( $slug ) ); ?>"><span class="deva" lang="sa"><?php echo esc_html( $rubric[1] ); ?></span><em><?php echo esc_html( $rubric[2] ); ?></em><h3><?php echo esc_html( $rubric[0] ); ?></h3><p><?php echo esc_html( $rubric[3] ); ?></p></a></li>
					<?php endforeach; ?>
				</ul>
			</article>
			<?php get_template_part( 'template-parts/journal/vine', null, array( 'side' => 'right' ) ); ?>
		</div>
	</div>
</section>
