<?php
/**
 * Contact page content (design/contact-page/contact-page-24-dec).
 * Styles: assets/css/pages/contact-page.css, images: assets/images/contact/.
 * The "Ask a Question" form is the enquiry form of the home page (inc/enquiry.php, assets/js/enquiry.js),
 * with one more field, "Your question is about" (topic), and the question required.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$phone_display = '+91 87993 10000';
$phone_tel = 'tel:+918799310000';
$whatsapp = 'https://wa.me/918799310000';
$email = 'support@onlineastrologyclasses.com';
$maps = 'https://maps.google.com/?q=Dr.+Ravi+Rao+Baleshwar+Square%2C+B-302%2C+Sarkhej+-+Gandhinagar+Hwy%2C+opp.+ISCON+Temple%2C+Satellite%2C+Ahmedabad%2C+Gujarat+380015';
$map_embed = 'https://maps.google.com/maps?q=Dr.+Ravi+Rao+Baleshwar+Square%2C+B-302%2C+Sarkhej+-+Gandhinagar+Hwy%2C+opp.+ISCON+Temple%2C+Satellite%2C+Ahmedabad%2C+Gujarat+380015&t=m&z=15&output=embed&iwloc=near';
$images = get_theme_file_uri( '/assets/images/contact/' );
$choices = oac_enquiry_choices();
$sent = 'sent' === oac_enquiry_result();
$courses = array( 'Level 1: Predictive Astrologer', 'Level 2: Professional Astrologer', 'Level 3: Master of Astrology', 'Level 4: Guru of Astrology', 'Complete Path' );
// One group of chips: the first choice is selected.
$chips = static function ( $name ) use ( $choices ) {
	$first = array_key_first( $choices[ $name ] );
	foreach ( $choices[ $name ] as $value => $label ) {
		printf(
			'<label><input type="radio" name="%1$s" value="%2$s"%3$s><span>%4$s</span></label>',
			esc_attr( $name ),
			esc_attr( $value ),
			$first === $value ? ' checked' : '',
			esc_html( $label )
		);
	}
};
?>
<div class="oac-contact ab ct page">
<main id="main">
<section class="ph lb-ph lx-ph" aria-labelledby="h1">
<div class="ph-in">
<div class="ph-copy">
<nav aria-label="Breadcrumb"><ol class="crumbs">
<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li aria-current="page">Contact</li></ol></nav>
<h1 id="h1">Contact Online Astrology Classes</h1>
<p class="ph-sub">Have a question about the courses, the certificates or where to begin? Write to us. Tell us what you already know of astrology and what you hope to do with it, and we will help you choose the right level.</p>
<div class="ab-act" style="justify-content:flex-start"><a class="btn" href="#question">Ask a Question</a><a class="btn" href="<?php echo esc_url( $whatsapp ); ?>">Write on WhatsApp</a></div>
</div>
<div class="ph-fit">
<div class="ph-fig">
<div class="ph-line"></div>
<div class="ph-win"><img class="ct-hero" src="<?php echo esc_url( $images . 'contact-hero.jpg' ); ?>" width="960" height="1440" fetchpriority="high" alt="A low writing desk with a blank sheet of paper, a pen, a sealed letter and a lit lamp on a terrace at dusk"></div></div></div>
</div>
<div class="ph-band ph-band-nav">
<nav class="ph-jump" aria-label="On this page"><ul>
<li><a href="#write">Write or Call</a></li>
<li><a href="#question">Ask a Question</a></li>
<li><a href="#before">Before You Write</a></li>
<li><a href="#where">Where We Are</a></li></ul></nav></div>
</section>

<section class="c-sec c-light lx-sec" id="write" aria-labelledby="write-h"><div class="wrap lx-fr">
<div class="lx-hd">
<h2 id="write-h">Write or <i>Call</i></h2></div>
<ul class="ct-ways">
<li><span class="ct-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1112 20a8 8 0 01-4-1.1z"/><path d="M9 9.5c.3 2 2.2 4 4.5 4.6l1-1.2 1.8.8-.4 1.6c-3.5.2-7-3.2-7.2-6.6l1.6-.5.8 1.8z"/></svg></span>
<h3>WhatsApp</h3><a class="ct-val" href="<?php echo esc_url( $whatsapp ); ?>"><?php echo esc_html( $phone_display ); ?></a>
<p>A good choice for a short question about a course.</p><a class="btn" href="<?php echo esc_url( $whatsapp ); ?>">Open WhatsApp</a></li>
<li><span class="ct-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></span>
<h3>Email</h3><a class="ct-val" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
<p>Best for anything that needs detail, or a document attached.</p><a class="btn" href="mailto:<?php echo esc_attr( $email ); ?>">Write an Email</a></li>
<li><span class="ct-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3.5h3.2l1.5 4-2 1.6a12 12 0 006.2 6.2l1.6-2 4 1.5V18a2.5 2.5 0 01-2.7 2.5A16.5 16.5 0 013.5 6.2 2.5 2.5 0 016 3.5z"/></svg></span>
<h3>Phone</h3><a class="ct-val" href="<?php echo esc_url( $phone_tel ); ?>"><?php echo esc_html( $phone_display ); ?></a>
<p>If you would rather talk it through.</p><a class="btn" href="<?php echo esc_url( $phone_tel ); ?>">Call Us</a></li></ul>
</div></section>

<section class="c-sec c-dark dk lx-sec" id="question" aria-labelledby="question-h"><div class="wrap lx-fr">
<div class="lx-hd">
<h2 id="question-h">Ask a <i>Question</i></h2></div>
<div class="ct-night">
<div class="fm-card">
<?php oac_enquiry_form_open( 'fm', 'tried', 'contact' ); ?>
<p class="fm-sub" <?php oac_enquiry_intro_attributes(); ?>>Tell us a little about yourself, and we will help you choose the right level.</p>
<div class="fm-grid">
<div class="fm-f">
<label for="f-name">Name</label><input id="f-name" name="name" autocomplete="name" required aria-describedby="e-name"><span class="fm-err" id="e-name">Enter your name</span></div>
<div class="fm-f">
<label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" required aria-describedby="e-email"><span class="fm-err" id="e-email">Enter an email address like name@example.com</span></div>
<div class="fm-f">
<label for="f-whatsapp">WhatsApp <small>optional</small></label><input id="f-whatsapp" name="whatsapp" type="tel" autocomplete="tel" placeholder="+91 98765 43210" data-enquiry-phone aria-describedby="e-whatsapp"><span class="fm-err" id="e-whatsapp">Enter a valid number for the selected country, or leave it empty</span></div>
<div class="fm-f">
<label for="f-country">Country <small>optional</small></label><input id="f-country" name="country" autocomplete="country-name" data-enquiry-country></div>
<fieldset class="fm-f full"><legend>Your question is about</legend>
<div class="fm-chips"><?php $chips( 'topic' ); ?></div></fieldset>
<fieldset class="fm-f full"><legend>Your experience with astrology</legend>
<div class="fm-chips"><?php $chips( 'experience' ); ?></div></fieldset>
<fieldset class="fm-f full"><legend>Your goal</legend>
<div class="fm-chips"><?php $chips( 'goal' ); ?></div></fieldset>
<div class="fm-f full">
<label for="f-course">Course</label><select id="f-course" name="course"><option value="">Other</option><?php foreach ( $courses as $course ) : ?><option><?php echo esc_html( $course ); ?></option><?php endforeach; ?></select></div>
<div class="fm-f full">
<label for="f-question">Your question</label><textarea id="f-question" name="question" rows="5" required aria-describedby="e-question"></textarea><span class="fm-err" id="e-question">Write your question</span></div>
</div>
<label class="fm-ok"><input type="checkbox" name="consent" required aria-describedby="e-ok"><span>I agree to the <a href="<?php echo esc_url( get_privacy_policy_url() ?: home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</span></label>
<span class="fm-err" id="e-ok">Please agree to the Privacy Policy to send the form</span>
<button class="btn fm-send" type="submit">Send</button>
<?php oac_enquiry_status( 'fm-status' ); ?>
</form>
<div class="fm-done oac-enquiry-done" data-enquiry-done tabindex="-1"<?php echo $sent ? '' : ' hidden'; ?>><svg class="oac-enquiry-done__icon" viewBox="0 0 48 48" width="56" height="56" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="none" stroke="currentColor" stroke-width="1.5"></circle><path class="oac-enquiry-done__tick" d="M15 24.5l6.5 6.5L33.5 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
<h3>Thank you</h3>
<p>Your question has been sent. We will reply to the email address you gave us.</p></div>
</div></div>
</div></section>

<section class="c-sec c-light lx-sec" id="before" aria-labelledby="before-h"><div class="wrap lx-fr">
<div class="lx-hd">
<h2 id="before-h">Before You <i>Write</i></h2>
<p>A few details in your first message will help us answer it properly.</p></div>
<ul class="ct-notes">
<li><span class="ct-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 6.5C10 5 7 4.5 3.5 4.5v14c3.500 0 6.500.5 8.500 2 2-1.500 5-2 8.500-2v-14C17 4.500 14 5 12 6.500zM12 6.500v14"/></svg></span><div>
<h3>Choosing a course</h3>
<p>Say whether you can already read a birth chart, and whether you are learning for yourself and your family or for professional practice.</p>
<p class="ct-links"><a href="<?php echo esc_url( home_url( '/our-courses/' ) ); ?>">See the Four Courses</a></p></div></li>
<li><span class="ct-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="12.500"/><path d="M7 8h10M7 11.500h5"/><circle cx="16.500" cy="15.500" r="2.500"/><path d="M15 17.700V22l1.500-1 1.500 1v-4.300"/></svg></span><div>
<h3>Certificate and diploma</h3>
<p>Each course ends with a digital certificate, issued once you pass the final multiple-choice test. A university diploma is also available on individual request, and we will explain the requirements.</p></div></li>
<li><span class="ct-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M6.500 20c0-3.500 2.300-6 5.500-6s5.500 2.500 5.500 6"/><circle cx="4.800" cy="10" r="2"/><circle cx="19.200" cy="10" r="2"/><path d="M1.800 17.500c0-2 1-3.500 3-3.500M22.200 17.500c0-2-1-3.500-3-3.500"/></svg></span><div>
<h3>Learning for an organisation</h3>
<p>Tell us the name of your organisation, how many people would like to study, and the course you have in mind.</p></div></li>
<li><span class="ct-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="12" r="4.500"/><path d="M12.500 12H21.500M18 12v3.500M21 12v2.500"/></svg></span><div>
<h3>Already enrolled</h3>
<p>For help with signing in, a payment or your certificate, write from the email address you used to enrol and name the course.</p>
<p class="ct-links"><a href="<?php echo esc_url( home_url( '/refund-policy/' ) ); ?>">Refund Policy</a><a href="<?php echo esc_url( home_url( '/cancellation-policy/' ) ); ?>">Cancellation Policy</a></p></div></li></ul>
</div></section>

<section class="c-sec c-light lx-sec ct-last" id="where" aria-labelledby="where-h"><div class="wrap lx-fr">
<div class="lx-hd">
<h2 id="where-h">Where We <i>Are</i></h2></div>
<div class="ct-place"><div>
<p>Online Astrology Classes is based in Ahmedabad, in the Indian state of Gujarat. The courses are online, so you can study from anywhere.</p>
<address class="ct-addr">B-302, Balleshwar Square, Opp. ISKCON Temple, <br>S.G. Highway, Ahmedabad 380015<br><a href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener">Open in Maps</a></address>
<p class="ct-links"><span>Follow us:</span><a href="https://www.instagram.com/online_astrology_classes/" target="_blank" rel="noopener">Instagram</a><a href="https://www.facebook.com/Onlineastrologyclassesoac/" target="_blank" rel="noopener">Facebook</a><a href="https://youtube.com/@drraoofficialvaastuinsights" target="_blank" rel="noopener">YouTube</a><a href="https://in.linkedin.com/in/dr-ravi-rao-a883021a8" target="_blank" rel="noopener">LinkedIn</a></p>
<a class="btn" href="<?php echo esc_url( home_url( '/our-courses/' ) ); ?>">Explore Courses</a></div>
<div class="ct-map">
<iframe loading="lazy" title="Map showing Online Astrology Classes in Ahmedabad" src="<?php echo esc_url( $map_embed ); ?>"></iframe></div></div>
</div></section>
</main>
</div>
