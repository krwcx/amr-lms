<?php
/**
 * AmrLms Binary Selector Group Courses.
 *
 * @since 2.2.1
 *
 * @package AmrLms\Settings
 */

use AmrLms\Core\Validations\Validators\Metaboxes\Group_Courses;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'AmrLms_Binary_Selector_Group_Courses' ) ) && ( class_exists( 'AmrLms_Binary_Selector_Posts' ) ) ) {

	/**
	 *  Class AmrLms Binary Selector Group Courses.
	 *
	 * @since 2.2.1
	 *
	 * @uses AmrLms_Binary_Selector_Posts
	 */
	class AmrLms_Binary_Selector_Group_Courses extends AmrLms_Binary_Selector_Posts {
		/**
		 * Public constructor for class
		 *
		 * @since 2.2.1
		 *
		 * @param array $args Array of arguments for class.
		 */
		public function __construct( $args = array() ) {
			$this->selector_class = get_class( $this );

			$defaults = array(
				'group_id'           => 0,
				'post_type'          => 'amrlms-courses',
				'html_title'         => '<h3>' . sprintf(
					// translators: placeholders: Group, Courses.
					esc_html_x( '%1$s %2$s', 'placeholders: Group, Courses', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'group' ),
					AmrLms_Custom_Label::get_label( 'courses' )
				) . '</h3>',
				'html_id'            => 'amrlms_group_courses',
				'html_class'         => 'amrlms_group_courses',
				'html_name'          => 'amrlms_group_courses',
				'search_label_left'  => sprintf(
					// translators: placeholders: Group, Courses.
					esc_html_x( 'Search All %1$s %2$s', 'placeholders: Group, Courses', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'group' ),
					AmrLms_Custom_Label::get_label( 'courses' )
				),
				'search_label_right' => sprintf(
					// translators: placeholders: Group, Courses.
					esc_html_x( 'Search Assigned %1$s %2$s', 'placeholders: Group, Courses', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'group' ),
					AmrLms_Custom_Label::get_label( 'courses' )
				),
			);

			$args = wp_parse_args( $args, $defaults );

			$args['html_id']   = $args['html_id'] . '-' . $args['group_id'];
			$args['html_name'] = $args['html_name'] . '[' . $args['group_id'] . ']';

			parent::__construct( $args );

			$this->server_side_validator           = new Group_Courses( $args['group_id'] );
			$this->server_side_validation_fieal_id = Group_Courses::$fieal_courses;
		}
	}
}
