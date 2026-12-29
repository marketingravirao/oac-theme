<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function oac_enqueue_assets() {
	wp_enqueue_style(
		'oac-design-fonts',
		'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Hanken+Grotesk:wght@400;500;600;700&family=Noto+Serif+Devanagari:wght@400;500;600&display=swap',
		array(),
		null
	);
	$theme_css = '/assets/css/theme.css';
	wp_enqueue_style( 'oac-theme', get_theme_file_uri( $theme_css ), array(), oac_asset_version( $theme_css ) );
	wp_enqueue_style( 'oac-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css', array(), '6.7.2' );
	$preloader_script = '/assets/js/preloader.js';
	wp_enqueue_script( 'oac-preloader', get_theme_file_uri( $preloader_script ), array(), oac_asset_version( $preloader_script ), true );
	wp_script_add_data( 'oac-preloader', 'strategy', 'defer' );
	$header_script = '/assets/js/header-scroll.js';
	wp_enqueue_script( 'oac-header-scroll', get_theme_file_uri( $header_script ), array(), oac_asset_version( $header_script ), true );
	wp_script_add_data( 'oac-header-scroll', 'strategy', 'defer' );
	$mobile_menu_script = '/assets/js/mobile-menu.js';
	wp_enqueue_script( 'oac-mobile-menu', get_theme_file_uri( $mobile_menu_script ), array(), oac_asset_version( $mobile_menu_script ), true );
	wp_script_add_data( 'oac-mobile-menu', 'strategy', 'defer' );
	$nav_pill_script = '/assets/js/nav-pill.js';
	wp_enqueue_script( 'oac-nav-pill', get_theme_file_uri( $nav_pill_script ), array(), oac_asset_version( $nav_pill_script ), true );
	wp_script_add_data( 'oac-nav-pill', 'strategy', 'defer' );
	if ( class_exists( '\\OAC\\Commerce\\Account' ) ) {
		$account_css = '/assets/css/account.css';
		wp_enqueue_style( 'oac-account', get_theme_file_uri( $account_css ), array( 'oac-theme' ), oac_asset_version( $account_css ) );
		$account_script = '/assets/js/customer-auth.js';
		wp_enqueue_script( 'oac-customer-auth', get_theme_file_uri( $account_script ), array(), oac_asset_version( $account_script ), true );
		wp_script_add_data( 'oac-customer-auth', 'strategy', 'defer' );
		wp_localize_script( 'oac-customer-auth', 'oacAuth', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'oac_account' ),
			'origin' => home_url(),
			'loginUrl' => home_url( '/login/' ),
			'accountUrl' => home_url( '/my-account/' ),
			'cartUrl' => home_url( '/cart/' ),
			'authenticated' => is_user_logged_in(),
		) );
	}

	$is_home = is_front_page();
	$is_about = is_page_template( 'templates/template-about.php' );
	$is_contact = is_page_template( 'templates/template-contact.php' );
	$is_affiliates = is_page_template( 'templates/template-affiliates.php' );
	$is_thank_you = is_page_template( 'templates/template-thank-you.php' );
	$is_courses = is_post_type_archive( 'course' ) || is_singular( 'course' );
	$is_blogs = is_home() || is_category() || is_tag() || is_post_type_archive( 'post' ) || is_singular( 'post' );
	if ( $is_home ) {
		$home_css = '/assets/css/pages/home.css';
		wp_enqueue_style( 'oac-home', get_theme_file_uri( $home_css ), array( 'oac-theme' ), oac_asset_version( $home_css ) );
		oac_enqueue_enquiry_script();
		wp_enqueue_style( 'oac-mockup-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Hanken+Grotesk:wght@400;500;600;700&family=Noto+Serif+Devanagari:wght@400;500;600&display=swap', array(), null );
	}
	if ( $is_about ) {
		$about_css = '/assets/css/pages/about-page.css';
		wp_enqueue_style( 'oac-about', get_theme_file_uri( $about_css ), array( 'oac-theme' ), oac_asset_version( $about_css ) );
	}
	if ( $is_contact ) {
		$contact_css = '/assets/css/pages/contact-page.css';
		wp_enqueue_style( 'oac-contact', get_theme_file_uri( $contact_css ), array( 'oac-theme' ), oac_asset_version( $contact_css ) );
		oac_enqueue_enquiry_script();
	}
	if ( $is_affiliates ) {
		$affiliates_css = '/assets/css/pages/affiliates.css';
		wp_enqueue_style( 'oac-affiliates', get_theme_file_uri( $affiliates_css ), array( 'oac-theme' ), oac_asset_version( $affiliates_css ) );
		wp_enqueue_script( 'oac-affiliate-form', 'https://app.onlineastrologyclasses.com/js/form_embed.js', array(), null, true );
		wp_script_add_data( 'oac-affiliate-form', 'strategy', 'defer' );
	}
	if ( is_404() ) {
		// 404 page (404.php): every rule is scoped to .oac-service; images in assets/images/service/.
		$service_css = '/assets/css/pages/service-pages.css';
		wp_enqueue_style( 'oac-service-pages', get_theme_file_uri( $service_css ), array( 'oac-theme' ), oac_asset_version( $service_css ) );
	}
	if ( $is_thank_you ) {
		$thank_you_css = '/assets/css/pages/thank-you.css';
		wp_enqueue_style( 'oac-thank-you', get_theme_file_uri( $thank_you_css ), array( 'oac-theme' ), oac_asset_version( $thank_you_css ) );
	}
	if ( is_post_type_archive( 'course' ) ) {
		// Our Courses: its own stylesheet after theme.css, and the Live Sessions calendar script. It is
		// taken out of $is_courses, which loads faq-accordion.js and the GSAP scripts below.
		$our_courses_css = '/assets/css/pages/our-courses.css';
		wp_enqueue_style( 'oac-our-courses', get_theme_file_uri( $our_courses_css ), array( 'oac-theme' ), oac_asset_version( $our_courses_css ) );
		$sessions_script = '/assets/js/course-sessions.js';
		wp_enqueue_script( 'oac-course-sessions', get_theme_file_uri( $sessions_script ), array(), oac_asset_version( $sessions_script ), true );
		wp_script_add_data( 'oac-course-sessions', 'strategy', 'defer' );
		$is_courses = false;
	} elseif ( is_singular( 'course' ) && oac_study_slug( get_queried_object_id() ) ) {
		$study_css = '/assets/css/pages/course-study.css';
		wp_enqueue_style( 'oac-course-study', get_theme_file_uri( $study_css ), array( 'oac-theme' ), oac_asset_version( $study_css ) );
		oac_enqueue_enquiry_script();
	} elseif ( $is_courses ) {
		$courses_css = '/assets/css/pages/courses.css';
		wp_enqueue_style( 'oac-courses', get_theme_file_uri( $courses_css ), array( 'oac-theme' ), oac_asset_version( $courses_css ) );
		if ( is_singular( 'course' ) ) {
			$curriculum_script = '/assets/js/course-curriculum.js';
			wp_enqueue_script( 'oac-course-curriculum', get_theme_file_uri( $curriculum_script ), array(), oac_asset_version( $curriculum_script ), true );
			wp_script_add_data( 'oac-course-curriculum', 'strategy', 'defer' );
		}
	}
	if ( $is_blogs ) {
		$blogs_css = '/assets/css/pages/blogs.css';
		wp_enqueue_style( 'oac-blogs', get_theme_file_uri( $blogs_css ), array( 'oac-theme' ), oac_asset_version( $blogs_css ) );
	}
	if ( is_page_template(
		array(
			'templates/template-policy-privacy.php',
			'templates/template-policy-terms.php',
			'templates/template-policy-refund.php',
			'templates/template-policy-cancellation.php',
			'templates/template-policy-cookies.php',
		)
	) ) {
		$policies_css = '/assets/css/pages/policies.css';
		wp_enqueue_style( 'oac-policies', get_theme_file_uri( $policies_css ), array( 'oac-theme' ), oac_asset_version( $policies_css ) );
		$policies_script = '/assets/js/policy-accordion.js';
		wp_enqueue_script( 'oac-policy-accordion', get_theme_file_uri( $policies_script ), array(), oac_asset_version( $policies_script ), true );
		wp_script_add_data( 'oac-policy-accordion', 'strategy', 'defer' );
	}
	if ( $is_home || $is_courses ) {
		$faq_script = '/assets/js/faq-accordion.js';
		wp_enqueue_script( 'oac-faq-accordion', get_theme_file_uri( $faq_script ), array(), oac_asset_version( $faq_script ), true );
		wp_script_add_data( 'oac-faq-accordion', 'strategy', 'defer' );
	}
	// The contact page has no animations, so it does not load GSAP.
	if ( ! $is_home && ! $is_affiliates && ! $is_thank_you && ! $is_courses && ! $is_blogs ) {
		return;
	}

	$gsap_core = '/assets/vendor/gsap/gsap.min.js';
	$scroll_trigger = '/assets/vendor/gsap/ScrollTrigger.min.js';
	$split_text = '/assets/vendor/gsap/SplitText.min.js';
	$animations = '/assets/js/animations.js';

	wp_enqueue_script( 'oac-gsap', get_theme_file_uri( $gsap_core ), array(), oac_asset_version( $gsap_core ), true );
	wp_enqueue_script( 'oac-scroll-trigger', get_theme_file_uri( $scroll_trigger ), array( 'oac-gsap' ), oac_asset_version( $scroll_trigger ), true );
	wp_enqueue_script( 'oac-split-text', get_theme_file_uri( $split_text ), array( 'oac-gsap' ), oac_asset_version( $split_text ), true );
	wp_enqueue_script( 'oac-animations', get_theme_file_uri( $animations ), array( 'oac-gsap', 'oac-scroll-trigger', 'oac-split-text' ), oac_asset_version( $animations ), true );
	$script_handles = array( 'oac-gsap', 'oac-scroll-trigger', 'oac-split-text', 'oac-animations' );
	if ( $is_home ) {
		$home_script = '/assets/js/home.js';
		wp_enqueue_script( 'oac-home', get_theme_file_uri( $home_script ), array(), oac_asset_version( $home_script ), true );
		$script_handles[] = 'oac-home';
	}
	foreach ( $script_handles as $handle ) {
		wp_script_add_data( $handle, 'strategy', 'defer' );
	}
}
add_action( 'wp_enqueue_scripts', 'oac_enqueue_assets' );

