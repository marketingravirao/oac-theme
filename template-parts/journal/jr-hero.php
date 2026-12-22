<?php
/**
 * Hero of the Journal landing and rubric pages, with the brass band of in-page links.
 * Args: crumbs (array of [label, url]; the last one without url), deva, gloss, title, subtitle,
 * lead, lead2, links (hero links, [label, #anchor]), band ([label, #anchor]).
 */

defined( 'ABSPATH' ) || exit;

$h = wp_parse_args( $args, array(
	'crumbs' => array(), 'deva' => 'ज्योतिर्मय', 'gloss' => 'Jyotirmaya, full of light', 'title' => 'Jyotirmaya',
	'subtitle' => '', 'lead' => '', 'lead2' => '', 'links' => array(), 'band' => array(),
) );
?>
<section class="ph lb-ph lx-ph jr-ph" aria-labelledby="jr-title">
	<div class="ph-in">
		<div class="ph-copy">
			<nav aria-label="Breadcrumb"><ol class="crumbs">
				<?php foreach ( $h['crumbs'] as $crumb ) : ?>
					<?php if ( empty( $crumb[1] ) ) : ?>
						<li aria-current="page"><?php echo esc_html( $crumb[0] ); ?></li>
					<?php else : ?>
						<li><a href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ol></nav>
			<div class="ph-lv"><span class="deva" lang="sa"><?php echo esc_html( $h['deva'] ); ?></span><em><?php echo esc_html( $h['gloss'] ); ?></em></div>
			<h1 id="jr-title"><?php echo esc_html( $h['title'] ); ?><?php if ( $h['subtitle'] ) : ?><span class="vh">: </span><span class="lb-h1s"><?php echo esc_html( $h['subtitle'] ); ?></span><?php endif; ?></h1>
			<?php if ( $h['lead'] ) : ?><p class="ph-sub"><?php echo esc_html( $h['lead'] ); ?></p><?php endif; ?>
			<?php if ( $h['lead2'] ) : ?><p class="lx-lead2"><?php echo esc_html( $h['lead2'] ); ?></p><?php endif; ?>
			<?php if ( $h['links'] ) : ?>
				<div class="lb-go"><?php foreach ( $h['links'] as $link ) : ?><a class="hero-2nd" href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a><?php endforeach; ?></div>
			<?php endif; ?>
		</div>
		<div class="ph-fit" role="img" aria-label="A golden temple lamp tower, every tier lit with small flames, at night in a garden.">
			<div class="ph-fig lb-phw">
				<div class="ph-line"></div>
				<div class="ph-win" style="--bp:50% 50%"><img class="ph-photo" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/journal/journal-hero-lamp.jpg' ) ); ?>" alt="" style="object-position:50% 30%" fetchpriority="high"></div>
				<div class="ph-plq"><span class="deva" lang="sa">ज्योतिर्मय</span><b>Jyotirmaya, full of light</b></div>
			</div>
		</div>
	</div>
	<?php if ( $h['band'] ) : ?>
		<div class="ph-band ph-band-nav"><nav class="ph-jump" aria-label="On this page"><ul>
			<?php foreach ( $h['band'] as $link ) : ?><li><a href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a></li><?php endforeach; ?>
		</ul></nav></div>
	<?php else : ?>
		<div class="ph-band"></div>
	<?php endif; ?>
</section>
