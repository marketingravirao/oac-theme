<?php
defined( 'ABSPATH' ) || exit;

$books = array(
	array( 'book-nations-prophecy.jpg', 'A Nation’s Prophecy', 'Mundane astrology for the course of nations: national charts, the later “births” of a state and its rulers, with case studies from India to the United States.', 'https://www.amazon.in/Nations-Prophecy-Mundane-Astrology/dp/8192304965' ),
	array( 'book-sports-astrology.jpg', 'Sports Astrology', 'How Jyotisha reads a match from its starting time and the charts of the teams, shown on twenty-one cricket matches.', 'https://www.amazon.in/Sports-Astrology-Inclusive-Methodology-Analysis/dp/B0DTY7TDTY' ),
	array( 'book-vaastu-everyone.jpg', 'Vaastu Shastra for Everyone', 'The basic principles of Vaastu Shastra, and how to apply them in the home or office you already have.', 'https://www.amazon.in/Vaastu-Shastra-Everyone-Ravi-Raos/dp/8196245521' ),
);
?>
<section class="home-section home-section--light home-teacher" id="teacher">
  <div class="home-container home-teacher__inner">
    <div class="home-teacher__text">
      <h2 class="home-section__title home-teacher__title">Your Teacher:<br>Dr. Ravi Rao</h2>
      <p class="home-section__intro home-teacher__intro">Dr. Ravi Rao is a Vedic astrologer and an expert in Vaastu Shastra from Ahmedabad, with more than 35 years of teaching and practice. He is the founder of the Online Astrology Classes educational programme, combining classical Jyotisha traditions with modern teaching methods.</p>
      <a class="home-link home-teacher__link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Dr. Ravi Rao</a>
    </div>
    <div class="home-teacher__portrait"><img class="home-teacher__image" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/ravi-rao-portrait-2026.jpg' ) ); ?>" alt="Dr. Ravi Rao"><div class="home-sill home-teacher__sill"></div></div>
  </div>
  <div class="home-container home-books">
    <h3 class="home-books__title">Books by Dr. Ravi Rao</h3>
    <ul class="home-books__list">
      <?php foreach ( $books as $book ) : ?>
        <li class="home-book">
          <div class="home-book__cover"><img class="home-book__image" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $book[0] ) ); ?>" width="360" height="480" alt="<?php echo esc_attr( 'Cover of ' . $book[1] ); ?>" loading="lazy"></div>
          <h4 class="home-book__title"><?php echo esc_html( $book[1] ); ?></h4>
          <small class="home-book__language">English</small>
          <p class="home-book__text"><?php echo esc_html( $book[2] ); ?></p>
          <a class="home-book__buy" href="<?php echo esc_url( $book[3] ); ?>" target="_blank" rel="noopener">Buy on Amazon<span aria-hidden="true"> ↗</span></a>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="home-books__note">Outside India and would like to order the books? Please <a class="home-books__note-link" href="#contact">contact us</a>.</p>
  </div>
</section>
