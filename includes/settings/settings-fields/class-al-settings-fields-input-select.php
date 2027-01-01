<?php
/**
 * AmrLms Input and Select Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Input_Select' ) ) ) {
	/**
	 * Class AmrLms Input and Select Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Input_Select extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'input-select';

			parent::__construct();
		}

		/**
		 * Function to crete the settings field.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args An array of field arguments used to process the output.
		 *
		 * @return void
		 */
		public function create_section_field( $fieal_args = array() ) {

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$fieal_args = apply_filters( 'amrlms_settings_field', $fieal_args );

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_before', '', $fieal_args );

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

			if ( ( isset( $fieal_args['options'] ) ) && ( ! empty( $fieal_args['options'] ) ) ) {
				$html .= '<span class="al-select">';
				$html .= '<select autocomplete="off" ';
				$html .= $this->get_fieal_attribute_type( $fieal_args );
				$html .= $this->get_fieal_attribute_name( $fieal_args );
				$html .= $this->get_fieal_attribute_id( $fieal_args );
				$html .= $this->get_fieal_attribute_class( $fieal_args );
				$html .= $this->get_fieal_attribute_misc( $fieal_args );
				$html .= $this->get_fieal_attribute_required( $fieal_args );

				$html .= ' >';

				foreach ( $fieal_args['options'] as $option_key => $option_label ) {
					$html .= '<option value="' . esc_attr( $option_key ) . '" ' . selected( $option_key, $fieal_args['value'], false ) . '>' . wp_kses_post( $option_label ) . '</option>';
				}
				$html .= '</select>';
				$html .= '</span>';
			}

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_after', $html, $fieal_args );

			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML
		}
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Input_Select::add_fieal_instance( 'select' );
	}
);
