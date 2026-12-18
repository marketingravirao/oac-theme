<?php
defined( 'ABSPATH' ) || exit;

$video_titles = array(
	'An Invitation to Jyotisha',
	'Your Sign May Not Be What You Think',
	'The 27 Nakshatras: the Zodiac of the Moon',
	'Dasha: the Timeline of a Life',
	'Muhurta: the Power of the Right Moment',
	'Prashna: an Answer from the Moment of the Question',
	'The Charts of Nations',
	'Fate or Free Will?',
	'How to Learn Jyotisha',
);
?>
<section class="home-section home-section--dark home-videos" id="videos">
  <div class="home-container">
    <div class="home-videos__head">
      <div><h3 class="home-videos__title">Short videos with Dr. Ravi Rao</h3><p class="home-videos__text">A few minutes on one idea of Jyotisha at a time.</p></div>
      <div class="home-videos__nav"><button type="button" class="home-videos__nav-button" data-home-videos-prev aria-label="Previous videos" disabled><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 5l-7 7 7 7"></path></svg></button><button type="button" class="home-videos__nav-button" data-home-videos-next aria-label="Next videos"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M9 5l7 7-7 7"></path></svg></button></div>
    </div>
    <ul class="home-videos__track" data-home-videos-track aria-label="Short videos">
      <?php
      foreach ( $video_titles as $index => $title ) :
        // Video and poster URLs are set as custom fields on the front page: oac_video_1 … oac_video_9, oac_poster_1 … oac_poster_9.
        $video_url = get_post_meta( get_queried_object_id(), 'oac_video_' . ( $index + 1 ), true );
        $poster = get_post_meta( get_queried_object_id(), 'oac_poster_' . ( $index + 1 ), true );
        if ( ! $poster && 0 === $index ) {
          $poster = get_theme_file_uri( '/assets/images/ravi-rao-lecture.jpg' );
        }
        ?>
        <li class="home-videos__item">
          <button class="home-videos__card" type="button" aria-label="<?php echo esc_attr( ( $video_url ? 'Play: ' : 'Coming soon: ' ) . $title ); ?>" data-video="<?php echo esc_url( $video_url ); ?>" <?php disabled( ! $video_url ); ?>>
            <?php if ( $poster ) : ?>
              <img class="home-videos__poster" loading="lazy" src="<?php echo esc_url( $poster ); ?>" alt="">
            <?php else : ?>
              <span class="home-videos__placeholder">video <?php echo (int) $index + 1; ?></span>
            <?php endif; ?>
            <i class="home-videos__play" aria-hidden="true"><b class="home-videos__play-icon"></b></i>
          </button>
          <p class="home-videos__caption"><?php echo esc_html( $title ); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <dialog class="home-videos__dialog" data-home-videos-dialog aria-label="Video player">
      <button class="home-videos__close" type="button" aria-label="Close video">×</button>
      <video class="home-videos__player" controls playsinline preload="none"></video>
    </dialog>
  </div>
</section>
