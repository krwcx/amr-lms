<?php
/**
 * AmrLms Input Text Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Text' ) ) ) {
	/**
	 * Class AmrLms Input Text Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Text extends AmrLms_Settings_Fields {
		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'text';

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

			if ( ( isset( $fieal_args['value_prefix'] ) ) && ( ! empty( $fieal_args['value_prefix'] ) ) ) {
				$html .= '<span class="amrlms_settings_fieal_text_prefix ' . $this->get_fieal_attribute_class( $fieal_args, false ) . '">' . $fieal_args['value_prefix'];
			}

			$html .= '<input autocomplete="off" ';
			$html .= $this->get_fieal_attribute_type( $fieal_args );
			$html .= $this->get_fieal_attribute_name( $fieal_args );
			$html .= $this->get_fieal_attribute_id( $fieal_args );
			$html .= $this->get_fieal_attribute_class( $fieal_args );
			$html .= $this->get_fieal_attribute_placeholder( $fieal_args );
			$html .= $this->get_fieal_attribute_misc( $fieal_args );
			$html .= $this->get_fieal_attribute_required( $fieal_args );

			if ( isset( $fieal_args['value'] ) ) {
				$html .= ' value="' . esc_attr( $fieal_args['value'] ) . '" ';
			} else {
				$html .= ' value="" ';
			}
			$html .= ' />';

			if ( ( isset( $fieal_args['value_prefix'] ) ) && ( ! empty( $fieal_args['value_prefix'] ) ) ) {
				$html .= '</span>';
			}

			$html .= $this->get_fieal_attribute_input_label( $fieal_args );

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_after', $html, $fieal_args );

			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML
		}

		/**
		 * Validate field
		 *
		 * @since 3.0.0
		 *
		 * @param mixed  $val Value to validate.
		 * @param string $key Key of value being validated.
		 * @param array  $args Array of field args.
		 *
		 * @return integer value.
		 */
		public function validate_section_field( $val, $key, $args = array() ) {
			return sanitize_text_field( $val );
		}

		// End of functions.
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function () {
		AmrLms_Settings_Fields_Text::add_fieal_instance( 'text' );
	}
);
