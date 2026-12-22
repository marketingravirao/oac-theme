<?php
/**
 * A Latest Posts card of an article in preparation: no link, “Coming soon” instead of the date.
 * Args: rubric, title, text, image (file in assets/images/journal/), arch (bool).
 */

defined( 'ABSPATH' ) || exit;

$card = wp_parse_args( $args, array( 'rubric' => '', 'title' => '', 'text' => '', 'image' => '', 'arch' => false ) );
$image = oac_journal_image( $card['image'] );
?>
<li class="lx-card"><a>
	<?php if ( $card['arch'] ) : ?>
		<div class="lx-th"><div class="c-arch"><div class="slot"><img class="c-fig" src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy" decoding="async"></div></div></div>
	<?php else : ?>
		<div class="lx-th lx-thp jr-cover"><img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy" decoding="async"></div>
	<?php endif; ?>
	<div class="lx-tx">
		<small class="lx-top"><?php echo esc_html( $card['rubric'] ); ?></small>
		<h3><?php echo esc_html( $card['title'] ); ?></h3>
		<p><?php echo esc_html( $card['text'] ); ?></p>
		<div class="jr-meta"><span class="jr-soon">Coming soon</span></div>
	</div>
</a></li>
