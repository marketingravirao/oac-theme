<?php
defined( 'ABSPATH' ) || exit;

$course_id = get_the_ID();
$slug = $args['slug'];
$course = $args['course'];
$illustration = static function ( $name ) {
    // Inline the theme artwork so the course styles apply to its paths.
    static $instance = 0;
    $svg = file_get_contents( get_theme_file_path( '/assets/images/course/' . sanitize_key( $name ) . '.svg' ) );
    // Each inline diagram needs its own gradient and mask identifiers.
    $prefix = 'course-art-' . ++$instance . '-';
    echo str_replace( array( 'id="', 'url(#', 'href="#' ), array( 'id="' . $prefix, 'url(#' . $prefix, 'href="#' . $prefix ), $svg );
};
$price_for = static function ( $id, $fallback ) {
    $product = $id ? oac_course_data( $id ) : array();
    if ( empty( $product['available'] ) ) {
        return $fallback;
    }
    $minor = $product['amount_minor'];
    return '₹' . number_format( $minor / 100, $minor % 100 ? 2 : 0 );
};
$reference_price = $course['price'];
$course['price'] = $price_for( $course_id, $reference_price );
?>
<div class="oac-study">
<main id="course-page" class="c-std<?php echo $course['gold'] ? ' gold-lessons' : ''; ?>">
<section class="ph" aria-labelledby="h1">
  <div class="ph-in">
    <div class="ph-copy">
      <nav aria-label="Breadcrumb"><ol class="crumbs"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li>Courses</li><li aria-current="page"><?php echo esc_html( $course['title'] ); ?></li></ol></nav>
      <div class="ph-lv"><span class="deva" lang="sa"><?php echo esc_html( $course['numeral'] ); ?></span><em><?php echo esc_html( $course['level_title'] ); ?></em></div>
      <h1 id="h1"><?php echo esc_html( $course['title'] ); ?><span class="ph-h1s"><?php echo esc_html( $course['subtitle'] ); ?></span></h1>
      <p class="ph-sub"><?php echo esc_html( $course['summary'] ); ?></p>
      <p class="ph-creed ph-cbox">We do not simply pass on knowledge of Jyotisha. We teach you to understand it and to apply it: for yourself, for your family, or in professional practice.</p>
      <ul class="marks"><li><?php echo esc_html( $course['video_count'] ); ?></li><li>6 Months of Access</li><li>Multilingual</li></ul>
      <div class="ph-buy">
        <div class="ph-price"><b><?php echo esc_html( $course['price'] ); ?></b><small>+18% GST for students in India</small></div>
        <a class="pill" href="#enrol">Enrol<span aria-hidden="true">→</span></a>
        <a class="hero-2nd" href="#lessons">See the lessons ↓</a>
      </div>
    </div>
    <div class="ph-fit" role="img" aria-label="Level <?php echo (int) $course['level']; ?> of 4. The window shows a diagram of what the course teaches.">
      <div class="ph-fig">
        <div class="ph-line"></div>
        <div class="ph-win" style="--bp:<?php echo esc_attr( $course['position'] ); ?>"><?php $illustration( $slug ); ?><div class="ph-cap"><i></i><b><?php echo esc_html( $course['caption'] ); ?></b><small><?php echo esc_html( $course['figure'] ); ?></small></div></div>
        <div class="ph-plq"><span class="deva" lang="sa"><?php echo esc_html( $course['numeral'] ); ?></span><b><?php echo esc_html( $course['level_label'] ); ?></b></div>
      </div>
    </div>
  </div>
  <div class="ph-band ph-band-nav"><nav class="ph-jump" aria-label="On this page"><ul><li><a href="#jyotisha">Jyotisha</a></li><li><a href="#overview">About</a></li><li><a href="#lessons">Lessons</a></li><li><a href="#learn">Skills</a></li><li><a href="#library">Library</a></li><li><a href="#enrol">Enrol</a></li><li><a href="#faq">FAQ</a></li><li><a href="#path">Learning Path</a></li></ul></nav></div>
</section>

