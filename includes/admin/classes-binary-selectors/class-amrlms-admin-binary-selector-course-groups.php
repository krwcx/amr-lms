<?php
/**
 * AmrLms Binary Selector Course Groups.
 *
 * @since 2.2.1
 *
 * @package AmrLms\Settings
 */

use AmrLms\Core\Validations\Validators\Metaboxes\Course_Groups;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'AmrLms_Binary_Selector_Course_Groups' ) ) && ( class_exists( 'AmrLms_Binary_Selector_Posts' ) ) ) {
	/**
	 *  Class AmrLms Binary Selector Course Groups.
	 *
	 * @since 2.2.1
	 *
	 * @uses AmrLms_Binary_Selector_Posts
	 */
	class AmrLms_Binary_Selector_Course_Groups extends AmrLms_Binary_Selector_Posts {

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
				'course_id'          => 0,
				'post_type'          => 'groups',
				'html_title'         => '<h3>' . sprintf(
					// translators: placeholders: Groups, Course.
					esc_html_x( '%1$s Using %2$s', 'placeholders: Groups, Course', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'groups' ),
					AmrLms_Custom_Label::get_label( 'course' )
				) . '</h3>',
				'html_id'            => 'amrlms_course_groups',
				'html_class'         => 'amrlms_course_groups',
				'html_name'          => 'amrlms_course_groups',
				'search_label_left'  => sprintf(
					// translators: Groups.
					esc_html_x( 'Search All %s', 'placeholder: Groups', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'groups' )
				),
				'search_label_right' => sprintf(
					// translators: placeholders: Course, Groups.
					esc_html_x( 'Search %1$s %2$s', 'placeholders: Course, Groups', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'course' ),
					AmrLms_Custom_Label::get_label( 'groups' )
				),
			);

			$args = wp_parse_args( $args, $defaults );

			$args['html_id']   = $args['html_id'] . '-' . $args['course_id'];
			$args['html_name'] = $args['html_name'] . '[' . $args['course_id'] . ']';

			parent::__construct( $args );

			$this->server_side_validator           = new Course_Groups();
			$this->server_side_validation_fieal_id = Course_Groups::$fieal_groups;
		}
	}
}
