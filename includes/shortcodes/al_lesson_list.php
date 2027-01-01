<?php
/**
 * AmrLms `[al_lesson_list]` shortcode processing.
 *
 * @since 2.1.0
 *
 * @package AmrLms\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds the `[al_lesson_list]` shortcode output.
 *
 * @global boolean $amrlms_shortcode_used
 *
 * @since 2.1.0
 *
 * @param array  $attr {
 *    An array of shortcode attributes.
 *
 *    Default empty array. {@see 'al_course_list'}
 * }.
 * @param string $content The shortcode content. Default empty.
 * @param string $shortcode_slug The shortcode slug. Default 'al_lesson_list'.
 *
 * @return string The `al_lesson_list` shortcode output.
 */
function al_lesson_list( $attr = array(), $content = '', $shortcode_slug = 'al_lesson_list' ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound
	global $amrlms_shortcode_used;
	$amrlms_shortcode_used = true;

	if ( ! is_array( $attr ) ) {
		$attr = array();
	}

	$attr['post_type'] = amrlms_get_post_type_slug( 'lesson' );
	$attr['mycourses'] = false;
	$attr['status']    = false;

	// If we have a course_id. Then we set the orderby to match the items within the course.
	if ( ( isset( $attr['course_id'] ) ) && ( ! empty( $attr['course_id'] ) ) ) {
		$attr['course_id'] = absint( $attr['course_id'] );

		// Check post access.
		if ( ! amrlms_shortcode_can_current_user_access_post( $attr['course_id'] ) ) {
			return '';
		}

		$course_steps = amrlms_course_get_steps_by_type( $attr['course_id'], $attr['post_type'] );
		if ( ! empty( $course_steps ) ) {
			$attr['post__in'] = $course_steps;

			// Always order by course arrangement when lessons are part of a course.
			if ( ! isset( $attr['order'] ) ) {
				$attr['order'] = 'ASC';
			}
			if ( ! isset( $attr['orderby'] ) ) {
				$attr['orderby'] = 'post__in';
			}
		}
	}

	/** This filter is documented in includes/shortcodes/al_course_resume.php */
	$attr = apply_filters( 'amrlms_shortcode_atts', $attr, $shortcode_slug );

	return al_course_list( $attr );
}
add_shortcode( 'al_lesson_list', 'al_lesson_list', 10, 3 );