// The "Ask a question" form on the home page, the course pages and the Contact page (inc/enquiry.php).
function oac_enqueue_enquiry_script() {
	// Phone field with a country picker (assets/vendor/intl-tel-input/README.md).
	$iti = '/assets/vendor/intl-tel-input';
	$iti_version = '29.5.13';
	wp_enqueue_style( 'oac-intl-tel-input', get_theme_file_uri( $iti . '/css/intlTelInput.min.css' ), array(), $iti_version );
	wp_enqueue_script( 'oac-intl-tel-input', get_theme_file_uri( $iti . '/js/intlTelInput.min.js' ), array(), $iti_version, true );
	wp_script_add_data( 'oac-intl-tel-input', 'strategy', 'defer' );

	$script = '/assets/js/enquiry.js';
	wp_enqueue_script( 'oac-enquiry', get_theme_file_uri( $script ), array( 'oac-intl-tel-input' ), oac_asset_version( $script ), true );
	wp_script_add_data( 'oac-enquiry', 'strategy', 'defer' );
	wp_add_inline_script( 'oac-enquiry', 'window.oacEnquiry=' . wp_json_encode( array(
		'phoneUtils' => get_theme_file_uri( $iti . '/js/utils.js' ) . '?ver=' . $iti_version,
	) ) . ';', 'before' );
}