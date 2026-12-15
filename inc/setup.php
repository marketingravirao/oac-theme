<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function oac_theme_setup() {
	load_theme_textdomain( 'oac-theme', get_theme_file_path( '/languages' ) );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary'        => __( 'Main Menu', 'oac-theme' ),
			'footer_explore' => __( 'Footer Menu - Explore', 'oac-theme' ),
			'footer_legal'   => __( 'Footer Menu - Legal', 'oac-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'oac_theme_setup' );

function oac_register_news_post_type() {
	register_post_type(
		'news',
		array(
			'labels' => array(
				'name' => __( 'News', 'oac-theme' ),
				'singular_name' => __( 'News Article', 'oac-theme' ),
				'add_new' => __( 'Add News Article', 'oac-theme' ),
				'add_new_item' => __( 'Add New News Article', 'oac-theme' ),
				'edit_item' => __( 'Edit News Article', 'oac-theme' ),
				'view_item' => __( 'View News Article', 'oac-theme' ),
				'all_items' => __( 'All News', 'oac-theme' ),
			),
			'public' => true,
			'has_archive' => true,
			'show_in_nav_menus' => true,
			'rewrite' => array( 'slug' => 'news', 'with_front' => false ),
			'menu_icon' => 'dashicons-megaphone',
			'menu_position' => 21,
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'oac_register_news_post_type' );

function oac_flush_news_rewrite_rules() {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'oac_flush_news_rewrite_rules' );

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
	add_rewrite_rule( '^cart/?$', 'index.php?oac_account_view=cart', 'top' );
	add_rewrite_rule( '^my-account/?$', 'index.php?oac_account_view=account', 'top' );
	add_rewrite_rule( '^my-courses/?$', 'index.php?oac_account_view=courses', 'top' );
	add_rewrite_rule( '^my-orders/?$', 'index.php?oac_account_view=orders', 'top' );
	add_rewrite_rule( '^my-profile/?$', 'index.php?oac_account_view=profile', 'top' );
	add_rewrite_tag( '%oac_account_view%', '([^&]+)' );
}
add_action( 'init', 'oac_register_account_routes' );

function oac_account_template( $template ) {
	$view = get_query_var( 'oac_account_view' );
	if ( $view ) {
		$file = get_theme_file_path( '/templates/template-account.php' );
		return $file && file_exists( $file ) ? $file : $template;
	}
	return $template;
}
add_filter( 'template_include', 'oac_account_template' );

function oac_personalized_cache_headers() {
	if ( is_user_logged_in() ) {
		nocache_headers();
		header( 'Cache-Control: private, no-store, max-age=0' );
	}
}
add_action( 'send_headers', 'oac_personalized_cache_headers' );

function oac_account_auth_markup() {
	if ( ! class_exists( '\\OAC\\Commerce\\Account' ) ) {
		return;
	}
	?>
	<dialog class="oac-auth-modal" id="oac-auth-modal" aria-labelledby="oac-auth-title">
		<form class="oac-auth-modal__form" method="dialog">
			<button class="oac-auth-modal__close" type="submit" value="close" aria-label="<?php esc_attr_e( 'Close sign-in', 'oac-theme' ); ?>">×</button>
		</form>
		<div class="oac-auth-modal__content">
			<p class="eyebrow eyebrow--coral"><?php esc_html_e( 'Passwordless sign-in', 'oac-theme' ); ?></p>
			<h2 id="oac-auth-title"><?php esc_html_e( 'Verify your email', 'oac-theme' ); ?></h2>
			<p><?php esc_html_e( 'Sign in to protect course ownership, avoid duplicate purchases and keep learning access in one account.', 'oac-theme' ); ?></p>
			<form class="oac-auth-step" data-oac-auth-send>
				<label><?php esc_html_e( 'Email address', 'oac-theme' ); ?>
					<input type="email" name="email" autocomplete="email" required maxlength="254">
				</label>
				<button class="button button--coral" type="submit"><?php esc_html_e( 'Send verification code', 'oac-theme' ); ?></button>
			</form>
			<form class="oac-auth-step" data-oac-auth-verify hidden>
				<label><?php esc_html_e( 'Six-digit code', 'oac-theme' ); ?>
					<input type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required>
				</label>
				<button class="button button--coral" type="submit"><?php esc_html_e( 'Verify & continue', 'oac-theme' ); ?></button>
			</form>
			<p class="oac-auth-modal__status" role="status" aria-live="polite"></p>
		</div>
	</dialog>
	<?php
}

function oac_course_action( $post_id, $label = '' ) {
	$post_id = (int) $post_id;
	$cart_url = home_url( '/cart/' );
	if ( is_user_logged_in() && class_exists( '\\OAC\\Commerce\\Account' ) ) {
		$status = \OAC\Commerce\Account::course_status( $post_id );
		if ( 'owned' === $status ) {
			return '<a class="button button--coral" href="https://mycourses.onlineastrologyclasses.com" rel="noopener noreferrer">' . esc_html( $label ? $label : __( 'Continue Learning', 'oac-theme' ) ) . '</a>';
		}
		return '<a class="button button--coral" href="' . esc_url( $cart_url . '?oac_post=' . $post_id ) . '">' . esc_html( $label ? $label : __( 'Add to Cart', 'oac-theme' ) ) . '</a>';
	}
	return '<button class="button button--coral" type="button" data-oac-login-open data-oac-course-post="' . esc_attr( (string) $post_id ) . '">' . esc_html( $label ? $label : __( 'Sign in to Add', 'oac-theme' ) ) . '</button>';
}