<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function oac_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'oac_theme_setup' );

// Translations and translated menu names load on init: since WordPress 6.7, loading them earlier logs a notice.
function oac_theme_i18n() {
	load_theme_textdomain( 'oac-theme', get_theme_file_path( '/languages' ) );
	register_nav_menus(
		array(
			'primary'        => __( 'Main Menu', 'oac-theme' ),
			'footer_explore' => __( 'Footer Menu - Explore', 'oac-theme' ),
			'footer_legal'   => __( 'Footer Menu - Legal', 'oac-theme' ),
		)
	);
}
add_action( 'init', 'oac_theme_i18n', 0 );

// Blog posts and News are one post type now: the Journal (inc/journal/journal.php).

function oac_flush_rewrite_rules_on_switch() {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'oac_flush_rewrite_rules_on_switch' );

function oac_mark_login_menu_item( $classes, $item, $args ) {
	$is_login_item = in_array( 'header-login-btn', $classes, true )
		|| stripos( $item->title, 'login' ) !== false
		|| untrailingslashit( $item->url ) === untrailingslashit( home_url( '/login/' ) );

	if ( 'primary' === $args->theme_location && $is_login_item ) {
		$classes[] = 'nav-login-item';
		if ( ! in_array( 'header-login-btn', $classes, true ) ) {
			$classes[] = 'header-login-btn';
		}
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'oac_mark_login_menu_item', 10, 3 );

function oac_register_account_routes() {
	add_rewrite_rule( '^login/?$', 'index.php?oac_account_view=login', 'top' );
	add_rewrite_rule( '^register/?$', 'index.php?oac_account_view=register', 'top' );
	add_rewrite_rule( '^cart/?$', 'index.php?oac_account_view=cart', 'top' );
	add_rewrite_rule( '^my-account/?$', 'index.php?oac_account_view=account', 'top' );
	add_rewrite_rule( '^my-courses/?$', 'index.php?oac_account_view=courses', 'top' );
	add_rewrite_rule( '^my-orders/?$', 'index.php?oac_account_view=orders', 'top' );
	add_rewrite_rule( '^my-profile/?$', 'index.php?oac_account_view=profile', 'top' );
	add_rewrite_tag( '%oac_account_view%', '([^&]+)' );
}
add_action( 'init', 'oac_register_account_routes' );

// Refresh rewrite rules once when the account routes change (a theme update does not switch themes).
function oac_refresh_account_routes() {
	if ( '2' !== get_option( 'oac_account_routes' ) ) {
		flush_rewrite_rules( false );
		update_option( 'oac_account_routes', '2' );
	}
}
add_action( 'init', 'oac_refresh_account_routes', 20 );

function oac_account_template( $template ) {
	$view = get_query_var( 'oac_account_view' );
	if ( $view ) {
		$file = get_theme_file_path( '/templates/template-account.php' );
		return $file && file_exists( $file ) ? $file : $template;
	}
	return $template;
}
add_filter( 'template_include', 'oac_account_template' );

add_filter( 'document_title_parts', static function ( $parts ) {
	$titles = array( 'login' => 'Sign in', 'register' => 'Register', 'cart' => 'Your cart', 'account' => 'My courses', 'orders' => 'My orders', 'profile' => 'My profile', 'courses' => 'My courses' );
	$view = get_query_var( 'oac_account_view' );
	if ( is_string( $view ) && isset( $titles[ $view ] ) ) {
		$parts['title'] = $titles[ $view ];
		unset( $parts['tagline'] );
	}
	return $parts;
} );

add_filter( 'wp_robots', static function ( $robots ) {
	if ( get_query_var( 'oac_account_view' ) ) {
		$robots['noindex'] = true;
	}
	return $robots;
} );

function oac_personalized_cache_headers() {
	if ( is_user_logged_in() || get_query_var( 'oac_account_view' ) ) {
		nocache_headers();
		header( 'Cache-Control: private, no-store, max-age=0' );
	}
}
add_action( 'send_headers', 'oac_personalized_cache_headers' );

// The short address /contact/ (no page of its own) opens the Contact page.
function oac_redirect_short_contact() {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( ( '' === $home ? 'contact' : $home . '/contact' ) === $path ) {
		wp_safe_redirect( home_url( '/contact-us/' ), 301, 'OAC Theme' );
		exit;
	}
}
add_action( 'template_redirect', 'oac_redirect_short_contact' );

/**
 * URL of the page using a policy template, for links in forms.
 */
function oac_policy_url( $template, $fallback ) {
	$pages = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => 'templates/' . $template, 'number' => 1 ) );
	return $pages ? get_permalink( $pages[0] ) : home_url( $fallback );
}

