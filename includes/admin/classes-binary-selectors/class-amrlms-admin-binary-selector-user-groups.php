<?php
/**
 * AmrLms Binary Selector Users Groups.
 *
 * @since 2.2.1
 * @package AmrLms\Settings
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'AmrLms_Binary_Selector_User_Groups' ) ) && ( class_exists( 'AmrLms_Binary_Selector_Posts' ) ) ) {

	/**
	 * Class AmrLms Binary Selector Users Groups.
	 *
	 * @since 2.2.1
	 * @uses AmrLms_Binary_Selector_Posts
	 */
	class AmrLms_Binary_Selector_User_Groups extends AmrLms_Binary_Selector_Posts {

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
				'post_type'          => 'groups',
				'html_title'         => '<h3>' . sprintf(
					// translators: placeholder: Group.
					esc_html_x( 'User Enrolled in %s', 'placeholder: Group', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'group' )
				) . '</h3>',
				'html_id'            => 'amrlms_user_groups',
				'html_class'         => 'amrlms_user_groups',
				'html_name'          => 'amrlms_user_groups',
				'search_label_left'  => sprintf(
					// translators: Groups.
					esc_html_x( 'Search All %s', 'placeholder: Groups', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'groups' )
				),
				'search_label_right' => sprintf(
					// translators: Groups.
					esc_html_x( 'Search Enrolled %s', 'placeholder: Groups', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'groups' )
				),
			);

			$args = wp_parse_args( $args, $defaults );

			$args['html_id']   = $args['html_id'] . '-' . $args['user_id'];
			$args['html_name'] = $args['html_name'] . '[' . $args['user_id'] . ']';

			parent::__construct( $args );
		}
	}
}
