<?php
/**
 * Reference table: heading, the table (rows become cards on phones), a note.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
$table = wp_kses( $a['html'], array(
	'table' => array(), 'thead' => array(), 'tbody' => array(), 'tfoot' => array(), 'caption' => array(),
	'tr' => array( 'class' => true ),
	'th' => array( 'scope' => true, 'class' => true, 'colspan' => true, 'rowspan' => true, 'data-l' => true ),
	'td' => array( 'class' => true, 'colspan' => true, 'rowspan' => true, 'data-l' => true ),
	'b' => array(), 'i' => array(), 'em' => array(), 'strong' => array(), 'br' => array(), 'small' => array(),
	'span' => array( 'class' => true, 'lang' => true ), 'a' => array( 'href' => true, 'rel' => true ),
) );
// Design classes inside the table, renamed to the theme's BEM names.
$table = str_replace(
	array( 'class="lb-tn"', 'class="lb-t9"', 'class="deva"' ),
	array( 'class="library-table__number"', 'class="library-table__group-end"', 'class="library-deva"' ),
	$table
);
?>
<figure class="library-table">
	<?php if ( $a['label'] || $a['title'] ) : ?>
		<figcaption class="library-table__head"><?php if ( $a['label'] ) : ?><small class="library-table__label"><?php echo esc_html( $a['label'] ); ?></small><?php endif; ?><?php if ( $a['title'] ) : ?><b class="library-table__title"><?php echo oac_library_inline( $a['title'] ); // phpcs:ignore ?></b><?php endif; ?></figcaption>
	<?php endif; ?>
	<div class="library-table__scroll"><?php echo $table; // phpcs:ignore WordPress.Security.EscapeOutput -- kses above ?></div>
	<?php if ( $a['note'] ) : ?><p class="library-table__note"><?php echo oac_library_inline( $a['note'] ); // phpcs:ignore ?></p><?php endif; ?>
</figure>
