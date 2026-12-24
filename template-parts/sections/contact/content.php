<?php
/**
 * Contact page content, in the design of the About and Our Courses pages.
 * Styles: assets/css/pages/contact.css. The form is the GHL form "contact us"; its look comes
 * from the Custom CSS in GHL (design/contact-page/ghl/oac-contact-form.css).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$phone_display = '+91 87993 10000';
$phone_tel = 'tel:+918799310000';
$whatsapp = 'https://wa.me/918799310000';
$email = 'support@onlineastrologyclasses.com';
$address = 'B-302, Balleshwar Square, Opp. ISKCON Temple, S.G. Highway, Ahmedabad 380015, Gujarat';
$maps = 'https://maps.google.com/?q=Dr.+Ravi+Rao+Baleshwar+Square,+B-302,+Sarkhej+-+Gandhinagar+Hwy,+opp.+ISCON+Temple,+Satellite,+Ahmedabad,+Gujarat+380015';
$map_embed = 'https://maps.google.com/maps?q=Dr.%20Ravi%20Rao%20Baleshwar%20Square%2C%20B-302%2C%20Sarkhej%20-%20Gandhinagar%20Hwy%2C%20opp.%20ISCON%20Temple%2C%20Satellite%2C%20Ahmedabad%2C%20Gujarat%20380015&t=m&z=14&output=embed&iwloc=near';
?>
<div class="oac-contact ct page">
<main id="contact-page" class="c-std">
<section class="ph" aria-labelledby="h1">
<div class="ph-in">
<div class="ph-copy">
<nav aria-label="Breadcrumb"><ol class="crumbs"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li aria-current="page">Contact Us</li></ol></nav>
<div class="ph-lv"><span class="deva" lang="sa">सम्पर्क</span><em>Samparka, getting in touch</em></div>
<h1 id="h1">Contact <i>Us</i></h1>
<p class="ph-sub">Have a question about the courses, enrolment, certificates or your access to the lessons? Write to us, call or send a WhatsApp message, and our team will help you find the right next step.</p>
<div class="ph-buy"><a class="pill" href="#message">Write to us<span aria-hidden="true">↓</span></a><a class="hero-2nd" href="<?php echo esc_url( $whatsapp ); ?>">Chat on WhatsApp</a></div>
</div>
<div class="ph-fit" role="img" aria-label="Two parrots on a flowering branch in an arch against the night sky">
<div class="ph-fig">
<div class="ph-line"></div>
<div class="ph-win"><img class="ct-birds" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/niche-9.webp' ) ); ?>" alt="" width="523" height="640" fetchpriority="high"></div>
<div class="ph-plq"><span class="deva" lang="sa">संवाद</span><b>Samvada, a conversation</b></div></div></div>
</div>
<div class="ph-band ph-band-nav">
<nav class="ph-jump" aria-label="On this page"><ul>
<li><a href="#message">Write to Us</a></li>
<li><a href="#reach">Ways to Reach Us</a></li>
<li><a href="#visit">Visit Us</a></li></ul></nav></div>
</section>

<section class="c-sec c-light" id="message">
<div class="wrap lx-fr">
<div class="lx-hd"><span class="deva" lang="sa">सन्देश</span><em class="ct-en">Sandesha, a message</em>
<h2>Write to <i>Us</i></h2>
<p>Leave your details and our team will be in touch.</p></div>
<div class="ct-msg">
<div class="ct-help">
<h3>We can help you with</h3>
<ul>
<li>Choosing the right level</li>
<li>Enrolment and payment</li>
<li>Your access to the lessons and the Knowledge Library</li>
<li>Certificates and the university diploma</li></ul>
<p class="ct-note">Already a student? Your lessons are in <a class="lk" href="https://mycourses.onlineastrologyclasses.com">My Courses</a>.</p>
</div>
<div class="ct-form">
<iframe
	src="https://api.leadconnectorhq.com/widget/form/isBdKn4dg3C12T6CVe5P"
	id="oac-contact-form"
	height="900"
	data-layout="{'id':'INLINE'}"
	data-trigger-type="alwaysShow"
	data-trigger-value=""
	data-activation-type="alwaysActivated"
	data-activation-value=""
	data-deactivation-type="neverDeactivate"
	data-deactivation-value=""
	data-form-name="contact us"
	data-height="900"
	data-layout-iframe-id="oac-contact-form"
	data-form-id="isBdKn4dg3C12T6CVe5P"
	title="Contact form"
	loading="lazy"
></iframe>
</div>
</div>
</div></section>

<section class="c-sec c-dark dk" id="reach">
<div class="wrap lx-fr">
<div class="lx-hd"><span class="deva" lang="sa">वाणी</span><em class="ct-en">Vani, the spoken word</em>
<h2>Ways to <i>Reach Us</i></h2>
<p>Choose whichever is easiest for you.</p></div>
<ul class="ct-ways">
<li>
<small>Call us</small>
<h3><a href="<?php echo esc_url( $phone_tel ); ?>"><?php echo esc_html( $phone_display ); ?></a></h3>
<p>Speak with our team about the courses and the path of study.</p></li>
<li>
<small>WhatsApp</small>
<h3><a href="<?php echo esc_url( $whatsapp ); ?>"><?php echo esc_html( $phone_display ); ?></a></h3>
<p>Send us a message and we will help you choose the right level.</p></li>
<li>
<small>Email</small>
<h3><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></h3>
<p>Write about classes, certificates or enrolment.</p></li></ul>
</div></section>

<section class="c-sec c-light" id="visit">
<div class="wrap lx-fr">
<div class="lx-hd"><span class="deva" lang="sa">स्थान</span><em class="ct-en">Sthana, the place</em>
<h2>Visit <i>Us</i></h2>
<p>Online Astrology Classes is based in Ahmedabad, Gujarat, and you can study from anywhere.</p></div>
<div class="ct-visit">
<div class="ct-addr">
<small>Our office</small>
<p><?php echo esc_html( $address ); ?></p>
<a class="lk" href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener noreferrer">Open in Maps <span aria-hidden="true">↗</span></a>
</div>
<div class="ct-map"><iframe loading="lazy" src="<?php echo esc_url( $map_embed ); ?>" title="Map to Online Astrology Classes, Ahmedabad"></iframe></div>
</div>
<div class="oc-act"><a class="btn" href="<?php echo esc_url( home_url( '/our-courses/' ) ); ?>">Explore Courses</a><a class="lk" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Online Astrology Classes</a></div>
</div></section>
</main>
</div>
