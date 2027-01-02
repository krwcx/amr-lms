<?php
/**
 * Functions for handling the Settings Emails notifications
 *
 * @since 3.6.0
 * @package AmrLms
 */

use AmrLms\Core\Models\Invoice;
use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send the course/group purchase success email
 *
 * @since 3.6.0
 *
 * @param int $user_id User ID.
 * @param int $post_id Course/Group post ID.
 *
 * @return void
 */
function amrlms_send_purchase_success_email( int $user_id = 0, int $post_id = 0 ): void {
	if ( empty( $user_id ) ) {
		return;
	}

	$user = get_user_by( 'id', $user_id );
	if (
		! is_object( $user ) ||
		! is_a( $user, 'WP_User' )
	) {
		return;
	}

	if ( empty( $post_id ) ) {
		return;
	}

	$post = get_post( $post_id );
	if (
		! is_object( $post ) ||
		! is_a( $post, 'WP_Post' )
	) {
		return;
	}

	if ( ! in_array( $post->post_type, amrlms_get_post_type_slug( array( 'course', 'group' ) ), true ) ) {
		return;
	}

	$placeholders = array(
		'{user_login}'   => $user->user_login,
		'{first_name}'   => $user->user_firstname,
		'{last_name}'    => $user->user_lastname,
		'{display_name}' => $user->display_name,
		'{user_email}'   => $user->user_email,

		'{post_title}'   => get_the_title( $post->ID ),
		'{post_url}'     => get_permalink( $post->ID ),

		'{site_title}'   => wp_specialchars_decode( strval( get_option( 'blogname' ) ), ENT_QUOTES ),
		'{site_url}'     => wp_parse_url( home_url(), PHP_URL_HOST ),
	);

	/**
	 * Filters purchase email placeholders.
	 *
	 * @param array $placeholders Array of email placeholders and values.
	 * @param int   $user_id      User ID.
	 * @param int   $post_id      Post ID.
	 */
	$placeholders = apply_filters( 'amrlms_purchase_email_placeholders', $placeholders, $user_id, $post_id );

	if ( in_array( $post->post_type, amrlms_get_post_type_slug( array( 'course' ) ), true ) ) {
		$email_setting = AmrLms_Settings_Section_Emails_Course_Purchase_Success::get_section_settings_all();
	} elseif ( in_array( $post->post_type, amrlms_get_post_type_slug( array( 'group' ) ), true ) ) {
		$email_setting = AmrLms_Settings_Section_Emails_Group_Purchase_Success::get_section_settings_all();
	} else {
		return;
	}

	if ( 'on' === $email_setting['enabled'] ) {

		/**
		 * Filters purchase email subject.
		 *
		 * @param string $email_subject Email subject text.
		 * @param int    $user_id       User ID.
		 * @param int    $post_id       Post ID.
		 */
		$email_setting['subject'] = apply_filters( 'amrlms_purchase_email_subject', $email_setting['subject'], $user_id, $post_id );
		if ( ! empty( $email_setting['subject'] ) ) {
			$email_setting['subject'] = amrlms_emails_parse_placeholders( $email_setting['subject'], $placeholders );
		}

		/**
		 * Filters purchase email message.
		 *
		 * @param string $email_message Email message text.
		 * @param int    $user_id       User ID.
		 * @param int    $post_id       Post ID.
		 */
		$email_setting['message'] = apply_filters( 'amrlms_purchase_email_message', $email_setting['message'], $user_id, $post_id );
		if ( ! empty( $email_setting['message'] ) ) {
			$email_setting['message'] = amrlms_emails_parse_placeholders( $email_setting['message'], $placeholders );
		}

		if ( ( ! empty( $email_setting['subject'] ) ) && ( ! empty( $email_setting['message'] ) ) ) {
			amrlms_emails_send( $user->user_email, $email_setting );
		}
	}
}

/**
 * Parses the email subject and message to replace email placeholders
 *
 * @since 3.6.0
 *
 * @param string $content      Email content to parse for placeholders.
 * @param array  $placeholders Array of placeholder token/values.
 *
 * @return string Email content.
 */
function amrlms_emails_parse_placeholders( string $content = '', array $placeholders = array() ): string {
	if ( ! empty( $content ) && ! empty( $placeholders ) ) {
		$content = str_replace(
			array_keys( $placeholders ),
			array_values( $placeholders ),
			$content
		);
	}

	return do_shortcode( $content );
}

