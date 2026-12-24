<?php
defined( 'ABSPATH' ) || exit;

$slug = $args['slug'] ?? '';
$course = $args['course'] ?? array();
$is_home_path = '' === $slug;
$path = $args['path'] ?? oac_learning_path();
?>
<section class="c-sec c-light" id="path">
  <div class="<?php echo $is_home_path ? 'wrap' : 'site-width'; ?>">
    <div class="c-gate">
      <div class="c-center">
        <span class="deva" lang="sa">मार्ग</span><?php oac_study_label( $course, 'मार्ग' ); ?>
        <h2><?php echo $is_home_path ? 'Your Educational Path' : 'Your Learning Path'; ?></h2>
        <p class="c-intro"><?php echo $is_home_path ? 'Four levels, one path. Each course gives you 6 months of access to its lessons.' : 'Each of the four courses builds on the one before, from the alphabet of the chart to specialisation.'; ?></p>
      </div>
      <div class="c-folios">
        <?php
        foreach ( $path as $index => $card ) :
          $current = $slug === $card['slug'];
          $related = $current ? null : get_page_by_path( $card['slug'], OBJECT, 'course' );
          $url = $related ? get_permalink( $related ) : home_url( '/courses/' . $card['slug'] . '/' );
          $amount = $current ? $course['price'] : oac_study_price( $related ? $related->ID : 0, $card['price'], false );
          $tax_label = $current ? ( $course['tax_label'] ?? oac_study_tax( 0 ) ) : oac_study_tax( $related ? $related->ID : 0 );
          ?>
          <article class="c-folio c-s<?php echo $index + 1; ?>"<?php if ( $current ) echo ' aria-current="page"'; ?>>
            <div class="slot c-mini"><?php oac_course_illustration( $is_home_path && 2 === $index ? 'home-moon' : 'level-' . ( $index + 1 ) ); ?></div>
            <div class="c-num"><span class="deva" lang="sa"><?php echo esc_html( $card['numeral'] ); ?></span><em><?php echo esc_html( $card['level'] ); ?></em></div>
            <h3><?php echo esc_html( $card['title'] ); ?></h3>
            <p><?php echo esc_html( $is_home_path && isset( $card['home_description'] ) ? $card['home_description'] : $card['description'] ); ?></p>
            <div class="c-pr"><b><?php echo esc_html( $amount ); ?></b><span><?php echo esc_html( $card['lessons'] ); ?></span></div>
            <small class="oac-tax-note"><?php echo esc_html( $tax_label ); ?></small>
            <div class="c-act">
              <a class="btn" href="<?php echo esc_url( $current ? '#enrol' : $url . '#enrol' ); ?>">Enrol</a>
              <?php if ( $current ) : ?>
                <span class="c-this">This course</span>
              <?php else : ?>
                <a class="lk" href="<?php echo esc_url( $url ); ?>">Course details</a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <div class="c-thr dk" id="complete-path">
        <div><h3>Complete Path</h3><p class="mut">All four levels, 15% off</p><b class="big">₹52,700</b><small class="oac-tax-note"><?php echo esc_html( oac_study_tax( 0 ) ); ?></small><a class="btn" href="#contact">Enrol in Complete Path</a></div>
        <div><h4>Where to start</h4><p class="mut">For personal and family study, begin with Level 1. To prepare for professional practice, take the Complete Path.</p></div>
        <div><p class="mut">Not sure where to start? We will help you choose the right level.</p><a class="lk" href="https://wa.me/918799310000">Help me choose on WhatsApp</a><p class="mut" style="margin-top:16px">For organisations: enrol your team at a discount of 20% (up to 20 employees) or 30% (over 20 employees).</p><a class="lk" href="<?php echo esc_url( home_url( '/for-organisations/' ) ); ?>">For Organisations</a></div>
      </div>
    </div>
  </div>
</section>
