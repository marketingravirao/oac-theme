<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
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
			<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/oac-logo.png' ) ); ?>" alt="Online Astrology Classes" width="190" height="46">
		</a>
			<button class="menu-toggle" type="button" aria-controls="mobile-menu" aria-haspopup="dialog" aria-expanded="false">
				<span class="menu-toggle__label"><?php esc_html_e( 'Open menu', 'oac-theme' ); ?></span>
				<span class="menu-toggle__icon" aria-hidden="true"><i></i><i></i><i></i></span>
			</button>
			<dialog class="mobile-menu" id="mobile-menu" aria-labelledby="mobile-menu-title">
				<div class="mobile-menu__heading">
					<span id="mobile-menu-title"><?php esc_html_e( 'Menu', 'oac-theme' ); ?></span>
					<button type="button" class="mobile-menu__close" aria-label="<?php esc_attr_e( 'Close menu', 'oac-theme' ); ?>" autofocus>
						<svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor" stroke-width="1.6"><path d="M5 5l14 14M19 5L5 19"/></svg>
					</button>
				</div>
			</dialog>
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
		<div class="oac-header-actions" aria-label="<?php esc_attr_e( 'Account and cart', 'oac-theme' ); ?>">
			<a class="oac-header-cart" href="<?php echo esc_url( home_url( '/cart/' ) ); ?>" aria-label="<?php esc_attr_e( 'View shopping cart', 'oac-theme' ); ?>">
				<i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
				<span class="oac-header-cart__count" data-oac-cart-count hidden>0</span>
			</a>
			<?php if ( class_exists( '\\OAC\\Commerce\\Account' ) && is_user_logged_in() ) : ?>
				<?php
				$user = wp_get_current_user();
				$first_name = trim( (string) get_user_meta( $user->ID, 'first_name', true ) );
				if ( '' === $first_name ) {
					$first_name = trim( (string) $user->display_name );
				}
				if ( '' === $first_name ) {
					$first_name = strstr( $user->user_email, '@', true );
				}
				?>
				<details class="oac-account-menu">
					<summary aria-label="Account menu"><i class="fa-regular fa-user" aria-hidden="true"></i><span data-customer-name><?php echo esc_html( $first_name ?: 'My account' ); ?></span></summary>
					<nav aria-label="<?php esc_attr_e( 'Customer account', 'oac-theme' ); ?>">

						<a href="<?php echo esc_url( home_url( '/my-courses/' ) ); ?>"><?php esc_html_e( 'My Courses', 'oac-theme' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/my-orders/' ) ); ?>"><?php esc_html_e( 'My Orders', 'oac-theme' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/my-profile/' ) ); ?>"><?php esc_html_e( 'My Profile', 'oac-theme' ); ?></a>
						<button type="button" data-oac-logout><?php esc_html_e( 'Sign Out', 'oac-theme' ); ?></button>
					</nav>
				</details>
			<?php elseif ( class_exists( '\\OAC\\Commerce\\Account' ) ) : ?>
				<button class="oac-header-login" type="button" data-oac-login-open>
					<?php esc_html_e( 'Sign in', 'oac-theme' ); ?>
				</button>
			<?php endif; ?>
		</div>
		<?php if ( class_exists( '\\OAC\\Commerce\\Account' ) ) : ?>
			<?php if ( ! is_user_logged_in() && ! get_query_var( 'oac_account_view' ) ) oac_account_auth_markup(); ?>
		<?php endif; ?>
	</div>
</header>
</div>
<div class="oac-cart-note" id="oac-cart-preview" hidden>
	<span role="status" data-added></span>
	<a href="<?php echo esc_url( home_url( '/cart/' ) ); ?>">View cart →</a>
	<button type="button" aria-label="Dismiss" data-cart-dismiss>×</button>
</div>
