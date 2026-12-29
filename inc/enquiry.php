<?php
/**
 * The "Ask a question" forms on the home page, the course pages and the Contact page.
 * With OAC Commerce active they post to its Enquiries module, which keeps each enquiry in
 * WP Admin → Enquiries and sends it to HighLevel. Without the plugin they fall back to email.
 * Script: assets/js/enquiry.js.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function oac_enquiry_enabled() {
	return class_exists( '\OAC\Commerce\Enquiries' );
}

/** Answer choices: value => label. The plugin's lists win; these fill any list an older plugin lacks (topic). */
function oac_enquiry_choices() {
	$choices = array(
		'topic'      => array( 'course' => 'Choosing a course', 'certificate' => 'Certificate or diploma', 'organisation' => 'Learning for an organisation', 'purchase' => 'A course I have bought', 'other' => 'Something else' ),
		'experience' => array( 'none' => 'None yet', 'basics' => 'I know the basics', 'self-study' => 'I study on my own', 'practise' => 'I already practise' ),
		'goal'       => array( 'personal' => 'For myself and my family', 'professional' => 'Professional practice', 'unsure' => 'Not sure yet' ),
	);
	return oac_enquiry_enabled() ? \OAC\Commerce\Enquiries::choices() + $choices : $choices;
}

/** The result of a submission without JavaScript, from ?enquiry= after the redirect. */
function oac_enquiry_result() {
	$result = isset( $_GET['enquiry'] ) && is_string( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : '';
	return in_array( $result, array( 'sent', 'invalid', 'consent', 'limited', 'failed' ), true ) ? $result : '';
}

function oac_enquiry_error_message( $result ) {
	$messages = array(
		'invalid' => __( 'Please check your details and try again.', 'oac-theme' ),
		'consent' => __( 'Please agree to the Privacy Policy to send the form.', 'oac-theme' ),
		'limited' => __( 'You have sent several messages in a short time. Please wait a few minutes, or write to support@onlineastrologyclasses.com.', 'oac-theme' ),
		'failed'  => __( 'We could not save your message. Please try again, or write to support@onlineastrologyclasses.com.', 'oac-theme' ),
	);
	return $messages[ $result ] ?? '';
}

/**
 * Opening <form> tag. $tried is the class added after the first submit attempt, which shows the
 * field errors. $form says which form this is (home, course or contact), stored on the Enquiry
 * as "Form". A form already sent (no-JS redirect) is hidden in favour of the thank-you panel.
 */
function oac_enquiry_form_open( $class, $tried, $form ) {
	$attributes = array(
		'class'               => $class,
		'data-enquiry-form'   => '',
		'data-enquiry-tried'  => $tried,
		'aria-label'          => __( 'Ask a question', 'oac-theme' ),
	);
	if ( oac_enquiry_enabled() ) {
		$attributes += array( 'action' => \OAC\Commerce\Enquiries::action_url(), 'method' => 'post', 'data-enquiry-send' => '' );
	} else {
		$attributes += array( 'action' => 'mailto:support@onlineastrologyclasses.com', 'method' => 'post', 'enctype' => 'text/plain' );
	}
	if ( 'sent' === oac_enquiry_result() ) {
		$attributes['hidden'] = '';
	}
	echo '<form';
	foreach ( $attributes as $name => $value ) {
		echo ' ' . esc_attr( $name ) . ( '' === $value ? '' : '="' . esc_attr( $value ) . '"' );
	}
	echo '>';
	if ( oac_enquiry_enabled() ) {
		echo '<input type="hidden" name="action" value="' . esc_attr( \OAC\Commerce\Enquiries::ACTION ) . '">';
		echo '<input type="hidden" name="oac_page" value="' . esc_url( is_singular() ? get_permalink() : home_url( '/' ) ) . '">';
		echo '<input type="hidden" name="oac_form" value="' . esc_attr( $form ) . '">';
		// Left empty by people; bots fill it in.
		echo '<div class="oac-enquiry-trap" aria-hidden="true"><label>Website <input name="oac_website" tabindex="-1" autocomplete="off"></label></div>';
	}
}

/** Status line for errors and "Sending…", read out by screen readers. */
function oac_enquiry_status( $class ) {
	$message = oac_enquiry_error_message( oac_enquiry_result() );
	printf( '<p class="%s" data-enquiry-status role="status" aria-live="polite">%s</p>', esc_attr( $class ), esc_html( $message ) );
}

/** Marks the card's heading and subtitle, which give way to the thank-you message once sent. */
function oac_enquiry_intro_attributes() {
	echo 'data-enquiry-intro' . ( 'sent' === oac_enquiry_result() ? ' hidden' : '' );
}

/** The panel that replaces the form, heading and subtitle once it is sent. */
function oac_enquiry_done( $class ) {
	$hidden = 'sent' === oac_enquiry_result() ? '' : ' hidden';
	$icon = '<svg class="oac-enquiry-done__icon" viewBox="0 0 48 48" width="56" height="56" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="none" stroke="currentColor" stroke-width="1.5"></circle><path class="oac-enquiry-done__tick" d="M15 24.5l6.5 6.5L33.5 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>';
	printf(
		'<div class="%1$s oac-enquiry-done" data-enquiry-done tabindex="-1"%2$s>%5$s<h3>%3$s</h3><p>%4$s</p></div>',
		esc_attr( $class ),
		$hidden, // phpcs:ignore WordPress.Security.EscapeOutput -- fixed string.
		esc_html__( 'Thank you', 'oac-theme' ),
		esc_html__( 'Your question has reached our team. We will reply by email, or on WhatsApp if you gave us your number.', 'oac-theme' ),
		$icon // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup.
	);
}

function oac_enquiry_note() {
	return oac_enquiry_enabled()
		? __( 'Our team replies by email, or on WhatsApp if you add your number.', 'oac-theme' )
		: __( 'Send opens your email app. Send the draft there to reach our team.', 'oac-theme' );
}
