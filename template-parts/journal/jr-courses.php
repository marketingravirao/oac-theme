<?php
/** Closing block of the Journal pages: the mission line and the four courses with their live prices. */

defined( 'ABSPATH' ) || exit;
?>
<section class="lx-cta dk" id="courses" aria-labelledby="cta-h">
	<p class="jr-mis">The stars have always spoken. Our mission is to teach the world to listen.</p>
	<div class="wrap lx-cta-in">
		<div>
			<h2 id="cta-h">From Reading the Sky to Reading a <i>Chart</i></h2>
			<p>The journal shows what the sky is doing. The courses teach you to read what it means for a chart: the classical methods, step by step, with Dr. Ravi Rao.</p>
		</div>
		<ul class="lx-cl">
			<?php foreach ( array_keys( oac_learning_path() ) as $index ) : ?>
				<?php
				$card = oac_library_course_card( $index + 1 );
				if ( ! $card ) {
					continue;
				}
				?>
				<li><div class="lx-cc"><small>Level <?php echo (int) ( $index + 1 ); ?></small><a class="lx-ccn" href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( $card['title'] ); ?></a><span><?php echo esc_html( $card['price_only'] ); ?> <i><?php echo esc_html( oac_study_tax( $card['post'] ? $card['post']->ID : 0 ) ); ?></i></span><a class="btn" href="<?php echo esc_url( $card['url'] . '#enrol' ); ?>">Enrol</a></div></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
