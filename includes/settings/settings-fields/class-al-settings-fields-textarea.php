<?php
/**
 * AmrLms Input Textarea Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Textarea' ) ) ) {
	/**
	 * Class AmrLms Input Textarea Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Textarea extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'textarea';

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

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_before', '', $fieal_args );

			$html .= '<textarea ';
			$html .= $this->get_fieal_attribute_name( $fieal_args );
			$html .= $this->get_fieal_attribute_id( $fieal_args );
			$html .= $this->get_fieal_attribute_class( $fieal_args );
			$html .= $this->get_fieal_attribute_placeholder( $fieal_args );
			$html .= $this->get_fieal_attribute_required( $fieal_args );
			$html .= $this->get_fieal_attribute_misc( $fieal_args );
			$html .= ' >';

			if ( isset( $fieal_args['value'] ) ) {
				$html .= $fieal_args['value'];
			}

			$html .= '</textarea>';

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_after', $html, $fieal_args );

			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML
		}

		/**
		 * Validation field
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

		// End of functions.
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Textarea::add_fieal_instance( 'textarea' );
	}
);
