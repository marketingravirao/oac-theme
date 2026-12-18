<?php
/**
 * Sources: the list at the end of the article text.
 *
 * @var array  $attributes
 * @var string $content    The list.
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
?>
<div class="library-sources<?php echo $a['footnoted'] ? ' library-sources--full' : ''; ?>">
	<h3 class="library-sources__title"><?php echo esc_html( $a['title'] ); ?></h3>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered inner blocks ?>
</div>
