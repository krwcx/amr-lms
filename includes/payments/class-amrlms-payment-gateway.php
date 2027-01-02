<?php
/**
 * Amr LMS payment gateway API.
 *
 * Payment methods are added by registering an instance of AmrLms_Payment_Gateway,
 * either through the `amrlms_payment_gateways` filter or `amrlms_register_payment_gateway()`.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Payment_Gateway' ) ) {
	/**
	 * Base payment gateway.
	 *
	 * A gateway receives a pending order (parent transaction) from the checkout and is
	 * responsible for collecting the payment. It can either complete the order right away
	 * (offline payment) or send the customer to the payment provider and confirm the order
	 * later (webhook / return URL) using `complete_payment()`.
	 *
	 * @since 5.5.0
	 */
	abstract class AmrLms_Payment_Gateway {
		/**
		 * Gateway ID.
		 *
		 * @var string
		 */
		protected $id = '';

		/**
		 * Gateway title shown to the customer.
		 *
		 * @var string
		 */
		protected $title = '';

		/**
		 * Gateway description shown at the checkout.
		 *
		 * @var string
		 */
		protected $description = '';

		/**
		 * Gateway settings option name.
		 *
		 * @var string
		 */
		protected $option_name = '';

		/**
		 * Whether the gateway is enabled by default.
		 *
		 * @var bool
		 */
		protected $enabled_by_default = true;

		/**
		 * Constructor.
		 *
		 * @since 5.5.0
		 */
		public function __construct() {
			$this->option_name = 'amrlms_payment_gateway_' . $this->get_id();
		}

		/**
		 * Returns the gateway ID.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		public function get_id(): string {
			return (string) $this->id;
		}

		/**
		 * Returns the option name the gateway settings are stored in.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		public function get_option_name(): string {
			return (string) $this->option_name;
		}

		/**
		 * Returns the gateway title.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		public function get_title(): string {
			/**
			 * Filters the payment gateway title.
			 *
			 * @since 5.5.0
			 *
			 * @param string $title   Gateway title.
			 * @param string $gateway Gateway ID.
			 */
			return (string) apply_filters( 'amrlms_payment_gateway_title', $this->title, $this->get_id() );
		}

		/**
		 * Returns the gateway description.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		public function get_description(): string {
			return (string) $this->description;
		}

		/**
		 * Returns the gateway settings fields.
		 *
		 * Field definition: `key => [ 'label' => string, 'type' => text|textarea|checkbox|number, 'default' => mixed ]`.
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, array<string, mixed>>
		 */
		public function get_settings_fields(): array {
			return array();
		}

		/**
		 * Returns all gateway settings.
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, mixed>
		 */
		public function get_settings(): array {
			$settings = get_option( $this->option_name, array() );

			return is_array( $settings ) ? $settings : array();
		}

		/**
		 * Returns a gateway setting.
		 *
		 * @since 5.5.0
		 *
		 * @param string $key     Setting key.
		 * @param mixed  $default Default value.
		 *
		 * @return mixed
		 */
		public function get_setting( string $key, $default = '' ) {
			$settings = $this->get_settings();

			if ( isset( $settings[ $key ] ) ) {
				return $settings[ $key ];
			}

			$fields = $this->get_settings_fields();

			if ( isset( $fields[ $key ]['default'] ) ) {
				return $fields[ $key ]['default'];
			}

			return $default;
		}

		/**
		 * Whether the gateway is enabled.
		 *
		 * @since 5.5.0
		 *
		 * @return bool
		 */
		public function is_enabled(): bool {
			$enabled = $this->get_setting( 'enabled', $this->enabled_by_default ? 'yes' : '' );

			return in_array( $enabled, array( true, 1, '1', 'yes', 'on' ), true );
		}

		/**
		 * Whether the gateway is in test mode.
		 *
		 * @since 5.5.0
		 *
		 * @return bool
		 */
		public function is_test_mode(): bool {
			$test_mode = $this->get_setting( 'test_mode', '' );

			return in_array( $test_mode, array( true, 1, '1', 'yes', 'on' ), true );
		}

		/**
		 * Processes the payment for a pending order.
		 *
		 * Return an array with:
		 * - `result`   (string) `success` (order paid), `pending` (awaiting payment), `redirect` (send the customer to `redirect`).
		 * - `redirect` (string) Optional URL to send the customer to.
		 * - `message`  (string) Optional message shown to the customer.
		 *
		 * @since 5.5.0
		 *
		 * @param Transaction $order Order (parent transaction).
		 *
		 * @return array<string, mixed>|WP_Error
		 */
		abstract public function process_payment( Transaction $order );

		/**
		 * Marks an order as paid. Used by gateways once the payment is confirmed.
		 *
		 * @since 5.5.0
		 *
		 * @param int    $order_id               Order (parent transaction) ID.
		 * @param string $gateway_transaction_id Gateway transaction ID.
		 *
		 * @return bool
		 */
		public function complete_payment( int $order_id, string $gateway_transaction_id = '' ): bool {
			/**
			 * Fires when a gateway confirms the payment of an order.
			 *
			 * @since 5.5.0
			 *
			 * @param int                        $order_id               Order ID.
			 * @param string                     $gateway_transaction_id Gateway transaction ID.
			 * @param AmrLms_Payment_Gateway     $gateway                Gateway instance.
			 */
			do_action( 'amrlms_payment_gateway_complete_payment', $order_id, $gateway_transaction_id, $this );

			if ( ! function_exists( 'amrlms_complete_order' ) ) {
				return false;
			}

			return amrlms_complete_order( $order_id, $gateway_transaction_id );
		}

		/**
		 * Returns the URL the customer is sent to after a successful payment.
		 *
		 * @since 5.5.0
		 *
		 * @param int $order_id Order ID.
		 *
		 * @return string
		 */
		public function get_success_url( int $order_id ): string {
			if ( function_exists( 'amrlms_get_order_url' ) ) {
				return amrlms_get_order_url( $order_id );
			}

			return home_url( '/' );
		}

		/**
		 * Returns the URL the customer is sent to when the payment is cancelled.
		 *
		 * @since 5.5.0
		 *
		 * @param int $order_id Order ID.
		 *
		 * @return string
		 */
		public function get_cancel_url( int $order_id ): string {
			if ( function_exists( 'amrlms_get_cart_url' ) ) {
				return amrlms_get_cart_url();
			}

			return home_url( '/' );
		}
	}
}

