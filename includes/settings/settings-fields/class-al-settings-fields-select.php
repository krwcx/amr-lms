<?php
/**
 * AmrLms Select Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Select' ) ) ) {
	/**
	 * AmrLms Select Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Select extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'select';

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

			$html .= '<span class="al-select">';
			$html .= '<select autocomplete="off" ';
			$html .= $this->get_fieal_attribute_type( $fieal_args );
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
			$html .= $this->get_fieal_sub_trigger( $fieal_args );
			$html .= $this->get_fieal_inner_trigger( $fieal_args );
			$html .= ' >';

			$html_sub_fields = '';

			if ( ( isset( $fieal_args['options'] ) ) && ( ! empty( $fieal_args['options'] ) ) ) {
				foreach ( $fieal_args['options'] as $option_key => $option_label ) {
					$selected_item = '';

					if ( is_array( $fieal_args['value'] ) ) {
						if ( in_array( $option_key, $fieal_args['value'], true ) ) {
							$selected_item = ' selected="" ';
						}
					} else {
						$selected_item = selected( $option_key, $fieal_args['value'], false );
					}

					if ( is_array( $option_label ) ) {

						// Support for <optgroup> within the select.
						if ( ( isset( $option_label['optgroup_options'] ) ) && ( ! empty( $option_label['optgroup_options'] ) ) ) {

							$html .= '<optgroup ';
							if ( ( isset( $option_label['optgroup_label'] ) ) && ( ! empty( $option_label['optgroup_label'] ) ) ) {
								$html .= ' label="' . esc_html( $option_label['optgroup_label'] ) . '" ';
							}
							$html .= '>';

							foreach ( $option_label['optgroup_options'] as $optgroup_option_key => $optgroup_option_label ) {
								$html .= '<option value="' . esc_attr( $optgroup_option_key ) . '" ' . $selected_item . '>' . wp_kses_post( $optgroup_option_label ) . '</option>';
							}
							$html .= '</optgroup>';
						} else {
							/**
							 * Support for nested inline fields. See 'quizModus' settings field in
							 * includes/settings/settings-metaboxes/class-al-settings-metabox-quiz-display-content.php
							 * as example.
							 */
							if ( ( isset( $option_label['label'] ) ) && ( ! empty( $option_label['label'] ) ) ) {
								$html .= '<option value="' . esc_attr( $option_key ) . '" ' . $selected_item . '>' . wp_kses_post( $option_label['label'] ) . '</option>';
							}

							if ( ( isset( $option_label['inline_fields'] ) ) && ( ! empty( $option_label['inline_fields'] ) ) ) {
								foreach ( $option_label['inline_fields'] as $sub_fieal_key => $sub_fields ) {
									$html .= ' data-settings-inner-trigger="al-settings-inner-' . esc_attr( $sub_fieal_key ) . '" ';

									if ( ( isset( $option_label['inner_section_state'] ) ) && ( 'open' === $option_label['inner_section_state'] ) ) {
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
							}
						}
					} elseif ( is_string( $option_label ) ) {
						$html .= '<option value="' . esc_attr( $option_key ) . '" ' . $selected_item . '>' . wp_kses_post( $option_label ) . '</option>';
					}
				}
			}

			$html .= '</select>';
			$html .= '</span>';
			$html .= $this->get_fieal_attribute_input_label( $fieal_args );

			$html .= $html_sub_fields;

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
				if ( ! empty( $val ) ) {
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
			if ( ( isset( $fieal_args['field']['type'] ) ) && ( $fieal_args['field']['type'] === $this->fieal_type ) ) {
				if ( isset( $fieal_args['field']['rest']['rest_args']['schema']['type'] ) ) {
					if ( 'integer' === $fieal_args['field']['rest']['rest_args']['schema']['type'] ) {
						$val = absint( $val );
					}
				}
			}
			return $val;
		}

		// end of functions.
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Select::add_fieal_instance( 'select' );
	}
);
