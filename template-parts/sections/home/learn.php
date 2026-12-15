<?php
$learn_items = array(
	array( 'Level 1', 'Read a birth chart through its signs, planets, houses and the 27 nakshatras.' ),
	array( 'Level 2', 'Judge the twelve houses of a horoscope and match two charts for marriage.' ),
	array( 'Level 3', 'Cast a horoscope and calculate the positions of the planets yourself.' ),
	array( 'Level 3', 'Read the Panchanga and choose a Muhurta for an important beginning.' ),
	array( 'Level 3', 'Time the events of a life with Vimshottari Dasha.' ),
	array( 'Level 4', 'Refine a reading with transits, divisional charts, Ashtakavarga and the Jaimini system.' ),
);
?>
<section class="c-sec c-light" id="learn">
	<div class="wrap">
		<div class="c-center">
			<h2><?php esc_html_e( 'What You Will Learn', 'oac-theme' ); ?></h2>
			<p class="c-intro"><?php esc_html_e( 'Six abilities, each built on the one before.', 'oac-theme' ); ?></p>
		</div>
		<ol class="c-tabs">
			<?php foreach ( $learn_items as $item ) : ?>
				<li class="c-tab"><small><?php echo esc_html( $item[0] ); ?></small><p><?php echo esc_html( $item[1] ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
