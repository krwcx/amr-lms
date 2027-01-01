<?php
/**
 * AmrLms Binary Selector User Courses.
 *
 * @since 2.2.1
 * @package AmrLms\Settings
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'AmrLms_Binary_Selector_User_Courses' ) ) && ( class_exists( 'AmrLms_Binary_Selector_Posts' ) ) ) {

	/**
	 * Class AmrLms Binary Selector User Courses.
	 *
	 * @since 2.2.1
	 * @uses AmrLms_Binary_Selector_Posts
	 */
	class AmrLms_Binary_Selector_User_Courses extends AmrLms_Binary_Selector_Posts {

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
				'user_id'            => 0,
				'post_type'          => 'amrlms-courses',
				'html_title'         => '<h3>' . sprintf(
					// translators: placeholder: Courses.
					esc_html_x( 'User Enrolled in %s', 'User Enrolled in Courses Label', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'courses' )
				) . '</h3>',
				'html_id'            => 'amrlms_user_courses',
				'html_class'         => 'amrlms_user_courses',
				'html_name'          => 'amrlms_user_courses',
				'search_label_left'  => sprintf(
					// translators: placeholder: Courses.
					esc_html_x( 'Search All %s', 'Search All Courses Label', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'courses' )
				),
				'search_label_right' => sprintf(
					// translators: placeholder: Courses.
					esc_html_x( 'Search Enrolled %s', 'Search Enrolled Courses Label', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'courses' )
				),
			);

			$args = wp_parse_args( $args, $defaults );

			$args['html_id']   = $args['html_id'] . '-' . $args['user_id'];
			$args['html_name'] = $args['html_name'] . '[' . $args['user_id'] . ']';

			parent::__construct( $args );
		}
	}
}