/**
 * Student detail fields shared by the sign-in details step and the profile page.
 *
 * @param array $profile Saved values from \OAC\Commerce\Profile::get().
 */
function oac_account_profile_fields( $profile, $with_email = false ) {
	$country = $profile['country'] ?: 'IN';
	$privacy = get_privacy_policy_url() ?: oac_policy_url( 'template-policy-privacy.php', '/privacy-policy/' );
	$terms = oac_policy_url( 'template-policy-terms.php', '/terms-and-conditions/' );
	?>
	<label><?php esc_html_e( 'Full name', 'oac-theme' ); ?>
		<input type="text" name="name" autocomplete="name" required maxlength="120" value="<?php echo esc_attr( $profile['name'] ); ?>">
	</label>
	<?php if ( $with_email ) : ?>
		<label><?php esc_html_e( 'Email address', 'oac-theme' ); ?>
			<input type="email" name="email" autocomplete="email" required maxlength="254">
		</label>
	<?php endif; ?>
	<label><?php esc_html_e( 'Country', 'oac-theme' ); ?>
		<select name="country" autocomplete="country" required data-oac-country>
			<?php foreach ( \OAC\Commerce\Profile::countries() as $code => $label ) : ?>
				<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $country, $code ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<label data-oac-region <?php if ( 'IN' !== $country ) echo 'hidden'; ?>><?php esc_html_e( 'State or union territory', 'oac-theme' ); ?>
		<select name="region" autocomplete="address-level1" <?php if ( 'IN' === $country ) echo 'required'; ?>>
			<option value=""><?php esc_html_e( 'Choose…', 'oac-theme' ); ?></option>
			<?php foreach ( \OAC\Commerce\Profile::regions() as $region ) : ?>
				<option <?php selected( $profile['region'], $region ); ?>><?php echo esc_html( $region ); ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<label><?php esc_html_e( 'Mobile number (WhatsApp preferred)', 'oac-theme' ); ?>
		<input type="tel" name="phone" autocomplete="tel" inputmode="tel" required maxlength="24" pattern="[\+0-9 \(\)\.\-]{8,24}" title="<?php esc_attr_e( 'Digits, spaces and a leading + only', 'oac-theme' ); ?>" placeholder="<?php echo 'IN' === $country ? '98765 43210' : '+44 7700 900123'; ?>" value="<?php echo esc_attr( $profile['phone'] ); ?>">
	</label>
	<?php if ( empty( $profile['terms'] ) ) : ?>
		<label class="oac-check">
			<input type="checkbox" name="terms" value="1" required>
			<span>I agree to the <a href="<?php echo esc_url( $terms ); ?>" target="_blank" rel="noopener">Terms &amp; Conditions</a> and <a href="<?php echo esc_url( $privacy ); ?>" target="_blank" rel="noopener">Privacy Policy</a>.</span>
		</label>
	<?php endif; ?>
	<label class="oac-check">
		<input type="checkbox" name="marketing" value="1" <?php checked( ! empty( $profile['marketing'] ) ); ?>>
		<span><?php esc_html_e( 'Send me class reminders, new courses and offers by email and WhatsApp (optional).', 'oac-theme' ); ?></span>
	</label>
	<?php
}

/**
 * Sign-in and registration markup.
 *
 * Contexts: login (the /login/ and /register/ page), gate (guest cart overlay),
 * cart (a signed-in student finishing their details beside the cart) and dialog (legacy popup).
 *
 * @param string $context Where the markup is shown.
 * @param string $tab     signin or register: the tab open at first.
 */
