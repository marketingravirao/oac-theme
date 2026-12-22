<?php
/**
 * Ask Dr. Ravi Rao on the Journal landing page: the welcome film in the arch (it plays in place,
 * assets/js/journal.js) and the list of questions. A question links to its post once a post
 * with its slug is published (oac_journal_questions()); until then it shows “Coming soon”.
 */

defined( 'ABSPATH' ) || exit;

$number = 0;
?>
<section class="c-sec c-light lx-sec" id="ask" aria-labelledby="ask-h">
	<div class="wrap lx-fr">
		<div class="lx-hd"><span class="deva" lang="sa">प्रश्नोत्तर</span><small>Prashnottara, question and answer</small><h2 id="ask-h">Ask Dr. Ravi <i>Rao</i></h2><p>Short questions, clear answers: our teacher on video, each answer with a short text.</p></div>
		<div class="jr-tv">
			<div class="jr-win" id="jr-film">
				<img src="<?php echo esc_url( oac_journal_image( 'rao-frame.jpg' ) ); ?>" alt="Dr. Ravi Rao at his desk" loading="lazy" decoding="async">
				<span class="jr-play" aria-hidden="true"></span>
				<span class="jr-wcap"><small>Welcome</small><b>A Welcome from Dr. Ravi Rao</b></span>
				<button class="jr-go" type="button" aria-label="Play the film: A Welcome from Dr. Ravi Rao"></button>
				<video playsinline controls preload="none"><source src="<?php echo esc_url( home_url( OAC_JOURNAL_WELCOME_VIDEO ) ); ?>" type="video/mp4"></video>
			</div>
			<div>
				<ol class="jr-qs">
					<?php foreach ( oac_journal_questions() as $slug => $question ) : ?>
						<?php
						++$number;
						$url = oac_journal_published_url( $slug );
						?>
						<li><a<?php echo $url ? ' href="' . esc_url( $url ) . '"' : ''; ?>><span class="jr-qn"><?php echo esc_html( sprintf( '%02d', $number ) ); ?></span><b><?php echo esc_html( $question[0] ); ?></b><i><?php echo esc_html( $question[1] ); ?><?php if ( ! $url ) : ?><span class="jr-soon">Coming soon</span><?php endif; ?></i></a></li>
					<?php endforeach; ?>
				</ol>
				<p class="jr-qnote">More than 35 years of teaching and practice, in short answers.</p>
			</div>
		</div>
	</div>
</section>
