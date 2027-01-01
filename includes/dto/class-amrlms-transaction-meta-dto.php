<?php
/**
 * This class provides the easy way to operate transaction meta.
 *
 * @since 4.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Transaction_Meta_DTO' ) && class_exists( 'AmrLms_DTO' ) ) {
	/**
	 * Transaction meta DTO class. Used to map the transaction metadata.
	 *
	 * @since 4.5.0
	 */
	class AmrLms_Transaction_Meta_DTO extends AmrLms_DTO {
		private const VALID_PRICE_TYPES = array( AMRLMS_PRICE_TYPE_PAYNOW, AMRLMS_PRICE_TYPE_SUBSCRIBE );

		/**
		 * Properties are being cast to the specified type on construction.
		 *
		 * @since 4.5.0
		 *
		 * @var array<string, string>
		 */
		protected $cast = array(
			'al_payment_processor' => 'string',
			'is_test_mode'         => 'bool',
			'price_type'           => 'string',
			'pricing_info'         => AmrLms_Pricing_DTO::class,
			'gateway_transaction'  => AmrLms_Transaction_Gateway_Transaction_DTO::class,
			'has_trial'            => 'bool',
			'has_free_trial'       => 'bool',
		);

		/**
		 * Payment gateway name.
		 *
		 * @since 4.5.0
		 *
		 * @var string
		 */
		public $al_payment_processor = '';

		/**
		 * Whether the transaction was made in test mode or not.
		 *
		 * @since 4.19.0
		 *
		 * @var bool
		 */
		public $is_test_mode = false;

		/**
		 * Type. Valid values are AMRLMS_PRICE_TYPE_PAYNOW and AMRLMS_PRICE_TYPE_SUBSCRIBE.
		 *
		 * @since 4.5.0
		 *
		 * @var string
		 */
		public $price_type = '';

		/**
		 * Pricing DTO.
		 *
		 * @since 4.5.0
		 *
		 * @var AmrLms_Pricing_DTO
		 */
		public $pricing_info;

		/**
		 * Gateway transaction DTO.
		 *
		 * @since 4.5.0
		 *
		 * @var AmrLms_Transaction_Gateway_Transaction_DTO
		 */
		public $gateway_transaction;

		/**
		 * If it has a trial or not.
		 *
		 * @since 4.5.0
		 *
		 * @var bool
		 */
		public $has_trial = false;

		/**
		 * If it has a free trial or not.
		 *
		 * @since 4.5.0
		 *
		 * @var bool
		 */
		public $has_free_trial = false;

		/**
		 * Validates properties on construction based on validators.
		 * Key is a property name, value is an array of validator objects.
		 *
		 * @since 4.5.0
		 *
		 * @return array<string,mixed>
		 */
		protected function get_validators(): array {
			$validators = parent::get_validators();

			if ( ! empty( $this->al_payment_processor ) ) {
				$validators['al_payment_processor'] = array(
					new AmrLms_DTO_Property_Validator_Possible_Values(
						array( 'paypal', 'stripe', 'razorpay' )
					),
				);
			}

			if ( ! empty( $this->price_type ) ) {
				$validators['price_type'] = array(
					new AmrLms_DTO_Property_Validator_Possible_Values( self::VALID_PRICE_TYPES ),
				);
			}

			return $validators;
		}
	}
}
