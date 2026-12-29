<?php
defined( 'ABSPATH' ) || exit;

$course_id = get_the_ID();
$slug = $args['slug'];
$course = $args['course'];
$reference_price = $course['price'];
$course['price'] = oac_study_price( $course_id, $reference_price, false );
$course['tax_label'] = oac_study_tax( $course_id );
// The FAQ states the Complete Path total as the sum of the four fallback prices in path.json.
// Print the live total instead, as long as all four levels are on sale.
$complete = oac_complete_path();
$path_total = array_sum( array_map( static function ( $card ) {
	return (int) preg_replace( '/\D/', '', $card['price'] );
}, oac_learning_path() ) );
$price_swaps = array( $reference_price => $course['price'] );
if ( 4 === count( $complete['ids'] ) ) {
	$price_swaps[ oac_format_inr( $path_total * 100 ) ] = oac_format_inr( $complete['total_minor'] );
}
?>
<div class="oac-study">
<main id="course-page" class="c-std<?php echo $course['gold'] ? ' gold-lessons' : ''; ?>">
<section class="ph" aria-labelledby="h1">
  <div class="site-width ph-in">
    <div class="ph-copy">
      <nav aria-label="Breadcrumb"><ol class="crumbs"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li>Courses</li><li aria-current="page"><?php echo esc_html( $course['title'] ); ?></li></ol></nav>
      <div class="ph-lv"><span class="deva" lang="sa"><?php echo esc_html( $course['numeral'] ); ?></span><em><?php echo esc_html( $course['level_title'] ); ?></em></div>
      <h1 id="h1"><?php echo esc_html( $course['title'] ); ?><span class="ph-h1s"><?php echo esc_html( $course['subtitle'] ); ?></span></h1>
      <p class="ph-sub"><?php echo esc_html( $course['summary'] ); ?></p>
      <p class="ph-creed ph-cbox">We do not simply pass on knowledge of Jyotisha. We teach you to understand it and to apply it: for yourself, for your family, or in professional practice.</p>
      <ul class="marks"><li><?php echo esc_html( $course['video_count'] ); ?></li><li>6 Months of Access</li><li>Multilingual</li></ul>
      <div class="ph-buy">
        <div class="ph-price"><b><?php echo esc_html( $course['price'] ); ?></b><small><?php echo esc_html( $course['tax_label'] ); ?></small></div>
        <a class="pill" href="#enrol">Enrol<span aria-hidden="true">→</span></a>
        <a class="hero-2nd" href="#lessons">See the lessons ↓</a>
      </div>
    </div>
    <div class="ph-fit" role="img" aria-label="Level <?php echo (int) $course['level']; ?> of 4. The window shows a diagram of what the course teaches.">
      <div class="ph-fig">
        <div class="ph-line"></div>
        <div class="ph-win" style="--bp:<?php echo esc_attr( $course['position'] ); ?>"><?php oac_course_illustration( $slug ); ?><div class="ph-cap"><i></i><b><?php echo esc_html( $course['caption'] ); ?></b><small><?php echo esc_html( $course['figure'] ); ?></small></div></div>
        <div class="ph-plq"><span class="deva" lang="sa"><?php echo esc_html( $course['numeral'] ); ?></span><b><?php echo esc_html( $course['level_label'] ); ?></b></div>
      </div>
    </div>
  </div>
  <div class="ph-band ph-band-nav"><nav class="site-width ph-jump" aria-label="On this page"><ul><li><a href="#jyotisha">Jyotisha</a></li><li><a href="#overview">About</a></li><li><a href="#lessons">Lessons</a></li><li><a href="#learn">Skills</a></li><li><a href="#library">Library</a></li><li><a href="#enrol">Enrol</a></li><li><a href="#faq">FAQ</a></li><li><a href="#path">Learning Path</a></li></ul></nav></div>
</section>

