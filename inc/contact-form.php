<?php
/**
 * Contact Us form: checks a sent message and emails it with wp_mail(), no plugin. The form markup is in
 * page-contact-us.php. Messages go to Appearance > Customize > ESAA settings > "Contact form sends to", or to the site
 * admin email when that is empty. Spam checks: a nonce, and a hidden "website" field that only bots fill in.
 *
 * @package esaa
 */

/**
 * The form's state for this request, shared by the handler and the template: what was typed and any errors.
 *
 * @param array|null $set New values to store (the handler only).
 * @return array Keys "values" (name, email, subject, message) and "errors" (field name => message).
 */
function esaa_contact_form_state( $set = null ) {
	static $state = array(
		'values' => array(),
		'errors' => array(),
	);

	if ( null !== $set ) {
		$state = array_merge( $state, $set );
	}
	return $state;
}

/**
 * Where messages are sent: the "Contact form sends to" setting, or the site admin email.
 *
 * @return string
 */
function esaa_contact_recipient() {
	$to = sanitize_email( esaa_setting( 'contact_form_to' ) );
	return $to ? $to : get_option( 'admin_email' );
}

/**
 * The page address with ?sent=1, used after a message goes out so refreshing the page doesn't send it twice.
 *
 * @return string
 */
function esaa_contact_sent_url() {
	return add_query_arg( 'sent', '1', get_permalink( get_queried_object_id() ) ) . '#contact-status';
}

/**
 * Handles a sent Contact Us form before the page is shown. On success it redirects back to the page with the
 * thank-you message; otherwise it stores the errors and what was typed, and the page shows them in the form.
 */
function esaa_handle_contact_form() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- the nonce is checked below, with a friendly error.
	if ( ! isset( $_POST['esaa_contact'] ) || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		return;
	}

	// Bots fill in every field, including the hidden one. Act as if it worked, so they don't try again.
	if ( ! empty( $_POST['contact_website'] ) ) {
		wp_safe_redirect( esaa_contact_sent_url() );
		exit;
	}

	// The email is kept as typed so a mistake can be shown and fixed; it is checked with is_email() before sending.
	$values = array(
		'name'    => sanitize_text_field( wp_unslash( $_POST['contact_name'] ?? '' ) ),
		'email'   => sanitize_text_field( wp_unslash( $_POST['contact_email'] ?? '' ) ),
		'subject' => sanitize_text_field( wp_unslash( $_POST['contact_subject'] ?? '' ) ),
		'message' => sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ?? '' ) ),
	);
	$nonce  = sanitize_key( wp_unslash( $_POST['esaa_contact_nonce'] ?? '' ) );
	// phpcs:enable WordPress.Security.NonceVerification.Missing

	$errors = array();
	if ( ! wp_verify_nonce( $nonce, 'esaa_contact' ) ) {
		$errors['form'] = __( 'The form timed out. Please press Send message again.', 'esaa' );
	}
	if ( '' === $values['name'] ) {
		$errors['name'] = __( 'Enter your name.', 'esaa' );
	} elseif ( mb_strlen( $values['name'] ) > 100 ) {
		$errors['name'] = __( 'Your name must be 100 characters or fewer.', 'esaa' );
	}
	if ( '' === $values['email'] ) {
		$errors['email'] = __( 'Enter your email address.', 'esaa' );
	} elseif ( ! is_email( $values['email'] ) ) {
		$errors['email'] = __( 'Enter an email address like name@example.com.', 'esaa' );
	}
	if ( mb_strlen( $values['subject'] ) > 150 ) {
		$errors['subject'] = __( 'The subject must be 150 characters or fewer.', 'esaa' );
	}
	if ( '' === $values['message'] ) {
		$errors['message'] = __( 'Enter your message.', 'esaa' );
	} elseif ( mb_strlen( $values['message'] ) > 5000 ) {
		$errors['message'] = __( 'Your message must be 5000 characters or fewer.', 'esaa' );
	}

	if ( ! $errors ) {
		$email   = sanitize_email( $values['email'] );
		$subject = $values['subject'] ? $values['subject'] : __( 'New message from the website', 'esaa' );
		$body    = sprintf(
			/* translators: 1: name, 2: email address, 3: subject, 4: message, 5: site address. */
			__( "Name: %1\$s\nEmail: %2\$s\nSubject: %3\$s\n\n%4\$s\n\n--\nSent from the Contact Us form on %5\$s", 'esaa' ),
			$values['name'],
			$email,
			$subject,
			$values['message'],
			home_url( '/' )
		);
		$reply   = str_replace( array( '"', '<', '>', ',' ), '', $values['name'] ) . ' <' . $email . '>';

		if ( wp_mail( esaa_contact_recipient(), '[ESAA website] ' . $subject, $body, array( 'Reply-To: ' . $reply ) ) ) {
			wp_safe_redirect( esaa_contact_sent_url() );
			exit;
		}

		$public         = esaa_setting( 'contact_email' );
		$errors['form'] = $public
			/* translators: %s: ESAA's public email address. */
			? sprintf( __( 'Sorry, your message could not be sent. Please email us at %s instead.', 'esaa' ), $public )
			: __( 'Sorry, your message could not be sent. Please try again later.', 'esaa' );
	}

	esaa_contact_form_state(
		array(
			'values' => $values,
			'errors' => $errors,
		)
	);
}
add_action( 'template_redirect', 'esaa_handle_contact_form' );