<section class="c-sec c-dark dk" id="jyotisha">
  <div class="wrap">
    <div class="c-center">
      <span class="deva" lang="sa">ज्योतिष</span>
      <h2><?php echo esc_html( $course['heading_start'] ); ?> <i><?php echo esc_html( $course['heading_emphasis'] ); ?></i> <?php echo esc_html( $course['heading_end'] ); ?></h2>
    </div>
    <div class="c-jy-mid"><div class="c-vn"><?php $illustration( $course['vine'] ); ?></div><div class="c-jy-txt c-jy-frame">
        <?php foreach ( $course['introduction'] as $paragraph ) : ?>
          <p><?php echo wp_kses_post( $paragraph ); ?></p>
        <?php endforeach; ?>
      </div><div class="c-vn c-vn-r"><?php $illustration( $course['vine'] ); ?></div></div>
    <div class="c-jy-who"><h3>Who this course is for</h3><ul><li><h4><?php echo esc_html( $course['audience_one'] ); ?></h4><p><?php echo esc_html( $course['goal_one'] ); ?></p></li><li><h4><?php echo esc_html( $course['audience_two'] ); ?></h4><p><?php echo esc_html( $course['goal_two'] ); ?></p></li><li><h4><?php echo esc_html( $course['audience_three'] ); ?></h4><p><?php echo esc_html( $course['goal_three'] ); ?></p></li></ul></div>
    <p class="c-jy-src"><?php echo esc_html( $course['sources'] ); ?></p>
  </div>
</section>

<section class="c-sec c-light" id="overview">
  <div class="wrap">
    <article class="c-folio c-over" id="about" aria-labelledby="about-h">
      <div class="c-center">
        <span class="deva" lang="sa">परिचय</span>
        <h2 id="about-h">About the Course</h2>
        <p class="c-over-lead"><?php echo esc_html( $course['overview'] ); ?></p>
      </div>
      <div class="c-over-cols c-over-cols2"><div><h3><?php echo esc_html( $course['why_title'] ); ?></h3><p><?php echo esc_html( $course['why'] ); ?></p></div><div><h3>What it opens up for you</h3><p><?php echo esc_html( $course['outcome'] ); ?></p></div></div>
      <div class="c-over-foot"><div class="c-act"><a class="btn" href="#lessons"><?php echo esc_html( $course['see_lessons'] ); ?></a><a class="lk" href="<?php echo esc_url( home_url( '/knowledge-library/' ) ); ?>">Explore the Knowledge Library</a></div></div>
    </article>
  </div>
</section>

