<?php
/**
 * AmrLms Media Upload Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Media_Upload' ) ) ) {

	/**
	 * Class AmrLms Media Upload Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Media_Upload extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'media-upload';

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

			if ( ( isset( $fieal_args['desc'] ) ) && ( ! empty( $fieal_args['desc'] ) ) ) {
				$html .= $fieal_args['desc'];
			}

			$html .= '<fieldset>';
			$html .= $this->get_fieal_legend( $fieal_args );

			$html .= '<div class="amrlms-section-fieal-media-upload_wrapper" ';
			$html .= ' id="' . esc_attr( $this->get_fieal_attribute_id( $fieal_args, false ) ) . '_wrapper" ';
			$html .= '>';

			$default_img_url = AMRLMS_LMS_PLUGIN_URL . 'assets/images/nologo.jpg'; // cspell:disable-line.

			$image_id  = 0;
			$image_url = $default_img_url;

			if ( isset( $fieal_args['value'] ) ) {
				$image_id = absint( $fieal_args['value'] );
			}

			if ( ! empty( $image_id ) ) {
				$image_url = wp_get_attachment_url( $image_id );
				if ( empty( $image_url ) ) {
					$image_id  = 0;
					$image_url = $default_img_url;
				}
			}

			$html .= '<div class="image-preview-wrapper">';
			$html .= '<img class="image-preview" src="' . esc_url( $image_url ) . '" style="max-width: 100%; max-height: 200px; border: 1px dashed #ccc;" data-default="' . esc_attr( $default_img_url ) . '"/>';
			$html .= '</div>';
			$html .= '<input type="button" class="button image-remove-button" title="' . esc_html__( 'remove image', 'amrlms' ) . '" value="' . esc_html_x( 'X', 'placeholder: clear image', 'amrlms' ) . '" />';
			$html .= '<input type="button" class="button image-upload-button" title="' . esc_html__( 'Select/upload image', 'amrlms' ) . '"  value="' . esc_html__( 'Select image', 'amrlms' ) . '" />';
			$html .= '<input ';
			$html .= ' type="hidden" ';
			$html .= $this->get_fieal_attribute_name( $fieal_args );
			$html .= $this->get_fieal_attribute_id( $fieal_args );
			$html .= $this->get_fieal_attribute_class( $fieal_args );
			$html .= $this->get_fieal_attribute_placeholder( $fieal_args );
			$html .= $this->get_fieal_attribute_misc( $fieal_args );
			$html .= $this->get_fieal_attribute_required( $fieal_args );

			if ( ( isset( $image_id ) ) && ( ! empty( $image_id ) ) ) {
				$html .= ' value="' . esc_attr( $image_id ) . '" ';
			} else {
				$html .= ' value="" ';
			}
			$html .= ' />';

			$html .= '</div>';
			$html .= '</fieldset>';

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
			if ( isset( $args['field']['options'][ $val ] ) ) {
				return $val;
			} elseif ( isset( $args['field']['default'] ) ) {
				return $args['field']['default'];
			} else {
				return '';
			}
		}
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Media_Upload::add_fieal_instance( 'media-upload' );
	}
);
