<?php
/**
 * AmrLms Shortcode Section for User Status [amrlms_user_status].
 *
 * @since 4.0.0
 * @package AmrLms\Settings\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Shortcodes_Section' ) ) && ( ! class_exists( 'AmrLms_Shortcodes_Section_amrlms_user_status' ) ) ) {
	/**
	 * Class AmrLms Shortcode Section for User Status [amrlms_user_status].
	 *
	 * @since 4.0.0
	 */
	class AmrLms_Shortcodes_Section_amrlms_user_status extends AmrLms_Shortcodes_Section /* phpcs:ignore PEAR.NamingConventions.ValidClassName.Invalid */ {

		/**
		 * Public constructor for class.
		 *
		 * @since 4.0.0
		 *
		 * @param array $fields_args Field Args.
		 */
		public function __construct( $fields_args = array() ) {
			$this->fields_args = $fields_args;

			$this->shortcodes_section_key         = 'amrlms_user_status';
			$this->shortcodes_section_title       = esc_html__( 'User Status', 'amrlms' );
			$this->shortcodes_section_type        = 2;
			$this->shortcodes_section_description = esc_html__( 'This shortcode displays information of enrolled courses and their progress for a user. Defaults to current logged in user if no ID specified.', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the shortcode fields.
		 *
		 * @since 4.0.0
		 */
		public function init_shortcodes_section_fields() {
			$this->shortcodes_option_fields = array(
				'user_id'             => array(
					'id'        => $this->shortcodes_section_key . '_user_d',
					'name'      => 'user_id',
					'type'      => 'number',
					'label'     => esc_html__( 'User ID', 'amrlms' ),
					'help_text' => esc_html__( 'ID of the user to display information for.', 'amrlms' ),
					'value'     => '',
				),
				'registered_num'      => array(
					'id'        => $this->shortcodes_section_key . '_registered_num',
					'name'      => 'registered_num',
					'type'      => 'number',
					'label'     => esc_html__( 'Courses Per Page', 'amrlms' ),
					'help_text' => esc_html__( 'Number of courses to display per page. Set to 0 for no pagination.', 'amrlms' ),
					'value'     => '',
				),
				'registered_order_by' => array(
					'id'      => $this->shortcodes_section_key . '_registered_order_by',
					'name'    => 'registered_order_by',
					'type'    => 'select',
					'label'   => esc_html__( 'Order By', 'amrlms' ),
					'value'   => 'title',
					'options' => array(
						'post_title' => esc_html__( 'Title (default)', 'amrlms' ),
						'post_id'    => esc_html__( 'No', 'amrlms' ),
						'post_date'  => esc_html__( 'Date', 'amrlms' ),
						'menu_order' => esc_html__( 'Menu', 'amrlms' ),
					),
				),
				'registered_order'    => array(
					'id'      => $this->shortcodes_section_key . '_registered_order',
					'name'    => 'registered_order',
					'type'    => 'select',
					'label'   => esc_html__( 'Order', 'amrlms' ),
					'value'   => 'ASC',
					'options' => array(
						'ASC'  => esc_html__( 'ASC (default)', 'amrlms' ),
						'DESC' => esc_html__( 'DESC', 'amrlms' ),
					),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->shortcodes_option_fields = apply_filters( 'amrlms_settings_fields', $this->shortcodes_option_fields, $this->shortcodes_section_key );

			parent::init_shortcodes_section_fields();
		}
	}
}
