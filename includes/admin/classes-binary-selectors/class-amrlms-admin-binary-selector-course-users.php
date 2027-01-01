<?php
/**
 * AmrLms Binary Selector Course Users.
 *
 * @since 2.4.6
 * @package AmrLms\Settings
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'AmrLms_Binary_Selector_Course_Users' ) ) && ( class_exists( 'AmrLms_Binary_Selector_Users' ) ) ) {

	/**
	 *  Class AmrLms Binary Selector Course Users.
	 *
	 * @since 2.4.6
	 * @uses AmrLms_Binary_Selector_Users
	 */
	class AmrLms_Binary_Selector_Course_Users extends AmrLms_Binary_Selector_Users {

		/**
		 * Public constructor for class
		 *
		 * @since 2.4.6
		 *
		 * @param array $args Array of arguments for class.
		 */
		public function __construct( $args = array() ) {

			$this->selector_class = get_class( $this );

			$defaults = array(
				'course_id'          => 0,
				'html_title'         => '<h3>' .
				// translators: placeholder: Course.
				sprintf( esc_html_x( '%s Users', 'Course Users label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ) . '</h3>',
				'html_id'            => 'amrlms_course_users',
				'html_class'         => 'amrlms_course_users',
				'html_name'          => 'amrlms_course_users',
				'search_label_left'  => sprintf(
					// translators: placeholder: Course.
					esc_html_x( 'Search All %s Users', 'Search All Course Users', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'course' )
				),
				'search_label_right' => sprintf(
					// translators: placeholder: Course.
					esc_html_x( 'Search Assigned %s Users', 'Search Assigned Course Users', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'course' )
				),
			);

			$args = wp_parse_args( $args, $defaults );

			$args['html_id']   = $args['html_id'] . '-' . $args['course_id'];
			$args['html_name'] = $args['html_name'] . '[' . $args['course_id'] . ']';

			parent::__construct( $args );
		}
	}
}
