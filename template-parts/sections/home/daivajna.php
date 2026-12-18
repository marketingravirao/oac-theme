<?php
defined( 'ABSPATH' ) || exit;

$qualities = array(
	array( 'गणित', 'Ganita', 'Precision in calculation', 'Correct calculation comes first: sound judgement begins with a correctly cast horoscope.' ),
	array( 'सत्य', 'Satya', 'Truthfulness', 'Saying what the chart shows, and saying the same to rich and poor, the powerful and the humble.' ),
	array( 'करुणा', 'Karuna', 'Compassion', 'A chart belongs to a person with worries of their own: speaking with care, without bending the truth.' ),
	array( 'बुद्धि', 'Buddhi', 'Discernment', 'Knowing the rules well enough to weigh many indications and arrive at one judgement.' ),
	array( 'धर्म', 'Dharma', 'Right conduct', 'Serving with integrity, free from greed and personal interest.' ),
	array( 'भक्ति', 'Bhakti', 'Devotion', 'Reverence for the Divine in daily practice, and the humility to recognise the part of divine grace.' ),
);
?>
<section class="home-section home-section--dark home-daivajna" id="daivajna">
  <div class="home-container">
    <div class="home-heading">
      <span class="home-deva home-heading__deva" lang="sa">दैवज्ञ</span>
      <h2 class="home-section__title">What Makes a True Astrologer?</h2>
      <p class="home-section__intro">The Sanskrit word for an astrologer is <i>daivajna</i>, one who knows <i>daiva</i>, a word that means both what comes from the gods and what comes as fate. Skill alone does not earn the name. In the first lesson of Predictive Astrologer, students meet six qualities and are asked to keep them for as long as they practise.</p>
    </div>
    <ul class="home-niches home-niches--three">
      <?php foreach ( $qualities as $quality ) : ?>
        <li class="home-niche home-niche--quality">
          <div class="home-niche__arch"><div class="home-niche__frame"><span class="home-niche__word" lang="sa"><?php echo esc_html( $quality[0] ); ?></span><i class="home-niche__rule"></i><h4 class="home-niche__title"><?php echo esc_html( $quality[1] ); ?></h4><span class="home-niche__meaning"><?php echo esc_html( $quality[2] ); ?></span></div></div>
          <div class="home-sill"></div>
          <p class="home-niche__text"><?php echo esc_html( $quality[3] ); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="home-daivajna__end">
      <p class="home-daivajna__aim">Our aim is not only to pass on the knowledge of Jyotisha, but also to cultivate the qualities of a Jyotishi.</p>
      <p class="home-daivajna__close">Varahamihira asked much the same of an astrologer some fifteen centuries ago: correct calculation, truthfulness and devotion.</p>
      <a class="home-link home-daivajna__link" href="<?php echo esc_url( home_url( '/knowledge-library/foundations/daivajna/' ) ); ?>">Read more in the Knowledge Library</a>
    </div>
  </div>
</section>
