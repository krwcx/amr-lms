<?php
/**
 * AmrLms `[amrlms_user_status]` shortcode processing.
 *
 * @since 2.1.0
 *
 * @package AmrLms\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\Utilities\Cast;

/**
 * Builds the `amrlms_user_status` shortcode output.
 *
 * @param array  $atts {
 *    An array of shortcode attributes.
 *
 *    @type string $user_id User ID.
 *
 * @param string $content The shortcode content. Default empty.
 * @param string $shortcode_slug The shortcode slug. Default 'amrlms_user_status'.
 *
 * @return string The `amrlms_user_status` shortcode output.
 */
function amrlms_user_status_shortcode( $atts = array(), $content = '', $shortcode_slug = 'amrlms_user_status' ) {
	if ( amrlms_is_active_theme( 'legacy' ) ) {
		return $content;
	}

	/** This filter is documented in includes/shortcodes/al_course_resume.php */
	$atts = apply_filters( 'amrlms_shortcode_atts', $atts, $shortcode_slug );

	if (
		isset( $atts['user_id'] )
		&& ! empty( $atts['user_id'] )
	) {
		// Override the user ID if the current user can't access the passed user ID's data.
		$user_id = amrlms_shortcode_protect_user( Cast::to_int( $atts['user_id'] ) );
		unset( $atts['user_id'] );
	} else {
		$user_id = get_current_user_id();
	}

	if ( $user_id <= 0 ) {
		return '';
	}

	if ( empty( $atts ) ) {
		$atts = array( 'return' => true );
	} elseif ( ! isset( $atts['return'] ) ) {
		$atts['return'] = true;
	}

	$atts['isblock'] = true;

	$course_info = amrlms_LMS::get_course_info( $user_id, $atts );

	ob_start();

	amrlms_LMS::get_template(
		'shortcodes/user-status.php',
		array(
			'course_info'    => $course_info,
			'shortcode_atts' => $atts,
		),
		true
	);

	$content .= ob_get_clean();

	return $content;

}
add_shortcode( 'amrlms_user_status', 'amrlms_user_status_shortcode', 3 );
