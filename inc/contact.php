<?php
/**
 * Contact form: validation, spam checks and email delivery.
 *
 * Messages go to the email set under Customize › Psychetherapy details › Location & contact
 * (or the site admin email). A form plugin's shortcode can be used instead (Booking & prices section).
 *
 * @package Psychetherapy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Services offered in the "What can I help with?" list.
 *
 * @return array
 */
function psychetherapy_contact_topics() {
	return array(
		'consultation' => __( 'Free 20-minute consultation', 'psychetherapy' ),
		'counselling'  => __( 'Counselling', 'psychetherapy' ),
		'reiki'        => __( 'Reiki healing', 'psychetherapy' ),
		'both'         => __( 'Counselling and Reiki', 'psychetherapy' ),
		'other'        => __( 'Something else', 'psychetherapy' ),
	);
}

/**
 * Ways to reply.
 *
 * @return array
 */
function psychetherapy_contact_methods() {
	return array(
		'email' => __( 'Email', 'psychetherapy' ),
		'phone' => __( 'Phone call', 'psychetherapy' ),
		'text'  => __( 'Text or WhatsApp', 'psychetherapy' ),
	);
}

/**
 * Handle a submitted contact form.
 */
function psychetherapy_handle_contact() {
	$back = isset( $_POST['pt_back'] ) ? esc_url_raw( wp_unslash( $_POST['pt_back'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );

	$fail = function ( $code, $data = array() ) use ( $back ) {
		$token = wp_generate_password( 12, false );
		set_transient( 'pt_contact_' . $token, $data, 10 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( array( 'pt_error' => $code, 'pt_t' => $token ), $back ) . '#pt-contact-form' );
		exit;
	};

	if ( ! isset( $_POST['pt_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['pt_contact_nonce'] ) ), 'pt_contact' ) ) {
		$fail( 'expired' );
	}

	// Honeypot and minimum fill time: bots fill hidden fields and submit instantly.
	$started = isset( $_POST['pt_started'] ) ? (int) $_POST['pt_started'] : 0;
	if ( ! empty( $_POST['pt_website'] ) || ( $started && time() - $started < 3 ) ) {
		wp_safe_redirect( add_query_arg( 'pt_sent', '1', $back ) . '#pt-contact-form' );
		exit;
	}

	$data = array(
		'name'    => isset( $_POST['pt_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pt_name'] ) ) : '',
		'email'   => isset( $_POST['pt_email'] ) ? sanitize_email( wp_unslash( $_POST['pt_email'] ) ) : '',
		'phone'   => isset( $_POST['pt_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['pt_phone'] ) ) : '',
		'topic'   => isset( $_POST['pt_topic'] ) ? sanitize_key( wp_unslash( $_POST['pt_topic'] ) ) : '',
		'method'  => isset( $_POST['pt_method'] ) ? sanitize_key( wp_unslash( $_POST['pt_method'] ) ) : 'email',
		'message' => isset( $_POST['pt_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pt_message'] ) ) : '',
		'consent' => ! empty( $_POST['pt_consent'] ),
	);

	if ( '' === $data['name'] || '' === $data['message'] || ! is_email( $data['email'] ) ) {
		$fail( 'missing', $data );
	}
	if ( in_array( $data['method'], array( 'phone', 'text' ), true ) && '' === $data['phone'] ) {
		$fail( 'phone', $data );
	}
	if ( ! $data['consent'] ) {
		$fail( 'consent', $data );
	}

	$topics  = psychetherapy_contact_topics();
	$methods = psychetherapy_contact_methods();
	$to      = psychetherapy_opt( 'pt_email' ) ? psychetherapy_opt( 'pt_email' ) : get_option( 'admin_email' );

	/* translators: %s: sender name */
	$subject = sprintf( __( 'New enquiry from %s', 'psychetherapy' ), $data['name'] );
	$lines   = array(
		__( 'Name', 'psychetherapy' ) . ': ' . $data['name'],
		__( 'Email', 'psychetherapy' ) . ': ' . $data['email'],
		__( 'Phone', 'psychetherapy' ) . ': ' . ( $data['phone'] ? $data['phone'] : '-' ),
		__( 'Interested in', 'psychetherapy' ) . ': ' . ( isset( $topics[ $data['topic'] ] ) ? $topics[ $data['topic'] ] : '-' ),
		__( 'Prefers', 'psychetherapy' ) . ': ' . ( isset( $methods[ $data['method'] ] ) ? $methods[ $data['method'] ] : '-' ),
		'',
		$data['message'],
		'',
		'— ' . home_url( '/' ),
	);
	$headers = array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' );

	if ( ! wp_mail( $to, $subject, implode( "\n", $lines ), $headers ) ) {
		$fail( 'send', $data );
	}

	wp_safe_redirect( add_query_arg( 'pt_sent', '1', $back ) . '#pt-contact-form' );
	exit;
}
add_action( 'admin_post_nopriv_pt_contact', 'psychetherapy_handle_contact' );
add_action( 'admin_post_pt_contact', 'psychetherapy_handle_contact' );

/**
 * Values to refill the form with after an error.
 *
 * @return array
 */
function psychetherapy_contact_old() {
	$defaults = array( 'name' => '', 'email' => '', 'phone' => '', 'topic' => '', 'method' => 'email', 'message' => '', 'consent' => false );
	if ( empty( $_GET['pt_t'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return $defaults;
	}
	$token = sanitize_key( wp_unslash( $_GET['pt_t'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$data  = get_transient( 'pt_contact_' . $token );
	return is_array( $data ) ? array_merge( $defaults, $data ) : $defaults;
}

/**
 * Message shown above the form after submitting.
 *
 * @return array|null array( type, text ).
 */
function psychetherapy_contact_notice() {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['pt_sent'] ) ) {
		return array( 'success', __( 'Thank you, your message has been sent. I aim to reply within 24 hours (Monday to Friday).', 'psychetherapy' ) );
	}
	if ( empty( $_GET['pt_error'] ) ) {
		return null;
	}
	$code = sanitize_key( wp_unslash( $_GET['pt_error'] ) );
	// phpcs:enable
	$messages = array(
		'expired' => __( 'The form timed out. Please try again.', 'psychetherapy' ),
		'missing' => __( 'Please add your name, a valid email address and a message.', 'psychetherapy' ),
		'phone'   => __( 'Please add a phone number so I can call or text you back.', 'psychetherapy' ),
		'consent' => __( 'Please tick the box so I can use your details to reply.', 'psychetherapy' ),
		'send'    => __( 'Sorry, your message couldn’t be sent just now. Please call, WhatsApp or email instead.', 'psychetherapy' ),
	);
	return array( 'error', isset( $messages[ $code ] ) ? $messages[ $code ] : $messages['missing'] );
}