function oac_account_auth_markup( $context = 'dialog', $tab = 'signin' ) {
	if ( ! class_exists( '\\OAC\\Commerce\\Account' ) ) {
		return;
	}
	$details = class_exists( '\\OAC\\Commerce\\Profile' );
	// A signed-in student only reaches this markup to finish their details before checkout.
	$signed = $details && is_user_logged_in();
	$register = $details && 'register' === $tab;
	$empty = array( 'name' => '', 'phone' => '', 'country' => '', 'region' => '', 'terms' => false, 'marketing' => false );
	$titles = 'gate' === $context
		? array( 'signin' => __( 'Sign in to see your cart', 'oac-theme' ), 'register' => __( 'Register to see your cart', 'oac-theme' ) )
		: array( 'signin' => __( 'Sign in', 'oac-theme' ), 'register' => __( 'Create your account', 'oac-theme' ) );
	$title = $signed ? __( 'Your details', 'oac-theme' ) : $titles[ $register ? 'register' : 'signin' ];
	?>
	<?php if ( 'dialog' === $context ) : ?>
	<dialog class="oac-auth-modal" id="oac-auth-modal" aria-labelledby="oac-auth-title">
		<form class="oac-auth-modal__form" method="dialog">
			<button class="oac-auth-modal__close" type="submit" value="close" aria-label="<?php esc_attr_e( 'Close sign-in', 'oac-theme' ); ?>">×</button>
		</form>
	<?php else : ?>
	<section id="oac-auth-modal" class="oac-inline-auth" data-context="<?php echo esc_attr( $context ); ?>" <?php if ( 'cart' === $context ) echo 'hidden'; ?>
		data-title-signin="<?php echo esc_attr( $titles['signin'] ); ?>" data-title-register="<?php echo esc_attr( $titles['register'] ); ?>">
	<?php endif; ?>
		<div class="oac-auth-modal__content">
			<?php if ( in_array( $context, array( 'login', 'gate' ), true ) ) : ?>
				<img class="oac-auth-emblem" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/sign-in-emblem.png' ) ); ?>" alt="" width="236" height="244">
			<?php endif; ?>
			<?php if ( 'login' === $context ) : ?>
				<h1 id="oac-auth-title"><?php echo esc_html( $title ); ?></h1>
			<?php else : ?>
				<h2 id="oac-auth-title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( 'gate' === $context && ! $signed ) : ?>
				<p class="oac-gate-note"><?php esc_html_e( 'Your selected courses are saved. Sign in, or register if you are new, to review them and pay.', 'oac-theme' ); ?>
					<strong data-oac-cart-waiting hidden></strong></p>
			<?php endif; ?>
			<?php if ( ! $signed && $details ) : ?>
			<div class="oac-auth-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Sign in or register', 'oac-theme' ); ?>" data-oac-auth-tabs>
				<button type="button" role="tab" id="oac-tab-signin" aria-controls="oac-panel-signin" aria-selected="<?php echo $register ? 'false' : 'true'; ?>" <?php if ( $register ) echo 'tabindex="-1"'; ?> data-oac-tab="signin"><?php esc_html_e( 'I’m a student', 'oac-theme' ); ?></button>
				<button type="button" role="tab" id="oac-tab-register" aria-controls="oac-panel-register" aria-selected="<?php echo $register ? 'true' : 'false'; ?>" <?php if ( ! $register ) echo 'tabindex="-1"'; ?> data-oac-tab="register"><?php esc_html_e( 'New student', 'oac-theme' ); ?></button>
			</div>
			<?php endif; ?>
			<?php if ( $details ) : ?>
			<form class="oac-auth-step" method="post" data-oac-auth-profile data-context="<?php echo esc_attr( $context ); ?>" <?php if ( ! $signed ) echo 'hidden'; ?>>
				<p><?php echo 'cart' === $context ? 'We need a few details before payment. You only do this once.' : 'Welcome! Tell us a little about you. You only do this once.'; ?></p>
				<?php oac_account_profile_fields( $signed ? \OAC\Commerce\Profile::get( get_current_user_id() ) : $empty ); ?>
				<button class="button button--coral" type="submit"><?php echo 'cart' === $context ? esc_html__( 'Save & continue to payment', 'oac-theme' ) : esc_html__( 'Save details', 'oac-theme' ); ?></button>
				<?php if ( 'cart' !== $context ) : ?>
					<div class="oac-code-actions"><button type="button" data-oac-skip><?php esc_html_e( 'Skip for now', 'oac-theme' ); ?></button></div>
				<?php endif; ?>
			</form>
			<?php endif; ?>
			<?php if ( ! $signed ) : ?>
			<form class="oac-auth-step" method="post" data-oac-auth-send <?php if ( $details ) echo 'role="tabpanel" id="oac-panel-signin" aria-labelledby="oac-tab-signin"'; ?> <?php if ( $register ) echo 'hidden'; ?>>
				<p><?php esc_html_e( 'Enter the email you registered with. We’ll send you a six-digit sign-in code.', 'oac-theme' ); ?></p>
				<label><?php esc_html_e( 'Email address', 'oac-theme' ); ?>
					<input type="email" name="email" autocomplete="email" required maxlength="254">
				</label>
				<button class="button button--coral" type="submit"><?php esc_html_e( 'Send code', 'oac-theme' ); ?></button>
				<?php if ( $details ) : ?>
				<div class="oac-not-found" data-oac-not-found hidden>
					<p><strong><?php esc_html_e( 'Email not found.', 'oac-theme' ); ?></strong> <?php esc_html_e( 'Please register to continue.', 'oac-theme' ); ?></p>
					<button type="button" class="button button--coral" data-oac-to-register><?php esc_html_e( 'Register with this email', 'oac-theme' ); ?></button>
				</div>
				<?php endif; ?>
			</form>
			<?php if ( $details ) : ?>
			<form class="oac-auth-step" method="post" data-oac-auth-register role="tabpanel" id="oac-panel-register" aria-labelledby="oac-tab-register" <?php if ( ! $register ) echo 'hidden'; ?>>
				<p><?php esc_html_e( 'New to Online Astrology Classes? Fill in your details and we’ll email you a code to confirm your account.', 'oac-theme' ); ?></p>
				<?php oac_account_profile_fields( $empty, true ); ?>
				<button class="button button--coral" type="submit"><?php esc_html_e( 'Register & send code', 'oac-theme' ); ?></button>
			</form>
			<?php endif; ?>
			<form class="oac-auth-step" method="post" data-oac-auth-verify hidden>
				<p>Enter the code sent to <strong data-oac-recipient></strong>. It expires in 10 minutes.</p>
				<label><?php esc_html_e( 'Six-digit code', 'oac-theme' ); ?>
					<input type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required>
				</label>
				<button class="button button--coral" type="submit"><?php esc_html_e( 'Verify & continue', 'oac-theme' ); ?></button>
				<div class="oac-code-actions"><button type="button" data-oac-change>Change email</button><button type="button" data-oac-resend>Resend code</button></div>
			</form>
			<?php endif; ?>
			<p class="oac-auth-modal__status" role="status" aria-live="polite"></p>
		</div>
	<?php if ( 'dialog' === $context ) : ?></dialog><?php else : ?></section><?php endif; ?>
	<?php
}