<section class="c-sec c-dark dk" id="jyotisha">
  <div class="site-width">
    <div class="c-center">
      <span class="deva" lang="sa">ज्योतिष</span><?php oac_study_label( $course, 'ज्योतिष' ); ?>
      <h2><?php echo esc_html( $course['heading_start'] ); ?> <i><?php echo esc_html( $course['heading_emphasis'] ); ?></i> <?php echo esc_html( $course['heading_end'] ); ?></h2>
    </div>
    <div class="c-jy-mid"><div class="c-vn"><?php oac_course_illustration( $course['vine'] ); ?></div><div class="c-jy-txt c-jy-frame">
        <?php foreach ( $course['introduction'] as $paragraph ) : ?>
          <p><?php echo wp_kses_post( $paragraph ); ?></p>
        <?php endforeach; ?>
      </div><div class="c-vn c-vn-r"><?php oac_course_illustration( $course['vine'] ); ?></div></div>
    <div class="c-jy-who"><h3>Who this course is for</h3><ul><li><h4><?php echo esc_html( $course['audience_one'] ); ?></h4><p><?php echo esc_html( $course['goal_one'] ); ?></p></li><li><h4><?php echo esc_html( $course['audience_two'] ); ?></h4><p><?php echo esc_html( $course['goal_two'] ); ?></p></li><li><h4><?php echo esc_html( $course['audience_three'] ); ?></h4><p><?php echo esc_html( $course['goal_three'] ); ?></p></li></ul></div>
    <p class="c-jy-src"><?php echo esc_html( $course['sources'] ); ?></p>
  </div>
</section>

<section class="c-sec c-light" id="overview">
  <div class="site-width">
    <article class="c-folio c-over" id="about" aria-labelledby="about-h">
      <div class="c-center">
        <span class="deva" lang="sa">परिचय</span><?php oac_study_label( $course, 'परिचय' ); ?>
        <h2 id="about-h">About the Course</h2>
        <p class="c-over-lead"><?php echo esc_html( $course['overview'] ); ?></p>
      </div>
      <div class="c-over-cols c-over-cols2"><div><h3><?php echo esc_html( $course['why_title'] ); ?></h3><p><?php echo esc_html( $course['why'] ); ?></p></div><div><h3>What it opens up for you</h3><p><?php echo esc_html( $course['outcome'] ); ?></p></div></div>
      <div class="c-over-foot"><div class="c-act"><a class="btn" href="#lessons"><?php echo esc_html( $course['see_lessons'] ); ?></a><a class="lk" href="<?php echo esc_url( home_url( '/knowledge-library/' ) ); ?>">Explore the Knowledge Library</a></div></div>
    </article>
  </div>
</section>

