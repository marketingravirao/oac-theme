<?php
use OAC\Commerce\Account;
use OAC\Commerce\Catalogue;
use OAC\Commerce\Config;
use OAC\Commerce\GHL_API;
use OAC\Commerce\Profile;

defined( 'ABSPATH' ) || exit;
$view = get_query_var( 'oac_account_view', 'account' );
if ( ! is_string( $view ) ) $view = 'account';
$ready = class_exists( Account::class ) && Config::staging();
$user = wp_get_current_user();
$signed = is_user_logged_in();
$links = array(
	'courses' => array( 'My courses', 'book-open' ),
	'orders' => array( 'Orders', 'receipt' ), 'profile' => array( 'Profile', 'user' ),
);
if ( $signed && in_array( $view, array( 'login', 'register' ), true ) ) {
	$back = isset( $_GET['redirect_to'] ) && is_string( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : '';
	wp_safe_redirect( wp_validate_redirect( '' !== $back ? $back : home_url( '/my-account/' ), home_url( '/my-account/' ) ) );
	exit;
}
nocache_headers();
get_header();
?>
<main class="oac-account-page<?php echo 'cart' === $view ? ' oac-cart-page' : ''; ?>">
<div class="site-width">
	<?php if ( ! $ready ) : ?>
		<section class="oac-box"><h1>Customer services are unavailable</h1><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact support</a></section>
	<?php elseif ( 'cart' === $view ) : ?>
		<div class="oac-cart-title">
			<h1>Your <i>cart</i></h1>
			<a class="oac-back" href="<?php echo esc_url( home_url( '/our-courses/' ) ); ?>">&larr; Continue browsing</a>
		</div>
		<?php if ( ! $signed ) : ?>
			<?php // Guests see a blurred placeholder; the cart itself loads after sign-in. ?>
			<div class="oac-cart-gate" data-oac-cart-gate>
				<div class="oac-cart-skeleton" aria-hidden="true" inert>
					<div class="oac-skel-items">
						<span class="oac-skel oac-skel--title"></span>
						<?php for ( $i = 0; $i < 2; $i++ ) : ?>
							<div class="oac-skel-row"><span class="oac-skel oac-skel--cover"></span><span class="oac-skel-lines"><span class="oac-skel"></span><span class="oac-skel oac-skel--short"></span></span><span class="oac-skel oac-skel--price"></span></div>
						<?php endfor; ?>
					</div>
					<div class="oac-skel-summary">
						<span class="oac-skel oac-skel--band"></span>
						<span class="oac-skel"></span><span class="oac-skel"></span><span class="oac-skel oac-skel--short"></span>
						<span class="oac-skel oac-skel--button"></span>
					</div>
				</div>
				<div class="oac-cart-gate__panel">
					<div class="oac-box oac-login"><?php oac_account_auth_markup( 'gate' ); ?></div>
				</div>
			</div>
		<?php else : ?>
		<?php
		// Optional display metadata only. The commerce plugin supplies eligibility and pricing.
		$path = oac_learning_path();
		$levels = array_flip( array_column( $path, 'slug' ) );
		foreach ( oac_home_course_posts() as $course ) :
			$slug = oac_study_slug( $course->ID );
			$index = $levels[ $slug ] ?? null;
			?>
			<template data-cart-course="<?php echo (int) $course->ID; ?>"
				data-href="<?php echo esc_url( get_permalink( $course->ID ) ); ?>"
				<?php if ( null !== $index ) : ?>
					data-level="<?php echo $index + 1; ?>"
					data-lessons="<?php echo esc_attr( $path[ $index ]['lessons'] ); ?>"
				<?php endif; ?>>
				<?php if ( null !== $index ) oac_course_illustration( 'level-' . ( $index + 1 ) ); ?>
			</template>
		<?php endforeach; ?>
		<?php
		if ( ( class_exists( Profile::class ) && Account::customer( $user ) && ! Profile::complete( (int) $user->ID ) ) ) {
			oac_account_auth_markup( 'cart' );
		}
		?>
		<?php echo do_shortcode( '[oac_cart]' ); ?>
		<?php endif; ?>
	<?php elseif ( ! $signed ) : ?>
		<div class="oac-box oac-login">
			<?php oac_account_auth_markup( 'login', 'register' === $view ? 'register' : 'signin' ); ?>
		</div>
	<?php elseif ( ! Account::customer( $user ) ) : ?>
		<section class="oac-box"><h1>Student account required</h1><p>Use a separate student email to access purchases and learning history.</p><button class="oac-plain" data-oac-logout>Sign out</button></section>
	<?php else :
		$refresh = 'courses' === $view;
		$view = isset( $links[ $view ] ) ? $view : 'courses';
		$name = $user->first_name ?: $user->display_name;
		?>
		<div class="oac-dashboard">
			<aside>
				<div class="oac-identity"><span class="oac-compass" aria-hidden="true">✧</span><strong data-customer-name><?php echo esc_html( $name ); ?></strong><small><?php echo esc_html( $user->user_email ); ?></small></div>
				<nav aria-label="Student account">
					<?php foreach ( $links as $key => $entry ) : ?>
						<a href="<?php echo esc_url( home_url( '/my-' . $key . '/' ) ); ?>" <?php if ( $view === $key ) echo 'aria-current="page"'; ?>><i aria-hidden="true" class="fa-solid fa-<?php echo esc_attr( $entry[1] ); ?>"></i><?php echo esc_html( $entry[0] ); ?></a>
					<?php endforeach; ?>
					<button data-oac-logout><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>Sign out</button>
				</nav>
			</aside>
			<section class="oac-main">
				<p class="eyebrow">My account</p>
				<h1><?php echo esc_html( $links[ $view ][0] ); ?></h1>
				<?php if ( 'courses' === $view ) :
					$catalogue = Catalogue::storefront();
					$states = Account::course_states( array_keys( $catalogue ), $refresh );
					$owned = array_intersect_key( $catalogue, array_filter( $states, static fn( $state ) => 'owned' === $state ) );
					?>
					<?php if ( $owned ) : ?>
						<div class="oac-learning">
							<div><h2>Continue learning</h2><p>Find your lessons and progress in the classroom.</p></div>
							<a class="button" href="https://mycourses.onlineastrologyclasses.com/">Open classroom ↗</a>
						</div>
					<?php endif; ?>
					<?php foreach ( $owned as $course ) : ?>
						<div class="oac-box oac-study">
							<div><small>Enrolled</small><h3><?php echo esc_html( $course['name'] ); ?></h3></div>
							<a href="<?php echo esc_url( get_permalink( $course['post'] ) ); ?>">Course details →</a>
						</div>
					<?php endforeach; ?>
					<?php if ( ! $owned || in_array( 'review', $states, true ) ) : ?>
						<div class="oac-box">
							<p><?php echo in_array( 'review', $states, true ) || ! $catalogue ? 'Some enrolments couldn’t be verified. Check your classroom before ordering again.' : 'Your courses will appear here after enrolment.'; ?></p>
							<div class="oac-code-actions"><a href="<?php echo esc_url( home_url( '/our-courses/' ) ); ?>">Browse courses →</a><?php if ( ! $owned ) : ?><a href="https://mycourses.onlineastrologyclasses.com/">Open classroom ↗</a><?php endif; ?></div>
						</div>
					<?php endif; ?>

				<?php elseif ( 'orders' === $view ) :
					$page = isset( $_GET['orders_page'] ) && is_string( $_GET['orders_page'] ) ? max( 1, absint( $_GET['orders_page'] ) ) : 1;
					$history = GHL_API::orders( $user->user_email, $page );
					?>
					<div class="oac-box">
						<?php if ( null === $history ) : ?>
							<p>We couldn’t load your orders. If you’ve just paid, check your confirmation email before trying again.</p>
							<a href="<?php echo esc_url( home_url( '/my-orders/' ) ); ?>">Try again</a>
						<?php elseif ( ! $history['rows'] ) : ?>
							<p>No orders found on this page for your email.</p>
							<a href="<?php echo esc_url( home_url( '/our-courses/' ) ); ?>">Browse courses →</a>
						<?php else : ?>
							<?php foreach ( $history['rows'] as $order ) : ?>
								<article class="oac-order"><div><small><?php echo esc_html( $order['date'] ); ?></small><h3>Order #<?php echo esc_html( $order['reference'] ); ?></h3></div><span><?php echo esc_html( $order['status'] ); ?></span><strong><?php echo esc_html( $order['total'] ); ?></strong></article>
							<?php endforeach; ?>
						<?php endif; ?>
						<nav class="oac-shortcuts" aria-label="Order pages">
							<?php if ( $page > 1 ) : ?><a href="<?php echo esc_url( add_query_arg( 'orders_page', $page - 1 ) ); ?>">← Previous</a><?php endif; ?>
							<?php if ( ! empty( $history['more'] ) ) : ?><a href="<?php echo esc_url( add_query_arg( 'orders_page', $page + 1 ) ); ?>">Next →</a><?php endif; ?>
						</nav>
					</div>
				<?php else : ?>
					<form class="oac-box oac-auth-step" method="post" data-oac-profile>
						<?php if ( class_exists( Profile::class ) ) :
							$details = Profile::get( (int) $user->ID );
							if ( '' === $details['name'] ) $details['name'] = $name;
							?>
							<?php if ( ! Profile::complete( (int) $user->ID ) ) : ?><p>Complete your details to buy courses.</p><?php endif; ?>
							<?php oac_account_profile_fields( $details ); ?>
						<?php else : ?>
							<label>Display name<input name="name" type="text" required maxlength="60" autocomplete="name" value="<?php echo esc_attr( $name ); ?>"></label>
						<?php endif; ?>
						<label>Sign-in email<input type="email" readonly value="<?php echo esc_attr( $user->user_email ); ?>"></label>
						<p>Contact support to change the email linked to your courses.</p>
						<button class="button button--coral" type="submit">Save changes</button>
						<p role="status"></p>
					</form>
				<?php endif; ?>
				<p class="oac-help">Need help? <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact support</a></p>
			</section>
		</div>
	<?php endif; ?>
</div>
</main>
<?php get_footer(); ?>
