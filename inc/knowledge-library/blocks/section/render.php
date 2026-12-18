<?php
/**
 * Article section: the inscription line (a Sanskrit word between two rules) and the H2.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
$anchor = $a['anchor'] ? sanitize_title( $a['anchor'] ) : sanitize_title( wp_strip_all_tags( $a['heading'] ) );
if ( $a['deva'] ) {
	echo '<div class="library-divider" aria-hidden="true"><span class="library-deva library-divider__word" lang="sa">' . esc_html( $a['deva'] ) . '</span></div>';
}
printf(
	'<h2 class="library-text__heading%s" id="%s">%s</h2>',
	$a['deva'] ? ' library-text__heading--inscribed' : '',
	esc_attr( $anchor ),
	oac_library_inline( $a['heading'] ) // phpcs:ignore WordPress.Security.EscapeOutput
);