<section class="c-sec c-dark dk" id="lessons">
  <div class="site-width">
    <div class="c-center">
      <span class="deva" lang="sa">पाठ</span><?php oac_study_label( $course, 'पाठ' ); ?>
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
                  <div class="slot" role="img" aria-label="<?php echo esc_attr( $topic['alt'] ); ?>"><?php oac_course_illustration( 'numbers' ); ?></div>
                <?php endif; ?>
              </div>
              <div class="c-sill"></div>
            <?php echo $link ? '</a>' : '</div>'; ?>
            <p class="c-sym"><?php echo esc_html( $topic['symbol'] ); ?></p>
          </div>
          <div>
            <h3><?php echo esc_html( $topic['title'] ); ?></h3>
            <span class="deva" lang="sa"><?php echo esc_html( $topic['sanskrit'] ); ?></span><?php oac_study_label( $course, $topic['sanskrit'] ); ?>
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
  <div class="site-width">
    <div class="c-center c-learn-h">
      <span class="deva" lang="sa">विद्या</span><?php oac_study_label( $course, 'विद्या' ); ?>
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
  <div class="site-width">
    <div class="c-jy-mid c-lib-mid"><div class="c-vn"><?php oac_course_illustration( $course['library_vine'] ); ?></div>
      <article class="c-lbx">
        <div class="c-center">
          <span class="deva" lang="sa">ग्रन्थालय</span><?php oac_study_label( $course, 'ग्रन्थालय' ); ?>
          <h2 id="lib-h">The <i>Knowledge</i> Library</h2>
          <p class="c-lbx-lead">The Knowledge Library is part of your education here, not an extra. It is the school’s own collection of writing on Jyotisha, and it keeps growing. It takes you further than the lessons can: into the sky behind the terms, the classical texts behind the rules, the Sanskrit vocabulary and the stories behind the names. Use it to revise a lesson, to look up a word, or to study a subject in more depth on your own.</p>
        </div>
        <ul class="c-shelves"><li><span class="deva" lang="sa">शास्त्र</span><?php oac_study_label( $course, 'शास्त्र' ); ?><h3>The disciplines</h3><p>Articles on the disciplines taught in the courses, from Khagola Shastra and the houses to the Panchanga, the dashas and the divisional charts, with more added as the Library grows.</p></li><li><span class="deva" lang="sa">खगोल</span><?php oac_study_label( $course, 'खगोल' ); ?><h3>Astronomy</h3><p>The real sky behind the chart: what each nakshatra is among the stars and how the signs relate to the constellations, with NASA photographs and accurate diagrams.</p></li><li><span class="deva" lang="sa">पुराण</span><?php oac_study_label( $course, 'पुराण' ); ?><h3>Mythology</h3><p>The stories that gave Jyotisha its images: the starry dolphin Shishumara, the churning of the ocean and the birth of Rahu, the gods and sages behind the names.</p></li><li><span class="deva" lang="sa">ग्रन्थ</span><?php oac_study_label( $course, 'ग्रन्थ' ); ?><h3>Classical texts</h3><p>The authors and books of the tradition, from Parashara and Varahamihira to the Siddhantas, read with care and always cited.</p></li><li><span class="deva" lang="sa">शब्दकोश</span><?php oac_study_label( $course, 'शब्दकोश' ); ?><h3>Sanskrit glossary</h3><p>The key terms of every article in Devanagari with their meaning, gathered into one glossary, so that a word met in a lesson is always close at hand.</p></li><li><span class="deva" lang="sa">विज्ञान</span><?php oac_study_label( $course, 'विज्ञान' ); ?><h3>Science notes and curiosities</h3><p>Short notes on how a term of Jyotisha meets modern astronomy, the observatories of India and the people who built them, and curious facts.</p></li></ul>
        <p class="c-lbx-ex"><small>Among the articles already written</small>Khagola Shastra · The 27 Nakshatras · Panchanga and Muhurta · Vimshottari Dasha · Ashtakavarga · The Churning of the Ocean · Godhuli</p>
        <?php if ( ! empty( $course['myths'] ) ) : ?>
          <p class="c-lbx-ex"><small>Read the myth</small><?php echo implode( ' · ', array_map( static function ( $myth ) {
            return '<a class="lk" href="' . esc_url( home_url( $myth[1] ) ) . '">' . esc_html( $myth[0] ) . '</a>';
          }, $course['myths'] ) ); ?></p>
        <?php endif; ?>
        <div class="c-lbx-foot"><p>Every article opens with a free preview. With your enrolment, the full articles for this course are yours for 6 months; the Complete Path opens the whole Library. A few articles are open in full to everyone.</p><div class="c-act"><a class="btn" href="#enrol"><?php echo esc_html( $course['enrol_label'] ); ?></a><a class="lk" href="<?php echo esc_url( home_url( '/knowledge-library/' ) ); ?>">Explore the Knowledge Library</a></div></div>
      </article>
    <div class="c-vn c-vn-r"><?php oac_course_illustration( $course['library_vine'] ); ?></div></div>
  </div>
</section>

<section class="c-sec c-dark dk" id="enrol">
  <div class="site-width c-enrol">
    <div>
      <span class="deva" lang="sa" style="font-size:22px;color:var(--brassL)">प्रवेश</span><?php oac_study_label( $course, 'प्रवेश' ); ?>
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
      <small class="oac-tax-note"><?php echo esc_html( $course['tax_label'] ); ?></small>
      <p class="oac-tax-note">International payments may be subject to additional transaction and currency conversion fees charged by the payment provider or issuing bank.</p>
      <div class="c-act"><?php echo oac_course_action( $course_id, __( 'Enrol now', 'oac-theme' ) ); ?><a class="lk" href="#contact">Ask a question first</a></div>
    </article>
  </div>
  <div class="site-width c-faq" id="faq">
    <div class="c-center"><span class="deva" lang="sa">प्रश्न</span><?php oac_study_label( $course, 'प्रश्न' ); ?><h2>Frequently Asked <i>Questions</i></h2></div>
    <dl>
      <?php foreach ( $course['faq'] as list( $question, $answer ) ) : ?>
        <div><dt><?php echo esc_html( $question ); ?></dt><dd><?php echo wp_kses_post( strtr( $answer, $price_swaps ) ); ?></dd></div>
      <?php endforeach; ?>
    </dl>

  </div>
</section>

<?php get_template_part( 'template-parts/sections/home/courses', null, compact( 'slug', 'course' ) ); ?>

