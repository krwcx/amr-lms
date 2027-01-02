<?php
/**
 * AmrLms Settings Section for the course reviews options.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Account_Reviews' ) ) ) {
	/**
	 * Class AmrLms Settings Section for the course reviews options.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Account_Reviews extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->settings_page_id       = 'amrlms_lms_account';
			$this->setting_option_key     = 'amrlms_settings_reviews';
			$this->setting_fieal_prefix   = 'amrlms_settings_reviews';
			$this->settings_section_key   = 'settings_account_reviews';
			$this->settings_section_label = esc_html__( 'Course Reviews', 'amrlms' );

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
				'verified_owner_label' => 'on',
				'verified_owners_only' => '',
				'ajax_reviews'         => 'on',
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
				'verified_owner_label' => $this->switch_field(
					'verified_owner_label',
					esc_html__( 'Show "verified owner" label on customer reviews', 'amrlms' ),
					esc_html__( 'Course reviews written by customers who purchased the course get a "Verified owner" label.', 'amrlms' )
				),
				'verified_owners_only' => $this->switch_field(
					'verified_owners_only',
					esc_html__( 'Reviews can only be left by "verified owners"', 'amrlms' ),
					esc_html__( 'Only customers who purchased the course can submit a review.', 'amrlms' )
				),
				'ajax_reviews'         => $this->switch_field(
					'ajax_reviews',
					esc_html__( 'Submit reviews via AJAX', 'amrlms' ),
					esc_html__( 'Submits the review without reloading the page, shows the result under the review form and resets the form on success.', 'amrlms' )
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Keeps the switches as `on` / '' values on save.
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
		AmrLms_Settings_Section_Account_Reviews::add_section_instance();
	}
);
