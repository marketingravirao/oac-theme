<?php
/**
 * Library page header: breadcrumbs, eyebrow, H1, lead, and the arched window with its plaque.
 * Shared by the Library home and the articles.
 *
 * @var array $args
 */
defined( 'ABSPATH' ) || exit;

$h = wp_parse_args( $args, array(
	'crumbs' => array(), 'deva' => '', 'eyebrow' => '', 'eyebrow_url' => '', 'title' => '', 'subtitle' => '',
	'title_deva' => '', 'lead' => '', 'lead2' => '', 'access' => '', 'marks' => array(), 'links' => array(),
	'window' => 'sky', 'svg' => '', 'position' => '', 'image' => '', 'image_position' => '', 'labels' => array(),
	'credit' => '', 'plaque_deva' => '', 'plaque_text' => '', 'label' => '', 'nav' => array(),
) );
$window_class = 'photo' === $h['window'] && $h['image'] ? 'library-hero__figure--photo' : ( $h['svg'] ? 'library-hero__figure--diagram' : 'library-hero__figure--sky' );
?>
<section class="library-hero" aria-labelledby="library-title">
	<div class="library-hero__inner">
		<div class="library-hero__copy">
			<nav aria-label="Breadcrumb"><ol class="library-hero__crumbs">
				<?php foreach ( $h['crumbs'] as $crumb ) : ?>
					<li class="library-hero__crumb"<?php echo empty( $crumb[1] ) ? ' aria-current="page"' : ''; ?>><?php echo empty( $crumb[1] ) ? esc_html( $crumb[0] ) : '<a href="' . esc_url( $crumb[1] ) . '">' . esc_html( $crumb[0] ) . '</a>'; ?></li>
				<?php endforeach; ?>
			</ol></nav>
			<?php if ( $h['deva'] || $h['eyebrow'] ) : ?>
				<div class="library-hero__eyebrow"><span class="library-deva library-hero__eyebrow-deva" lang="sa"><?php echo esc_html( $h['deva'] ); ?></span><em class="library-hero__eyebrow-text"><?php echo $h['eyebrow_url'] ? '<a href="' . esc_url( $h['eyebrow_url'] ) . '">' . esc_html( $h['eyebrow'] ) . '</a>' : esc_html( $h['eyebrow'] ); ?></em></div>
			<?php endif; ?>
			<h1 class="library-hero__title" id="library-title"><?php echo esc_html( $h['title'] ); ?><?php if ( $h['subtitle'] ) : ?><span class="library-sr">: </span><span class="library-hero__subtitle"><?php echo esc_html( $h['subtitle'] ); ?></span><?php endif; ?></h1>
			<?php if ( $h['title_deva'] ) : ?><span class="library-deva library-hero__title-deva" lang="sa"><?php echo esc_html( $h['title_deva'] ); ?></span><?php endif; ?>
			<?php if ( $h['lead'] ) : ?><p class="library-hero__lead"><?php echo oac_library_inline( $h['lead'] ); // phpcs:ignore ?></p><?php endif; ?>
			<?php if ( $h['lead2'] ) : ?><p class="library-hero__lead2"><?php echo esc_html( $h['lead2'] ); ?></p><?php endif; ?>
			<?php echo $h['access']; // phpcs:ignore WordPress.Security.EscapeOutput -- built by the template ?>
			<?php if ( $h['marks'] ) : ?>
				<ul class="library-hero__marks"><?php foreach ( $h['marks'] as $mark ) : ?><li class="library-hero__mark"><?php echo esc_html( $mark ); ?></li><?php endforeach; ?></ul>
			<?php endif; ?>
			<?php if ( $h['links'] ) : ?>
				<div class="library-hero__links"><?php foreach ( $h['links'] as $link ) : ?><a class="library-hero__link" href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a><?php endforeach; ?></div>
			<?php endif; ?>
		</div>
		<div class="library-hero__fit" role="img" aria-label="<?php echo esc_attr( $h['label'] ?: $h['title'] ); ?>">
			<div class="library-hero__figure <?php echo esc_attr( $window_class ); ?>">
				<div class="library-hero__line"></div>
				<div class="library-hero__window"<?php echo $h['position'] ? ' style="--library-sky-position:' . esc_attr( $h['position'] ) . '"' : ''; ?>>
					<?php if ( 'photo' === $h['window'] && $h['image'] ) : ?>
						<img class="library-hero__photo" src="<?php echo esc_url( $h['image'] ); ?>" alt=""<?php echo $h['image_position'] ? ' style="object-position:' . esc_attr( $h['image_position'] ) . '"' : ''; ?>>
						<?php foreach ( (array) $h['labels'] as $label ) : $label = wp_parse_args( $label, array( 'deva' => '', 'text' => '', 'left' => '0', 'top' => '0' ) ); ?>
							<span class="library-hero__star" style="left:<?php echo esc_attr( $label['left'] ); ?>;top:<?php echo esc_attr( $label['top'] ); ?>"><span class="library-deva" lang="sa"><?php echo esc_html( $label['deva'] ); ?></span><i><?php echo esc_html( $label['text'] ); ?></i></span>
						<?php endforeach; ?>
						<?php if ( $h['credit'] ) : ?><small class="library-hero__credit"><?php echo oac_library_inline( $h['credit'] ); // phpcs:ignore ?></small><?php endif; ?>
					<?php elseif ( $h['svg'] ) : ?>
						<?php echo oac_library_sanitize_svg( $h['svg'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- sanitised drawing ?>
					<?php endif; ?>
				</div>
				<?php if ( $h['plaque_deva'] || $h['plaque_text'] ) : ?>
					<div class="library-hero__plaque"><span class="library-deva library-hero__plaque-deva" lang="sa"><?php echo esc_html( $h['plaque_deva'] ); ?></span><b class="library-hero__plaque-text"><?php echo esc_html( $h['plaque_text'] ); ?></b></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php if ( count( $h['nav'] ) > 1 ) : ?>
		<nav class="library-hero__band library-hero__band--nav" aria-label="In this article"><div class="library-hero__jump"><ul class="library-hero__jump-list">
			<?php foreach ( $h['nav'] as $item ) : ?><li class="library-hero__jump-item"><a class="library-hero__jump-link" href="<?php echo esc_attr( $item[1] ); ?>"><?php echo esc_html( $item[0] ); ?></a></li><?php endforeach; ?>
		</ul></div></nav>
	<?php else : ?>
		<div class="library-hero__band"></div>
	<?php endif; ?>
</section>
