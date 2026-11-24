<?php

function projecttheme_formular_post_value( $key ) {
	if ( ! isset( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) {
		return '';
	}

	return wp_unslash( $_POST[ $key ] );
}

function projecttheme_formular_redirect( $status ) {
	$referer = wp_get_referer();
	$target  = $referer ? remove_query_arg( 'formular_status', $referer ) : home_url( '/' );

	wp_safe_redirect( add_query_arg( 'formular_status', $status, $target ) );
	exit;
}

function projecttheme_handle_formular_submission() {
	check_admin_referer( 'projecttheme_submit_formular', 'formular_nonce' );

	$honeypot = sanitize_text_field( projecttheme_formular_post_value( 'company_website' ) );
	if ( '' !== $honeypot ) {
		projecttheme_formular_redirect( 'invalid' );
	}

	$name    = sanitize_text_field( projecttheme_formular_post_value( 'name' ) );
	$email   = sanitize_email( projecttheme_formular_post_value( 'email' ) );
	$message = sanitize_textarea_field( projecttheme_formular_post_value( 'message' ) );

	if (
		'' === $name
		|| ! is_email( $email )
		|| '' === $message
		|| strlen( $name ) > 480
		|| strlen( $email ) > 254
		|| strlen( $message ) > 40000
	) {
		projecttheme_formular_redirect( 'invalid' );
	}

	$recipient = sanitize_email( get_option( 'admin_email' ) );
	if ( ! is_email( $recipient ) ) {
		projecttheme_formular_redirect( 'error' );
	}

	$subject = sprintf(
		/* translators: %s is the site name. */
		__( 'New contact form submission from %s', 'projecttheme' ),
		sanitize_text_field( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) )
	);
	$body    = sprintf(
		"Name: %s\nEmail: %s\n\nMessage:\n%s",
		$name,
		$email,
		$message
	);

	if ( ! wp_mail( $recipient, $subject, $body, array( 'Reply-To: ' . $email ) ) ) {
		projecttheme_formular_redirect( 'error' );
	}

	projecttheme_formular_redirect( 'success' );
}
add_action( 'admin_post_projecttheme_submit_formular', 'projecttheme_handle_formular_submission' );
add_action( 'admin_post_nopriv_projecttheme_submit_formular', 'projecttheme_handle_formular_submission' );
