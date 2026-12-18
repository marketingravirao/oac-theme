<?php
/**
 * Myth: the dark opening section, a niche figure beside a story.
 *
 * @var array  $attributes
 * @var string $content    The story paragraphs.
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
$image = $a['imageId'] ? oac_library_image_url( $a['imageId'], 'large' ) : $a['imageUrl'];
?>
<section class="library-section library-section--dark library-myth" id="myth" aria-labelledby="myth-title">
	<i class="library-vine" aria-hidden="true"></i><i class="library-vine library-vine--right" aria-hidden="true"></i>
	<div class="library-container library-myth__inner">
		<figure class="library-myth__niche">
			<?php echo oac_library_arch( $image, $a['imageAlt'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="library-sill"></div>
			<?php if ( $a['caption'] ) : ?><figcaption class="library-myth__symbol"><?php echo oac_library_inline( $a['caption'] ); // phpcs:ignore ?></figcaption><?php endif; ?>
		</figure>
		<div class="library-myth__story">
			<div class="library-myth__eyebrow"><?php if ( $a['deva'] ) : ?><span class="library-deva" lang="sa"><?php echo esc_html( $a['deva'] ); ?></span><?php endif; ?><em><?php echo esc_html( $a['eyebrow'] ); ?></em></div>
			<h2 class="library-myth__title" id="myth-title"><?php echo oac_library_inline( $a['title'] ); // phpcs:ignore ?></h2>
			<?php if ( $a['lead'] ) : ?><p class="library-myth__lead"><?php echo oac_library_inline( $a['lead'] ); // phpcs:ignore ?></p><?php endif; ?>
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered inner blocks ?>
			<?php if ( $a['whyText'] ) : ?>
				<div class="library-myth__why"><h3 class="library-myth__why-title"><?php echo esc_html( $a['whyTitle'] ); ?></h3><p><?php echo oac_library_inline( $a['whyText'] ); // phpcs:ignore ?></p></div>
			<?php endif; ?>
			<?php if ( $a['sources'] ) : ?><p class="library-myth__sources"><span class="library-myth__sources-label">Sources</span> <?php echo oac_library_inline( $a['sources'] ); // phpcs:ignore ?></p><?php endif; ?>
			<?php if ( $a['storyText'] ) : ?>
				<p class="library-myth__sources library-myth__more"><span class="library-myth__sources-label"><?php echo esc_html( $a['storyLabel'] ); ?></span> <?php echo $a['storyUrl'] ? oac_library_link( $a['storyUrl'], oac_library_inline( $a['storyText'] ) ) : oac_library_inline( $a['storyText'] ); // phpcs:ignore ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
