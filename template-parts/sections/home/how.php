<?php
defined( 'ABSPATH' ) || exit;
?>
<section class="home-section home-section--light home-how" id="how">
  <div class="home-container">
    <div class="home-heading"><h2 class="home-section__title">How the Online Courses Work</h2></div>
    <?php
    // The introduction video lives in the Media Library (too large for the theme); its attachment ID is the option oac_home_promo_video.
    $promo = wp_get_attachment_url( (int) get_option( 'oac_home_promo_video' ) );
    $poster = get_theme_file_uri( '/assets/images/home-page-promo-poster.jpg' );
    ?>
    <figure class="home-how__figure">
      <div class="home-how__window">
        <?php if ( $promo ) : ?>
          <div class="home-how__screen" data-home-promo>
            <video class="home-how__video" src="<?php echo esc_url( $promo ); ?>" poster="<?php echo esc_url( $poster ); ?>" preload="none" playsinline></video>
            <button class="home-how__play" type="button" aria-label="<?php esc_attr_e( 'Play the introduction video', 'oac-theme' ); ?>" data-home-promo-play><b class="home-how__play-icon"></b></button>
          </div>
        <?php else : ?>
          <div class="home-how__screen" data-home-demo>
            <img class="home-how__poster" src="<?php echo esc_url( $poster ); ?>" width="1920" height="1080" alt="" loading="lazy" decoding="async">
            <button class="home-how__play" type="button" aria-label="<?php esc_attr_e( 'Play the demo lesson', 'oac-theme' ); ?>" data-home-demo-play><b class="home-how__play-icon"></b></button>
            <template data-home-demo-player>
              <iframe class="home-how__player"
                src="https://player.mux.com/luwAgdv2v0282ekb16sU9jdGBdrSN18yGGm6rhbLVAjI?autoplay=true"
                title="<?php esc_attr_e( 'Demo lesson from Online Astrology Classes', 'oac-theme' ); ?>"
                width="1280" height="720"
                allow="autoplay; fullscreen; picture-in-picture; encrypted-media; accelerometer; gyroscope"
                allowfullscreen></iframe>
            </template>
          </div>
        <?php endif; ?>
      </div>
      <div class="home-sill home-how__sill"></div>
      <figcaption class="home-how__caption"><?php echo esc_html( $promo ? 'A short introduction to Online Astrology Classes' : 'Demo lesson: a part of a lesson from the course' ); ?></figcaption>
    </figure>
    <ol class="home-how__steps">
      <?php foreach ( array( '१' => 'Choose a course', '२' => 'Pay online', '३' => 'Log in', '४' => 'Start learning' ) as $numeral => $step ) : ?>
        <li class="home-how__step"><span class="home-deva home-how__step-numeral"><?php echo esc_html( $numeral ); ?></span><span class="home-how__step-label"><?php echo esc_html( $step ); ?></span></li>
      <?php endforeach; ?>
    </ol>
    <p class="home-how__note">All lessons are recorded videos, so you can study at your own pace on a computer, tablet or phone. Each course gives you 6 months of access.</p>
    <p class="home-how__languages"><b class="home-how__languages-label">Available now:</b> English<br><b class="home-how__languages-label">Coming soon:</b> Hindi, Gujarati, Telugu and Sanskrit</p>
    <div class="home-how__ai"><h3 class="home-how__ai-title">Traditional Knowledge. Modern Technology.</h3><p class="home-how__ai-text">All course content is developed and taught by Dr. Ravi Rao. We use AI-powered technology to make his original teachings accessible to students in multiple languages, while preserving the depth, meaning and authenticity of classical Jyotisha.</p></div>
    <ul class="home-how__chips"><li class="home-how__chip">Multilingual</li><li class="home-how__chip">Secure online payment</li></ul>
  </div>
</section>
