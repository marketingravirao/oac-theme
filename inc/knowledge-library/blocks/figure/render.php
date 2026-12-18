<?php
/**
 * Figure: diagram (inline SVG), photograph, video or an empty slot, in the 3:2 frame, numbered.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
if ( $a['off'] ) {
	return;
}
$number = oac_library_next_figure();
$kind = in_array( $a['kind'], array( 'diagram', 'photo', 'video', 'slot' ), true ) ? $a['kind'] : 'photo';
$frame = in_array( $a['frame'], array( 'cover', 'contain', 'natural' ), true ) ? $a['frame'] : 'cover';
$url = $a['mediaId'] ? ( 'video' === $kind ? wp_get_attachment_url( $a['mediaId'] ) : oac_library_image_url( $a['mediaId'], 'full' ) ) : $a['url'];
$classes = array( 'library-figure', 'library-figure--' . $kind );
if ( 'photo' === $kind && 'cover' !== $frame ) {
	$classes[] = 'library-figure--' . $frame;
}
$credit_full = $a['creditFull'] ?: $a['credit'];
?>
<figure class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( 'diagram' === $kind ) : ?>
		<div class="library-figure__frame library-figure__frame--sky" role="img" aria-label="<?php echo esc_attr( $a['label'] ?: wp_strip_all_tags( $a['title'] ) ); ?>"><?php echo oac_library_sanitize_svg( $a['svg'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- sanitised drawing ?></div>
	<?php elseif ( 'video' === $kind ) : ?>
		<?php $poster = $a['posterId'] ? oac_library_image_url( $a['posterId'], 'large' ) : $a['poster']; ?>
		<div class="library-figure__frame"><video class="library-figure__video" muted loop playsinline preload="none"<?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?> aria-label="<?php echo esc_attr( $a['alt'] ); ?>" data-library-video><source src="<?php echo esc_url( $url ); ?>" type="video/mp4"></video></div>
	<?php elseif ( 'slot' === $kind || ! $url ) : ?>
		<div class="library-figure__frame"><div class="library-figure__slot"><?php echo esc_html( $a['slotText'] ?: 'Picture to come' ); ?></div></div>
	<?php else : ?>
		<div class="library-figure__frame<?php echo $a['zoom'] ? ' library-zoom' : ''; ?>"<?php echo $a['zoom'] ? oac_library_zoom_attrs( wp_strip_all_tags( $a['title'] ), $credit_full, $a['licence'], $a['source'] ) : ''; // phpcs:ignore ?>><img class="library-figure__image" src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $a['alt'] ); ?>" loading="lazy" decoding="async"></div>
	<?php endif; ?>
	<?php echo oac_library_credit_line( $a['credit'], $a['source'], $a['licence'], $a['licenceUrl'] ); // phpcs:ignore ?>
	<figcaption class="library-figure__caption">
		<small class="library-figure__label">Fig. <?php echo (int) $number; ?><?php echo $a['note'] ? ' · ' . esc_html( $a['note'] ) : ''; ?></small>
		<?php if ( $a['title'] ) : ?><b class="library-figure__title"><?php echo oac_library_inline( $a['title'] ); // phpcs:ignore ?></b><?php endif; ?>
		<?php if ( $a['caption'] ) : ?><span class="library-figure__text"><?php echo oac_library_inline( $a['caption'] ); // phpcs:ignore ?></span><?php endif; ?>
	</figcaption>
</figure>
