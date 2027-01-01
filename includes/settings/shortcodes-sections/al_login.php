<?php
/**
 * AmrLms Shortcode Section for Login [amrlms_login].
 *
 * @since 3.0.7
 * @package AmrLms\Settings\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Shortcodes_Section' ) ) && ( ! class_exists( 'AmrLms_Shortcodes_Section_amrlms_login' ) ) ) {
	/**
	 * Class AmrLms Shortcode Section for Login [amrlms_login].
	 *
	 * @since 3.0.7
	 */
	class AmrLms_Shortcodes_Section_amrlms_login extends AmrLms_Shortcodes_Section /* phpcs:ignore PEAR.NamingConventions.ValidClassName.Invalid */ {

		/**
		 * Public constructor for class.
		 *
		 * @since 3.0.7
		 *
		 * @param array $fields_args Field Args.
		 */
		public function __construct( $fields_args = array() ) {
			$this->fields_args = $fields_args;

			$this->shortcodes_section_key         = 'amrlms_login';
			$this->shortcodes_section_title       = esc_html__( 'Amr LMS Login', 'amrlms' );
			$this->shortcodes_section_type        = 1;
			$this->shortcodes_section_description = esc_html__( 'This shortcode adds the login button on any page', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the shortcode fields.
		 *
		 * @since 3.0.7
		 */
		public function init_shortcodes_section_fields() {
			$this->shortcodes_option_fields = array(
				'login_description'  => array(
					'id'         => $this->shortcodes_section_key . '_login_description',
					'name'       => 'login_description',
					'type'       => 'html',
					'label'      => '',
					'label_none' => true,
					'input_full' => true,
					'value'      => wpautop( esc_html__( 'Controls the Login functionality.', 'amrlms' ) ),
				),
				'login_url'          => array(
					'id'        => $this->shortcodes_section_key . '_login_url',
					'name'      => 'login_url',
					'type'      => 'text',
					'label'     => esc_html__( 'Login URL', 'amrlms' ),
					'value'     => '',
					'help_text' => esc_html__( 'Override default login URL', 'amrlms' ),
				),
				'login_label'        => array(
					'id'        => $this->shortcodes_section_key . '_login_label',
					'name'      => 'login_label',
					'type'      => 'text',
					'label'     => esc_html__( 'Login Label', 'amrlms' ),
					'value'     => '',
					'help_text' => esc_html__( 'Override default label "Login"', 'amrlms' ),
				),
				'login_placement'    => array(
					'id'        => $this->shortcodes_section_key . '_login_placement',
					'name'      => 'login_placement',
					'type'      => 'select',
					'label'     => esc_html__( 'Login Icon Placement', 'amrlms' ),
					'help_text' => esc_html__( 'Login Icon Placement', 'amrlms' ),
					'value'     => '',
					'options'   => array(
						''      => esc_html__( 'Left - To left of label', 'amrlms' ),
						'right' => esc_html__( 'Right - To right of label', 'amrlms' ),
						'none'  => esc_html__( 'None - No icon', 'amrlms' ),
					),
				),
				'login_button'       => array(
					'id'        => $this->shortcodes_section_key . '_login_button',
					'name'      => 'login_button',
					'type'      => 'select',
					'label'     => esc_html__( 'Login Displayed as', 'amrlms' ),
					'help_text' => esc_html__( 'Display as Button or link', 'amrlms' ),
					'value'     => 'button',
					'options'   => array(
						''     => esc_html__( 'Button', 'amrlms' ),
						'link' => esc_html__( 'Link', 'amrlms' ),
					),
				),
				'logout_description' => array(
					'id'         => $this->shortcodes_section_key . '_logout_description',
					'name'       => 'logout_description',
					'type'       => 'html',
					'label'      => '',
					'label_none' => true,
					'input_full' => true,
					'value'      => wpautop( esc_html__( 'Controls the Logout functionality.', 'amrlms' ) ),
				),
				'logout_url'         => array(
					'id'        => $this->shortcodes_section_key . '_logout_url',
					'name'      => 'logout_url',
					'type'      => 'text',
					'label'     => esc_html__( 'Logout URL Redirect', 'amrlms' ),
					'value'     => '',
					'help_text' => esc_html__( 'Override default logout URL.', 'amrlms' ),
				),
				'logout_label'       => array(
					'id'        => $this->shortcodes_section_key . '_logout_label',
					'name'      => 'logout_label',
					'type'      => 'text',
					'label'     => esc_html__( 'Logout Label', 'amrlms' ),
					'value'     => '',
					'help_text' => esc_html__( 'Override default label "Logout"', 'amrlms' ),
				),
				'logout_placement'   => array(
					'id'        => $this->shortcodes_section_key . '_logout_placement',
					'name'      => 'logout_placement',
					'type'      => 'select',
					'label'     => esc_html__( 'Logout Icon Placement', 'amrlms' ),
					'help_text' => esc_html__( 'Logout Icon Placement', 'amrlms' ),
					'value'     => '',
					'options'   => array(
						'left' => esc_html__( 'Left - To left of label', 'amrlms' ),
						''     => esc_html__( 'Right - To right of label', 'amrlms' ),
						'none' => esc_html__( 'None - No icon', 'amrlms' ),
					),
				),
				'logout_button'      => array(
					'id'        => $this->shortcodes_section_key . '_logout_button',
					'name'      => 'logout_button',
					'type'      => 'select',
					'label'     => esc_html__( 'Logout Displayed as Button', 'amrlms' ),
					'help_text' => esc_html__( 'Display as Button or link', 'amrlms' ),
					'value'     => 'button',
					'options'   => array(
						''     => esc_html__( 'Button', 'amrlms' ),
						'link' => esc_html__( 'Link', 'amrlms' ),
					),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->shortcodes_option_fields = apply_filters( 'amrlms_settings_fields', $this->shortcodes_option_fields, $this->shortcodes_section_key );

			parent::init_shortcodes_section_fields();
		}
	}
}