if ( ! function_exists( 'amrlms_register_payment_gateway' ) ) {
	/**
	 * Registers a payment gateway.
	 *
	 * @since 5.5.0
	 *
	 * @param AmrLms_Payment_Gateway|string $gateway Gateway instance or class name.
	 *
	 * @return void
	 */
	function amrlms_register_payment_gateway( $gateway ): void {
		global $amrlms_payment_gateways;

		if ( ! is_array( $amrlms_payment_gateways ) ) {
			$amrlms_payment_gateways = array();
		}

		if ( is_string( $gateway ) && class_exists( $gateway ) ) {
			$gateway = new $gateway();
		}

		if ( $gateway instanceof AmrLms_Payment_Gateway ) {
			$amrlms_payment_gateways[ $gateway->get_id() ] = $gateway;
		}
	}
}

if ( ! function_exists( 'amrlms_payment_gateways' ) ) {
	/**
	 * Returns all registered payment gateways.
	 *
	 * @since 5.5.0
	 *
	 * @return array<string, AmrLms_Payment_Gateway>
	 */
	function amrlms_payment_gateways(): array {
		global $amrlms_payment_gateways;

		$gateways = is_array( $amrlms_payment_gateways ) ? $amrlms_payment_gateways : array();

		/**
		 * Filters the registered Amr LMS payment gateways.
		 *
		 * @since 5.5.0
		 *
		 * @param array<string, AmrLms_Payment_Gateway> $gateways Gateway instances keyed by gateway ID.
		 */
		$gateways = (array) apply_filters( 'amrlms_payment_gateways', $gateways );

		$normalized = array();

		foreach ( $gateways as $gateway ) {
			if ( is_string( $gateway ) && class_exists( $gateway ) ) {
				$gateway = new $gateway();
			}

			if ( $gateway instanceof AmrLms_Payment_Gateway ) {
				$normalized[ $gateway->get_id() ] = $gateway;
			}
		}

		return $normalized;
	}
}

if ( ! function_exists( 'amrlms_get_payment_gateway' ) ) {
	/**
	 * Returns a payment gateway by ID.
	 *
	 * @since 5.5.0
	 *
	 * @param string $gateway_id Gateway ID.
	 *
	 * @return AmrLms_Payment_Gateway|null
	 */
	function amrlms_get_payment_gateway( string $gateway_id ): ?AmrLms_Payment_Gateway {
		$gateways = amrlms_payment_gateways();

		return $gateways[ $gateway_id ] ?? null;
	}
}

if ( ! function_exists( 'amrlms_get_active_payment_gateways' ) ) {
	/**
	 * Returns the enabled payment gateways.
	 *
	 * @since 5.5.0
	 *
	 * @return array<string, AmrLms_Payment_Gateway>
	 */
	function amrlms_get_active_payment_gateways(): array {
		return array_filter(
			amrlms_payment_gateways(),
			static function ( $gateway ) {
				return $gateway instanceof AmrLms_Payment_Gateway && $gateway->is_enabled();
			}
		);
	}
}
