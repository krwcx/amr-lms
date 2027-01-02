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

			if ( ! isset( $this->setting_option_values['currency'] ) ) {
				$this->setting_option_values['currency'] = 'USD';
			}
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
		 * Returns the HTML list of the Amr LMS e-commerce pages.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		protected function get_pages_html(): string {
			$pages = array(
				amrlms_get_account_page_id()            => '[al_account]',
				amrlms_get_purchase_history_page_id()   => '[al_purchase_history]',
				amrlms_get_checkout_page_id()           => '[al_checkout]',
				amrlms_get_login_page_id()              => '[al_login]',
				amrlms_get_registration_page_id()       => '[al_registration]',
			);

			$html = '<table class="widefat striped" style="max-width:820px;"><thead><tr>';
			$html .= '<th>' . esc_html__( 'Page', 'amrlms' ) . '</th>';
			$html .= '<th>' . esc_html__( 'Shortcode', 'amrlms' ) . '</th>';
			$html .= '<th>' . esc_html__( 'Edit', 'amrlms' ) . '</th>';
			$html .= '</tr></thead><tbody>';

			foreach ( $pages as $page_id => $shortcode ) {
				$page_id = (int) $page_id;

				if ( $page_id <= 0 ) {
					continue;
				}

				$html .= '<tr>';
				$html .= '<td><a href="' . esc_url( (string) get_permalink( $page_id ) ) . '">' . esc_html( get_the_title( $page_id ) ) . '</a></td>';
				// The shortcode is printed with HTML entities so it is not executed by do_shortcode().
				$html .= '<td><code>' . esc_html( str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), $shortcode ) ) . '</code></td>';
				$html .= '<td><a href="' . esc_url( (string) get_edit_post_link( $page_id ) ) . '">' . esc_html__( 'Edit page', 'amrlms' ) . '</a></td>';
				$html .= '</tr>';
			}

			$html .= '</tbody></table>';

			return $html;
		}

		/**
		 * Initialize the settings fields.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array(
				'currency' => array(
					'name'      => 'currency',
					'type'      => 'select',
					'label'     => esc_html__( 'Currency', 'amrlms' ),
					'help_text' => esc_html__( 'Currency used for course and group prices, cart totals and orders.', 'amrlms' ),
					'value'     => $this->setting_option_values['currency'],
					'options'   => $this->get_currency_options(),
					'default'   => 'USD',
				),
			);

			if ( function_exists( 'amrlms_get_checkout_page_id' ) ) {
				$this->setting_option_fields['commerce_pages'] = array(
					'name'      => 'commerce_pages',
					'type'      => 'html',
					'label'     => esc_html__( 'Store pages', 'amrlms' ),
					'help_text' => esc_html__( 'The Amr LMS checkout, account, login and registration pages.', 'amrlms' ),
					'value'     => $this->get_pages_html(),
				);
			}

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Keeps the read-only page list out of the saved option.
		 *
		 * @since 5.5.0
		 *
		 * @param array  $value                Setting field values.
		 * @param array  $oal_value            Old setting field values.
		 * @param string $settings_section_key Settings section key.
		 * @param string $settings_screen_id   Settings screen ID.
		 *
		 * @return array
		 */
		public function filter_section_save_fields( $value, $oal_value, $settings_section_key, $settings_screen_id ) {
			if ( $settings_section_key === $this->settings_section_key && is_array( $value ) ) {
				unset( $value['commerce_pages'] );
			}

			return $value;
		}
	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Payments_General::add_section_instance();
	}
);
