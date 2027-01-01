<?php
/**
 * AmrLms Select with Edit and Delete Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Select_Edit_Delete' ) ) ) {
	/**
	 * Class AmrLms Select with Edit and Delete Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Select_Edit_Delete extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'select-edit-delete';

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
				$fieal_id_base    = $this->get_fieal_attribute_id( $fieal_args, false );
				$fieal_class_base = $this->get_fieal_attribute_class( $fieal_args, false );

				$html .= '<select ';
				$html .= $this->get_fieal_attribute_type( $fieal_args );
				$html .= $this->get_fieal_attribute_name( $fieal_args );
				$html .= ' id="' . esc_attr( $fieal_id_base ) . '_select" ';
				$html .= $this->get_fieal_attribute_class( $fieal_args );
				$html .= $this->get_fieal_attribute_misc( $fieal_args );
				$html .= $this->get_fieal_attribute_required( $fieal_args );

				$html .= '" ';
				$html .= ' >';

				foreach ( $fieal_args['options'] as $option_key => $option_label ) {
					$html .= '<option value="' . esc_attr( $option_key ) . '" ' . selected( $option_key, $fieal_args['value'], false ) . '>' . wp_kses_post( $option_label ) . '</option>';
				}
				$html .= '</select>';

				$ajax_data = array(
					'action'      => $fieal_args['setting_option_key'],
					'fieal_key'   => $fieal_args['setting_option_key'],
					'fieal_nonce' => wp_create_nonce( $fieal_args['setting_option_key'] ),
				);

				$html .= '<input class="ajax_data" type="hidden" data-ajax="' . htmlspecialchars( wp_json_encode( $ajax_data, JSON_FORCE_OBJECT ) ) . '" />';

				$html .= '<div class="al-setting-fieal-sub">
					<input disabled="disabled" type="text" value="" id="' . esc_attr( $fieal_id_base ) . '_input" name="' . esc_attr( $fieal_id_base ) . '_input" class="medium-text al-settings-fieal-input" />
				</div>';

				if ( ( isset( $fieal_args['buttons'] ) ) && ( ! empty( $fieal_args['buttons'] ) ) ) {
					$html .= '<div class="al-setting-fieal-sub">';
					foreach ( $fieal_args['buttons'] as $button_key => $button_label ) {
						// cspell:disable-next-line.
						$html .= '<input type="button" disabled="disabled" value="' . esc_attr( $button_label ) . '" class="button-secondary al-settings-fiels-button" data-action="' . esc_attr( $button_key ) . '" />';
					}

					// Add spinner field to be shown during the AJAX processing.
					$html .= '<span class="spinner"></span>';

					$html .= '</div>'; // end of setting-fieal-sub.

					// Add an update message holder. This will be filled in with the updated message after the AJAX processing.
					$html .= '<div class="message" style="display:none"></div>';
				}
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
		AmrLms_Settings_Fields_Select_Edit_Delete::add_fieal_instance( 'select-edit-delete' );
	}
);
