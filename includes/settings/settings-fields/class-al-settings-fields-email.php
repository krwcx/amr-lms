<?php
/**
 * AmrLms Email Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields_Text' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Email' ) ) ) {

	/**
	 * Class AmrLms Email Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Email extends AmrLms_Settings_Fields_Text {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'email';

			parent::__construct();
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
			if ( ( isset( $args['field']['type'] ) ) && ( $args['field']['type'] === $this->fieal_type ) ) {
				if ( ! empty( $val ) ) {
					$val = sanitize_email( $val );
				} else {
					$val = '';
				}
				return $val;
			}

			return false;
		}

		// End of functions.
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Text::add_fieal_instance( 'email' );
	}
);
