<?php
/**
 * Sources: the list at the end of the article text. A list of more than one source
 * folds away behind "Read more: Sources"; a single line stays open.
 *
 * @var array  $attributes
 * @var string $content    The list.
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
$class = 'library-sources' . ( $a['footnoted'] ? ' library-sources--full' : '' );
$fold = substr_count( $content, '<li' ) > 1;
if ( ! $fold ) :
	?>
	<div class="<?php echo esc_attr( $class ); ?>">
		<h3 class="library-sources__title"><?php echo esc_html( $a['title'] ); ?></h3>
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered inner blocks ?>
	</div>
<?php else : ?>
	<details class="library-sources-fold" id="sources">
		<summary class="library-button library-sources-fold__toggle"><span class="library-sources-fold__open">Read more: <?php echo esc_html( $a['title'] ?: 'Sources' ); ?></span><span class="library-sources-fold__close">Close <?php echo esc_html( $a['title'] ?: 'Sources' ); ?></span></summary>
		<div class="<?php echo esc_attr( $class ); ?>">
			<h3 class="library-sources__title"><?php echo esc_html( $a['title'] ); ?></h3>
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered inner blocks ?>
		</div>
	</details>
<?php endif; ?>
