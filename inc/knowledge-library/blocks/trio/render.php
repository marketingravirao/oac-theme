<?php
/**
 * Three tablets: a teaching model in three carved arches.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
?>
<aside class="library-trio" aria-label="<?php echo esc_attr( wp_strip_all_tags( $a['title'] ) ); ?>">
	<div class="library-trio__head"><small class="library-trio__label"><?php echo esc_html( $a['label'] ); ?></small><h4 class="library-trio__title"><?php echo oac_library_inline( $a['title'] ); // phpcs:ignore ?></h4></div>
	<ol class="library-trio__tablets">
		<?php foreach ( (array) $a['items'] as $item ) : $item = wp_parse_args( $item, array( 'question' => '', 'deva' => '', 'name' => '', 'gloss' => '' ) ); ?>
			<li class="library-trio__tablet"><small class="library-trio__question"><?php echo esc_html( $item['question'] ); ?></small><span class="library-deva library-trio__deva" lang="sa"><?php echo esc_html( $item['deva'] ); ?></span><p class="library-trio__name"><?php echo esc_html( $item['name'] ); ?></p><em class="library-trio__gloss"><?php echo esc_html( $item['gloss'] ); ?></em></li>
		<?php endforeach; ?>
	</ol>
	<?php if ( $a['note'] ) : ?><p class="library-trio__note"><?php echo oac_library_inline( $a['note'] ); // phpcs:ignore ?></p><?php endif; ?>
</aside>
