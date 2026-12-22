<?php
/**
 * A post card of the Journal landing and rubric pages. Args: post, lead (bool: the wide first card).
 */

defined( 'ABSPATH' ) || exit;

$item = get_post( $args['post'] ?? null );
if ( ! $item ) {
	return;
}
$rubric = oac_journal_primary_category( $item );
$image = get_the_post_thumbnail_url( $item, ! empty( $args['lead'] ) ? 'large' : 'medium_large' ) ?: get_theme_file_uri( '/assets/images/journal/card-sky.jpg' );
?>
<li class="lx-card<?php echo ! empty( $args['lead'] ) ? ' jr-lead' : ''; ?>"><a href="<?php echo esc_url( get_permalink( $item ) ); ?>">
	<div class="lx-th lx-thp jr-cover"><img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy" decoding="async"<?php echo get_post_meta( $item->ID, 'jr_card_position', true ) ? ' style="object-position:' . esc_attr( get_post_meta( $item->ID, 'jr_card_position', true ) ) . '"' : ''; ?>></div>
	<div class="lx-tx">
		<?php if ( $rubric ) : ?><small class="lx-top"><?php echo esc_html( oac_journal_term_name( $rubric ) ); ?></small><?php endif; ?>
		<h3><?php echo esc_html( get_the_title( $item ) ); ?></h3>
		<p><?php echo esc_html( oac_journal_excerpt( $item, ! empty( $args['lead'] ) ? 60 : 30 ) ); ?></p>
		<div class="jr-meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y', $item ) ); ?></time><span><?php echo esc_html( oac_journal_minutes( $item ) . ' min read' ); ?></span></div>
	</div>
</a></li>
