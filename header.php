<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( is_front_page() ) : ?>
<div class="page">
	<div class="topbar">
		<div class="wrap">
			<span><a class="mail" href="mailto:support@onlineastrologyclasses.com">support@onlineastrologyclasses.com&ensp;·&ensp;</a><a href="https://wa.me/918320345627">WhatsApp +91 83203 45627</a></span>
			<span class="langs"><b>EN</b><span>RU · HI · GU</span><small>coming soon</small></span>
		</div>
	</div>
	<header class="bar">
		<div class="wrap">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/oac-logo.png' ) ); ?>" alt="Online Astrology Classes" width="560" height="151"></a>
			<nav class="nav" aria-label="<?php esc_attr_e( 'Main', 'oac-theme' ); ?>">
				<ul class="menu">
					<li><button type="button">Courses ▾</button><ul class="drop"><li><a href="#path">Level 1: Predictive Astrologer</a></li><li><a href="#path">Level 2: Professional Astrologer</a></li><li><a href="#path">Level 3: Master of Astrology</a></li><li><a href="#path">Level 4: Guru of Astrology</a></li><li><a href="#path">Complete Path</a></li><li><a href="#path">For Organisations</a></li></ul></li>
					<li><a href="#tradition">Journal</a></li><li><a href="#tradition">Knowledge Library</a></li>
					<li><button type="button">About ▾</button><ul class="drop"><li><a href="#teacher">About the School</a></li><li><a href="#teacher">Dr. Ravi Rao</a></li><li><a href="#certificate">Certificates</a></li></ul></li>
					<li><a href="#contact">Contact</a></li>
				</ul>
			</nav>
			<div class="bar-right"><a href="#main">Login</a><a class="btn" href="#path">Explore Courses</a><button class="burger" type="button" aria-label="Open menu">☰</button></div>
		</div>
	</header>
<?php else : ?>
<div class="site-preloader" role="status" aria-label="<?php esc_attr_e( 'Loading page', 'oac-theme' ); ?>">
	<div class="site-preloader__content">
		<span class="site-preloader__mark" aria-hidden="true"></span>
		<span class="site-preloader__label"><?php esc_html_e( 'Preparing your experience', 'oac-theme' ); ?></span>
	</div>
</div>
<div class="site-header-group">
<div class="contact-bar">
	<div class="site-width contact-bar__inner">
		<div class="contact-bar__contact">
			<a class="contact-bar__link" href="mailto:support@onlineastrologyclasses.com">
				<i class="fa-solid fa-envelope" aria-hidden="true"></i>
				<span><?php esc_html_e( 'support@onlineastrologyclasses.com', 'oac-theme' ); ?></span>
			</a>
			<a class="contact-bar__link" href="tel:+918320345627">
				<i class="fa-solid fa-phone" aria-hidden="true"></i>
				<span><?php esc_html_e( 'Call us: +91 83203 45627', 'oac-theme' ); ?></span>
			</a>
		</div>
		<div class="contact-bar__social" role="group" aria-label="<?php esc_attr_e( 'Follow us on social media', 'oac-theme' ); ?>">
			<span class="contact-bar__social-label"><?php esc_html_e( 'Follow us:', 'oac-theme' ); ?></span>
			<a href="https://www.facebook.com/Onlineastrologyclassesoac/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
			<a href="https://www.instagram.com/online_astrology_classes/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
			<a href="https://wa.link/ilyiox" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
			<a href="https://in.linkedin.com/in/dr-ravi-rao-a883021a8" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
			<a href="https://youtube.com/@drraoofficialvaastuinsights" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
		</div>
	</div>
</div>
<header class="site-header" data-scroll-header>
	<div class="site-width site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Online Astrology Classes home', 'oac-theme' ); ?>">
			<img src="<?php echo esc_url( oac_upload_url( '2025/03/cropped-Astro-Class-Logo-png.png' ) ); ?>" alt="Online Astrology Classes" width="190" height="46">
		</a>
			<button class="menu-toggle" type="button" aria-controls="main-menu" aria-expanded="false">
				<span class="menu-toggle__label"><?php esc_html_e( 'Open menu', 'oac-theme' ); ?></span>
				<span class="menu-toggle__icon" aria-hidden="true"><i></i><i></i><i></i></span>
			</button>
			<button class="mobile-menu__backdrop" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'oac-theme' ); ?>" tabindex="-1"></button>
			<nav class="main-nav" id="main-menu" aria-label="<?php esc_attr_e( 'Main navigation', 'oac-theme' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'main-nav__list',
					'fallback_cb'    => false,
					'depth'          => 0,
				)
			);
			?>
				<div class="mobile-menu__contact">
					<div class="contact-bar__inner">
						<div class="contact-bar__contact">
							<a class="contact-bar__link" href="mailto:support@onlineastrologyclasses.com"><i class="fa-solid fa-envelope" aria-hidden="true"></i><span><?php esc_html_e( 'support@onlineastrologyclasses.com', 'oac-theme' ); ?></span></a>
							<a class="contact-bar__link" href="tel:+918320345627"><i class="fa-solid fa-phone" aria-hidden="true"></i><span><?php esc_html_e( 'Call us: +91 83203 45627', 'oac-theme' ); ?></span></a>
						</div>
						<div class="contact-bar__social" role="group" aria-label="<?php esc_attr_e( 'Follow us on social media', 'oac-theme' ); ?>">
							<span class="contact-bar__social-label"><?php esc_html_e( 'Follow us:', 'oac-theme' ); ?></span>
							<a href="https://www.facebook.com/Onlineastrologyclassesoac/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
							<a href="https://www.instagram.com/online_astrology_classes/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
							<a href="https://wa.link/ilyiox" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
							<a href="https://in.linkedin.com/in/dr-ravi-rao-a883021a8" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
							<a href="https://youtube.com/@drraoofficialvaastuinsights" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
						</div>
					</div>
				</div>
		</nav>
	</div>
</header>
</div>
<?php endif; ?>