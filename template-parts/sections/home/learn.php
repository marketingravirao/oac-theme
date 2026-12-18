<?php
defined( 'ABSPATH' ) || exit;

$abilities = array(
	array( 'Level 1', 'Read a birth chart through its signs, planets, houses and the 27 nakshatras.' ),
	array( 'Level 2', 'Judge the twelve houses of a horoscope and match two charts for marriage.' ),
	array( 'Level 3', 'Cast a horoscope and calculate the positions of the planets yourself.' ),
	array( 'Level 3', 'Read the Panchanga and choose a Muhurta for an important beginning.' ),
	array( 'Level 3', 'Time the events of a life with Vimshottari Dasha.' ),
	array( 'Level 4', 'Refine a reading with transits, divisional charts, Ashtakavarga and the Jaimini system.' ),
);
?>
<section class="home-section home-section--light home-learn" id="learn">
  <div class="home-container">
    <div class="home-heading">
      <h2 class="home-section__title">What You Will Learn</h2>
      <p class="home-section__intro">Six abilities, each built on the one before.</p>
    </div>
    <ol class="home-learn__tablets">
      <?php foreach ( $abilities as $ability ) : ?>
        <li class="home-learn__tablet"><small class="home-learn__level"><?php echo esc_html( $ability[0] ); ?></small><p class="home-learn__text"><?php echo esc_html( $ability[1] ); ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