<section class="c-sec c-dark dk" id="lessons">
  <div class="wrap">
    <div class="c-center">
      <span class="deva" lang="sa">पाठ</span>
      <h2>The <i><?php echo esc_html( $course['count'] ); ?></i> Lessons</h2>
      <p class="c-intro"><?php echo esc_html( $course['lesson_intro'] ); ?></p>
    </div>

    <?php if ( $course['opener'] ) : ?>
      <div class="c-open"><?php echo wp_kses_post( $course['opener'] ); ?></div>
    <?php endif; ?>
    <div class="c-themes">
      <?php
      $number = $course['opener'] ? 2 : 1;
      foreach ( $course['themes'] as $topic ) :
        $link = $topic['link'] ? home_url( $topic['link'] ) : '';
        ?>
        <article class="c-theme c-th-long">
          <div>
            <?php if ( $link ) : ?>
              <a class="c-theme-fig" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
            <?php else : ?>
              <div class="c-theme-fig">
            <?php endif; ?>
              <div class="c-arch">
                <?php if ( $topic['image'] ) : ?>
                  <div class="slot"><img class="c-fig" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/' . $topic['image'] ) ); ?>" alt="<?php echo esc_attr( $topic['alt'] ); ?>" loading="lazy" decoding="async"></div>
                <?php else : ?>
                  <div class="slot" role="img" aria-label="<?php echo esc_attr( $topic['alt'] ); ?>"><?php $illustration( 'numbers' ); ?></div>
                <?php endif; ?>
              </div>
              <div class="c-sill"></div>
            <?php echo $link ? '</a>' : '</div>'; ?>
            <p class="c-sym"><?php echo esc_html( $topic['symbol'] ); ?></p>
          </div>
          <div>
            <h3><?php echo esc_html( $topic['title'] ); ?></h3>
            <span class="deva" lang="sa"><?php echo esc_html( $topic['sanskrit'] ); ?></span>
            <div class="c-th-txt"><?php echo wp_kses_post( $topic['body'] ); ?></div>
            <?php if ( $topic['houses'] ) : ?>
              <div class="c-bh"><?php echo wp_kses_post( $topic['houses'] ); ?></div>
            <?php endif; ?>
            <ol class="c-les">
              <?php foreach ( $topic['lessons'] as $lesson ) : ?>
                <li><b><?php echo $number++; ?></b><div><?php echo wp_kses_post( $lesson ); ?></div></li>
              <?php endforeach; ?>
            </ol>
            <?php if ( $link ) : ?>
              <div class="c-lib"><small>Knowledge Library: free preview, full article with the course</small><a class="lk" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $topic['article'] ); ?></a></div>
              <div class="c-act"><a class="btn" href="<?php echo esc_url( $link ); ?>">Read the article</a></div>
            <?php else : ?>
              <div class="c-lib"><small>Knowledge Library: article in preparation</small><span class="c-lib-soon"><?php echo esc_html( $topic['article'] ); ?></span></div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="c-sec c-light" id="learn">
  <div class="wrap">
    <div class="c-center c-learn-h">
      <span class="deva" lang="sa">विद्या</span>
      <h2>Knowledge and Skills You Will Gain</h2>
      <p class="c-intro"><?php echo esc_html( $course['skills_intro'] ); ?></p>
    </div>
    <ol class="c-tabs">
      <?php foreach ( $course['skills'] as list( $skill, $description ) ) : ?>
        <li class="c-tab"><small><?php echo esc_html( $skill ); ?></small><p><?php echo esc_html( $description ); ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="c-sec dk c-libsec" id="library" aria-labelledby="lib-h">
  <div class="wrap">
    <div class="c-jy-mid c-lib-mid"><div class="c-vn"><?php $illustration( $course['library_vine'] ); ?></div>
      <article class="c-lbx">
        <div class="c-center">
          <span class="deva" lang="sa">ग्रन्थालय</span>
          <h2 id="lib-h">The <i>Knowledge</i> Library</h2>
          <p class="c-lbx-lead">The Knowledge Library is part of your education here, not an extra. It is the school’s own collection of writing on Jyotisha, and it keeps growing. It takes you further than the lessons can: into the sky behind the terms, the classical texts behind the rules, the Sanskrit vocabulary and the stories behind the names. Use it to revise a lesson, to look up a word, or to study a subject in more depth on your own.</p>
        </div>
        <ul class="c-shelves"><li><span class="deva" lang="sa">शास्त्र</span><h3>The disciplines</h3><p>Articles on the disciplines taught in the courses, from Khagola Shastra and the houses to the Panchanga, the dashas and the divisional charts, with more added as the Library grows.</p></li><li><span class="deva" lang="sa">खगोल</span><h3>Astronomy</h3><p>The real sky behind the chart: what each nakshatra is among the stars and how the signs relate to the constellations, with NASA photographs and accurate diagrams.</p></li><li><span class="deva" lang="sa">पुराण</span><h3>Mythology</h3><p>The stories that gave Jyotisha its images: the starry dolphin Shishumara, the churning of the ocean and the birth of Rahu, the gods and sages behind the names.</p></li><li><span class="deva" lang="sa">ग्रन्थ</span><h3>Classical texts</h3><p>The authors and books of the tradition, from Parashara and Varahamihira to the Siddhantas, read with care and always cited.</p></li><li><span class="deva" lang="sa">शब्दकोश</span><h3>Sanskrit glossary</h3><p>The key terms of every article in Devanagari with their meaning, gathered into one glossary, so that a word met in a lesson is always close at hand.</p></li><li><span class="deva" lang="sa">विज्ञान</span><h3>Science notes and curiosities</h3><p>Short notes on how a term of Jyotisha meets modern astronomy, the observatories of India and the people who built them, and curious facts.</p></li></ul>
        <p class="c-lbx-ex"><small>Among the articles already written</small>Khagola Shastra · The 27 Nakshatras · Jyeshtha · Panchanga and Muhurta · Vimshottari Dasha · Ashtakavarga · The Churning of the Ocean · Godhuli</p>
        <div class="c-lbx-foot"><p>Every article opens with a free preview. With your enrolment, the full articles for this course are yours for 6 months; the Complete Path opens the whole Library. A few articles are open in full to everyone.</p><div class="c-act"><a class="btn" href="#enrol"><?php echo esc_html( $course['enrol_label'] ); ?></a><a class="lk" href="<?php echo esc_url( home_url( '/knowledge-library/' ) ); ?>">Explore the Knowledge Library</a></div></div>
      </article>
    <div class="c-vn c-vn-r"><?php $illustration( $course['library_vine'] ); ?></div></div>
  </div>
</section>

