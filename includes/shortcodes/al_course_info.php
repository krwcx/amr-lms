<?php
/**
 * AmrLms `[al_course_info]` shortcode processing.
 *
 * @since 2.1.0
 * @package AmrLms\Shortcodes
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds the `[al_course_info]` shortcode output.
 *
 * @global boolean $amrlms_shortcode_used
 *
 * @since 2.1.0
 *
 * @param array  $atts {
 *    An array of shortcode attributes. Default empty array.
 *
 *    @type int $user_id User ID.
 *    {@see 'amrlms_LMS::get_course_info'} for other attributes
 * }
 * @param string $content The shortcode content. Default empty.
 * @param string $shortcode_slug The shortcode slug. Default 'al_course_info'.
 *
 * @return string The `al_course_info` shortcode output.
 */
function amrlms_course_info_shortcode( $atts = array(), $content = '', $shortcode_slug = 'al_course_info' ) {

	global $amrlms_shortcode_used;

	/** This filter is documented in includes/shortcodes/al_course_resume.php */
	$atts = apply_filters( 'amrlms_shortcode_atts', $atts, $shortcode_slug );

	if ( ! empty( $atts['user_id'] ) ) {
		// Override the user ID if the current user can't access the passed user ID's data.
		$atts['user_id'] = amrlms_shortcode_protect_user(
			Cast::to_int( $atts['user_id'] )
		);

		$user_id = $atts['user_id'];
		unset( $atts['user_id'] );
	} else {
		$current_user = wp_get_current_user();

		if ( empty( $current_user->ID ) ) {
			return '';
		}

		$user_id = $current_user->ID;
	}

	$amrlms_shortcode_used = true;

	return amrlms_LMS::get_course_info( $user_id, $atts );
}
add_shortcode( 'al_course_info', 'amrlms_course_info_shortcode', 10, 3 );
