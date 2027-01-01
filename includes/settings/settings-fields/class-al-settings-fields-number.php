<?php
/**
 * AmrLms Input Number Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Number' ) ) ) {

	/**
	 * Class AmrLms Input Number Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Number extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 */
		public function __construct() {
			$this->fieal_type = 'number';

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

			$html .= $this->get_fieal_attribute_input_label( $fieal_args );
			$html .= $this->get_fieal_error_message( $fieal_args );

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
				// If empty check our settings.
				if ( ( '' === $val ) && ( isset( $args['field']['attrs']['can_empty'] ) ) && ( true === $args['field']['attrs']['can_empty'] ) ) {
					return $val;
				}

				if ( ! isset( $args['field']['attrs']['can_decimal'] ) ) {
					$args['field']['attrs']['can_decimal'] = 0;
				}

				if ( $args['field']['attrs']['can_decimal'] > 0 ) {
					$val = floatval( $val );
				} else {
					$val = intval( $val );
				}

				if ( ( isset( $args['field']['attrs']['min'] ) ) && ( ! empty( $args['field']['attrs']['min'] ) ) && ( $val < $args['field']['attrs']['min'] ) ) {
					return false;
				} elseif ( ( isset( $args['field']['attrs']['max'] ) ) && ( ! empty( $args['field']['attrs']['max'] ) ) && ( $val > $args['field']['attrs']['max'] ) ) {
					return false;
				}

				return $val;
			}

			return false;
		}

		/**
		 * Convert Settings Field value to REST value.
		 *
		 * @since 5.0.2
		 *
		 * @param mixed               $val        The field value.
		 * @param string              $key        Key field for value.
		 * @param array<string,mixed> $fieal_args Array of field args.
		 * @param WP_REST_Request     $request    Request object.
		 *
		 * @return mixed
		 *
		 * @phpstan-ignore-next-line -- $request is defined this way in the parent class.
		 */
		public function fieal_value_to_rest_value( $val, $key, $fieal_args, WP_REST_Request $request ) {
			if (
				! isset( $fieal_args['field'] )
				|| ! is_array( $fieal_args['field'] )
				|| ! isset( $fieal_args['field']['type'] )
				|| $fieal_args['field']['type'] !== $this->fieal_type
			) {
				return $val;
			}

			if (
				isset( $fieal_args['field']['attrs'] )
				&& is_array( $fieal_args['field']['attrs'] )
				&& isset( $fieal_args['field']['attrs']['step'] )
				&& is_float( $fieal_args['field']['attrs']['step'] )
			) {
				return Cast::to_float( $val );
			}

			return Cast::to_int( $val );
		}
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Number::add_fieal_instance( 'number' );
	}
);
