<?php
defined( 'ABSPATH' ) || exit;

$path = $args['path'] ?? oac_learning_path();
?>
<section class="home-section home-section--light home-path" id="path">
  <div class="home-container">
    <div class="home-path__gate">
      <div class="home-heading">
        <span class="home-deva home-heading__deva" lang="sa">मार्ग</span>
        <h2 class="home-section__title">Your Educational Path</h2>
        <p class="home-section__intro">Four levels, one path. Each course gives you 6 months of access to its lessons.</p>
      </div>
      <div class="home-path__cards">
        <?php
        foreach ( $path as $index => $card ) :
          $level = $index + 1;
          $course = get_page_by_path( $card['slug'], OBJECT, 'course' );
          $url = $course ? get_permalink( $course ) : home_url( '/courses/' . $card['slug'] . '/' );
          ?>
          <article class="home-course-card home-course-card--level-<?php echo (int) $level; ?>">
            <div class="home-course-card__window"><?php oac_course_illustration( 'level-' . $level ); ?></div>
            <div class="home-course-card__level"><span class="home-deva home-course-card__numeral" lang="sa"><?php echo esc_html( $card['numeral'] ); ?></span><em class="home-course-card__level-name"><?php echo esc_html( $card['level'] ); ?></em></div>
            <h3 class="home-course-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
            <p class="home-course-card__text"><?php echo esc_html( $card['home_description'] ?? $card['description'] ); ?></p>
            <div class="home-course-card__price-row"><b class="home-course-card__price"><?php echo esc_html( oac_study_price( $course ? $course->ID : 0, $card['price'], false ) ); ?></b><span class="home-course-card__lessons"><?php echo esc_html( $card['lessons'] ); ?></span></div>
            <small class="oac-tax-note"><?php echo esc_html( oac_study_tax( $course ? $course->ID : 0 ) ); ?></small>
            <div class="home-course-card__actions"><a class="home-button" href="<?php echo esc_url( $url . '#enrol' ); ?>">Enrol</a><a class="home-link" href="<?php echo esc_url( $url ); ?>">Course details</a></div>
          </article>
        <?php endforeach; ?>
      </div>
      <div class="home-complete" id="complete-path">
        <?php
        $complete = oac_complete_path();
        $count = count( $complete['ids'] );
        $words = array( 1 => 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten' );
        ?>
        <div class="home-complete__column"><h3 class="home-complete__title">Complete Path</h3>
          <?php if ( $count ) : ?>
            <p class="home-complete__note"><?php echo esc_html( 1 === $count ? 'One course' : 'All ' . ( $words[ $count ] ?? $count ) . ' levels, in one enrolment' ); ?></p><b class="home-complete__price"><?php echo esc_html( oac_format_inr( $complete['total_minor'] ) ); ?></b><p class="home-complete__note home-complete__note--gst"><?php echo esc_html( oac_study_tax( 0 ) ); ?></p><a class="home-button home-button--light home-complete__button" href="<?php echo esc_url( $complete['url'] ); ?>">Enrol in Complete Path</a>
          <?php else : ?>
            <p class="home-complete__note">Enrolment for the Complete Path is not open right now.</p><a class="home-button home-button--light home-complete__button" href="#contact">Ask us about it</a>
          <?php endif; ?>
        </div>
        <div class="home-complete__column"><h4 class="home-complete__subtitle">Where to start</h4><p class="home-complete__note">Begin with Level 1: it needs no prior knowledge. Each next level takes you deeper, whether you study for yourself and your family or prepare to practise. To follow all four, take the Complete Path.</p></div>
        <div class="home-complete__column"><p class="home-complete__note">Not sure where to start? We will help you choose the right level.</p><a class="home-link home-complete__link" href="https://wa.me/918799310000">Help me choose on WhatsApp</a><p class="home-complete__note home-complete__note--spaced">For organisations: enrol your team at a discount of 20% (up to 20 employees) or 30% (over 20 employees).</p><a class="home-link home-complete__link" href="<?php echo esc_url( home_url( '/for-organisations/' ) ); ?>">For Organisations</a></div>
      </div>
    </div>
  </div>
</section>