<section class="c-sec c-dark dk" id="enrol">
  <div class="wrap c-enrol">
    <div>
      <span class="deva" lang="sa" style="font-size:22px;color:var(--brassL)">प्रवेश</span>
      <h2 style="margin-top:18px">Enrol in <i><?php echo esc_html( $course['title'] ); ?></i></h2>
      <p class="c-intro">Choose the course, pay online, log in and start learning.</p>
      <h3 class="c-inc-h">What is included</h3><ul class="c-inc">
        <li><span><?php echo esc_html( $course['included'] ); ?></span></li><li><span>Watch at your own pace, as often as you like, for 6 months</span></li><li><span>The full Knowledge Library articles for this course, for the same 6 months</span></li><li><span><?php echo esc_html( $course['languages'] ); ?></span></li><li><span>A digital certificate when you pass the multiple-choice test</span></li>
      </ul>
    </div>
    <article class="c-folio c-s<?php echo (int) $course['level']; ?>">
      <div class="c-num"><span class="deva" lang="sa"><?php echo esc_html( $course['numeral'] ); ?></span><em><?php echo esc_html( $course['level_title'] ); ?></em></div>
      <h3><?php echo esc_html( $course['title'] ); ?></h3>
      <div class="c-pr"><b><?php echo esc_html( $course['price'] ); ?></b><span><?php echo esc_html( $course['lesson_count'] ); ?></span></div>
      <p class="gst">+18% GST for students in India</p>
      <div class="c-act"><?php echo oac_course_action( $course_id, __( 'Enrol now', 'oac-theme' ) ); ?><a class="lk" href="#contact">Ask a question first</a></div>
    </article>
  </div>
  <div class="wrap c-faq" id="faq">
    <div class="c-center"><span class="deva" lang="sa">प्रश्न</span><h2>Frequently Asked <i>Questions</i></h2></div>
    <dl>
      <?php foreach ( $course['faq'] as list( $question, $answer ) ) : ?>
        <div><dt><?php echo esc_html( $question ); ?></dt><dd><?php echo wp_kses_post( str_replace( $reference_price, $course['price'], $answer ) ); ?></dd></div>
      <?php endforeach; ?>
    </dl>

  </div>
</section>

<section class="c-sec c-light" id="path">
  <div class="wrap">
    <div class="c-gate">
      <div class="c-center">
        <span class="deva" lang="sa">मार्ग</span>
        <h2>Your Learning Path</h2>
        <p class="c-intro">Each of the four courses builds on the one before, from the alphabet of the chart to specialisation.</p>
      </div>
      <div class="c-folios">
        <?php
        $path = json_decode( file_get_contents( __DIR__ . '/path.json' ), true );
        foreach ( $path as $index => $card ) :
          $current = $slug === $card['slug'];
          $related = $current ? null : get_page_by_path( $card['slug'], OBJECT, 'course' );
          $url = $related ? get_permalink( $related ) : home_url( '/courses/' . $card['slug'] . '/' );
          $amount = $current ? $course['price'] : $price_for( $related ? $related->ID : 0, $card['price'] );
          ?>
          <article class="c-folio c-s<?php echo $index + 1; ?>"<?php if ( $current ) echo ' aria-current="page"'; ?>>
            <div class="slot c-mini"><?php $illustration( 'level-' . ( $index + 1 ) ); ?></div>
            <div class="c-num"><span class="deva" lang="sa"><?php echo esc_html( $card['numeral'] ); ?></span><em><?php echo esc_html( $card['level'] ); ?></em></div>
            <h3><?php echo esc_html( $card['title'] ); ?></h3>
            <p><?php echo esc_html( $card['description'] ); ?></p>
            <div class="c-pr"><b><?php echo esc_html( $amount ); ?></b><span><?php echo esc_html( $card['lessons'] ); ?></span></div>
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
        <div><h3>Complete Path</h3><p class="mut">All four levels, 15% off</p><b class="big">₹52,700</b><a class="btn" href="#contact">Enrol in Complete Path</a></div>
        <div><h4>Where to start</h4><p class="mut">For personal and family study, begin with Level 1. To prepare for professional practice, take the Complete Path.</p></div>
        <div><p class="mut">Not sure where to start? We will help you choose the right level.</p><a class="lk" href="https://wa.me/918320345627">Help me choose on WhatsApp</a><p class="mut" style="margin-top:16px">For organisations: enrol your team at a discount of 20% (up to 20 employees) or 30% (over 20 employees).</p><a class="lk" href="<?php echo esc_url( home_url( '/for-organisations/' ) ); ?>">For Organisations</a></div>
      </div>
    </div>
  </div>
