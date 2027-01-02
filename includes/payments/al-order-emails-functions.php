<?php
/**
 * Amr LMS order emails.
 *
 * Sends the customer order confirmation email when an order is paid and the
 * admin new order notification when an order is placed.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amrlms_get_order_email_placeholders' ) ) {
	/**
	 * Returns the placeholders available in order emails.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return array<string, string>
	 */
	function amrlms_get_order_email_placeholders( int $order_id ): array {
		$transaction = Transaction::find( $order_id );
		$user        = $transaction instanceof Transaction ? $transaction->get_user() : null;

		$items_html = '';

		foreach ( amrlms_get_order_items( $order_id ) as $item ) {
			$items_html .= sprintf(
				'<li>%1$s — %2$s</li>',
				esc_html( (string) $item['title'] ),
				wp_strip_all_tags( amrlms_get_price_formatted( (float) $item['discounted'] ) )
			);
		}

		if ( '' !== $items_html ) {
			$items_html = '<ul>' . $items_html . '</ul>';
		}

		$gateway = amrlms_get_order_gateway( $order_id );
		$method  = $gateway ? $gateway->get_title() : (string) get_post_meta( $order_id, '_amrlms_payment_method_title', true );

		$placeholders = array(
			'{order_id}'             => (string) $order_id,
			'{order_total}'          => wp_strip_all_tags( amrlms_get_price_formatted( amrlms_get_order_total( $order_id ) ) ),
			'{order_items}'          => $items_html,
			'{order_url}'            => amrlms_get_order_url( $order_id ),
			'{order_date}'           => (string) get_the_date( '', $order_id ),
			'{payment_method}'       => $method,
			'{customer_id}'          => $user instanceof WP_User ? (string) $user->ID : '',
			'{customer_name}'        => $user instanceof WP_User ? $user->display_name : '',
			'{customer_first_name}'  => $user instanceof WP_User ? $user->first_name : '',
			'{customer_last_name}'   => $user instanceof WP_User ? $user->last_name : '',
			'{customer_email}'       => $user instanceof WP_User ? $user->user_email : '',
			'{site_title}'           => wp_specialchars_decode( (string) get_option( 'blogname' ), ENT_QUOTES ),
			'{site_url}'             => (string) wp_parse_url( home_url(), PHP_URL_HOST ),
		);

		/**
		 * Filters the placeholders of the Amr LMS order emails.
		 *
		 * @since 5.5.0
		 *
		 * @param array<string, string> $placeholders Placeholders and values.
		 * @param int                   $order_id     Order ID.
		 */
		return (array) apply_filters( 'amrlms_order_email_placeholders', $placeholders, $order_id );
	}
}

if ( ! function_exists( 'amrlms_send_order_email' ) ) {
	/**
	 * Sends an order email.
	 *
	 * @since 5.5.0
	 *
	 * @param int    $order_id Order ID.
	 * @param string $type     Email type: `customer` (order confirmation) or `admin` (new order).
	 *
	 * @return bool True when the email was sent.
	 */
	function amrlms_send_order_email( int $order_id, string $type = 'customer' ): bool {
		if ( $order_id <= 0 || ! get_post( $order_id ) ) {
			return false;
		}

		if ( 'admin' === $type ) {
			if ( ! class_exists( 'AmrLms_Settings_Section_Emails_New_Order' ) ) {
				return false;
			}

			$settings   = AmrLms_Settings_Section_Emails_New_Order::get_section_settings_all();
			$recipients = array( (string) get_option( 'admin_email' ) );
		} else {
			if ( ! class_exists( 'AmrLms_Settings_Section_Emails_Order_Confirmation' ) ) {
				return false;
			}

			$settings   = AmrLms_Settings_Section_Emails_Order_Confirmation::get_section_settings_all();
			$recipients = array();
		}

		if ( ! in_array( (string) ( $settings['enabled'] ?? '' ), array( 'on', 'yes', '1' ), true ) ) {
			return false;
		}

		$placeholders = amrlms_get_order_email_placeholders( $order_id );

		$settings['subject'] = amrlms_emails_parse_placeholders( (string) ( $settings['subject'] ?? '' ), $placeholders );
		$settings['message'] = amrlms_emails_parse_placeholders( (string) ( $settings['message'] ?? '' ), $placeholders );

		if ( '' === $settings['subject'] || '' === $settings['message'] ) {
			return false;
		}

		if ( 'admin' === $type ) {
			/**
			 * Filters the recipients of the new order admin email.
			 *
			 * @since 5.5.0
			 *
			 * @param string[] $recipients Email addresses.
			 * @param int      $order_id   Order ID.
			 */
			$recipients = (array) apply_filters( 'amrlms_new_order_email_recipients', $recipients, $order_id );
		} else {
			$transaction = Transaction::find( $order_id );
			$user        = $transaction instanceof Transaction ? $transaction->get_user() : null;

			if ( $user instanceof WP_User && is_email( $user->user_email ) ) {
				$recipients[] = $user->user_email;
			}

			/** This filter is documented in includes/payments/al-order-emails-functions.php */
			$recipients = (array) apply_filters( 'amrlms_order_confirmation_email_recipients', $recipients, $order_id );
		}

		$sent = false;

		foreach ( array_unique( array_filter( $recipients ) ) as $recipient ) {
			if ( ! is_email( $recipient ) ) {
				continue;
			}

			if ( amrlms_emails_send( $recipient, $settings ) ) {
				$sent = true;
			}
		}

		if ( $sent ) {
			/**
			 * Fires after an order email was sent.
			 *
			 * @since 5.5.0
			 *
			 * @param int    $order_id Order ID.
			 * @param string $type     Email type.
			 */
			do_action( 'amrlms_order_email_sent', $order_id, $type );
		}

		return $sent;
	}
}

// Customer order confirmation once the order is paid.
add_action(
	'amrlms_order_completed',
	function ( int $order_id ): void {
		amrlms_send_order_email( $order_id, 'customer' );
	},
	10,
	1
);

// Admin new order notification.
add_action(
	'amrlms_order_created',
	function ( int $order_id ): void {
		amrlms_send_order_email( $order_id, 'admin' );
	},
	10,
	1
);
