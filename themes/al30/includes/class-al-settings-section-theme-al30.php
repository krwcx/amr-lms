<?php
/**
 * AmrLms AL30 Settings Section for Theme Colors Metabox.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Theme_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Theme_AL30' ) ) ) {
	/**
	 * Class to create the settings section.
	 *
	 * @since 3.0.0
	 */
	class AmrLms_Settings_Theme_AL30 extends AmrLms_Theme_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 3.0.0
		 */
		protected function __construct() {

			// The page ID (different than the screen ID).
			$this->settings_page_id = 'amrlms_lms_settings';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_theme_al30';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_theme_al30';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'settings_theme_al30';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Theme Amr LMS 3.0 Options', 'amrlms' );

			// Set Associated Theme ID.
			$this->settings_theme_key = 'al30';

			$al30_colors_defs = array(
				'al_30_COLOR_PRIMARY'   => '#29B6F6',
				'al_30_COLOR_SECONDARY' => '#29B6F6',
				'al_30_COLOR_TERTIARY'  => '#ffd200',
				'al_30_COLOR_ERROR'     => '#db0000',
			);

			foreach ( $al30_colors_defs as $definition => $value ) {
				if ( ! defined( $definition ) ) {
					/**
					 * Ignore
					 *
					 * @ignore
					 */
					define( $definition, $value ); //phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.VariableConstantNameFound -- Inside a protected constructor
				}
			}

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 3.0.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			if ( ! isset( $this->setting_option_values['login_logo'] ) ) {
				$this->setting_option_values['login_logo'] = 0;
			}

			if ( ! isset( $this->setting_option_values['focus_mode_enabled'] ) ) {
				$this->setting_option_values['focus_mode_enabled'] = 0;
			}if ( ! isset( $this->setting_option_values['responsive_video_enabled'] ) ) {
				$this->setting_option_values['responsive_video_enabled'] = 0;
			}

			if ( ( ! isset( $this->setting_option_values['color_primary'] ) ) || ( empty( $this->setting_option_values['color_primary'] ) ) ) {
				$this->setting_option_values['color_primary'] = al_30_COLOR_PRIMARY;
			}

			if ( ( ! isset( $this->setting_option_values['color_secondary'] ) ) || ( empty( $this->setting_option_values['color_secondary'] ) ) ) {
				$this->setting_option_values['color_secondary'] = al_30_COLOR_SECONDARY;
			}

			if ( ( ! isset( $this->setting_option_values['color_tertiary'] ) ) || ( empty( $this->setting_option_values['color_tertiary'] ) ) ) {
				$this->setting_option_values['color_tertiary'] = al_30_COLOR_TERTIARY;
			}

			if ( ( ! isset( $this->setting_option_values['color_error'] ) ) || ( empty( $this->setting_option_values['color_error'] ) ) ) {
				$this->setting_option_values['color_error'] = al_30_COLOR_ERROR;
			}

			if ( ( ! isset( $this->setting_option_values['focus_mode_content_width'] ) ) || ( empty( $this->setting_option_values['focus_mode_content_width'] ) ) ) {
				$this->setting_option_values['focus_mode_content_width'] = 'default';
			}

			if ( ( ! isset( $this->setting_option_values['focus_mode_sidebar_position'] ) ) || ( empty( $this->setting_option_values['focus_mode_sidebar_position'] ) ) ) {
				$this->setting_option_values['focus_mode_sidebar_position'] = 'default';
			}
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 3.0.0
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array(

				'color_primary'               => array(
					'name'      => 'color_primary',
					'type'      => 'colorpicker',
					'label'     => esc_html__( 'Accent Color', 'amrlms' ),
					'help_text' => esc_html__( 'Main color used throughout the theme (buttons, action items, and highlights).', 'amrlms' ),
					'value'     => ! empty( $this->setting_option_values['color_primary'] ) ? $this->setting_option_values['color_primary'] : '',
					'attrs'     => array(
						'data-default-color' => al_30_COLOR_PRIMARY,
						'placeholder'        => al_30_COLOR_PRIMARY,
					),
					'validate_callback' => 'sanitize_hex_color',
				),
				'color_secondary'             => array(
					'name'      => 'color_secondary',
					'type'      => 'colorpicker',
					'label'     => esc_html__( 'Progress Color', 'amrlms' ),
					'help_text' => esc_html__( 'Color used for all successful progress-related items (completed items, certificates, and progress bars).', 'amrlms' ),
					'value'     => ! empty( $this->setting_option_values['color_secondary'] ) ? $this->setting_option_values['color_secondary'] : '',
					'attrs'     => array(
						'data-default-color' => al_30_COLOR_SECONDARY,
						'placeholder'        => al_30_COLOR_SECONDARY,
					),
					'validate_callback' => 'sanitize_hex_color',
				),
				'color_tertiary'              => array(
					'name'      => 'color_tertiary',
					'type'      => 'colorpicker',
					'label'     => esc_html__( 'Notifications, Warnings, etc...', 'amrlms' ),
					'help_text' => esc_html__( 'This color is used when there are warning, important messages.', 'amrlms' ),
					'value'     => ! empty( $this->setting_option_values['color_tertiary'] ) ? $this->setting_option_values['color_tertiary'] : '',
					'attrs'     => array(
						'data-default-color' => al_30_COLOR_TERTIARY,
						'placeholder'        => al_30_COLOR_TERTIARY,
					),
					'validate_callback' => 'sanitize_hex_color',
				),
				'color_error'                 => array(
					'name'      => 'color_error',
					'type'      => 'colorpicker',
					'label'     => esc_html__( 'Error Color', 'amrlms' ),
					'help_text' => esc_html__( 'Color used for error states such as invalid fields, error messages and destructive actions.', 'amrlms' ),
					'value'     => ! empty( $this->setting_option_values['color_error'] ) ? $this->setting_option_values['color_error'] : '',
					'attrs'     => array(
						'data-default-color' => al_30_COLOR_ERROR,
						'placeholder'        => al_30_COLOR_ERROR,
					),
					'validate_callback' => 'sanitize_hex_color',
				),
				'focus_mode_enabled'          => array(
					'name'                => 'focus_mode_enabled',
					'type'                => 'checkbox-switch',
					'label'               => esc_html__( 'Focus Mode', 'amrlms' ),
					'help_text'           => sprintf(
						// translators: placeholder: course, courses.
						esc_html_x( 'Provide a distraction-free %1$s experience allowing users to focus on the content. This applies to ALL %2$s.', 'placeholder: course, courses.', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' ),
						amrlms_get_custom_label_lower( 'courses' )
					),
					'value'               => $this->setting_option_values['focus_mode_enabled'],
					'options'             => array(
						''    => '',
						'yes' => sprintf(
							// translators: placeholder: course.
							esc_html_x( 'Distraction-free %s experience', 'placeholder: course', 'amrlms' ),
							amrlms_get_custom_label_lower( 'course' )
						),
					),
					'chial_section_state' => ( 'yes' === $this->setting_option_values['focus_mode_enabled'] ) ? 'open' : 'closed',
				),
				'focus_mode_content_width'    => array(
					'name'           => 'focus_mode_content_width',
					'type'           => 'select',
					'label'          => esc_html__( 'Focus Mode Content Width', 'amrlms' ),
					'help_text'      => esc_html__( 'Adjust the maximum width of the content area within Focus Mode', 'amrlms' ),
					'value'          => $this->setting_option_values['focus_mode_content_width'],
					'options'        => array(
						'default' => __( 'Default (960px)', 'amrlms' ),
						'768px'   => __( 'Narrow (768px)', 'amrlms' ),
						'1180px'  => __( 'Wide (1180px)', 'amrlms' ),
						'1600px'  => __( 'Extra-wide (1600px)', 'amrlms' ),
						'inherit' => __( 'Full width', 'amrlms' ),
					),
					'parent_setting' => 'focus_mode_enabled',
				),
				'focus_mode_sidebar_position' => array(
					'name'           => 'focus_mode_sidebar_position',
					'type'           => 'select',
					'label'          => esc_html__( 'Focus Mode Sidebar Position', 'amrlms' ),
					'help_text'      => esc_html__( 'Set the Position of the Sidebar while on Focus Mode', 'amrlms' ),
					'value'          => $this->setting_option_values['focus_mode_sidebar_position'],
					'options'        => $this->focus_mode_sidebar_position_options(),
					'parent_setting' => 'focus_mode_enabled',
				),
								'login_logo'                  => array(
					'name'              => 'login_logo',
					'type'              => 'media-upload',
					'label'             => esc_html__( 'Logo Upload', 'amrlms' ),
					'help_text'         => esc_html__( 'This logo will appear in the Focus Mode and Amr LMS Login form when enabled. Optional.', 'amrlms' ),
					'value'             => $this->setting_option_values['login_logo'],
					'validate_callback' => array( $this, 'validate_section_fieal_media_upload' ),
					'validate_args'     => array(
						'allow_empty' => 1,
					),
				),
				'responsive_video_enabled'    => array(
					'name'      => 'responsive_video_enabled',
					'type'      => 'checkbox-switch',
					'label'     => esc_html__( 'Video Responsive CSS', 'amrlms' ),
					'help_text' => esc_html__( 'This will make your videos within video progression responsive. Disable if you notice video display issues.', 'amrlms' ),
					'value'     => $this->setting_option_values['responsive_video_enabled'],
					'options'   => array(
						''    => '',
						'yes' => esc_html__( 'Videos will automatically resize based on screen size', 'amrlms' ),
					),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Options for focus_mode_sidebar_position.
		 *
		 * @since 4.1.0
		 *
		 * @return array Options.
		 */
		private function focus_mode_sidebar_position_options() {
			if ( is_rtl() ) {
				return array(
					'default' => __( 'Right (default)', 'amrlms' ),
					'left'    => __( 'Left', 'amrlms' ),
				);
			}

			return array(
				'default' => __( 'Left (default)', 'amrlms' ),
				'right'   => __( 'Right', 'amrlms' ),
			);
		}

		/**
		 * Validate settings field.
		 *
		 * @since 3.0.0
		 *
		 * @param string $val Value to be validated.
		 * @param string $key settings fields key.
		 * @param array  $args Settings field args array.
		 *
		 * @return integer $val.
		 */
		public function validate_section_fieal_media_upload( $val, $key, $args = array() ) {
			// Get the digits only.
			$val = absint( $val );
			if ( ( isset( $args['field']['validate_args']['allow_empty'] ) ) && ( true == $args['field']['validate_args']['allow_empty'] ) && ( empty( $val ) ) ) {
				$val = '';
			}
			return $val;
		}
	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Theme_AL30::add_section_instance();
	}
);