<section class="c-sec c-light fsc" id="contact">
  <div class="site-width fm-wrap">
    <div class="fm-left">
      <h2>Questions Before You <i>Enrol?</i></h2>
      <p class="fm-lead"><?php echo esc_html( $course['contact_intro'] ); ?></p>
      <a class="btn" href="#enrol"><?php echo esc_html( $course['enrol_label'] ); ?></a>
      <ul class="fm-contacts">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path></svg><span><small>Email</small><a href="mailto:support@onlineastrologyclasses.com">support@onlineastrologyclasses.com</a></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1112 20a8 8 0 01-4-1.1z"></path><path d="M9 9.5c.3 2 2.2 4 4.5 4.6l1-1.2 1.8.8-.4 1.6c-3.5.2-7-3.2-7.2-6.6l1.6-.5.8 1.8z"></path></svg><span><small>WhatsApp</small><a href="https://wa.me/918799310000">+91 87993 10000</a></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21z"></path><circle cx="12" cy="9.5" r="2.5"></circle></svg><span><small>Office</small>B-302, Balleshwar Square, S.G. Highway, Ahmedabad 380015</span></li>
      </ul>
    </div>
    <div class="fm-card">
      <h3 <?php oac_enquiry_intro_attributes(); ?>>Ask a question</h3>
      <p class="fm-sub" <?php oac_enquiry_intro_attributes(); ?>>Tell us a little about yourself and we will help you choose the right level.</p>
      <?php $choices = oac_enquiry_choices(); ?>
      <?php oac_enquiry_form_open( 'fm', 'tried', 'course' ); ?>
        <div class="fm-grid">
          <div class="fm-f"><label for="f-name">Name</label><input id="f-name" name="name" autocomplete="name" required aria-describedby="e-name"><span class="fm-err" id="e-name">Enter your name</span></div>
          <div class="fm-f"><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" required aria-describedby="e-email"><span class="fm-err" id="e-email">Enter an email address like name@example.com</span></div>
          <div class="fm-f"><label for="f-wa">WhatsApp <small>optional</small></label><input id="f-wa" name="whatsapp" type="tel" autocomplete="tel" placeholder="+91 98765 43210" data-enquiry-phone aria-describedby="e-wa"><span class="fm-err" id="e-wa">Enter a valid number for the selected country, or leave it empty</span></div>
          <div class="fm-f"><label for="f-country">Country <small>optional</small></label><input id="f-country" name="country" autocomplete="country-name" data-enquiry-country></div>
          <fieldset class="fm-f full"><legend>Your experience with Jyotisha</legend>
            <div class="fm-chips">
              <?php foreach ( $choices['experience'] as $value => $label ) : ?>
                <label><input type="radio" name="experience" value="<?php echo esc_attr( $value ); ?>" <?php checked( 'none', $value ); ?>><span><?php echo esc_html( $label ); ?></span></label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <fieldset class="fm-f full"><legend>Your goal</legend>
            <div class="fm-chips">
              <?php foreach ( $choices['goal'] as $value => $label ) : ?>
                <label><input type="radio" name="goal" value="<?php echo esc_attr( $value ); ?>" <?php checked( 'personal', $value ); ?>><span><?php echo esc_html( $label ); ?></span></label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="fm-f full"><label for="f-course">Course</label>
            <select id="f-course" name="course"><option value="">Other</option><?php foreach ( oac_learning_path() as $index => $card ) : ?><option<?php selected( (int) $course['level'], $index + 1 ); ?>><?php echo esc_html( sprintf( 'Level %d: %s', $index + 1, $card['title'] ) ); ?></option><?php endforeach; ?><option>Complete Path</option><option>For organisations</option></select></div>
          <div class="fm-f full"><label for="f-q">Your question <small>optional</small></label><textarea id="f-q" name="question" rows="4"></textarea></div>
        </div>
        <label class="fm-ok"><input type="checkbox" name="consent" required aria-describedby="e-ok"><span>I agree to the <a href="<?php echo esc_url( get_privacy_policy_url() ?: home_url( '/legal/privacy/' ) ); ?>">Privacy Policy</a>.</span></label>
        <span class="fm-err" id="e-ok">Please agree to the Privacy Policy to send the form</span>
        <button class="btn fm-send" type="submit">Send</button>
        <?php oac_enquiry_status( 'fm-status' ); ?>
        <p class="fm-note"><?php echo esc_html( oac_enquiry_note() ); ?></p>
      </form>
      <?php oac_enquiry_done( 'fm-done' ); ?>

    </div>
  </div>

</section>
</main>
</div>
