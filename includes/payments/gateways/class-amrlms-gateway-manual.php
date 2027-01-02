<?php
/**
 * Manual (offline) payment gateway.
 *
 * Reference implementation of the AmrLms_Payment_Gateway API. It performs no external
 * request: the order is either completed right away or left pending for a manual
 * confirmation. Copy this class to build a real payment gateway.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Gateway_Manual' ) ) {
	/**
	 * Manual payment gateway.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Gateway_Manual extends AmrLms_Payment_Gateway {
		/**
		 * Gateway ID.
		 *
		 * @var string
		 */
		protected $id = 'manual';

		/**
		 * Gateway title.
		 *
		 * @var string
		 */
		protected $title = 'Manual payment';

		/**
		 * Gateway description.
		 *
		 * @var string
		 */
		protected $description = 'Offline payment without an external payment provider.';

		/**
		 * Whether the gateway is enabled by default.
		 *
		 * @var bool
		 */
		protected $enabled_by_default = true;

		/**
		 * Returns the gateway settings fields.
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, array<string, mixed>>
		 */
		public function get_settings_fields(): array {
			return array(
				'enabled'       => array(
					'label'   => esc_html__( 'Enable manual payments', 'amrlms' ),
					'type'    => 'checkbox',
					'default' => 'yes',
				),
				'auto_complete' => array(
					'label'   => esc_html__( 'Mark orders as paid immediately', 'amrlms' ),
					'type'    => 'checkbox',
					'default' => 'yes',
				),
				'instructions'  => array(
					'label'   => esc_html__( 'Payment instructions shown on the order page', 'amrlms' ),
					'type'    => 'textarea',
					'default' => '',
				),
			);
		}

		/**
		 * Processes the payment for a pending order.
		 *
		 * @since 5.5.0
		 *
		 * @param Transaction $order Order (parent transaction).
		 *
		 * @return array<string, mixed>|WP_Error
		 */
		public function process_payment( Transaction $order ) {
			$auto_complete = in_array( (string) $this->get_setting( 'auto_complete', 'yes' ), array( 'yes', '1', 'on', 'true' ), true );

			if ( $auto_complete ) {
				$completed = $this->complete_payment( $order->get_id() );

				if ( ! $completed ) {
					return new WP_Error(
						'amrlms_manual_payment_failed',
						esc_html__( 'The order could not be completed. Please try again.', 'amrlms' )
					);
				}

				return array(
					'result'   => 'success',
					'redirect' => $this->get_success_url( $order->get_id() ),
				);
			}

			return array(
				'result'   => 'pending',
				'redirect' => $this->get_success_url( $order->get_id() ),
				'message'  => (string) $this->get_setting( 'instructions', '' ),
			);
		}
	}
}

add_filter(
	'amrlms_payment_gateways',
	static function ( $gateways ) {
		if ( ! is_array( $gateways ) ) {
			$gateways = array();
		}

		$gateways['manual'] = new AmrLms_Gateway_Manual();

		return $gateways;
	}
);
