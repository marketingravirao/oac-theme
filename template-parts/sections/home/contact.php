<section class="c-sec c-light fsc" id="contact">
	<div class="wrap fm-wrap">
		<div class="fm-left">
			<h2><?php esc_html_e( 'Begin Your Education in', 'oac-theme' ); ?> <i><?php esc_html_e( 'Jyotisha', 'oac-theme' ); ?></i></h2>
			<p class="fm-lead"><?php esc_html_e( 'Start with the foundations of Vedic astrology and progress towards advanced knowledge and professional practice through our structured learning programmes.', 'oac-theme' ); ?></p>
			<a class="btn-pill" href="#path"><?php esc_html_e( 'Explore Courses', 'oac-theme' ); ?></a>
			<ul class="fm-contacts">
				<li><span><small>Email</small><a href="mailto:support@onlineastrologyclasses.com">support@onlineastrologyclasses.com</a></span></li>
				<li><span><small>WhatsApp</small><a href="https://wa.me/918320345627">+91 83203 45627</a></span></li>
				<li><span><small>Office</small>B-302, Balleshwar Square, S.G. Highway, Ahmedabad 380015</span></li>
			</ul>
		</div>
		<div class="fm-card">
			<h3><?php esc_html_e( 'Ask a question', 'oac-theme' ); ?></h3>
			<p class="fm-sub"><?php esc_html_e( 'Tell us a little about yourself and we will help you choose the right level.', 'oac-theme' ); ?></p>
			<form class="fm" novalidate action="<?php echo esc_url( home_url( '/thank-you/' ) ); ?>" method="post">
				<div class="fm-grid">
					<div class="fm-f"><label for="f-name">Name</label><input id="f-name" name="name" autocomplete="name" required></div>
					<div class="fm-f"><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" required></div>
					<div class="fm-f"><label for="f-wa">WhatsApp <small>optional</small></label><input id="f-wa" name="whatsapp" type="tel" autocomplete="tel"></div>
					<div class="fm-f"><label for="f-country">Country <small>optional</small></label><input id="f-country" name="country" autocomplete="country-name"></div>
					<div class="fm-f full"><label for="f-course">Course</label><select id="f-course" name="course"><option value="">Not sure yet</option><option>Level 1: Predictive Astrologer</option><option>Level 2: Professional Astrologer</option><option>Level 3: Master of Astrology</option><option>Level 4: Guru of Astrology</option><option>Complete Path</option></select></div>
					<div class="fm-f full"><label for="f-q">Your question <small>optional</small></label><textarea id="f-q" name="question" rows="4"></textarea></div>
				</div>
				<label class="fm-ok"><input type="checkbox" name="consent" required><span>I agree to the <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</span></label>
				<button class="btn-pill fm-send" type="submit"><?php esc_html_e( 'Send', 'oac-theme' ); ?></button>
			</form>
		</div>
	</div>
	<script>
	(function () {
		var form = document.querySelector('#contact .fm');
		if (!form) return;
		form.addEventListener('submit', function (event) {
			if (!form.checkValidity()) {
				event.preventDefault();
				form.reportValidity();
			}
		});
	})();
	</script>
</section>
