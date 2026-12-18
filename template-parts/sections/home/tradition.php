<?php
defined( 'ABSPATH' ) || exit;

// Each discipline: title, Devanagari, description, symbol note, image alt, Knowledge Library slug.
$rows = array(
	array( 'The chart', 'कुण्डली', array(
		array( 'Foundations', 'राशि · ग्रह · भाव', 'Rashi, Graha and Bhava: the signs, planets and houses, the language in which every chart is written.', 'The ram is Mesha, Aries, the first sign: the zodiac begins here, and here the Sun is exalted.', 'A jewelled ram before a rising sun', 'foundations' ),
		array( 'The 27 Nakshatras', 'नक्षत्र', 'The lunar mansions of 13°20′ each, every one with its ruling planet and deity.', 'The Moon passes through all twenty-seven mansions; the lion is the animal of Dhanishtha and Purva Bhadrapada.', 'A crowned lion before the full moon', 'the-27-nakshatras' ),
		array( 'Khagola Shastra', 'खगोल', 'Astronomy for astrologers: the real sky behind the chart and how its positions are calculated.', 'The Puranas picture the whole starry sky as Shishumara, with Dhruva, the Pole Star, at its tail.', 'A celestial river dolphin covered in stars, curled before the full moon, with the Pole Star at its tail', 'khagola-shastra' ),
		array( 'Vargas', 'वर्ग', 'Divisional charts use finer divisions of the zodiac to examine specific areas of life.', 'Each sign is divided into many parts, as one peacock’s tail opens into many eyes.', 'A peacock with its tail fanned before the full moon', 'vargas' ),
	) ),
	array( 'Time', 'काल', array(
		array( 'Panchanga and Muhurta', 'पञ्चाङ्ग', 'The five limbs of the day, and the choice of the right moment for an important beginning.', 'A cow at sunset is Godhuli, the hour of cow-dust, a classic muhurta for weddings.', 'A sacred cow before the setting sun', 'panchanga-and-muhurta' ),
		array( 'Vimshottari Dasha', 'दशा', 'The 120-year cycle of planetary periods that times the events of a life.', 'The tortoise stands for a long life of 120 years; its nine gems are the nine planets that rule the periods.', 'A tortoise with nine gems set in its shell, before the full moon', 'vimshottari-dasha' ),
		array( 'Gochar', 'गोचर', 'The transits of the planets over the birth chart, read with Kakshya and Ashtakavarga.', 'Transits are counted from the natal Moon, and an antelope draws the Moon’s chariot.', 'A blackbuck antelope leaping across a crescent moon', 'gochar' ),
		array( 'Jaimini and Chara Dasha', 'जैमिनि', 'A second classical system, with its own significators and periods counted by sign.', 'The hamsa is the soul, and Jaimini’s system turns on the Atmakaraka, the planet of the soul.', 'A white swan on a lotus before the full moon', 'jaimini-and-chara-dasha' ),
	) ),
	array( 'Life and the world', 'लोक', array(
		array( 'Marriage Matching', 'मेलापक', 'Two charts compared by the classical method of matching for marriage.', 'The parrot carries Kama, the god of love.', 'Two parrots facing each other on a flowering branch, before the full moon', 'marriage-matching' ),
		array( 'Prashna', 'प्रश्न', 'Horary astrology: an answer read from the chart of the moment a question is asked.', 'The Naga guards what is hidden; Prashna brings hidden things to light.', 'A crowned five-headed cobra before the full moon', 'prashna' ),
		array( 'Tajika', 'ताजिक', 'The annual chart: the year ahead, read from the Sun’s return to its natal place.', 'Tajika came to India from Perso-Arabic astrology; its yearly chart is cast for the Sun’s return.', 'A white horse with hennaed legs before the sun', 'tajika' ),
		array( 'Medini', 'मेदिनी', 'Mundane astrology: the charts of nations and the events of the world.', 'The royal elephant stands for the state, and Medini reads the fate of nations.', 'A royal elephant holding a lotus, before the full moon', 'medini' ),
	) ),
);
$number = 0;
?>
<section class="home-section home-section--dark home-tradition" id="tradition">
  <div class="home-container">
    <div class="home-heading">
      <span class="home-deva home-heading__deva" lang="sa">ज्योतिष</span>
      <h2 class="home-section__title">The Living Tradition of <i>Jyotisha</i></h2>
      <p class="home-section__intro">The disciplines of Vedic astrology and how they connect, from the foundations of the birth chart to the study of time, planetary cycles and world events.</p>
      <a class="home-link" href="#path">Start with Level 1</a>
    </div>
    <?php foreach ( $rows as $row ) : ?>
      <div class="home-tradition__row-label"><span><?php echo esc_html( $row[0] ); ?></span><span class="home-deva home-tradition__row-deva" lang="sa"><?php echo esc_html( $row[1] ); ?></span></div>
      <ul class="home-niches">
        <?php foreach ( $row[2] as $niche ) : ++$number; ?>
          <li class="home-niche">
            <div class="home-niche__arch"><div class="home-niche__frame"><img class="home-niche__figure" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/niche-' . $number . '.webp' ) ); ?>" alt="<?php echo esc_attr( $niche[4] ); ?>" loading="lazy" decoding="async"></div></div>
            <div class="home-sill"></div>
            <h4 class="home-niche__title"><a class="home-niche__link" href="<?php echo esc_url( home_url( '/knowledge-library/disciplines/' . $niche[5] . '/' ) ); ?>"><?php echo esc_html( $niche[0] ); ?></a></h4>
            <span class="home-deva home-niche__deva" lang="sa"><?php echo esc_html( $niche[1] ); ?></span>
            <p class="home-niche__text"><?php echo esc_html( $niche[2] ); ?></p>
            <p class="home-niche__symbol"><?php echo esc_html( $niche[3] ); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
  </div>
</section>
