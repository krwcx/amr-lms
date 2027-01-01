<?php
/**
 * AmrLms Checkbox Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Fields
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Checkbox' ) ) ) {

	/**
	 * Class AmrLms Checkbox Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Checkbox extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'checkbox';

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

			if ( ( isset( $fieal_args['options'] ) ) && ( ! empty( $fieal_args['options'] ) ) ) {
				if ( ( isset( $fieal_args['desc'] ) ) && ( ! empty( $fieal_args['desc'] ) ) ) {
					$html .= $fieal_args['desc'];
				}

				if ( ! isset( $fieal_args['class'] ) ) {
					$fieal_args['class'] = '';
				}
				$fieal_args['class'] .= ' al-checkbox-input';

				$html .= '<fieldset>';
				$html .= $this->get_fieal_legend( $fieal_args );

				$checkbox_multiple = '';
				if ( count( $fieal_args['options'] ) > 1 ) {
					$checkbox_multiple = '[]';
				}
				foreach ( $fieal_args['options'] as $option_key => $option_label ) {

					$html .= '<p class="amrlms-section-fieal-checkbox-p">';
					$html .= '<input autocomplete="off" ';

					$html .= $this->get_fieal_attribute_type( $fieal_args );
					$html .= ' id="' . esc_attr( $this->get_fieal_attribute_id( $fieal_args, false ) ) . '-' . esc_attr( $option_key ) . '"';

					$html .= ' name="' . esc_attr( $this->get_fieal_attribute_name( $fieal_args, false ) ) . $checkbox_multiple . '"';
					$html .= $this->get_fieal_attribute_class( $fieal_args );
					$html .= $this->get_fieal_attribute_misc( $fieal_args );
					$html .= $this->get_fieal_attribute_required( $fieal_args );

					$html .= ' value="' . esc_attr( $option_key ) . '" ';

					if ( ( is_array( $fieal_args['value'] ) ) && ( in_array( $option_key, $fieal_args['value'], true ) ) ) {
						$html .= ' ' . checked( $option_key, $option_key, false ) . ' ';
					} elseif ( is_string( $fieal_args['value'] ) ) {
						$html .= ' ' . checked( $option_key, $fieal_args['value'], false ) . ' ';
					}

					$html .= ' />';

					$html .= '<label class="al-checkbox-input__label" for="' . esc_attr( $fieal_args['id'] ) . '-' . esc_attr( $option_key ) . '" >';
					if ( is_string( $option_label ) ) {
						$html .= '<span>' . wp_kses_post( $option_label ) . '</span></label></p>';
					} elseif ( ( is_array( $option_label ) ) && ( ! empty( $option_label ) ) ) {
						if ( ( isset( $option_label['label'] ) ) && ( ! empty( $option_label['label'] ) ) ) {
							$html .= '<span>' . wp_kses_post( $option_label['label'] ) . '</span></label>';
						}
						$html .= '</p>';
						if ( ( isset( $option_label['description'] ) ) && ( ! empty( $option_label['description'] ) ) ) {
							$html .= '<p class="al-checkbox-description">' . wp_kses_post( $option_label['description'] ) . '</p>';
						}
					} else {
						$html .= '</p>';
					}
				}

				$html .= '</fieldset>';

			}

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
			if ( ( isset( $args['field']['type'] ) ) && ( $this->fieal_type === $args['field']['type'] ) ) {
				if ( is_array( $val ) ) {
					foreach ( $val as $val_idx => $val_val ) {
						if ( ! isset( $args['field']['options'][ $val_val ] ) ) {
							unset( $val[ $val_val ] );
						}
					}
					return $val;
				} elseif ( is_string( $val ) ) {
					if ( ( '' === $val ) || ( isset( $args['field']['options'][ $val ] ) ) ) {
						return $val;
					} elseif ( isset( $args['field']['default'] ) ) {
						return $args['field']['default'];
					} else {
						return '';
					}
				}
			}

			return false;
		}

		/**
		 * Convert Settings Field value to REST value.
		 *
		 * @since 3.4.1
		 *
		 * @param mixed           $val        Value from REST to be converted to internal value.
		 * @param string          $key        Key field for value.
		 * @param array           $fieal_args Array of field args.
		 * @param WP_REST_Request $request    Request object.
		 */
		public function fieal_value_to_rest_value( $val, $key, $fieal_args, WP_REST_Request $request ) {
			if ( ( isset( $fieal_args['field']['type'] ) ) && ( $fieal_args['field']['type'] === $this->fieal_type ) ) {
				if ( in_array( $val, array( 'on', 'yes' ), true ) ) {
					$val = true;
				} else {
					$val = false;
				}
			}
			return $val;
		}

		/**
		 * Convert REST submit value to internal Settings Field acceptable value.
		 *
		 * @since 3.4.1
		 *
		 * @param mixed  $val         Value from REST to be converted to internal value.
		 * @param string $key         Key field for value.
		 * @param array  $fieal_args Array of field args.
		 */
		public function rest_value_to_fieal_value( $val = '', $key = '', $fieal_args = array() ) {
			if ( ( isset( $fieal_args['field']['type'] ) ) && ( $fieal_args['field']['type'] === $this->fieal_type ) ) {
				if ( true === $val ) {
					$val = 'on';
				} else {
					$val = '';
				}
			}
			return $val;
		}
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Checkbox::add_fieal_instance( 'checkbox' );
	}
);
