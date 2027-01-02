<?php
/**
 * AmrLms Settings Section for checkout options.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Payments_Checkout' ) ) ) {
	/**
	 * Class AmrLms Settings Section for checkout options.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Payments_Checkout extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->settings_page_id       = 'amrlms_lms_payments';
			$this->setting_option_key     = 'amrlms_settings_payments_checkout';
			$this->setting_fieal_prefix   = 'amrlms_settings_payments_checkout';
			$this->settings_section_key   = 'settings_payments_checkout';
			$this->settings_section_label = esc_html__( 'Checkout Options', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Default option values.
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, string>
		 */
		protected function get_defaults(): array {
			return array(
				'enable_login_reminder' => 'on',
				'enable_signup'         => 'on',
				'redirect_to_cart'      => 'on',
				'auto_complete_orders'  => 'on',
				'upgrade_subscribers'   => '',
			);
		}

		/**
		 * Initialize the settings values.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			foreach ( $this->get_defaults() as $key => $default ) {
				if ( ! isset( $this->setting_option_values[ $key ] ) ) {
					$this->setting_option_values[ $key ] = $default;
				}
			}
		}

		/**
		 * Returns a checkbox switch field definition.
		 *
		 * @since 5.5.0
		 *
		 * @param string $key   Field key.
		 * @param string $label Field label.
		 * @param string $help  Help text.
		 *
		 * @return array<string, mixed>
		 */
		protected function switch_field( string $key, string $label, string $help = '' ): array {
			return array(
				'name'      => $key,
				'type'      => 'checkbox-switch',
				'label'     => $label,
				'help_text' => $help,
				'value'     => $this->setting_option_values[ $key ],
				'default'   => '',
				'options'   => array(
					'on' => '',
					''   => '',
				),
			);
		}

		/**
		 * Initialize the settings fields.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array(
				'guest_checkout'        => array(
					'name'  => 'guest_checkout',
					'type'  => 'html',
					'label' => esc_html__( 'Guest checkout', 'amrlms' ),
					'value' => '<p class="al-metabox-description">' . esc_html__( 'Guest checkout is disabled. Customers must log in or create an account before they can complete an order.', 'amrlms' ) . '</p>',
				),
				'enable_login_reminder' => $this->switch_field(
					'enable_login_reminder',
					esc_html__( 'Enable log-in during checkout', 'amrlms' ),
					esc_html__( 'Show the login form on the checkout page for visitors that are not logged in yet.', 'amrlms' )
				),
				'enable_signup'         => $this->switch_field(
					'enable_signup',
					esc_html__( 'Allow customers to create an account during checkout', 'amrlms' ),
					esc_html__( 'When disabled, only the login form is shown on the checkout page.', 'amrlms' )
				),
				'redirect_to_cart'      => $this->switch_field(
					'redirect_to_cart',
					esc_html__( 'Redirect to the cart page after successful addition', 'amrlms' ),
					esc_html__( 'Send the customer to the checkout page after a course or group is added to the cart.', 'amrlms' )
				),
				'auto_complete_orders'  => $this->switch_field(
					'auto_complete_orders',
					esc_html__( 'Auto-Complete Paid Orders', 'amrlms' ),
					esc_html__( 'Automatically set paid orders to Completed when the payment is complete.', 'amrlms' )
				),
				'upgrade_subscribers'   => $this->switch_field(
					'upgrade_subscribers',
					esc_html__( 'Upgrade Subscribers to Customers', 'amrlms' ),
					esc_html__( 'Changes the user role from Subscriber to Customer when an order is marked Completed, and logs each change to wp-content/subscriber-role-change.log.', 'amrlms' )
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Keeps the read-only notice out of the saved option.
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
				unset( $value['guest_checkout'] );

				foreach ( array_keys( $this->get_defaults() ) as $key ) {
					if ( ! isset( $value[ $key ] ) ) {
						$value[ $key ] = '';
					}
				}
			}

			return $value;
		}
	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Payments_Checkout::add_section_instance();
	}
);
