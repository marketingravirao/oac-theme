<?php
/**
 * Star Stories on the Journal landing page: four stars on the dark panel. A story links to its
 * post once a post with its slug is published (oac_journal_star_stories()); until then it shows
 * “Coming soon”.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="c-sec c-dark dk lx-sec" id="stars" aria-labelledby="st-h">
	<div class="wrap lx-fr">
		<div class="lx-hd"><span class="deva" lang="sa">नक्षत्र कथा</span><small>Nakshatra Katha, the story of a star</small><h2 id="st-h">Star <i>Stories</i></h2><p>A short myth, and where to find the star tonight. The full article waits in the Knowledge Library.</p></div>
		<ul class="jr-stars">
			<?php foreach ( oac_journal_star_stories() as $slug => $star ) : ?>
				<?php $url = oac_journal_published_url( $slug ); ?>
				<li><a<?php echo $url ? ' href="' . esc_url( $url ) . '"' : ''; ?>>
					<img src="<?php echo esc_url( oac_journal_image( $star[5] ) ); ?>" alt="" loading="lazy" decoding="async">
					<div class="jr-stx">
						<span class="deva" lang="sa"><?php echo esc_html( $star[0] ); ?></span><small class="lx-gl"><?php echo esc_html( $star[1] ); ?></small>
						<h3><?php echo esc_html( $star[2] ); ?></h3>
						<p><?php echo esc_html( $star[3] ); ?></p>
						<span class="jr-sky"><?php echo esc_html( $star[4] ); ?></span>
						<?php if ( $url ) : ?><span class="jr-lib">Read the story</span><?php else : ?><span class="jr-soon">Coming soon</span><?php endif; ?>
					</div>
				</a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