</section>

<section class="c-sec c-light fsc" id="contact">
  <div class="wrap fm-wrap">
    <div class="fm-left">
      <h2>Questions Before You <i>Enrol?</i></h2>
      <p class="fm-lead"><?php echo esc_html( $course['contact_intro'] ); ?></p>
      <a class="btn" href="#enrol"><?php echo esc_html( $course['enrol_label'] ); ?></a>
      <ul class="fm-contacts">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path></svg><span><small>Email</small><a href="mailto:support@onlineastrologyclasses.com">support@onlineastrologyclasses.com</a></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1112 20a8 8 0 01-4-1.1z"></path><path d="M9 9.5c.3 2 2.2 4 4.5 4.6l1-1.2 1.8.8-.4 1.6c-3.5.2-7-3.2-7.2-6.6l1.6-.5.8 1.8z"></path></svg><span><small>WhatsApp</small><a href="https://wa.me/918320345627">+91 83203 45627</a></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21z"></path><circle cx="12" cy="9.5" r="2.5"></circle></svg><span><small>Office</small>B-302, Balleshwar Square, S.G. Highway, Ahmedabad 380015</span></li>
      </ul>
    </div>
    <div class="fm-card">
      <h3>Ask a question</h3>
      <p class="fm-sub">Tell us a little about yourself and we will help you choose the right level.</p>
      <form class="fm" action="mailto:support@onlineastrologyclasses.com" method="post" enctype="text/plain" aria-label="Ask a question">
        <div class="fm-grid">
          <div class="fm-f"><label for="f-name">Name</label><input id="f-name" name="name" autocomplete="name" required aria-describedby="e-name"><span class="fm-err" id="e-name">Enter your name</span></div>
          <div class="fm-f"><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" required aria-describedby="e-email"><span class="fm-err" id="e-email">Enter an email address like name@example.com</span></div>
          <div class="fm-f"><label for="f-wa">WhatsApp <small>optional</small></label><input id="f-wa" name="whatsapp" type="tel" autocomplete="tel" placeholder="+91 98765 43210"></div>
          <div class="fm-f"><label for="f-country">Country <small>optional</small></label><input id="f-country" name="country" autocomplete="country-name"></div>
          <fieldset class="fm-f full"><legend>Your experience with Jyotisha</legend>
            <div class="fm-chips">
              <label><input type="radio" name="experience" value="none" checked><span>None yet</span></label>
              <label><input type="radio" name="experience" value="basics"><span>I know the basics</span></label>
              <label><input type="radio" name="experience" value="self-study"><span>I study on my own</span></label>
              <label><input type="radio" name="experience" value="practise"><span>I already practise</span></label>
            </div>
          </fieldset>
          <fieldset class="fm-f full"><legend>Your goal</legend>
            <div class="fm-chips">
              <label><input type="radio" name="goal" value="personal" checked><span>For myself and my family</span></label>
              <label><input type="radio" name="goal" value="professional"><span>Professional practice</span></label>
              <label><input type="radio" name="goal" value="unsure"><span>Not sure yet</span></label>
            </div>
          </fieldset>
          <div class="fm-f full"><label for="f-course">Course</label>
            <select id="f-course" name="course"><option value="">Not sure yet</option><option<?php selected( $course['level'], 1 ); ?>>Level 1: Predictive Astrologer</option><option<?php selected( $course['level'], 2 ); ?>>Level 2: Professional Astrologer</option><option<?php selected( $course['level'], 3 ); ?>>Level 3: Master of Astrology</option><option<?php selected( $course['level'], 4 ); ?>>Level 4: Guru of Astrology</option><option>Complete Path</option><option>For organisations</option></select></div>
          <div class="fm-f full"><label for="f-q">Your question <small>optional</small></label><textarea id="f-q" name="question" rows="4"></textarea></div>
        </div>
        <label class="fm-ok"><input type="checkbox" name="consent" required aria-describedby="e-ok"><span>I agree to the <a href="<?php echo esc_url( home_url( '/legal/privacy/' ) ); ?>">Privacy Policy</a>.</span></label>
        <span class="fm-err" id="e-ok">Please agree to the Privacy Policy to send the form</span>
        <button class="btn fm-send" type="submit">Send</button>
        <p class="fm-note">Send opens your email app. Send the draft there to reach our team.</p>
      </form>

    </div>
  </div>

</section>
</main>
</div>
