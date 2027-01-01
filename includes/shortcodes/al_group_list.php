<?php
/**
 * AmrLms `[al_group_list]` shortcode processing.
 *
 * @since 2.1.0
 * @package AmrLms\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds the `[al_group_list]` shortcode output.
 *
 * @global boolean $amrlms_shortcode_used
 *
 * @since 3.1.7
 *
 * @param array  $attr {
 *    An array of shortcode attributes.
 *
 *    Default empty array {@see 'al_course_list'}.
 * }.
 * @param string $content The shortcode content. Default empty.
 * @param string $shortcode_slug The shortcode slug. Default 'al_group_list'.
 *
 * @return string The `al_topic_list` shortcode output.
 */
function al_group_list( $attr = array(), $content = '', $shortcode_slug = 'al_group_list' ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound
	global $amrlms_shortcode_used;
	$amrlms_shortcode_used = true;

	if ( ! is_array( $attr ) ) {
		$attr = array();
	}

	$attr['post_type'] = amrlms_get_post_type_slug( 'group' );

	/** This filter is documented in includes/shortcodes/al_course_resume.php */
	$attr = apply_filters( 'amrlms_shortcode_atts', $attr, $shortcode_slug );

	return al_course_list( $attr );

}

add_shortcode( 'al_group_list', 'al_group_list', 10, 3 );
