<?php
$groups = array(
	'The chart' => array(
		array( 'Foundations', 'राशि · ग्रह · भाव', 'Rashi, Graha and Bhava: the signs, planets and houses, the language in which every chart is written.', 'niche-1.webp' ),
		array( 'The 27 Nakshatras', 'नक्षत्र', 'The lunar mansions of 13°20′ each, every one with its ruling planet and deity.', 'niche-2.webp' ),
		array( 'Khagola Shastra', 'खगोल', 'Astronomy for astrologers: the real sky behind the chart and how its positions are calculated.', 'niche-3.webp' ),
		array( 'Vargas', 'वर्ग', 'Divisional charts: each sign divided into finer parts, one chart for each area of life.', 'niche-4.webp' ),
	),
	'Time' => array(
		array( 'Panchanga and Muhurta', 'पञ्चाङ्ग', 'The five limbs of the day, and the choice of the right moment for an important beginning.', 'niche-5.webp' ),
		array( 'Vimshottari Dasha', 'दशा', 'The 120-year cycle of planetary periods that times the events of a life.', 'niche-6.webp' ),
		array( 'Gochar', 'गोचर', 'The transits of the planets over the birth chart, read with Kakshya and Ashtakavarga.', 'niche-7.webp' ),
		array( 'Jaimini and Chara Dasha', 'जैमिनि', 'A second classical system, with its own significators and periods counted by sign.', 'niche-8.webp' ),
	),
	'Life and the world' => array(
		array( 'Marriage Matching', 'मेलापक', 'Two charts compared by the classical method of matching for marriage.', 'niche-9.webp' ),
		array( 'Prashna', 'प्रश्न', 'Horary astrology: an answer read from the chart of the moment a question is asked.', 'niche-10.webp' ),
		array( 'Tajika', 'ताजिक', 'The annual chart: the year ahead, read from the Sun’s return to its natal place.', 'niche-11.webp' ),
		array( 'Medini', 'मेदिनी', 'Mundane astrology: the charts of nations and the events of the world.', 'niche-12.webp' ),
	),
);
?>
<section class="c-sec c-dark dk" id="tradition">
	<div class="wrap">
		<div class="c-center">
			<span class="deva" lang="sa">ज्योतिष</span>
			<h2><?php esc_html_e( 'The Living Tradition of', 'oac-theme' ); ?> <i><?php esc_html_e( 'Jyotisha', 'oac-theme' ); ?></i></h2>
			<p class="c-intro"><?php esc_html_e( 'Explore the interconnected disciplines of Vedic astrology, from the foundations of the birth chart to the study of time, planetary cycles and world events.', 'oac-theme' ); ?></p>
			<a class="lk" href="#path"><?php esc_html_e( 'Start with Level 1', 'oac-theme' ); ?></a>
		</div>
		<?php foreach ( $groups as $group_title => $niches ) : ?>
			<div class="c-ins"><span><?php echo esc_html( $group_title ); ?></span><span class="deva" lang="sa"><?php echo esc_html( 'The chart' === $group_title ? 'कुण्डली' : ( 'Time' === $group_title ? 'काल' : 'लोक' ) ); ?></span></div>
			<ul class="c-niches">
				<?php foreach ( $niches as $niche ) : ?>
					<li class="c-niche">
						<div class="c-arch"><div class="slot"><img class="c-fig" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $niche[3] ) ); ?>" alt="" loading="lazy"></div></div>
						<div class="c-sill"></div>
						<h4><?php echo esc_html( $niche[0] ); ?></h4>
						<span class="deva" lang="sa"><?php echo esc_html( $niche[1] ); ?></span>
						<p><?php echo esc_html( $niche[2] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</div>
</section>
