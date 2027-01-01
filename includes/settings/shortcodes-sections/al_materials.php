<?php
/**
 * AmrLms Shortcode Section for Materials [al_materials].
 *
 * @since 4.0.0
 * @package AmrLms\Settings\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Shortcodes_Section' ) ) && ( ! class_exists( 'AmrLms_Shortcodes_Section_al_materials' ) ) ) {
	/**
	 * Class AmrLms Shortcode Section for Materials [al_materials]].
	 *
	 * @since 4.0.0
	 */
	class AmrLms_Shortcodes_Section_al_materials extends AmrLms_Shortcodes_Section /* phpcs:ignore PEAR.NamingConventions.ValidClassName.Invalid */ {

		/**
		 * Public constructor for class.
		 *
		 * @since 4.0.0
		 *
		 * @param array $fields_args Field Args.
		 */
		public function __construct( $fields_args = array() ) {
			$this->fields_args = $fields_args;

			$this->shortcodes_section_key         = 'al_materials';
			$this->shortcodes_section_title       = esc_html__( 'Amr LMS Materials', 'amrlms' );
			$this->shortcodes_section_type        = 2;
			$this->shortcodes_section_description = esc_html__( 'This shortcode displays the materials for a specific Amr LMS related post.', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the shortcode fields.
		 *
		 * @since 4.0.0
		 */
		public function init_shortcodes_section_fields() {
			$this->shortcodes_option_fields = array(
				'post_id' => array(
					'id'        => $this->shortcodes_section_key . '_message',
					'name'      => 'post_id',
					'type'      => 'number',
					'label'     => esc_html__( 'Post ID', 'amrlms' ),
					'help_text' => esc_html__( 'Enter a Post ID of the Amr LMS post that you want to display materials for.', 'amrlms' ),
					'value'     => '',
				),
				'autop'   => array(
					'id'        => $this->shortcodes_section_key . 'autop',
					'name'      => 'autop',
					'type'      => 'select',
					'label'     => esc_html__( 'Auto Paragraph', 'amrlms' ),
					'help_text' => esc_html__( 'Format shortcode content into proper paragraphs.', 'amrlms' ),
					'value'     => 'true',
					'options'   => array(
						''      => esc_html__( 'Yes (default)', 'amrlms' ),
						'false' => esc_html__( 'No', 'amrlms' ),
					),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->shortcodes_option_fields = apply_filters( 'amrlms_settings_fields', $this->shortcodes_option_fields, $this->shortcodes_section_key );

			parent::init_shortcodes_section_fields();
		}
	}
}
