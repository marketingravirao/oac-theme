<?php
get_header();
?>
<main id="main">
	<section class="hero" aria-labelledby="hero-title">
		<div class="hero-in">
			<div class="hero-copy">
				<div class="eyebrow">
					<i aria-hidden="true"></i>
					<span class="deva" lang="sa">ज्योतिष</span>
					<span><?php esc_html_e( 'ONLINE VEDIC ASTROLOGY EDUCATION', 'oac-theme' ); ?></span>
				</div>
				<h1 id="hero-title"><?php esc_html_e( 'Study Vedic Astrology (', 'oac-theme' ); ?><em><?php esc_html_e( 'Jyotisha', 'oac-theme' ); ?></em><?php esc_html_e( '): From Foundations to Professional Practice', 'oac-theme' ); ?></h1>
				<p class="hero-sub"><?php esc_html_e( 'Structured online courses with Dr. Ravi Rao. Study Jyotisha for personal and family use, or prepare for practice as an astrologer.', 'oac-theme' ); ?></p>
				<ul class="marks">
					<li><?php esc_html_e( '4 Levels', 'oac-theme' ); ?></li>
					<li><?php esc_html_e( '52 Video Lessons', 'oac-theme' ); ?></li>
					<li><?php esc_html_e( 'Multilingual', 'oac-theme' ); ?></li>
				</ul>
				<div class="hero-cta">
					<a class="pill" href="#path"><?php esc_html_e( 'Explore Courses', 'oac-theme' ); ?><span aria-hidden="true">→</span></a>
					<a class="hero-2nd" href="#mission"><?php esc_html_e( 'Explore the Tradition', 'oac-theme' ); ?> ↓</a>
				</div>
			</div>
			<div class="arch-fit" role="img" aria-label="<?php esc_attr_e( 'The Kundli, a map of the sky', 'oac-theme' ); ?>">
				<div class="arch">
					<div class="hero-arch-outline" aria-hidden="true"></div>
					<div class="hero-arch-window">
						<img class="drift" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hero-sky2.jpg' ) ); ?>" alt="" loading="eager">
						<div class="hero-arch-tint" aria-hidden="true"></div>
						<div class="hero-arch-shade" aria-hidden="true"></div>
						<div class="tw hero-arch-stars" aria-hidden="true"></div>
						<svg class="hero-kundli" viewBox="0 0 520 640" aria-hidden="true">
							<g fill="none" stroke="#F5EDE2">
								<g class="spin"><circle cx="260" cy="260" r="238" stroke-width="7" stroke-dasharray="1.6 53.79" transform="rotate(-90 260 260)" opacity=".7"></circle></g>
								<circle cx="260" cy="260" r="226" stroke-width=".8" opacity=".35"></circle>
								<circle cx="260" cy="260" r="250" stroke-width=".8" opacity=".25"></circle>
								<ellipse cx="260" cy="260" rx="255" ry="75" transform="rotate(-24 260 260)" stroke-width=".9" stroke-dasharray="2 5" opacity=".45"></ellipse>
							</g>
							<g stroke="#F5EDE2" stroke-width="1.2" fill="#1F2D5C" stroke-linejoin="round">
								<rect class="dr" pathLength="1" x="110" y="110" width="300" height="300"></rect>
								<polygon class="hot" points="335,185 410,260 335,335 260,260" fill="#B83F2A"></polygon>
							</g>
							<g stroke="#F5EDE2" stroke-width="1.2" fill="none">
								<path class="dr" pathLength="1" d="M260,110 L410,260 L260,410 L110,260 Z"></path>
								<path class="dr" pathLength="1" d="M110,110 L410,410"></path>
								<path class="dr" pathLength="1" d="M410,110 L110,410"></path>
							</g>
							<g class="nums" fill="#F5EDE2" text-anchor="middle" font-size="19" font-style="italic">
								<text x="260" y="191">1</text><text x="185" y="162">2</text><text x="156" y="191">3</text>
								<text x="185" y="266">4</text><text x="156" y="339">5</text><text x="185" y="370">6</text>
								<text x="260" y="339">7</text><text x="335" y="370">8</text><text x="364" y="339">9</text>
								<text x="335" y="266">10</text><text x="364" y="191">11</text><text x="335" y="162">12</text>
							</g>
						</svg>
						<div class="hero-arch-caption">
							<div></div>
							<em><?php esc_html_e( 'The Kundli, a map of the sky', 'oac-theme' ); ?></em>
							<small><?php esc_html_e( 'FIG. 1–2 · NORTH & SOUTH INDIAN', 'oac-theme' ); ?></small>
						</div>
					</div>
					<div class="hero-south-kundli" aria-hidden="true">
						<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/card-sky.jpg' ) ); ?>" alt="">
						<svg viewBox="0 0 220 220">
							<g stroke="#F5EDE2" stroke-width="1.1" fill="none">
								<rect x="10" y="10" width="200" height="200"></rect>
								<path d="M10,60H210M10,160H210M60,10V210M160,10V210M10,110H60M160,110H210M110,10V60M110,160V210"></path>
							</g>
							<line x1="60" y1="10" x2="78" y2="28" stroke="#E0614A" stroke-width="1.8"></line>
							<g fill="#F5EDE2" text-anchor="middle" font-size="14" font-style="italic">
								<text x="35" y="40">Pi</text><text x="88" y="42">Ar</text><text x="135" y="40">Ta</text><text x="185" y="40">Ge</text>
								<text x="35" y="90">Aq</text><text x="185" y="90">Cn</text><text x="35" y="140">Cp</text><text x="185" y="140">Le</text>
								<text x="35" y="190">Sg</text><text x="85" y="190">Sc</text><text x="135" y="190">Li</text><text x="185" y="190">Vi</text>
							</g>
							<text x="110" y="106" text-anchor="middle" fill="#F5EDE2" font-size="26" font-style="italic">Kundli</text>
							<text x="110" y="126" text-anchor="middle" fill="#C9CFE6" font-size="8" letter-spacing="2">SOUTH INDIAN</text>
						</svg>
					</div>
				</div>
			</div>
		</div>
		<div class="hero-band"></div>
	</section>

	<section class="c-sec c-light" id="path">
		<div class="wrap">
			<div class="c-gate">
				<div class="c-center">
					<span class="deva" lang="sa">मार्ग</span>
					<h2><?php esc_html_e( 'Your Educational Path', 'oac-theme' ); ?></h2>
					<p class="c-intro"><?php esc_html_e( 'Four levels, one path. Each course gives you 6 months of access to its lessons.', 'oac-theme' ); ?></p>
				</div>
				<div class="c-folios">
					<?php
					$courses_query = new WP_Query(
						array(
							'post_type'      => 'course',
							'post_status'    => 'publish',
							'posts_per_page' => 4,
							'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
						)
					);
					$levels = array(
						array( '१', 'Level 1, Foundations', 'Predictive Astrologer', 'The 27 nakshatras, the signs, planets, ascendants and houses, with horary astrology and birth numbers.', '₹9,500', '13 lessons' ),
						array( '२', 'Level 2, Interpretation', 'Professional Astrologer', 'Astronomy and the history of Vedic astrology, the houses and their judgement, and marriage matching.', '₹12,500', '11 lessons' ),
						array( '३', 'Level 3, Calculation and Timing', 'Master of Astrology', 'Panchanga and Muhurta, horoscope casting, Vimshottari Dasha, Shadbala, mundane astrology and the Tajika system.', '₹15,000', '17 lessons' ),
						array( '४', 'Level 4, Specialisation', 'Guru of Astrology', 'Includes advanced modules such as transits (Gochar and Kakshya), divisional charts, Ashtakavarga, medical astrology and Jaimini astrology.', '₹25,000', '11 lessons' ),
					);
					$index = 0;
					while ( $courses_query->have_posts() ) :
						$courses_query->the_post();
						$level = $levels[ $index ] ?? $levels[0];
						$index++;
						$enroll_url = oac_course_field( 'course_enrollment_url', get_the_ID() );
						?>
						<article class="c-folio c-s<?php echo esc_attr( $index ); ?>">
							<div class="slot c-mini">
								<svg class="c-sky" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
									<rect width="400" height="300" fill="#111833"></rect>
									<circle cx="68" cy="52" r="1" fill="#F7F1E2"></circle><circle cx="132" cy="88" r="1" fill="#F7F1E2"></circle>
									<circle cx="238" cy="42" r="1" fill="#F7F1E2"></circle><circle cx="322" cy="96" r="1" fill="#F7F1E2"></circle>
									<circle cx="286" cy="184" r="1" fill="#F7F1E2"></circle><circle cx="98" cy="218" r="1" fill="#F7F1E2"></circle>
									<rect x="124" y="50" width="152" height="152" fill="rgba(10,15,44,.55)"></rect>
									<path d="M124,50h152v152h-152ZM124,50L276,202M276,50L124,202M200,50L276,126L200,202L124,126Z" fill="none" stroke="#D7B46C" stroke-width="1.3"></path>
									<text x="200" y="128" text-anchor="middle" fill="#F1E8D2" font-size="26" font-family="Instrument Serif,serif">Kundli</text>
								</svg>
							</div>
							<div class="c-num"><span class="deva"><?php echo esc_html( $level[0] ); ?></span><em><?php echo esc_html( $level[1] ); ?></em></div>
							<h3><?php echo esc_html( $level[2] ); ?></h3>
							<p><?php echo esc_html( $level[3] ); ?></p>
							<div class="c-pr"><b><?php echo esc_html( $level[4] ); ?></b><span><?php echo esc_html( $level[5] ); ?></span></div>
							<div class="c-act">
								<?php if ( $enroll_url ) : ?><a class="btn" href="<?php echo esc_url( $enroll_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Enrol', 'oac-theme' ); ?></a><?php endif; ?>
								<a class="lk" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Course details', 'oac-theme' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<div class="c-thr">
					<div><h3><?php esc_html_e( 'Complete Path', 'oac-theme' ); ?></h3><p><?php esc_html_e( 'All four levels, 15% off', 'oac-theme' ); ?></p></div>
					<div><b class="big">₹52,700</b></div>
					<div><a class="btn" href="#path"><?php esc_html_e( 'Enrol in Complete Path', 'oac-theme' ); ?></a></div>
				</div>
			</div>
		</div>
	</section>
	<?php wp_reset_postdata(); ?>

	<section class="c-sec c-dark dk" id="tradition">
		<div class="wrap">
			<div class="c-center">
				<span class="deva" lang="sa">ज्ञान</span>
				<h2><?php esc_html_e( 'A Living Tradition', 'oac-theme' ); ?></h2>
				<p class="c-intro"><?php esc_html_e( 'The knowledge of Jyotisha has many parts. These are the subjects you will encounter across the complete course.', 'oac-theme' ); ?></p>
			</div>
			<div class="c-ins"><span><?php esc_html_e( 'Foundations', 'oac-theme' ); ?></span><span class="deva" lang="sa">मूल</span></div>
			<ul class="c-niches">
				<?php
				$niches = array(
					array( 'Foundations', 'राशि · ग्रह · भाव', 'Rashi, Graha and Bhava: the signs, planets and houses, the language in which every chart is written.', 'niche-1.webp' ),
					array( 'The 27 Nakshatras', 'नक्षत्र', 'The lunar mansions of 13°20′ each, every one with its ruling planet and deity.', 'niche-2.webp' ),
					array( 'Khagola Shastra', 'खगोल', 'Astronomy for astrologers: the real sky behind the chart and how its positions are calculated.', 'niche-3.webp' ),
					array( 'Vargas', 'वर्ग', 'Divisional charts: each sign divided into finer parts, one chart for each area of life.', 'niche-4.webp' ),
					array( 'Panchanga and Muhurta', 'पञ्चाङ्ग', 'The five limbs of the day, and the choice of the right moment for an important beginning.', 'niche-5.webp' ),
					array( 'Vimshottari Dasha', 'दशा', 'The 120-year cycle of planetary periods that times the events of a life.', 'niche-6.webp' ),
					array( 'Gochar', 'गोचर', 'The transits of the planets over the birth chart, read with Kakshya and Ashtakavarga.', 'niche-7.webp' ),
					array( 'Jaimini and Chara Dasha', 'जैमिनि', 'A second classical system, with its own significators and periods counted by sign.', 'niche-8.webp' ),
					array( 'Marriage Matching', 'मेलापक', 'Two charts compared by the classical method of matching for marriage.', 'niche-9.webp' ),
					array( 'Prashna', 'प्रश्न', 'Horary astrology: an answer read from the chart of the moment a question is asked.', 'niche-10.webp' ),
					array( 'Tajika', 'ताजिक', 'The annual chart: the year ahead, read from the Sun’s return to its natal place.', 'niche-11.webp' ),
					array( 'Medini', 'मेदिनी', 'Mundane astrology: the charts of nations and the events of the world.', 'niche-12.webp' ),
				);
				foreach ( $niches as $niche ) :
				?>
					<li class="c-niche">
						<div class="c-arch"><div class="slot"><img class="c-fig" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $niche[3] ) ); ?>" alt="" loading="lazy"></div></div>
						<div class="c-sill"></div>
						<h4><?php echo esc_html( $niche[0] ); ?></h4>
						<span class="deva" lang="sa"><?php echo esc_html( $niche[1] ); ?></span>
						<p><?php echo esc_html( $niche[2] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="c-sec c-light" id="learn">
		<div class="wrap">
			<div class="c-center"><h2><?php esc_html_e( 'What You Will Learn', 'oac-theme' ); ?></h2><p class="c-intro"><?php esc_html_e( 'Six abilities, each built on the one before.', 'oac-theme' ); ?></p></div>
			<ol class="c-tabs">
				<li class="c-tab"><small><?php esc_html_e( 'Level 1', 'oac-theme' ); ?></small><p><?php esc_html_e( 'Read a birth chart through its signs, planets, houses and the 27 nakshatras.', 'oac-theme' ); ?></p></li>
				<li class="c-tab"><small><?php esc_html_e( 'Level 2', 'oac-theme' ); ?></small><p><?php esc_html_e( 'Judge the twelve houses of a horoscope and match two charts for marriage.', 'oac-theme' ); ?></p></li>
				<li class="c-tab"><small><?php esc_html_e( 'Level 3', 'oac-theme' ); ?></small><p><?php esc_html_e( 'Cast a horoscope and calculate the positions of the planets yourself.', 'oac-theme' ); ?></p></li>
				<li class="c-tab"><small><?php esc_html_e( 'Level 3', 'oac-theme' ); ?></small><p><?php esc_html_e( 'Read the Panchanga and choose a Muhurta for an important beginning.', 'oac-theme' ); ?></p></li>
				<li class="c-tab"><small><?php esc_html_e( 'Level 3', 'oac-theme' ); ?></small><p><?php esc_html_e( 'Time the events of a life with Vimshottari Dasha.', 'oac-theme' ); ?></p></li>
				<li class="c-tab"><small><?php esc_html_e( 'Level 4', 'oac-theme' ); ?></small><p><?php esc_html_e( 'Refine a reading with transits, divisional charts, Ashtakavarga and the Jaimini system.', 'oac-theme' ); ?></p></li>
			</ol>
		</div>
	</section>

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
					<li><div class="slot">cover</div><div><b><?php esc_html_e( 'A Nation’s Prophecy', 'oac-theme' ); ?></b><small><?php esc_html_e( 'English, Gujarati', 'oac-theme' ); ?></small></div></li>
					<li><div class="slot">cover</div><div><b><?php esc_html_e( 'Sports Astrology', 'oac-theme' ); ?></b><small><?php esc_html_e( 'English, Gujarati', 'oac-theme' ); ?></small></div></li>
					<li><div class="slot">cover</div><div><b><?php esc_html_e( 'Vaastu Shastra for Everyone', 'oac-theme' ); ?></b><small><?php esc_html_e( 'English', 'oac-theme' ); ?></small></div></li>
				</ul>
			</div>
		</div>
		<div class="wrap c-vids">
			<div class="c-vhead">
				<div><h3><?php esc_html_e( 'Short videos with Dr. Ravi Rao', 'oac-theme' ); ?></h3><p><?php esc_html_e( 'A few minutes on one idea of Jyotisha at a time.', 'oac-theme' ); ?></p></div>
				<div class="c-vnav">
					<button type="button" class="c-vprev" aria-label="<?php esc_attr_e( 'Previous videos', 'oac-theme' ); ?>" disabled><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 5l-7 7 7 7"></path></svg></button>
					<button type="button" class="c-vnext" aria-label="<?php esc_attr_e( 'Next videos', 'oac-theme' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M9 5l7 7-7 7"></path></svg></button>
				</div>
			</div>
			<ul class="c-vtrack" aria-label="<?php esc_attr_e( 'Short videos', 'oac-theme' ); ?>">
				<li><button class="c-vcard" type="button" aria-label="<?php esc_attr_e( 'Play: An Invitation to Jyotisha', 'oac-theme' ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/ravi-rao-lecture.jpg' ) ); ?>" alt=""><i class="c-vplay" aria-hidden="true"><b></b></i></button><p><?php esc_html_e( 'An Invitation to Jyotisha', 'oac-theme' ); ?></p></li>
				<?php
				$video_titles = array(
					'Your Sign May Not Be What You Think',
					'The 27 Nakshatras: the Zodiac of the Moon',
					'Dasha: the Timeline of a Life',
					'Muhurta: the Power of the Right Moment',
					'Prashna: an Answer from the Moment of the Question',
					'The Charts of Nations',
					'Fate or Free Will?',
					'How to Learn Jyotisha',
				);
				foreach ( $video_titles as $video_index => $video_title ) :
				?>
					<li><button class="c-vcard" type="button" aria-label="<?php echo esc_attr( sprintf( 'Play: %s', $video_title ) ); ?>"><span class="slot">video <?php echo esc_html( $video_index + 2 ); ?></span><i class="c-vplay" aria-hidden="true"><b></b></i></button><p><?php echo esc_html( $video_title ); ?></p></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<script>
		(function(){
			var track=document.querySelector('.c-vtrack'); if(!track) return;
			var prev=document.querySelector('.c-vprev'), next=document.querySelector('.c-vnext');
			function step(){var item=track.querySelector('li'); return item ? item.getBoundingClientRect().width+24 : 300;}
			function update(){prev.disabled=track.scrollLeft<4; next.disabled=track.scrollLeft+track.clientWidth>=track.scrollWidth-4;}
			prev.addEventListener('click',function(){track.scrollBy({left:-step(),behavior:'smooth'});});
			next.addEventListener('click',function(){track.scrollBy({left:step(),behavior:'smooth'});});
			track.addEventListener('scroll',update,{passive:true}); window.addEventListener('resize',update); update();
		})();
		</script>
	</section>

	<section class="c-sec c-light" id="how">
		<div class="wrap">
			<div class="c-center"><h2><?php esc_html_e( 'How the Online Courses Work', 'oac-theme' ); ?></h2></div>
			<figure class="c-demo">
				<div class="c-win"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/ravi-rao-lecture.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Dr. Ravi Rao demo lesson', 'oac-theme' ); ?>" loading="lazy"><button class="c-play" type="button" aria-label="<?php esc_attr_e( 'Play the demo lesson', 'oac-theme' ); ?>"><b></b></button></div>
				<div class="c-sill"></div>
				<figcaption class="c-wcap"><?php esc_html_e( 'Demo lesson: a part of a lesson from the course', 'oac-theme' ); ?></figcaption>
			</figure>
			<ol class="c-4">
				<li><span class="deva">१</span><span><?php esc_html_e( 'Choose a course', 'oac-theme' ); ?></span></li>
				<li><span class="deva">२</span><span><?php esc_html_e( 'Pay online', 'oac-theme' ); ?></span></li>
				<li><span class="deva">३</span><span><?php esc_html_e( 'Log in', 'oac-theme' ); ?></span></li>
				<li><span class="deva">४</span><span><?php esc_html_e( 'Start learning', 'oac-theme' ); ?></span></li>
			</ol>
			<p class="c-intro c-note"><?php esc_html_e( 'All lessons are recorded videos, so you can study at your own pace on a computer, tablet or phone. Each course gives you 6 months of access.', 'oac-theme' ); ?></p>
			<ul class="c-chips"><li><?php esc_html_e( 'Multilingual', 'oac-theme' ); ?></li><li><?php esc_html_e( 'Secure online payment', 'oac-theme' ); ?></li></ul>
		</div>
	</section>

	<section class="c-sec c-dark dk" id="certificate">
		<div class="wrap c-crt">
			<div>
				<h2><?php esc_html_e( 'Certificates and Diploma', 'oac-theme' ); ?></h2>
				<p class="c-intro"><?php esc_html_e( 'Each course ends with a digital certificate upon completion. A diploma from Jyotish-Yoga Sastra University is available on individual request. Contact us and we will explain the requirements.', 'oac-theme' ); ?></p>
				<a class="lk" href="#certificate"><?php esc_html_e( 'Ask about the diploma', 'oac-theme' ); ?></a>
			</div>
			<div class="c-frame">
				<div class="c-cert">
					<small>Online Astrology Classes</small><h4><?php esc_html_e( 'Certificate of Completion', 'oac-theme' ); ?></h4><b><?php esc_html_e( 'Student Name', 'oac-theme' ); ?></b><span><?php esc_html_e( 'Level 1, Predictive Astrologer, 13 video lessons', 'oac-theme' ); ?></span>
					<svg class="c-medal" viewBox="0 0 100 100" aria-hidden="true">
						<defs><radialGradient id="cFoil" cx="36%" cy="30%" r="78%"><stop offset="0" stop-color="#F3DFA8"></stop><stop offset=".5" stop-color="#C9A45E"></stop><stop offset="1" stop-color="#7A5A26"></stop></radialGradient></defs>
						<circle cx="50" cy="50" r="47" fill="url(#cFoil)"></circle><circle cx="50" cy="50" r="40" fill="none" stroke="#6E4F1E" stroke-width="1"></circle>
						<path d="M50 18c4 8 4 14 0 20-4-6-4-12 0-20zM50 82c-4-8-4-14 0-20 4 6 4 12 0 20zM18 50c8-4 14-4 20 0-6 4-12 4-20 0zM82 50c-8 4-14 4-20 0 6-4 12-4 20 0z" fill="#6E4F1E"></path><circle cx="50" cy="50" r="7" fill="#B83F2A"></circle>
					</svg>
				</div>
			</div>
		</div>
	</section>

	<section class="c-sec ms dk" id="mission">
		<div class="ms-stars tw" aria-hidden="true"></div>
		<svg class="ms-sky" viewBox="0 0 1440 760" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<g fill="none" stroke="#F5EDE2" stroke-linecap="round">
				<g class="ms-pole ms-r1"><circle cx="1180" cy="60" r="140" stroke-width="2" stroke-dasharray="1 16" opacity=".5"></circle><circle cx="1180" cy="60" r="290" stroke-width="2" stroke-dasharray="1 20" opacity=".4"></circle><circle cx="1180" cy="60" r="480" stroke-width="2" stroke-dasharray="1 24" opacity=".32"></circle></g>
				<g class="ms-pole ms-r2"><circle cx="1180" cy="60" r="210" stroke-width="1.4" stroke-dasharray="190 3000" opacity=".5"></circle><circle cx="1180" cy="60" r="385" stroke-width="1.4" stroke-dasharray="260 3000" opacity=".4"></circle><circle cx="1180" cy="60" r="590" stroke-width="1.4" stroke-dasharray="320 4000" opacity=".3"></circle></g>
				<g class="ms-pole ms-r3"><circle cx="1180" cy="60" r="700" stroke-width="2" stroke-dasharray="1 28" opacity=".25"></circle><circle cx="1180" cy="60" r="820" stroke-width="1.2" stroke-dasharray="240 5000" opacity=".25"></circle></g>
			</g>
			<path d="M1180,46 l2,12 12,2 -12,2 -2,12 -2,-12 -12,-2 12,-2z" fill="#fff"></path>
			<text x="1198" y="38" font-size="9" letter-spacing="2.4" fill="#C9CFE6">DHRUVA · THE POLE STAR</text>
		</svg>
		<div class="ms-shoot" aria-hidden="true"></div>
		<div class="wrap ms-in">
			<div class="ms-fit">
				<div class="ms-fig">
					<div class="ms-line"></div>
					<div class="ms-win">
						<img class="drift" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/mission-sky.jpg' ) ); ?>" alt="" loading="lazy">
						<div class="ms-tint"></div><div class="ms-shade"></div>
						<svg viewBox="0 0 520 460" width="520" height="460" aria-label="<?php esc_attr_e( 'Constellation of students connected to Dr. Ravi Rao', 'oac-theme' ); ?>">
							<polygon points="96,112 262,64 430,118 452,280 330,386 68,278" fill="none" stroke="#F5EDE2" stroke-width=".8" stroke-dasharray="2 5" opacity=".5"></polygon>
							<g class="ms-flow" stroke="#F5EDE2" stroke-width="1.1" fill="none" opacity=".75">
								<path d="M260,215 L96,112"></path><path d="M260,215 L262,64"></path><path d="M260,215 L430,118"></path>
								<path d="M260,215 L68,278"></path><path d="M260,215 L452,280"></path><path d="M260,215 L330,386"></path>
							</g>
							<circle class="ms-pulse" cx="260" cy="215" r="12" fill="none" stroke="#E0614A" stroke-width="1.4"></circle>
							<circle class="ms-pulse" cx="260" cy="215" r="12" fill="none" stroke="#E0614A" stroke-width="1.4" style="animation-delay:1.8s"></circle>
							<circle cx="260" cy="215" r="18" fill="#E0614A" opacity=".25"></circle>
							<circle cx="260" cy="215" r="7" fill="#fff"></circle>
							<g fill="#F5EDE2"><circle class="tw" cx="96" cy="112" r="4"></circle><circle class="tw" cx="262" cy="64" r="4" style="animation-delay:1s"></circle><circle class="tw" cx="430" cy="118" r="4" style="animation-delay:2s"></circle><circle class="tw" cx="68" cy="278" r="4" style="animation-delay:3s"></circle><circle class="tw" cx="452" cy="280" r="4" style="animation-delay:4s"></circle><circle class="tw" cx="330" cy="386" r="4" style="animation-delay:5s"></circle></g>
							<g font-size="9.5" letter-spacing="1.8" fill="#F5EDE2">
								<text x="108" y="108">MUMBAI</text><text x="262" y="48" text-anchor="middle">LONDON</text><text x="418" y="102" text-anchor="end">MOSCOW</text>
								<text x="82" y="300">AHMEDABAD</text><text x="440" y="304" text-anchor="end">MADRID</text><text x="342" y="390">PARIS</text><text x="260" y="248" text-anchor="middle" fill="#fff">DR. RAVI RAO</text>
							</g>
						</svg>
						<div class="ms-badge"><span class="tw"></span><?php esc_html_e( 'ONLINE CLASSES', 'oac-theme' ); ?></div>
						<div class="ms-cap"><b><?php esc_html_e( 'A class, as the sky sees it', 'oac-theme' ); ?></b><small><?php esc_html_e( 'FIG. 3 · ONE SKY, MANY LANGUAGES', 'oac-theme' ); ?></small></div>
					</div>
					<div class="ms-sill"></div>
				</div>
			</div>
			<div class="ms-txt">
				<div class="ms-eye"><span class="deva" lang="sa">ध्येय</span><em><?php esc_html_e( 'Our mission', 'oac-theme' ); ?></em></div>
				<h2><?php esc_html_e( 'The stars have always spoken. Our mission is to teach the world to ', 'oac-theme' ); ?><em><?php esc_html_e( 'listen.', 'oac-theme' ); ?></em></h2>
				<p><?php esc_html_e( 'Authentic, scientific and practical teachings that blend ancient wisdom with modern insights. Drawing on Dr. Ravi Rao’s 35 years of teaching and practice, we teach astrology not only to be understood, but to be lived.', 'oac-theme' ); ?></p>
				<ul class="ms-langs"><li><?php esc_html_e( 'English', 'oac-theme' ); ?></li><li class="soon"><?php esc_html_e( 'Russian', 'oac-theme' ); ?></li><li class="soon"><?php esc_html_e( 'Hindi', 'oac-theme' ); ?></li><li class="soon"><?php esc_html_e( 'Gujarati', 'oac-theme' ); ?></li><li class="note"><?php esc_html_e( 'coming soon', 'oac-theme' ); ?></li></ul>
				<a class="lk" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Learn more about us', 'oac-theme' ); ?></a>
			</div>
		</div>
	</section>

	<section class="c-sec c-light fsc" id="contact">
		<div class="wrap fm-wrap">
			<div class="fm-left">
				<h2><?php esc_html_e( 'Begin Your Education in ', 'oac-theme' ); ?><i><?php esc_html_e( 'Jyotisha', 'oac-theme' ); ?></i></h2>
				<p class="fm-lead"><?php esc_html_e( 'Start with the foundations of Vedic astrology and progress towards advanced knowledge and professional practice through our structured learning programmes.', 'oac-theme' ); ?></p>
				<a class="btn" href="#path"><?php esc_html_e( 'Explore Courses', 'oac-theme' ); ?></a>
				<ul class="fm-contacts">
					<li><i class="fa-regular fa-envelope" aria-hidden="true"></i><span><small>Email</small><a href="mailto:support@onlineastrologyclasses.com">support@onlineastrologyclasses.com</a></span></li>
					<li><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span><small>WhatsApp</small><a href="https://wa.me/918320345627">+91 83203 45627</a></span></li>
					<li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span><small>Office</small>B-302, Balleshwar Square, S.G. Highway, Ahmedabad 380015</span></li>
				</ul>
			</div>
			<div class="fm-card">
				<h3><?php esc_html_e( 'Ask a question', 'oac-theme' ); ?></h3>
				<p class="fm-sub"><?php esc_html_e( 'Tell us a little about yourself and we will help you choose the right level.', 'oac-theme' ); ?></p>
				<form class="fm" novalidate aria-label="<?php esc_attr_e( 'Ask a question', 'oac-theme' ); ?>">
					<div class="fm-grid">
						<div class="fm-f"><label for="f-name"><?php esc_html_e( 'Name', 'oac-theme' ); ?></label><input id="f-name" name="name" autocomplete="name" required aria-describedby="e-name"><span class="fm-err" id="e-name"><?php esc_html_e( 'Enter your name', 'oac-theme' ); ?></span></div>
						<div class="fm-f"><label for="f-email"><?php esc_html_e( 'Email', 'oac-theme' ); ?></label><input id="f-email" name="email" type="email" autocomplete="email" required aria-describedby="e-email"><span class="fm-err" id="e-email"><?php esc_html_e( 'Enter an email address like name@example.com', 'oac-theme' ); ?></span></div>
						<div class="fm-f"><label for="f-wa"><?php esc_html_e( 'WhatsApp', 'oac-theme' ); ?> <small>optional</small></label><input id="f-wa" name="whatsapp" type="tel" autocomplete="tel" placeholder="+91 98765 43210"></div>
						<div class="fm-f"><label for="f-country"><?php esc_html_e( 'Country', 'oac-theme' ); ?> <small>optional</small></label><input id="f-country" name="country" autocomplete="country-name"></div>
						<fieldset class="fm-f full"><legend><?php esc_html_e( 'Your experience with Jyotisha', 'oac-theme' ); ?></legend>
							<div class="fm-chips">
								<label><input type="radio" name="experience" value="none" checked><span><?php esc_html_e( 'None yet', 'oac-theme' ); ?></span></label>
								<label><input type="radio" name="experience" value="basics"><span><?php esc_html_e( 'I know the basics', 'oac-theme' ); ?></span></label>
								<label><input type="radio" name="experience" value="self-study"><span><?php esc_html_e( 'I study on my own', 'oac-theme' ); ?></span></label>
								<label><input type="radio" name="experience" value="practise"><span><?php esc_html_e( 'I already practise', 'oac-theme' ); ?></span></label>
							</div>
						</fieldset>
						<fieldset class="fm-f full"><legend><?php esc_html_e( 'Your goal', 'oac-theme' ); ?></legend>
							<div class="fm-chips">
								<label><input type="radio" name="goal" value="personal" checked><span><?php esc_html_e( 'For myself and my family', 'oac-theme' ); ?></span></label>
								<label><input type="radio" name="goal" value="professional"><span><?php esc_html_e( 'Professional practice', 'oac-theme' ); ?></span></label>
								<label><input type="radio" name="goal" value="unsure"><span><?php esc_html_e( 'Not sure yet', 'oac-theme' ); ?></span></label>
							</div>
						</fieldset>
						<div class="fm-f full"><label for="f-course"><?php esc_html_e( 'Course', 'oac-theme' ); ?></label><select id="f-course" name="course"><option value=""><?php esc_html_e( 'Not sure yet', 'oac-theme' ); ?></option><option>Level 1: Predictive Astrologer</option><option>Level 2: Professional Astrologer</option><option>Level 3: Master of Astrology</option><option>Level 4: Guru of Astrology</option><option>Complete Path</option><option>For organisations</option></select></div>
						<div class="fm-f full"><label for="f-q"><?php esc_html_e( 'Your question', 'oac-theme' ); ?> <small>optional</small></label><textarea id="f-q" name="question" rows="4"></textarea></div>
					</div>
					<label class="fm-ok"><input type="checkbox" name="consent" required aria-describedby="e-ok"><span><?php esc_html_e( 'I agree to the', 'oac-theme' ); ?> <a href="#contact"><?php esc_html_e( 'Privacy Policy', 'oac-theme' ); ?></a>.</span></label>
					<span class="fm-err" id="e-ok"><?php esc_html_e( 'Please agree to the Privacy Policy to send the form', 'oac-theme' ); ?></span>
					<button class="btn fm-send" type="submit"><?php esc_html_e( 'Send', 'oac-theme' ); ?></button>
					<p class="fm-note"><?php esc_html_e( 'We will reply by email, or on WhatsApp if you leave your number.', 'oac-theme' ); ?></p>
				</form>
				<div class="fm-done" role="status" aria-live="polite" hidden><h3><?php esc_html_e( 'Thank you', 'oac-theme' ); ?></h3><p><?php esc_html_e( 'Your question has been sent. We will reply by email, or on WhatsApp if you left your number.', 'oac-theme' ); ?></p></div>
			</div>
		</div>
		<script>
		(function(){
			var form=document.querySelector('.fsc .fm'); if(!form) return;
			form.addEventListener('submit',function(event){
				event.preventDefault();
				form.classList.add('tried');
				if(!form.checkValidity()){
					var invalid=form.querySelector(':invalid');
					if(invalid) invalid.focus();
					return;
				}
				form.hidden=true;
				var done=form.parentElement.querySelector('.fm-done');
				if(done) done.hidden=false;
			});
		})();
		</script>
	</section>
</main>
<?php
get_footer();