function oac_course_ids() {
	$ids = class_exists( '\OAC\Commerce\Course_Pages' ) ? \OAC\Commerce\Course_Pages::linked_ids() : array();
	// WordPress treats an empty post__in as an unrestricted query.
	return $ids ?: array( 0 );
}

function oac_home_course_posts() {
	return get_posts( array(
		'post_type' => 'course', 'post_status' => 'publish', 'has_password' => false, 'post__in' => oac_course_ids(),
		'posts_per_page' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
	) );
}

function oac_course_data( $id ) {
	return class_exists( '\OAC\Commerce\Course_Pages' ) ? \OAC\Commerce\Course_Pages::details( (int) $id ) : array();
}

function oac_course_cost( $id ) {
	$data = oac_course_data( $id );
	if ( empty( $data['available'] ) ) {
		return '';
	}
	$format = static function ( $minor ) {
		return '₹' . number_format( $minor / 100, $minor % 100 ? 2 : 0 );
	};
	$price = '<b>' . esc_html( $format( $data['amount_minor'] ) ) . '</b>';
	if ( ! empty( $data['compare_minor'] ) ) {
		$discount = intdiv( 100 * ( $data['compare_minor'] - $data['amount_minor'] ), $data['compare_minor'] );
		$price .= ' <del>' . esc_html( $format( $data['compare_minor'] ) ) . '</del>';
		if ( $discount > 0 ) {
			$price .= ' <small>' . esc_html( $discount . '% off' ) . '</small>';
		}
	}
	$tax = is_callable( array( '\OAC\Commerce\Catalogue', 'tax_label' ) ) ? \OAC\Commerce\Catalogue::tax_label( $data ) : '';
	return '<span class="oac-course-price">' . $price . ( $tax ? ' <small class="oac-tax-note">' . esc_html( $tax ) . '</small>' : '' ) . '</span>';
}

/** $class: the button's classes; the Our Courses page passes 'btn' alone for its rectangular buttons. */
function oac_course_action( $post_id, $label = '', $class = 'button button--coral btn' ) {
	$data = oac_course_data( $post_id );
	$status = $data ? \OAC\Commerce\Account::course_status( $post_id ) : '';
	if ( 'owned' === $status ) {
		return '<a class="' . esc_attr( $class ) . '" href="https://mycourses.onlineastrologyclasses.com">' . esc_html__( 'Continue Learning', 'oac-theme' ) . '</a>';
	}
	if ( empty( $data['available'] ) || 'review' === $status ) {
		return '<span class="course-status">' . esc_html( 'review' === $status ? __( 'Enrollment under review', 'oac-theme' ) : __( 'Enrollment unavailable', 'oac-theme' ) ) . '</span>';
	}
	return '<a class="' . esc_attr( $class ) . '" data-course-cart="' . esc_attr( $post_id ) . '" href="' . esc_url( add_query_arg( 'oac_post', $post_id, home_url( '/cart/' ) ) ) . '">' . esc_html( $label ?: __( 'Add to Cart', 'oac-theme' ) ) . '</a>';
}
