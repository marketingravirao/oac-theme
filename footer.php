<?php if ( is_front_page() ) : ?>
<footer class="ft">
	<div class="wrap">
		<div class="ft-cols">
			<div><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/oac-logo.png' ) ); ?>" alt="Online Astrology Classes" width="560" height="151"><p>Online Astrology Classes is an online school of Vedic astrology (Jyotisha) based in Ahmedabad, India.</p></div>
			<div><h5>Explore</h5><ul><li><a href="#path">Courses</a></li><li><a href="#path">Curriculum</a></li><li><a href="#path">For Organisations</a></li><li><a href="#tradition">Journal</a></li><li><a href="#tradition">Knowledge Library</a></li><li><a href="#teacher">About</a></li><li><a href="#contact">Contact</a></li></ul></div>
			<div><h5>Legal</h5><ul><li><a href="/privacy-policy/">Privacy Policy</a></li><li><a href="/terms-and-conditions/">Terms and Conditions</a></li><li><a href="/refund-policy/">Refund Policy</a></li><li><a href="/cancellation-policy/">Cancellation Policy</a></li><li><a href="/cookie-policy/">Cookie Policy</a></li></ul></div>
			<div><h5>Get in touch</h5><ul><li><a href="mailto:support@onlineastrologyclasses.com">support@onlineastrologyclasses.com</a></li><li><a href="https://wa.me/918320345627">WhatsApp +91 83203 45627</a></li><li>Instagram @online_astrology_classes</li><li>B-302, Balleshwar Square, S.G. Highway, Ahmedabad 380015</li></ul></div>
		</div>
		<div class="ft-bot"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Online Astrology Classes</span><span>EN · RU · HI · GU coming soon</span></div>
	</div>
</footer>
</div>
<?php else : ?>
<footer class="site-footer" id="contact">
	<div class="site-width footer__grid">
		<div class="footer__brand">
			<img src="<?php echo esc_url( oac_upload_url( '2025/03/cropped-Astro-Class-Logo-png.png' ) ); ?>" alt="Online Astrology Classes" width="180" height="43" loading="lazy">
			<p><?php esc_html_e( 'Join our online courses and access astrology education from anywhere in the world — including Asia, Europe, North America, South America, Africa, Australia, and even Antarctica.', 'oac-theme' ); ?></p>
		</div>
		<nav class="footer__explore" aria-label="<?php esc_attr_e( 'Explore', 'oac-theme' ); ?>">
			<h2><?php esc_html_e( 'Explore', 'oac-theme' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_explore',
					'container'      => false,
					'menu_class'     => 'footer__menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>
		<nav class="footer__legal" aria-label="<?php esc_attr_e( 'Legal', 'oac-theme' ); ?>">
			<h2><?php esc_html_e( 'Legal', 'oac-theme' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_legal',
					'container'      => false,
					'menu_class'     => 'footer__menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>
		<div class="footer__contact">
			<h2><?php esc_html_e( 'Get in touch', 'oac-theme' ); ?></h2>
			<a class="footer__contact-item" href="mailto:support@onlineastrologyclasses.com">
				<span class="footer__contact-icon" aria-hidden="true"><i class="fa-regular fa-envelope"></i></span>
				<span><small><?php esc_html_e( 'Email us', 'oac-theme' ); ?></small>support@onlineastrologyclasses.com</span>
			</a>
			<a class="footer__contact-item" href="tel:+918320345627">
				<span class="footer__contact-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
				<span><small><?php esc_html_e( 'Call us', 'oac-theme' ); ?></small>+91 83203 45627</span>
			</a>
			<p class="footer__contact-item footer__contact-address">
				<span class="footer__contact-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
				<span><small><?php esc_html_e( 'Visit us', 'oac-theme' ); ?></small><?php esc_html_e( 'B-302, Balleshwar Square, S.G. Highway, Ahmedabad, 380015', 'oac-theme' ); ?></span>
			</p>
		</div>
	</div>
	<div class="site-width footer__bottom">
		<span><?php echo esc_html( sprintf( __( '© %s Online Astrology Classes', 'oac-theme' ), gmdate( 'Y' ) ) ); ?></span>
		<a href="#"><?php esc_html_e( 'Back to top ↑', 'oac-theme' ); ?></a>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>