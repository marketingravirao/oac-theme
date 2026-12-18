<?php
/**
 * Gallery: several photographs under one figure number. A sideways strip on phones.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
if ( $a['off'] || ! $a['items'] ) {
	return;
}
$number = oac_library_next_figure();
$columns = max( 1, min( 4, (int) $a['columns'] ) );
?>
<figure class="library-figure library-gallery" style="--library-gallery-columns:<?php echo (int) $columns; ?>">
	<ul class="library-gallery__track">
		<?php
		foreach ( array_values( $a['items'] ) as $i => $item ) :
			$item = wp_parse_args( $item, array( 'id' => 0, 'url' => '', 'alt' => '', 'caption' => '', 'credit' => '', 'creditFull' => '', 'source' => '', 'licence' => '', 'licenceUrl' => '', 'contain' => false ) );
			$src = $item['id'] ? oac_library_image_url( $item['id'], 'large' ) : $item['url'];
			$letter = chr( 97 + $i );
			?>
			<li class="library-gallery__item<?php echo $item['contain'] ? ' library-gallery__item--contain' : ''; ?>">
				<div class="library-figure__frame library-zoom"<?php echo oac_library_zoom_attrs( strtoupper( $letter ) . '. ' . wp_strip_all_tags( $item['caption'] ), $item['creditFull'] ?: $item['credit'], $item['licence'], $item['source'] ); // phpcs:ignore ?>><img class="library-figure__image" src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>" loading="lazy" decoding="async"></div>
				<?php echo oac_library_credit_line( $item['credit'], $item['source'], $item['licence'], $item['licenceUrl'] ); // phpcs:ignore ?>
				<p class="library-gallery__caption"><i class="library-gallery__letter"><?php echo esc_html( $letter ); ?></i><?php echo oac_library_inline( $item['caption'] ); // phpcs:ignore ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
	<figcaption class="library-figure__caption">
		<small class="library-figure__label">Fig. <?php echo (int) $number; ?><?php echo $a['note'] ? ' · ' . esc_html( $a['note'] ) : ''; ?></small>
		<?php if ( $a['title'] ) : ?><b class="library-figure__title"><?php echo oac_library_inline( $a['title'] ); // phpcs:ignore ?></b><?php endif; ?>
		<?php if ( $a['caption'] ) : ?><span class="library-figure__text"><?php echo oac_library_inline( $a['caption'] ); // phpcs:ignore ?></span><?php endif; ?>
	</figcaption>
</figure>
