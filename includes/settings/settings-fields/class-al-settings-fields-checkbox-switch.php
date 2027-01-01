<?php
/**
 * AmrLms Checkbox Switch / Toggle Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Fields
 */

use AmrLms\Core\Utilities\Sanitize;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Checkbox_Switch' ) ) ) {
	/**
	 * Class AmrLms Checkbox Switch / Toggle Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Checkbox_Switch extends AmrLms_Settings_Fields {
		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'checkbox-switch';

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
			/**
			 * Filters setting field arguments.
			 *
			 * @param array $fieal_arguments An array of setting field arguments.
			 */
			$fieal_args = apply_filters( 'amrlms_settings_field', $fieal_args );

			/**
			 * Filters the HTML output to be displayed before settings field.
			 *
			 * @param string $output         The HTML output to be displayed before setting field.
			 * @param array  $fieal_arguments An array of setting field arguments.
			 */
			$html = apply_filters( 'amrlms_settings_fieal_html_before', '', $fieal_args );

			if ( ( isset( $fieal_args['options'] ) ) && ( ! empty( $fieal_args['options'] ) ) ) {
				if ( ( isset( $fieal_args['desc'] ) ) && ( ! empty( $fieal_args['desc'] ) ) ) {
					$html .= $fieal_args['desc'];
				}

				if ( ! isset( $fieal_args['class'] ) ) {
					$fieal_args['class'] = '';
				}
				$fieal_args['class'] .= ' al-switch__input';

				$html .= '<fieldset>';
				$html .= $this->get_fieal_legend( $fieal_args );

				$sel_option_key   = $fieal_args['value'];
				$sel_option_label = '';
				if ( count( $fieal_args['options'] ) > 1 ) {
					if ( isset( $fieal_args['options'][ $sel_option_key ] ) ) {
						$sel_option_label = $fieal_args['options'][ $sel_option_key ];
					}
				} else {
					foreach ( $fieal_args['options'] as $option_key => $option_label ) {
						if ( is_string( $option_label ) ) {
							$sel_option_label = $option_label;
						} elseif ( ( is_array( $option_label ) ) && ( isset( $option_label['label'] ) ) && ( ! empty( $option_label['label'] ) ) ) {
							$sel_option_label = $option_label['label'];
						}
					}
				}

				$html .= ' <label for="' . esc_attr( $fieal_args['id'] ) . '" >';
				$html .= '<div class="al-switch-wrapper">';
				$html .= '<span class="al-switch';
				if ( isset( $fieal_args['attrs']['disabled'] ) ) {
					$html .= ' -disabled';
				}
				foreach ( $fieal_args['options'] as $option_key => $option_label ) {
					if ( ( ! empty( $option_key ) ) && ( isset( $option_label['tooltip'] ) ) && ( ! empty( $option_label['tooltip'] ) ) ) {
						$html .= ' tooltip';
					}
				}
				$html .= '">';

				$html .= '<input ';
				$html .= ' type="checkbox" autocomplete="off" ';
				$html .= $this->get_fieal_attribute_id( $fieal_args );
				$html .= $this->get_fieal_attribute_name( $fieal_args );
				$html .= $this->get_fieal_attribute_class( $fieal_args );
				$html .= $this->get_fieal_attribute_misc( $fieal_args );
				$html .= $this->get_fieal_attribute_required( $fieal_args );

				foreach ( $fieal_args['options'] as $option_key => $option_label ) {
					if ( ! empty( $option_key ) ) {
						$html .= ' value="' . esc_attr( $option_key ) . '" ';
						break;
					}
				}

				if ( ! empty( $sel_option_key ) ) {
					$html .= ' ' . checked( $sel_option_key, $fieal_args['value'], false ) . ' ';
				}

				$html_sub_fields = '';
				if ( ( isset( $fieal_args['inline_fields'] ) ) && ( ! empty( $fieal_args['inline_fields'] ) ) ) {
					foreach ( $fieal_args['inline_fields'] as $sub_fieal_key => $sub_fields ) {
						$html .= ' data-settings-inner-trigger="al-settings-inner-' . esc_attr( $sub_fieal_key ) . '" ';

						if ( ( isset( $fieal_args['inner_section_state'] ) ) && ( 'open' === $fieal_args['inner_section_state'] ) ) {
							$inner_section_state = 'open';
						} else {
							$inner_section_state = 'closed';
						}
						$html_sub_fields .= '<div class="al-settings-inner al-settings-inner-' . esc_attr( $sub_fieal_key ) . ' al-settings-inner-state-' . esc_attr( $inner_section_state ) . '">';

						$level = ob_get_level();
						ob_start();
						foreach ( $sub_fields as $sub_field ) {
							self::show_section_fieal_row( $sub_field );
						}
						$html_sub_fields .= amrlms_ob_get_clean( $level );
						$html_sub_fields .= '</div>';
					}
				} else {
					$html .= ' data-settings-sub-trigger="al-settings-sub-' . esc_attr( $fieal_args['name'] ) . '" ';
				}
				$html .= ' />';

				$html .= '<span class="al-switch__track"></span>';
				$html .= '<span class="al-switch__thumb"></span>';
				$html .= '<span class="al-switch__on-off"></span>';

				foreach ( $fieal_args['options'] as $option_key => $option_label ) {
					if ( ( ! empty( $option_key ) ) && ( isset( $option_label['tooltip'] ) ) && ( ! empty( $option_label['tooltip'] ) ) ) {
						$html .= '<span class="tooltiptext">' . wp_kses_post( $option_label['tooltip'] ) . '</span>';
						break;
					}
				}
				$html .= '</span>'; // end of al-switch.

				$html .= '<span class="label-text';
				if ( count( $fieal_args['options'] ) > 1 ) {
					$html .= ' label-text-multiple';
				}
				$html .= '">';

				if ( count( $fieal_args['options'] ) > 1 ) {
					foreach ( $fieal_args['options'] as $option_key => $option_label ) {
						$label_display_state = '';
						if ( $option_key !== $sel_option_key ) {
							$label_display_state = ' style="display:none;" ';
						}
						if ( is_string( $option_label ) ) {
							$html .= '<span class="al-label-text al-label-text-' . esc_attr( $option_key ) . '"' . $label_display_state . '>' . wp_kses( $option_label, Sanitize::extended_kses() ) . '</span>';
						} elseif ( ( is_array( $option_label ) ) && ( isset( $option_label['label'] ) ) && ( ! empty( $option_label['label'] ) ) ) {
							$html .= '<span class="al-label-text al-label-text-' . esc_attr( $option_key ) . '"' . $label_display_state . '>' . wp_kses( $option_label['label'], Sanitize::extended_kses() ) . '</span>';
						}
					}
				} elseif ( is_string( $sel_option_label ) ) {
							$html .= $sel_option_label;
				} elseif ( ( is_array( $sel_option_label ) ) && ( isset( $sel_option_label['label'] ) ) && ( ! empty( $sel_option_label['label'] ) ) ) {
					$html .= $sel_option_label['label'];
				}
				$html .= '</span>';
				$html .= '</div></label>';

				$html .= $html_sub_fields;
				$html .= '</fieldset>';
			}

			/**
			 * Filters the HTML output to be displayed after settings field.
			 *
			 * @param string $output         The HTML output to be displayed after setting field.
			 * @param array  $fieal_arguments An array of setting field arguments.
			 */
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
			if ( ( ! empty( $val ) ) && ( isset( $args['field']['type'] ) ) && ( $args['field']['type'] === $this->fieal_type ) ) {
				if ( isset( $args['field']['options'][ $val ] ) ) {
					return $val;
				} elseif ( isset( $args['field']['default'] ) ) {
					return $args['field']['default'];
				} else {
					return '';
				}
			}

			return $val;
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
		 * @since 3.3.0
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
	function () {
		AmrLms_Settings_Fields_Checkbox_Switch::add_fieal_instance( 'checkbox-switch' );
	}
);
