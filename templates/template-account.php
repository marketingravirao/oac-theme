<?php
get_header();
$view = get_query_var( 'oac_account_view', 'login' );
?>
<main class="oac-account-page">
	<section class="section">
		<div class="site-width">
			<?php if ( 'login' === $view ) : ?>
				<div class="oac-account-page__panel">
					<p class="eyebrow eyebrow--coral"><?php esc_html_e( 'OAC account', 'oac-theme' ); ?></p>
					<h1><?php esc_html_e( 'Welcome to Online Astrology Classes', 'oac-theme' ); ?></h1>
					<p><?php esc_html_e( 'Sign in with your email for secure, passwordless access. Authentication protects course ownership and helps prevent duplicate purchases.', 'oac-theme' ); ?></p>
					<?php oac_account_auth_markup(); ?>
					<button class="button button--coral" type="button" data-oac-login-open><?php esc_html_e( 'Sign in with email', 'oac-theme' ); ?></button>
				</div>
			<?php elseif ( is_user_logged_in() ) : ?>
				<div class="oac-account-page__panel">
					<p class="eyebrow eyebrow--coral"><?php esc_html_e( 'My Account', 'oac-theme' ); ?></p>
					<?php
					$user = wp_get_current_user();
					$name = trim( (string) get_user_meta( $user->ID, 'first_name', true ) );
					if ( '' === $name ) {
						$name = trim( (string) $user->display_name );
					}
					$welcome = 'new' === get_user_meta( $user->ID, 'oac_welcome_status', true ) ? __( 'Welcome', 'oac-theme' ) : __( 'Welcome back', 'oac-theme' );
					?>
					<h1><?php echo esc_html( $name ? sprintf( '%s, %s.', $welcome, $name ) : $welcome . '.' ); ?></h1>
					<p><?php echo esc_html( sanitize_email( $user->user_email ) ); ?></p>
					<nav class="oac-account-page__nav" aria-label="<?php esc_attr_e( 'Account', 'oac-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>"><?php esc_html_e( 'My Account', 'oac-theme' ); ?></a>
						<a href="https://mycourses.onlineastrologyclasses.com" rel="noopener noreferrer"><?php esc_html_e( 'My Courses', 'oac-theme' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/my-orders/' ) ); ?>"><?php esc_html_e( 'My Orders', 'oac-theme' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/my-profile/' ) ); ?>"><?php esc_html_e( 'My Profile', 'oac-theme' ); ?></a>
					</nav>
					<?php if ( 'profile' === $view ) : ?>
						<h2><?php esc_html_e( 'My Profile', 'oac-theme' ); ?></h2>
						<p><?php esc_html_e( 'Email', 'oac-theme' ); ?>: <?php echo esc_html( sanitize_email( $user->user_email ) ); ?></p>
					<?php elseif ( 'orders' === $view ) : ?>
						<h2><?php esc_html_e( 'My Orders', 'oac-theme' ); ?></h2>
						<p><?php esc_html_e( 'Order history is managed in GoHighLevel. Contact support if a recent payment is missing.', 'oac-theme' ); ?></p>
					<?php elseif ( 'courses' === $view ) : ?>
						<h2><?php esc_html_e( 'My Courses', 'oac-theme' ); ?></h2>
						<a class="button button--coral" href="https://mycourses.onlineastrologyclasses.com" rel="noopener noreferrer"><?php esc_html_e( 'Continue Learning', 'oac-theme' ); ?></a>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div class="oac-account-page__panel">
					<h1><?php esc_html_e( 'Sign in required', 'oac-theme' ); ?></h1>
					<?php oac_account_auth_markup(); ?>
					<button class="button button--coral" type="button" data-oac-login-open><?php esc_html_e( 'Sign in', 'oac-theme' ); ?></button>
				</div>
			<?php endif; ?>
			<?php if ( 'cart' === $view ) : ?>
				<?php echo do_shortcode( '[oac_cart]' ); ?>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
