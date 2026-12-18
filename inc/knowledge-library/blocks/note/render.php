<?php
/**
 * Science note: the dark plaque with a red offset shadow.
 *
 * @var array  $attributes
 * @var string $content    The note paragraphs.
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
$image = $a['imageId'] ? oac_library_image_url( $a['imageId'], 'large' ) : $a['imageUrl'];
?>
<aside class="library-note" aria-label="<?php echo esc_attr( $a['label'] ); ?>">
	<div class="library-note__head"><span class="library-deva library-note__deva" lang="sa"><?php echo esc_html( $a['deva'] ); ?></span><small class="library-note__label"><?php echo esc_html( $a['label'] ); ?></small></div>
	<h4 class="library-note__title"><?php echo oac_library_inline( $a['title'] ); // phpcs:ignore ?></h4>
	<?php if ( $image ) : ?>
		<figure class="library-note__figure">
			<div class="library-note__image<?php echo empty( $a['imageNatural'] ) ? '' : ' library-note__image--natural'; ?> library-zoom"<?php echo oac_library_zoom_attrs( wp_strip_all_tags( $a['imageCaption'] ), $a['creditFull'] ?: $a['credit'], $a['licence'], $a['source'] ); // phpcs:ignore ?>><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $a['imageAlt'] ); ?>" loading="lazy" decoding="async"></div>
			<?php echo oac_library_credit_line( $a['credit'], $a['source'], $a['licence'], $a['licenceUrl'] ); // phpcs:ignore ?>
			<?php if ( $a['imageCaption'] ) : ?><figcaption class="library-note__caption"><?php echo oac_library_inline( $a['imageCaption'] ); // phpcs:ignore ?></figcaption><?php endif; ?>
		</figure>
	<?php endif; ?>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered inner blocks ?>
	<?php if ( $a['sources'] ) : ?><p class="library-note__sources"><span class="library-note__sources-label">Sources</span> <?php echo oac_library_inline( $a['sources'] ); // phpcs:ignore ?></p><?php endif; ?>
</aside>
