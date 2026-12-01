<?php
/**
 * Contact page form.
 * - Emails each enquiry to the address set in Appearance -> Customize -> Simpliigence Settings.
 * - Also saves every enquiry under "Enquiries" in wp-admin, so nothing is lost if email delivery fails.
 * - Spam protection: nonce, hidden honeypot field and a minimum fill time. No third-party scripts.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'simpliigence_enquiry', array(
		'labels'          => array(
			'name'          => 'Enquiries',
			'singular_name' => 'Enquiry',
			'menu_name'     => 'Enquiries',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 25,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

add_action( 'admin_post_nopriv_simpliigence_contact', 'simpliigence_handle_contact' );
add_action( 'admin_post_simpliigence_contact', 'simpliigence_handle_contact' );

function simpliigence_handle_contact() {
	$back = simpliigence_page_url( 'contact' );
	if ( ! empty( $_POST['_back'] ) ) {
		$back = wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['_back'] ) ), $back );
	}
	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'form', $code, $back ) . '#contact-form' );
		exit;
	};

	if ( ! isset( $_POST['simpliigence_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['simpliigence_nonce'] ) ), 'simpliigence_contact' ) ) {
		$fail( 'error' );
	}
	// Bots fill the hidden field or submit within a couple of seconds: pretend success, send nothing.
	$ts = isset( $_POST['_ts'] ) ? (int) $_POST['_ts'] : 0;
	if ( ! empty( $_POST['website'] ) || ( $ts && time() - $ts < 3 ) ) {
		wp_safe_redirect( add_query_arg( 'form', 'sent', $back ) . '#contact-form' );
		exit;
	}

	$f = array();
	foreach ( array( 'name', 'company', 'email', 'phone', 'topic' ) as $k ) {
		$f[ $k ] = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	}
	$f['message'] = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$f['email']   = sanitize_email( $f['email'] );

	if ( '' === $f['name'] || ! is_email( $f['email'] ) || '' === $f['message'] || '' === $f['topic'] || strlen( $f['topic'] ) > 120 || strlen( $f['name'] ) > 200 || strlen( $f['message'] ) > 10000 ) {
		$fail( 'invalid' );
	}

	$body = "Name: {$f['name']}\nCompany: " . ( $f['company'] ? $f['company'] : '-' ) . "\nWork email: {$f['email']}\nPhone: " . ( $f['phone'] ? $f['phone'] : '-' ) . "\nWhat can we help with?: {$f['topic']}\n\nMessage:\n{$f['message']}\n";
	$subject = 'Website enquiry: ' . $f['topic'] . ' — ' . $f['name'] . ( $f['company'] ? ' (' . $f['company'] . ')' : '' );

	wp_insert_post( array(
		'post_type'    => 'simpliigence_enquiry',
		'post_status'  => 'private',
		'post_title'   => $subject,
		'post_content' => $body,
	) );

	$to   = get_theme_mod( 'simpliigence_form_to', 'finance_ops@simpliigencesolutions.com' );
	$sent = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>' ) );

	// The enquiry is saved either way; a mail failure is logged for the site admin, not shown to the visitor.
	if ( ! $sent ) {
		error_log( 'Simpliigence contact form: wp_mail() failed. The enquiry was saved under Enquiries.' );
	}
	wp_safe_redirect( add_query_arg( 'form', 'sent', $back ) . '#contact-form' );
	exit;
}

/** Message shown above the form after a submission. */
function simpliigence_contact_notice() {
	$state = isset( $_GET['form'] ) ? sanitize_key( $_GET['form'] ) : '';
	if ( 'sent' === $state ) {
		echo '<p class="form__status is-visible is-success" role="status">Thank you. We\'ll get back to you within one business day.</p>';
	} elseif ( 'invalid' === $state || 'error' === $state ) {
		echo '<p class="form__status is-visible is-error" role="alert">Your message could not be sent. Please try again, or email <a href="mailto:finance_ops@simpliigencesolutions.com">finance_ops@simpliigencesolutions.com</a>.</p>';
	}
}
