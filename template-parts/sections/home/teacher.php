<section class="c-sec c-dark dk" id="teacher">
	<div class="wrap c-tch">
		<div>
			<h2><?php esc_html_e( 'Your Teacher:', 'oac-theme' ); ?><br><?php esc_html_e( 'Dr. Ravi Rao', 'oac-theme' ); ?></h2>
			<p class="c-intro"><?php esc_html_e( 'Dr. Ravi Rao is a renowned Indian expert in Vedic Astrology and Vaastu Shastra with over 35 years of teaching and practice. He is the founder of the Online Astrology Classes educational programme, combining classical Jyotisha traditions with modern teaching methods.', 'oac-theme' ); ?></p>
			<a class="lk" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Dr. Ravi Rao', 'oac-theme' ); ?></a>
		</div>
		<div class="c-lit">
			<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/ravi-rao-portrait.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Dr. Ravi Rao', 'oac-theme' ); ?>" loading="lazy">
			<div class="c-sill"></div>
		</div>
		<div class="c-side">
			<h3><?php esc_html_e( 'Books by Dr. Ravi Rao', 'oac-theme' ); ?></h3>
			<ul class="c-books">
				<li><div class="slot">cover</div><div><b>A Nation’s Prophecy</b><small>English, Gujarati</small></div></li>
				<li><div class="slot">cover</div><div><b>Sports Astrology</b><small>English, Gujarati</small></div></li>
				<li><div class="slot">cover</div><div><b>Vaastu Shastra for Everyone</b><small>English</small></div></li>
			</ul>
		</div>
	</div>
	<div class="wrap c-vids">
		<div class="c-vhead">
			<div><h3><?php esc_html_e( 'Short videos with Dr. Ravi Rao', 'oac-theme' ); ?></h3><p><?php esc_html_e( 'A few minutes on one idea of Jyotisha at a time.', 'oac-theme' ); ?></p></div>
		</div>
		<ul class="c-vtrack" aria-label="<?php esc_attr_e( 'Short videos', 'oac-theme' ); ?>">
			<?php
			$videos = array(
				'An Invitation to Jyotisha',
				'Your Sign May Not Be What You Think',
				'The 27 Nakshatras: the Zodiac of the Moon',
				'Dasha: the Timeline of a Life',
				'Muhurta: the Power of the Right Moment',
				'Prashna: an Answer from the Moment of the Question',
				'The Charts of Nations',
				'Fate or Free Will?',
				'How to Learn Jyotisha',
			);
			foreach ( $videos as $index => $video ) :
			?>
				<li>
					<button class="c-vcard" type="button" aria-label="<?php echo esc_attr( 'Play: ' . $video ); ?>">
						<?php if ( 0 === $index ) : ?>
							<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/ravi-rao-lecture.jpg' ) ); ?>" alt="" loading="lazy">
						<?php else : ?>
							<span class="slot">video <?php echo esc_html( $index + 1 ); ?></span>
						<?php endif; ?>
						<i class="c-vplay" aria-hidden="true"><b></b></i>
					</button>
					<p><?php echo esc_html( $video ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
