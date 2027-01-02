<?php
/**
 * AmrLms Settings Section for login and registration options.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Account_Login' ) ) ) {
	/**
	 * Class AmrLms Settings Section for login and registration options.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Account_Login extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->settings_page_id       = 'amrlms_lms_account';
			$this->setting_option_key     = 'amrlms_settings_account_login';
			$this->setting_fieal_prefix   = 'amrlms_settings_account_login';
			$this->settings_section_key   = 'settings_account_login';
			$this->settings_section_label = esc_html__( 'Login / Registration', 'amrlms' );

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
				'registration_policies'         => '',
				'create_account_on_account_page' => 'on',
				'use_my_account_for_login'      => 'on',
				'quiz_taxonomy'                 => '',
				'quiz_terms'                    => '',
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
		 * Returns the quiz taxonomies available for the personality tests tab.
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, string>
		 */
		protected function get_quiz_taxonomy_options(): array {
			$options = array(
				'' => esc_html__( 'All quiz attempts (no filtering)', 'amrlms' ),
			);

			if ( ! function_exists( 'amrlms_get_post_type_slug' ) ) {
				return $options;
			}

			$quiz_post_type = amrlms_get_post_type_slug( 'quiz' );

			if ( empty( $quiz_post_type ) ) {
				return $options;
			}

			foreach ( (array) get_object_taxonomies( $quiz_post_type, 'objects' ) as $taxonomy ) {
				if ( $taxonomy instanceof WP_Taxonomy ) {
					$options[ $taxonomy->name ] = $taxonomy->labels->singular_name . ' (' . $taxonomy->name . ')';
				}
			}

			return $options;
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
				'create_account_on_account_page' => $this->switch_field(
					'create_account_on_account_page',
					esc_html__( 'Account creation on "My Account" page', 'amrlms' ),
					esc_html__( 'Show the registration form next to the login form for visitors on the account page.', 'amrlms' )
				),
				'use_my_account_for_login'       => $this->switch_field(
					'use_my_account_for_login',
					esc_html__( 'Use My Account for Login & Logout URLs', 'amrlms' ),
					esc_html__( 'Replaces the WordPress/Gutenberg default login and logout URLs with the Amr LMS My Account page and its logout endpoint.', 'amrlms' )
				),
				'password_setup_link'            => array(
					'name'  => 'password_setup_link',
					'type'  => 'html',
					'label' => esc_html__( 'Account creation options', 'amrlms' ),
					'value' => '<p class="al-metabox-description">' . esc_html__( 'Send password setup link: new customers pick their password from a link emailed to them after the account is created.', 'amrlms' ) . '</p>',
				),
				'registration_policies'          => array(
					'name'              => 'registration_policies',
					'type'              => 'wpeditor',
					'label'             => esc_html__( 'Registration policies', 'amrlms' ),
					'help_text'         => esc_html__( 'Displayed below the registration form.', 'amrlms' ),
					'value'             => $this->setting_option_values['registration_policies'],
					'default'           => '',
					'editor_args'       => array(
						'textarea_name' => $this->setting_option_key . '[registration_policies]',
						'textarea_rows' => 8,
					),
				),
				'quiz_taxonomy'                  => array(
					'name'      => 'quiz_taxonomy',
					'type'      => 'select',
					'label'     => esc_html__( 'Personality tests taxonomy', 'amrlms' ),
					'help_text' => esc_html__( 'Taxonomy used to filter and label the quiz attempts shown in the "Personality tests" account tab.', 'amrlms' ),
					'value'     => $this->setting_option_values['quiz_taxonomy'],
					'default'   => '',
					'options'   => $this->get_quiz_taxonomy_options(),
				),
				'quiz_terms'                     => array(
					'name'      => 'quiz_terms',
					'type'      => 'text',
					'class'     => '-medium',
					'label'     => esc_html__( 'Personality tests terms', 'amrlms' ),
					'help_text' => esc_html__( 'Comma separated term slugs (or IDs) to show. Leave empty to show all quiz attempts.', 'amrlms' ),
					'value'     => $this->setting_option_values['quiz_terms'],
					'default'   => '',
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Keeps the read-only rows out of the saved option.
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
				unset( $value['password_setup_link'] );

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
		AmrLms_Settings_Section_Account_Login::add_section_instance();
	}
);
