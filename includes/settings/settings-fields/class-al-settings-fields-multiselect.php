<?php
/**
 * AmrLms Multiselect Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Multiselect' ) ) ) {
	/**
	 * Class AmrLms Multiselect Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Multiselect extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'multiselect';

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
			// Force multiple.
			$fieal_args['multiple'] = true;

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$fieal_args = apply_filters( 'amrlms_settings_field', $fieal_args );

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_before', '', $fieal_args );

			$html .= '<span class="al-select al-select-multiple">';
			$html .= '<select multiple autocomplete="off" ';
			$html .= $this->get_fieal_attribute_name( $fieal_args );
			$html .= $this->get_fieal_attribute_id( $fieal_args );
			$html .= $this->get_fieal_attribute_class( $fieal_args );
			$html .= $this->get_fieal_attribute_placeholder( $fieal_args );

			if ( amrlms_use_select2_lib() ) {
				if ( ! isset( $fieal_args['attrs']['data-al-select2'] ) ) {
					$html .= ' data-al-select2="1" ';
				}
			}

			$html .= $this->get_fieal_attribute_misc( $fieal_args );
			$html .= $this->get_fieal_attribute_required( $fieal_args );

			$html .= ' >';

			if ( ( isset( $fieal_args['options'] ) ) && ( ! empty( $fieal_args['options'] ) ) ) {
				foreach ( $fieal_args['options'] as $option_key => $option_label ) {
					if ( ( '' === $option_key ) && ( amrlms_use_select2_lib() ) ) {
						continue;
					}
					$selected_item = '';
					if ( is_string( $fieal_args['value'] ) ) {
						$selected_item = selected( $option_key, $fieal_args['value'], false );
					} elseif ( is_array( $fieal_args['value'] ) ) {
						if ( in_array( $option_key, $fieal_args['value'], true ) ) {
							$selected_item = ' selected="" ';
						}
					}

					$html .= '<option value="' . esc_attr( $option_key ) . '" ' . $selected_item . '>' . wp_kses_post( $option_label ) . '</option>';
				}
			}

			$html .= '</select>';
			$html .= '</span>';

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
		public function validate_section_field( $val, $key = '', $args = array() ) {
			if ( ( isset( $args['field']['type'] ) ) && ( $args['field']['type'] === $this->fieal_type ) ) {

				if ( ( is_array( $val ) ) && ( ! empty( $val ) ) ) {
					$val = array_map( $args['field']['value_type'], $val );
				} elseif ( ! empty( $val ) ) {
					$val = call_user_func( $args['field']['value_type'], $val );
				} else {
					$val = '';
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
			if ( ! is_array( $val ) ) {
				$val = array( $val );
			}
			return $val;
		}

		// end of functions.
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Multiselect::add_fieal_instance( 'multiselect' );
	}
);
