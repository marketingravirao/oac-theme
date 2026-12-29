<?php
defined( 'ABSPATH' ) || exit;

$path = $args['path'] ?? oac_learning_path();
$choices = oac_enquiry_choices();
?>
<section class="home-section home-section--light home-contact" id="contact">
  <div class="home-container home-contact__inner">
    <div class="home-contact__intro">
      <h2 class="home-section__title home-contact__title">Begin Your Education in <i>Jyotisha</i></h2>
      <p class="home-contact__lead">Start with the foundations of Vedic astrology and progress towards advanced knowledge and professional practice through our structured learning programmes.</p>
      <a class="home-button home-contact__button" href="#path">Explore Courses</a>
      <ul class="home-contact__details">
        <li class="home-contact__detail"><svg class="home-contact__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path></svg><span><small class="home-contact__label">Email</small><a class="home-contact__link" href="mailto:support@onlineastrologyclasses.com">support@onlineastrologyclasses.com</a></span></li>
        <li class="home-contact__detail"><svg class="home-contact__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1112 20a8 8 0 01-4-1.1z"></path><path d="M9 9.5c.3 2 2.2 4 4.5 4.6l1-1.2 1.8.8-.4 1.6c-3.5.2-7-3.2-7.2-6.6l1.6-.5.8 1.8z"></path></svg><span><small class="home-contact__label">WhatsApp</small><a class="home-contact__link" href="https://wa.me/918799310000">+91 87993 10000</a></span></li>
        <li class="home-contact__detail"><svg class="home-contact__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21z"></path><circle cx="12" cy="9.5" r="2.5"></circle></svg><span><small class="home-contact__label">Office</small>B-302, Balleshwar Square, S.G. Highway, Ahmedabad 380015</span></li>
      </ul>
    </div>
    <div class="home-contact__card">
      <h3 class="home-contact__card-title" <?php oac_enquiry_intro_attributes(); ?>>Ask a question</h3>
      <p class="home-contact__card-text" <?php oac_enquiry_intro_attributes(); ?>>Tell us a little about yourself and we will help you choose the right level.</p>
      <?php oac_enquiry_form_open( 'home-form', 'home-form--tried', 'home' ); ?>
        <div class="home-form__grid">
          <div class="home-form__field"><label class="home-form__label" for="home-form-name">Name</label><input class="home-form__input" id="home-form-name" name="name" autocomplete="name" required aria-describedby="home-form-name-error"><span class="home-form__error" id="home-form-name-error">Enter your name</span></div>
          <div class="home-form__field"><label class="home-form__label" for="home-form-email">Email</label><input class="home-form__input" id="home-form-email" name="email" type="email" autocomplete="email" required aria-describedby="home-form-email-error"><span class="home-form__error" id="home-form-email-error">Enter an email address like name@example.com</span></div>
          <div class="home-form__field"><label class="home-form__label" for="home-form-whatsapp">WhatsApp <small class="home-form__optional">optional</small></label><input class="home-form__input" id="home-form-whatsapp" name="whatsapp" type="tel" autocomplete="tel" placeholder="+91 98765 43210" data-enquiry-phone aria-describedby="home-form-whatsapp-error"><span class="home-form__error" id="home-form-whatsapp-error">Enter a valid number for the selected country, or leave it empty</span></div>
          <div class="home-form__field"><label class="home-form__label" for="home-form-country">Country <small class="home-form__optional">optional</small></label><input class="home-form__input" id="home-form-country" name="country" autocomplete="country-name" data-enquiry-country data-enquiry-select-class="home-form__input home-form__input--select"></div>
          <fieldset class="home-form__field home-form__field--full"><legend class="home-form__label">Your experience with Jyotisha</legend>
            <div class="home-form__chips">
              <?php foreach ( $choices['experience'] as $value => $label ) : ?>
                <label class="home-form__chip"><input class="home-form__chip-input" type="radio" name="experience" value="<?php echo esc_attr( $value ); ?>" <?php checked( 'none', $value ); ?>><span class="home-form__chip-label"><?php echo esc_html( $label ); ?></span></label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <fieldset class="home-form__field home-form__field--full"><legend class="home-form__label">Your goal</legend>
            <div class="home-form__chips">
              <?php foreach ( $choices['goal'] as $value => $label ) : ?>
                <label class="home-form__chip"><input class="home-form__chip-input" type="radio" name="goal" value="<?php echo esc_attr( $value ); ?>" <?php checked( 'personal', $value ); ?>><span class="home-form__chip-label"><?php echo esc_html( $label ); ?></span></label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="home-form__field home-form__field--full"><label class="home-form__label" for="home-form-course">Course</label>
            <select class="home-form__input home-form__input--select" id="home-form-course" name="course"><option value="">Other</option><?php foreach ( $path as $index => $card ) : ?><option><?php echo esc_html( sprintf( 'Level %d: %s', $index + 1, $card['title'] ) ); ?></option><?php endforeach; ?><option>Complete Path</option><option>For organisations</option></select></div>
          <div class="home-form__field home-form__field--full"><label class="home-form__label" for="home-form-question">Your question <small class="home-form__optional">optional</small></label><textarea class="home-form__input home-form__input--textarea" id="home-form-question" name="question" rows="4"></textarea></div>
        </div>
        <label class="home-form__consent"><input class="home-form__checkbox" type="checkbox" name="consent" required aria-describedby="home-form-consent-error"><span>I agree to the <a class="home-form__consent-link" href="<?php echo esc_url( get_privacy_policy_url() ?: home_url( '/legal/privacy/' ) ); ?>">Privacy Policy</a>.</span></label>
        <span class="home-form__error home-form__error--consent" id="home-form-consent-error">Please agree to the Privacy Policy to send the form</span>
        <button class="home-button home-form__send" type="submit">Send</button>
        <?php oac_enquiry_status( 'home-form__status' ); ?>
        <p class="home-form__note"><?php echo esc_html( oac_enquiry_note() ); ?></p>
      </form>
      <?php oac_enquiry_done( 'home-form__done' ); ?>
    </div>
  </div>
</section>
