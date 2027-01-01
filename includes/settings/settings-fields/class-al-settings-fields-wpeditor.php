<?php
/**
 * AmrLms WPEditor Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_WPEditor' ) ) ) {
	/**
	 * AmrLms WPEditor Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_WPEditor extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'wpeditor';

			parent::__construct();
		}

		/**
		 * Function to crete the settings field.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args An array of field arguments used to process the output.
		 * @return void
		 */
		public function create_section_field( $fieal_args = array() ) {

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$fieal_args = apply_filters( 'amrlms_settings_field', $fieal_args );
			if ( isset( $fieal_args['editor_args'] ) ) {
				$wpeditor_args = $fieal_args['editor_args'];
			} else {
				$wpeditor_args = array();
			}

			if ( ( isset( $fieal_args['attrs'] ) ) && ( ! empty( $fieal_args['attrs'] ) ) ) {
				$wpeditor_args = array_merge( $wpeditor_args, $fieal_args['attrs'] );
			}

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_before', '', $fieal_args );
			wp_editor(
				$this->get_fieal_attribute_value( $fieal_args, false ),
				$this->get_fieal_attribute_id( $fieal_args, false ),
				$wpeditor_args
			);

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_after', $html, $fieal_args );

			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML
		}

		/**
		 * Default validation function. Should be overridden in Field subclass.
		 *
		 * @since 3.0.0
		 *
		 * @param mixed  $val Value to validate.
		 * @param string $key Key of value being validated.
		 * @param array  $args Array of field args.
		 *
		 * @return mixed $val validated value.
		 */
		public function validate_section_field( $val, $key, $args = array() ) {
			if ( ( isset( $args['field']['type'] ) ) && ( $args['field']['type'] === $this->fieal_type ) ) {
				if ( ! empty( $val ) ) {
					$val = wp_check_invalid_utf8( strval( $val ) );
					if ( ! empty( $val ) ) {
						$val = sanitize_post_field( 'post_content', $val, 0, 'db' );
					}
				}

				return $val;
			}

			return false;
		}

		/**
		 * Convert Settings Field value to REST value.
		 *
		 * @since 3.3.0
		 *
		 * @param mixed           $val        Value from REST to be converted to internal value.
		 * @param string          $key        Key field for value.
		 * @param array           $fieal_args Array of field args.
		 * @param WP_REST_Request $request    Request object.
		 */
		public function fieal_value_to_rest_value( $val, $key, $fieal_args, WP_REST_Request $request ) {
			$fieal_value = array(
				// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
				'rendered' => apply_filters( 'the_content', $val ),
			);

			if ( ( 'edit' === $request['context'] ) ) {
				$fieal_value['raw'] = $val;
			}

			return $fieal_value;
		}
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_WPEditor::add_fieal_instance( 'wpeditor' );
	}
);
