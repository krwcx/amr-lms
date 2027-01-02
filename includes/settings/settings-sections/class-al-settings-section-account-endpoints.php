<?php
/**
 * AmrLms Settings Section for the account/checkout endpoints.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Account_Endpoints' ) ) ) {
	/**
	 * Class AmrLms Settings Section for the account/checkout endpoints.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Account_Endpoints extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->settings_page_id       = 'amrlms_lms_account';
			$this->setting_option_key     = 'amrlms_settings_account_endpoints';
			$this->setting_fieal_prefix   = 'amrlms_settings_account_endpoints';
			$this->settings_section_key   = 'settings_account_endpoints';
			$this->settings_section_label = esc_html__( 'Account Endpoints', 'amrlms' );

			$this->settings_section_description = esc_html__( 'Endpoints are appended to your page URLs to handle specific actions during the checkout process. They should be unique.', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Returns the endpoint definitions: key => [label, default slug, description].
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, array<string, string>>
		 */
		public static function get_endpoint_definitions(): array {
			return array(
				'order_pay'       => array(
					'label'   => esc_html__( 'Order pay', 'amrlms' ),
					'default' => 'order-pay',
				),
				'order_received'  => array(
					'label'   => esc_html__( 'Order received', 'amrlms' ),
					'default' => 'order-received',
				),
				'orders'          => array(
					'label'   => esc_html__( 'Orders', 'amrlms' ),
					'default' => 'orders',
				),
				'view_order'      => array(
					'label'   => esc_html__( 'View order', 'amrlms' ),
					'default' => 'view-order',
				),
				'edit_account'    => array(
					'label'   => esc_html__( 'Edit account', 'amrlms' ),
					'default' => 'edit-account',
				),
				'lost_password'   => array(
					'label'   => esc_html__( 'Lost password', 'amrlms' ),
					'default' => 'lost-password',
				),
				'customer_logout' => array(
					'label'   => esc_html__( 'Customer logout', 'amrlms' ),
					'default' => 'customer-logout',
				),
			);
		}

		/**
		 * Initialize the settings values.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			foreach ( self::get_endpoint_definitions() as $key => $definition ) {
				if ( ! isset( $this->setting_option_values[ $key ] ) || '' === $this->setting_option_values[ $key ] ) {
					$this->setting_option_values[ $key ] = $definition['default'];
				}
			}
		}

		/**
		 * Initialize the settings fields.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array();

			foreach ( self::get_endpoint_definitions() as $key => $definition ) {
				$this->setting_option_fields[ $key ] = array(
					'name'    => $key,
					'type'    => 'text',
					'class'   => '-medium',
					'label'   => $definition['label'],
					'value'   => $this->setting_option_values[ $key ],
					'default' => $definition['default'],
				);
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
		AmrLms_Settings_Section_Account_Endpoints::add_section_instance();
	}
);
