<?php
defined( 'ABSPATH' ) || exit;

/*
 * Short videos with Dr. Ravi Rao: one entry per card, shown in this order (the number in a file name does not set it).
 * Keep the cards with a video first, then the “Coming soon” ones.
 *   'title'  the caption under the card
 *   'video'  a video uploaded to the Media Library, by its file name (e.g. 01-welcome.mp4);
 *            or a link: a video file URL (.mp4, .webm, .mov), a YouTube link (youtube.com/watch?v=…,
 *            youtu.be/…, youtube.com/shorts/…), a Vimeo link (vimeo.com/123456789) or a Mux link
 *            (player.mux.com/<id> or stream.mux.com/<id>.m3u8). Empty: the card shows “Coming soon”.
 *   'poster' optional cover picture URL. YouTube and Mux links get their own cover when this is empty.
 *   'poster_alt' optional text for the cover; 'poster_position' optional crop point (CSS object-position, e.g. 50% 0 keeps the top).
 */
$home_videos = array(
	array( 'title' => 'An Invitation to Jyotisha', 'video' => '01-welcome.mp4', 'poster' => get_theme_file_uri( '/assets/images/video-cover-welcome-2412.jpg' ), 'poster_alt' => 'Dr. Ravi Rao', 'poster_position' => '50% 0' ),
	array( 'title' => 'The 27 Nakshatras: the Zodiac of the Moon', 'video' => '03-nakshatras-v5.mp4', 'poster' => get_theme_file_uri( '/assets/images/video-cover-nakshatras.jpg' ), 'poster_alt' => 'Why does Jyotisha give the Moon so much weight?' ),
	array( 'title' => 'Muhurta: the Power of the Right Moment', 'video' => '05-muhurta-v5.mp4', 'poster' => get_theme_file_uri( '/assets/images/video-cover-muhurta.jpg' ), 'poster_alt' => 'Why does the moment we begin something matter?' ),
	array( 'title' => 'Prashna: an Answer from the Moment of the Question', 'video' => '06-prashna-v4.mp4', 'poster' => get_theme_file_uri( '/assets/images/video-cover-prashna.jpg' ), 'poster_alt' => 'Can a question be answered without a birth chart?' ),
	array( 'title' => 'Fate or Free Will?', 'video' => '08-fate-or-free-will-v4.mp4', 'poster' => get_theme_file_uri( '/assets/images/video-cover-fate.jpg' ), 'poster_alt' => 'If the chart shows our future, is everything predetermined?' ),
	array( 'title' => 'Your Sign May Not Be What You Think', 'video' => '', 'poster' => '' ),
	array( 'title' => 'Dasha: the Timeline of a Life', 'video' => '', 'poster' => '' ),
	array( 'title' => 'The Charts of Nations', 'video' => '', 'poster' => '' ),
	array( 'title' => 'How to Learn Jyotisha', 'video' => '', 'poster' => '' ),
);

/** What the player needs for a link: a video file, or an embed (YouTube, Vimeo, Mux) with its own cover. */
$home_video_source = static function ( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return array( 'type' => '', 'src' => '', 'poster' => '' );
	}
	if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([\w-]{11})~', $url, $m ) ) {
		$shape = false !== strpos( $url, '/shorts/' ) ? 'portrait' : 'landscape';
		return array( 'type' => 'embed', 'src' => 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0', 'poster' => 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg', 'shape' => $shape );
	}
	if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)~', $url, $m ) ) {
		return array( 'type' => 'embed', 'src' => 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1', 'poster' => '', 'shape' => 'landscape' );
	}
	if ( preg_match( '~(?:player|stream)\.mux\.com/([A-Za-z0-9]+)~', $url, $m ) ) {
		return array( 'type' => 'embed', 'src' => 'https://player.mux.com/' . $m[1] . '?autoplay=true', 'poster' => 'https://image.mux.com/' . $m[1] . '/thumbnail.webp?width=640', 'shape' => 'landscape' );
	}
	if ( false === strpos( $url, '://' ) ) {
		// A file name: the video uploaded to the Media Library under that name (the newest one wins).
		global $wpdb;
		$id = (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND ( meta_value = %s OR meta_value LIKE %s ) ORDER BY post_id DESC LIMIT 1",
			$url,
			'%/' . $wpdb->esc_like( basename( $url ) )
		) );
		$url = $id ? (string) wp_get_attachment_url( $id ) : '';
		if ( '' === $url ) {
			return array( 'type' => '', 'src' => '', 'poster' => '' );
		}
	}
	// Video files: the player takes the file's own shape once it has loaded.
	return array( 'type' => 'file', 'src' => $url, 'poster' => '', 'shape' => '' );
};
?>
<section class="home-section home-section--dark home-videos" id="videos">
  <div class="home-container">
    <div class="home-videos__head">
      <div><h3 class="home-videos__title">Short videos with Dr. Ravi Rao</h3><p class="home-videos__text">A few minutes on one idea of Jyotisha at a time.</p></div>
      <div class="home-videos__nav"><button type="button" class="home-videos__nav-button" data-home-videos-prev aria-label="Previous videos" disabled><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 5l-7 7 7 7"></path></svg></button><button type="button" class="home-videos__nav-button" data-home-videos-next aria-label="Next videos"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M9 5l7 7-7 7"></path></svg></button></div>
    </div>
    <div class="home-videos__viewport" role="group" aria-roledescription="carousel" aria-label="Short videos">
    <ul class="home-videos__track" data-home-videos-track>
      <?php
      foreach ( $home_videos as $index => $item ) :
        $title = $item['title'];
        $source = $home_video_source( $item['video'] ?? '' );
        $video_url = $source['src'];
        $poster = ( $item['poster'] ?? '' ) ?: $source['poster'];
        ?>
        <li class="home-videos__item">
          <button class="home-videos__card" type="button" aria-label="<?php echo esc_attr( ( $video_url ? 'Play: ' : 'Coming soon: ' ) . $title ); ?>" data-video="<?php echo esc_url( $video_url ); ?>" data-video-type="<?php echo esc_attr( $source['type'] ); ?>" data-video-shape="<?php echo esc_attr( $source['shape'] ?? '' ); ?>" <?php disabled( ! $video_url ); ?>>
            <?php if ( $poster ) : ?>
              <img class="home-videos__poster" loading="lazy" src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $item['poster_alt'] ?? '' ); ?>"<?php echo ! empty( $item['poster_position'] ) ? ' style="object-position:' . esc_attr( $item['poster_position'] ) . '"' : ''; ?>>
            <?php else : ?>
              <span class="home-videos__placeholder">video <?php echo (int) $index + 1; ?></span>
            <?php endif; ?>
            <i class="home-videos__play" aria-hidden="true"><b class="home-videos__play-icon"></b></i>
          </button>
          <p class="home-videos__caption"><?php echo esc_html( $title ); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    </div>
    <div class="home-videos__dots" data-home-videos-dots hidden></div>
    <p class="home-videos__status" data-home-videos-status aria-live="polite"></p>
    <dialog class="home-videos__dialog" data-home-videos-dialog aria-label="Video player">
      <button class="home-videos__close" type="button" aria-label="Close video">×</button>
      <video class="home-videos__player" controls playsinline preload="none"></video>
      <iframe class="home-videos__player home-videos__player--embed" title="Video player" allow="autoplay; fullscreen; picture-in-picture; encrypted-media" allowfullscreen hidden></iframe>
    </dialog>
  </div>
</section>
