<?php
/**
 * A Journal article card. Args: post (WP_Post|int), featured (bool, the wide card on page one),
 * heading (h2|h3).
 */

defined( 'ABSPATH' ) || exit;

$post_object = get_post( $args['post'] ?? null );
if ( ! $post_object ) {
	return;
}
$featured = ! empty( $args['featured'] );
$heading = $args['heading'] ?? 'h3';
$heading = in_array( $heading, array( 'h2', 'h3' ), true ) ? $heading : 'h3';
$category = oac_journal_primary_category( $post_object );
$url = get_permalink( $post_object );
$block = $featured ? 'journal-feature' : 'journal-card';
?>
<article class="<?php echo esc_attr( $block ); ?>">
	<a class="<?php echo esc_attr( $block ); ?>__link" href="<?php echo esc_url( $url ); ?>">
		<span class="<?php echo esc_attr( $block ); ?>__media">
			<?php if ( has_post_thumbnail( $post_object ) ) : ?>
				<?php
				echo get_the_post_thumbnail(
					$post_object,
					$featured ? 'large' : 'medium_large',
					array(
						'class' => $block . '__image',
						'alt' => '',
						'loading' => $featured ? 'eager' : 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			<?php else : ?>
				<span class="<?php echo esc_attr( $block ); ?>__placeholder journal-deva" lang="sa" aria-hidden="true">ज्योतिष</span>
			<?php endif; ?>
		</span>
		<span class="<?php echo esc_attr( $block ); ?>__body">
			<?php if ( $category ) : ?>
				<span class="<?php echo esc_attr( $block ); ?>__category"><?php echo esc_html( oac_journal_term_name( $category ) ); ?></span>
			<?php endif; ?>
			<<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed tag name ?> class="<?php echo esc_attr( $block ); ?>__title"><?php echo esc_html( get_the_title( $post_object ) ); ?></<?php echo $heading; // phpcs:ignore ?>>
			<span class="<?php echo esc_attr( $block ); ?>__text"><?php echo esc_html( oac_journal_excerpt( $post_object, $featured ? 40 : 24 ) ); ?></span>
			<span class="<?php echo esc_attr( $block ); ?>__meta">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_object ) ); ?>"><?php echo esc_html( get_the_date( '', $post_object ) ); ?></time>
				<span class="<?php echo esc_attr( $block ); ?>__dot" aria-hidden="true">✦</span>
				<span><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min read', 'oac-theme' ), oac_journal_read_minutes( $post_object ) ) ); ?></span>
			</span>
			<?php if ( $featured ) : ?>
				<span class="journal-feature__more"><?php esc_html_e( 'Read the article', 'oac-theme' ); ?></span>
			<?php endif; ?>
		</span>
	</a>
</article>