/**
 * Filters the 'From name' used in the email notification.
 *
 * @since 3.6.0
 *
 * @param string $from_name Email from name used by WordPress.
 *
 * @return string From: name sent in the email notification.
 */
function amrlms_emails_from_name( string $from_name = '' ): string {
	$amrlms_from_name = AmrLms_Settings_Section::get_section_setting(
		'AmrLms_Settings_Section_Emails_Sender_Settings',
		'from_name'
	);

	return ! empty( $amrlms_from_name )
		? sanitize_text_field( $amrlms_from_name )
		: $from_name;
}

/**
 * Filters the 'From email' used in the email notification.
 *
 * @since 3.6.0
 *
 * @param string $from_email Email from used by WordPress.
 *
 * @return string From: email sent in the email notification.
 */
function amrlms_emails_from_email( string $from_email = '' ): string {
	$amrlms_from_email = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_Emails_Sender_Settings', 'from_email' );

	return sanitize_email(
		! empty( $amrlms_from_email ) ? $amrlms_from_email : $from_email
	);
}

/**
 * Defines the "From: email" sent in the email notification.
 *
 * @since 3.6.0
 *
 * @param string $user_email  Destination email.
 * @param array  $email_args  Array of email args for 'subject', 'message', and 'content_type'.
 * @param string $headers     Additional email headers.
 * @param array  $attachments Email attachments.
 *
 * @return bool True if the email is sent.
 */
function amrlms_emails_send( string $user_email = '', array $email_args = array(), string $headers = '', array $attachments = array() ): bool {
	if ( empty( $user_email ) ) {
		return false;
	}

	$content_type_html = 'text/html' === $email_args['content_type'];

	$email_args_defaults = array(
		'subject'      => '',
		'message'      => '',
		'content_type' => '',
	);

	$email_args = wp_parse_args( $email_args, $email_args_defaults );

	if ( empty( $email_args['subject'] ) && empty( $email_args['message'] ) ) {
		return false;
	}

	if ( empty( $headers ) ) {
		$headers = 'Content-Type: ' . $email_args['content_type'] . ' charset=' . get_option( 'blog_charset' ) . ';';
	}

	if ( $content_type_html ) {
		$email_args['message'] = wpautop( stripcslashes( $email_args['message'] ) );

		add_filter(
			'wp_mail_content_type',
			function() {
				return 'text/html';
			}
		);
	}

	add_filter( 'wp_mail_from', 'amrlms_emails_from_email' );
	add_filter( 'wp_mail_from_name', 'amrlms_emails_from_name' );

	$mail_ret = wp_mail( $user_email, $email_args['subject'], $email_args['message'], $headers, $attachments );

	remove_filter( 'wp_mail_from', 'amrlms_emails_from_email' );
	remove_filter( 'wp_mail_from_name', 'amrlms_emails_from_name' );

	if ( $content_type_html ) {
		remove_filter(
			'wp_mail_content_type',
			function() {
				return 'text/html';
			}
		);
	}

	return $mail_ret;
}

// Sends a purchase invoice email.
add_action(
	'amrlms_transaction_created',
	function ( int $transaction_id ): void {
		$transaction = Transaction::find( $transaction_id );

		if ( ! $transaction instanceof Transaction ) {
			return;
		}

		/**
		 * Filters whether transaction emails (invoice, purchase success) are sent
		 * when a transaction is created.
		 *
		 * Used by the WooCommerce order migration to import orders without
		 * emailing customers about historical purchases.
		 *
		 * @since 5.5.0
		 *
		 * @param bool        $send        True to send the emails.
		 * @param Transaction $transaction Transaction model.
		 */
		if ( ! apply_filters( 'amrlms_transaction_created_send_emails', true, $transaction ) ) {
			return;
		}

		$invoice = Invoice::create_from_transaction( $transaction );

		$invoice->send_email();
	}
);

// Sends a purchase success email.
add_action(
	'amrlms_transaction_created',
	function ( int $transaction_id ): void {
		$transaction = Transaction::find( $transaction_id );

		if ( ! $transaction ) {
			return;
		}

		/** This filter is documented in includes/payments/al-emails-functions.php */
		if ( ! apply_filters( 'amrlms_transaction_created_send_emails', true, $transaction ) ) {
			return;
		}

		$product = $transaction->get_product();

		if ( ! $product ) {
			return;
		}

		amrlms_send_purchase_success_email( $transaction->get_user()->ID, $product->get_id() );
	}
);
