<?php
/**
 * AmrLms Settings Section for general payment settings.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Payments_General' ) ) ) {
	/**
	 * Class AmrLms Settings Section for general payment settings.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Payments_General extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->settings_page_id       = 'amrlms_lms_payments';
			$this->setting_option_key     = 'amrlms_settings_payments_defaults';
			$this->setting_fieal_prefix   = 'amrlms_settings_payments_defaults';
			$this->settings_section_key   = 'settings_payments_general';
			$this->settings_section_label = esc_html__( 'Payment Settings', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the settings values.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			$defaults = array(
				'currency'     => 'USD',
				'currency_pos' => 'right_space',
				'thousand_sep' => ',',
				'decimal_sep'  => '.',
				'num_decimals' => 0,
			);

			foreach ( $defaults as $key => $default ) {
				if ( ! isset( $this->setting_option_values[ $key ] ) || '' === $this->setting_option_values[ $key ] ) {
					$this->setting_option_values[ $key ] = $default;
				}
			}

			$this->setting_option_values['num_decimals'] = absint( $this->setting_option_values['num_decimals'] );
		}

		/**
		 * Returns the currency options.
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, string>
		 */
		protected function get_currency_options(): array {
			$options = array();

			if ( function_exists( 'amrlms_currency_codes_list' ) ) {
				foreach ( amrlms_currency_codes_list() as $currency ) {
					$code = (string) ( $currency['currency_code'] ?? '' );

					if ( '' === $code || isset( $options[ $code ] ) ) {
						continue;
					}

					$symbol = function_exists( 'amrlms_get_currency_symbol' ) ? amrlms_get_currency_symbol( $code ) : '';

					$options[ $code ] = '' !== $symbol ? $code . ' (' . $symbol . ')' : $code;
				}
			}

			if ( empty( $options ) ) {
				$options = array(
					'USD' => 'USD ($)',
					'EUR' => 'EUR (€)',
					'GBP' => 'GBP (£)',
					'EGP' => 'EGP',
					'SAR' => 'SAR',
					'AED' => 'AED',
				);
			}

			ksort( $options );

			return $options;
		}

		/**
		 * Initialize the settings fields.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array(
				'currency'     => array(
					'name'      => 'currency',
					'type'      => 'select',
					'label'     => esc_html__( 'Currency', 'amrlms' ),
					'help_text' => esc_html__( 'Currency used for course and group prices, cart totals and orders.', 'amrlms' ),
					'value'     => $this->setting_option_values['currency'],
					'options'   => $this->get_currency_options(),
					'default'   => 'USD',
				),
				'currency_pos' => array(
					'name'      => 'currency_pos',
					'type'      => 'select',
					'label'     => esc_html__( 'Currency position', 'amrlms' ),
					'help_text' => esc_html__( 'Position of the currency symbol relative to the price.', 'amrlms' ),
					'value'     => $this->setting_option_values['currency_pos'],
					'default'   => 'right_space',
					'options'   => array(
						'left'        => esc_html__( 'Left', 'amrlms' ),
						'right'       => esc_html__( 'Right', 'amrlms' ),
						'left_space'  => esc_html__( 'Left with space', 'amrlms' ),
						'right_space' => esc_html__( 'Right with space', 'amrlms' ),
					),
				),
				'thousand_sep' => array(
					'name'      => 'thousand_sep',
					'type'      => 'text',
					'class'     => '-small',
					'label'     => esc_html__( 'Thousand separator', 'amrlms' ),
					'value'     => $this->setting_option_values['thousand_sep'],
					'default'   => ',',
				),
				'decimal_sep'  => array(
					'name'      => 'decimal_sep',
					'type'      => 'text',
					'class'     => '-small',
					'label'     => esc_html__( 'Decimal separator', 'amrlms' ),
					'value'     => $this->setting_option_values['decimal_sep'],
					'default'   => '.',
				),
				'num_decimals' => array(
					'name'      => 'num_decimals',
					'type'      => 'number',
					'class'     => '-small',
					'label'     => esc_html__( 'Number of decimals', 'amrlms' ),
					'value'     => $this->setting_option_values['num_decimals'],
					'default'   => 0,
					'attrs'     => array(
						'min'  => '0',
						'max'  => '6',
						'step' => '1',
					),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Payments_General::add_section_instance();
	}
);
