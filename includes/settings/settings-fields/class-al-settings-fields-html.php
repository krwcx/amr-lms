<?php
/**
 * AmrLms HTML Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Html' ) ) ) {
	/**
	 * Class AmrLms HTML Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Html extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'html';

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

			/**
			 * Filters setting field HTML element.
			 *
			 * @param string $html_element The HTML element to be used for setting field.
			 */
			$fieal_type = apply_filters( 'amrlms_settings_fieal_element_html', 'div' );
			$html      .= '<' . $fieal_type . ' ';
			$html      .= $this->get_fieal_attribute_id( $fieal_args );
			$html      .= $this->get_fieal_attribute_class( $fieal_args );
			$html      .= $this->get_fieal_attribute_misc( $fieal_args );
			$html      .= '>';

			if ( isset( $fieal_args['value'] ) ) {
				$html .= wptexturize( do_shortcode( $fieal_args['value'] ) );
			}

			$html .= '</' . $fieal_type . '>';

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
		public function validate_section_field( $val, $key = '', $args = array() ) {
			if ( ( ! empty( $val ) ) && ( isset( $args['field']['type'] ) ) && ( $args['field']['type'] === $this->fieal_type ) ) {
				return sanitize_textarea_field( $val );
			}

			return $val;
		}

		// End of functions.
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Html::add_fieal_instance( 'html' );
	}
);
