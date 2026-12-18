<?php
/**
 * Invitation to enrol, after the article text. Empty button fields use the article's first course.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
$label = $a['buttonLabel'];
$url = $a['buttonUrl'];
if ( ! $label || ! $url ) {
	$levels = oac_library_levels_of( get_the_ID() );
	$card = $levels ? oac_library_course_card( $levels[0] ) : null;
	if ( $card ) {
		$label = $label ?: 'Enrol in ' . $card['title'];
		$url = $url ?: $card['url'] . '#enrol';
	}
}
?>
<aside class="library-invite" aria-label="Start learning">
	<span class="library-deva library-invite__deva" lang="sa"><?php echo esc_html( $a['deva'] ); ?></span>
	<?php if ( $a['line'] ) : ?><p class="library-invite__line"><?php echo oac_library_inline( $a['line'] ); // phpcs:ignore ?></p><?php endif; ?>
	<?php if ( $a['note'] ) : ?><p class="library-invite__note"><?php echo oac_library_inline( $a['note'] ); // phpcs:ignore ?></p><?php endif; ?>
	<div class="library-invite__actions">
		<?php if ( $label && $url ) : ?><a class="library-button library-button--light" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a><?php endif; ?>
		<?php if ( $a['linkLabel'] && $a['linkUrl'] ) : ?><a class="library-link" href="<?php echo esc_url( $a['linkUrl'] ); ?>"><?php echo esc_html( $a['linkLabel'] ); ?></a><?php endif; ?>
	</div>
</aside>
