<?php
/**
 * AmrLms Settings Section for the Amr LMS store pages.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Payments_Pages' ) ) ) {
	/**
	 * Class AmrLms Settings Section for the Amr LMS store pages.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Payments_Pages extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->settings_page_id       = 'amrlms_lms_payments';
			$this->setting_option_key     = 'amrlms_settings_payments_pages';
			$this->setting_fieal_prefix   = 'amrlms_settings_payments_pages';
			$this->settings_section_key   = 'settings_payments_pages';
			$this->settings_section_label = esc_html__( 'Store Pages', 'amrlms' );

			$this->settings_section_description = esc_html__( 'Choose the pages that hold the Amr LMS store content (checkout, account, login, registration and orders). Pages are not created automatically.', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the settings values.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			foreach ( array_keys( $this->get_page_definitions() ) as $key ) {
				if ( ! isset( $this->setting_option_values[ $key ] ) ) {
					$this->setting_option_values[ $key ] = 0;
				}
			}
		}

		/**
		 * Returns the store page definitions.
		 *
		 * @since 5.5.0
		 *
		 * @return array<string, array<string, string>>
		 */
		protected function get_page_definitions(): array {
			if ( function_exists( 'amrlms_get_commerce_page_definitions' ) ) {
				return amrlms_get_commerce_page_definitions();
			}

			return array();
		}

		/**
		 * Returns the selectable pages.
		 *
		 * @since 5.5.0
		 *
		 * @return array<int, string> Page ID => label.
		 */
		protected function get_page_options(): array {
			$options = array();

			$pages = get_pages(
				array(
					'post_status' => array( 'publish', 'private', 'draft' ),
					'sort_column' => 'post_title',
					'number'      => 500,
				)
			);

			foreach ( $pages as $page ) {
				$options[ (int) $page->ID ] = sprintf( '%1$s (#%2$d)', $page->post_title, (int) $page->ID );
			}

			return $options;
		}

		/**
		 * Returns the shortcodes help block.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		protected function get_shortcodes_html(): string {
			$html  = '<p>' . esc_html__( 'Place the matching shortcode inside each page:', 'amrlms' ) . '</p>';
			$html .= '<table class="widefat striped" style="max-width:640px;"><tbody>';

			foreach ( $this->get_page_definitions() as $definition ) {
				$shortcode = (string) ( $definition['shortcode'] ?? '' );

				$html .= '<tr>';
				$html .= '<td style="width:45%;">' . esc_html( (string) ( $definition['label'] ?? '' ) ) . '</td>';
				// Printed with HTML entities so do_shortcode() does not run the shortcode here.
				$html .= '<td><code>' . esc_html( str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), $shortcode ) ) . '</code></td>';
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
			$this->setting_option_fields = array();

			$page_options = array( 0 => esc_html__( '— Select a page —', 'amrlms' ) ) + $this->get_page_options();

			foreach ( $this->get_page_definitions() as $key => $definition ) {
				$value = absint( $this->setting_option_values[ $key ] ?? 0 );

				$this->setting_option_fields[ $key ] = array(
					'name'    => $key,
					'type'    => 'select',
					'label'   => (string) ( $definition['label'] ?? $key ),
					'value'   => $value,
					'options' => $page_options,
					'default' => 0,
				);
			}

			$this->setting_option_fields['shortcodes'] = array(
				'name'  => 'shortcodes',
				'type'  => 'html',
				'label' => esc_html__( 'Shortcodes', 'amrlms' ),
				'value' => $this->get_shortcodes_html(),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Keeps the read-only shortcode list out of the saved option.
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
				unset( $value['shortcodes'] );

				foreach ( array_keys( $this->get_page_definitions() ) as $key ) {
					if ( ! isset( $value[ $key ] ) ) {
						$value[ $key ] = 0;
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
		AmrLms_Settings_Section_Payments_Pages::add_section_instance();
	}
);
