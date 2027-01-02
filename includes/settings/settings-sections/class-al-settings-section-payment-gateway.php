<?php
/**
 * AmrLms Settings Section for a payment gateway.
 *
 * One section instance is created per registered payment gateway. The section
 * option key is the gateway option name (`amrlms_payment_gateway_{id}`), so the
 * settings saved here are exactly what `AmrLms_Payment_Gateway::get_setting()`
 * reads.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Payment_Gateway' ) ) ) {
	/**
	 * Class AmrLms Settings Section for a payment gateway.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Payment_Gateway extends AmrLms_Settings_Section {
		/**
		 * Gateway the section is being created for.
		 *
		 * The section base constructor takes no arguments, so the gateway is
		 * handed over through this property while the instance is created.
		 *
		 * @since 5.5.0
		 *
		 * @var AmrLms_Payment_Gateway|null
		 */
		private static $next_gateway = null;

		/**
		 * Payment gateway the section belongs to.
		 *
		 * @since 5.5.0
		 *
		 * @var AmrLms_Payment_Gateway|null
		 */
		protected $gateway = null;

		/**
		 * Creates and registers a section for a payment gateway.
		 *
		 * @since 5.5.0
		 *
		 * @param AmrLms_Payment_Gateway $gateway Payment gateway instance.
		 *
		 * @return void
		 */
		public static function register_gateway( AmrLms_Payment_Gateway $gateway ): void {
			$key = 'payment_gateway_' . $gateway->get_id();

			if ( isset( self::$_instances[ $key ] ) ) {
				return;
			}

			self::$next_gateway        = $gateway;
			self::$_instances[ $key ]  = new self();
			self::$next_gateway        = null;
		}

		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->gateway = self::$next_gateway;

			if ( ! $this->gateway instanceof AmrLms_Payment_Gateway ) {
				return;
			}

			$this->settings_page_id             = 'amrlms_lms_payments';
			$this->setting_option_key           = $this->gateway->get_option_name();
			$this->setting_fieal_prefix         = $this->setting_option_key;
			$this->settings_section_key         = 'payment_gateway_' . $this->gateway->get_id();
			$this->settings_section_label       = $this->gateway->get_title();
			$this->settings_section_description = $this->gateway->get_description();

			parent::__construct();
		}

		/**
		 * Initialize the settings values.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			foreach ( $this->get_gateway_fields() as $field_key => $field ) {
				if ( ! isset( $this->setting_option_values[ $field_key ] ) ) {
					$this->setting_option_values[ $field_key ] = $field['default'] ?? '';
				}
			}
		}

		/**
		 * Returns the raw gateway settings field definitions.
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, array<string, mixed>>
		 */
		private function get_gateway_fields(): array {
			if ( ! $this->gateway instanceof AmrLms_Payment_Gateway ) {
				return array();
			}

			$fields = $this->gateway->get_settings_fields();

			/**
			 * Filters the settings fields of a payment gateway.
			 *
			 * @since 5.5.0
			 *
			 * @param array<string, array<string, mixed>> $fields  Field definitions.
			 * @param AmrLms_Payment_Gateway              $gateway Gateway instance.
			 */
			return (array) apply_filters( 'amrlms_payment_gateway_settings_fields', $fields, $this->gateway );
		}

		/**
		 * Initialize the settings fields.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array();

			foreach ( $this->get_gateway_fields() as $field_key => $field ) {
				$type  = (string) ( $field['type'] ?? 'text' );
				$label = (string) ( $field['label'] ?? $field_key );
				$value = $this->setting_option_values[ $field_key ] ?? ( $field['default'] ?? '' );

				if ( 'checkbox' === $type ) {
					$enabled = in_array( $value, array( true, 1, '1', 'yes', 'on' ), true );

					$this->setting_option_fields[ $field_key ] = array(
						'name'      => $field_key,
						'type'      => 'checkbox-switch',
						'label'     => $label,
						'help_text' => (string) ( $field['help_text'] ?? '' ),
						'value'     => $enabled ? 'yes' : '',
						'options'   => array(
							''    => '',
							'yes' => $label,
						),
					);

					continue;
				}

				$supported = array( 'text', 'textarea', 'number', 'email', 'url', 'password', 'select', 'radio' );

				if ( ! in_array( $type, $supported, true ) ) {
					$type = 'text';
				}

				$setting_field = array(
					'name'      => $field_key,
					'type'      => $type,
					'label'     => $label,
					'help_text' => (string) ( $field['help_text'] ?? '' ),
					'value'     => $value,
				);

				if ( isset( $field['placeholder'] ) ) {
					$setting_field['placeholder'] = (string) $field['placeholder'];
				}

				if ( isset( $field['options'] ) && in_array( $type, array( 'select', 'radio' ), true ) ) {
					$setting_field['options'] = (array) $field['options'];
				}

				if ( 'textarea' === $type ) {
					$setting_field['attrs'] = array( 'rows' => '6' );
				}

				$this->setting_option_fields[ $field_key ] = $setting_field;
			}

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}
	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		if ( ! function_exists( 'amrlms_payment_gateways' ) ) {
			return;
		}

		foreach ( amrlms_payment_gateways() as $gateway ) {
			if ( $gateway instanceof AmrLms_Payment_Gateway ) {
				AmrLms_Settings_Section_Payment_Gateway::register_gateway( $gateway );
			}
		}
	}
);
