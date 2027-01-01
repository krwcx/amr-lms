<?php
/**
 * AmrLms `[al_materials]` shortcode processing.
 *
 * @since 4.0.0
 * @package AmrLms\Shortcodes
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds the `[al_materials]` shortcode output.
 *
 * @global boolean $amrlms_shortcode_used
 *
 * @since 4.0.0
 *
 * @param array  $atts {
 *    An array of shortcode attributes.
 *
 *    @type int $post_id ID of the post for displaying the materials.
 *
 * @param string $content The shortcode content. Default empty.
 * @param string $shortcode_slug The shortcode slug. Default 'al_materials'.
 *
 * @return string The `al_materials` shortcode output.
 */
function amrlms_materials_shortcode_function( $atts = array(), $content = '', $shortcode_slug = 'al_materials' ) {
	if ( amrlms_is_active_theme( 'legacy' ) ) {
		return $content;
	}

	global $amrlms_shortcode_used;

	if ( ! is_array( $atts ) ) {
		$atts = array();
	}

	if ( ( ! isset( $atts['autop'] ) ) || ( true === $atts['autop'] ) || ( 'true' === $atts['autop'] ) || ( '1' === $atts['autop'] ) ) {
		$atts['autop'] = 'true';
	} else {
		$atts['autop'] = 'false';
	}

	$atts_defaults = array(
		'post_id' => '',
		'autop'   => 'true',
	);
	$atts          = shortcode_atts( $atts_defaults, $atts );

	/** This filter is documented in includes/shortcodes/al_course_resume.php */
	$atts = apply_filters( 'amrlms_shortcode_atts', $atts, $shortcode_slug );

	if ( ! empty( $atts['post_id'] ) ) {
		$atts['post_id'] = absint( $atts['post_id'] );
	} else {
		$atts['post_id'] = absint( get_the_ID() );
	}

	// Check post access.
	if (
		! amrlms_shortcode_can_current_user_access_post(
			Cast::to_int( $atts['post_id'] )
		)
	) {
		return '';
	}

	$post = get_post( $atts['post_id'] );

	if ( in_array( $post->post_type, amrlms_get_post_types(), true ) ) {
		$materials_out = '';

		$context   = amrlms_get_post_type_key( $post->post_type );
		$materials = amrlms_get_setting( $atts['post_id'] );

		if ( 'course' === $context ) {
			$materials_visible_to_non_enrolled = ( ! array_key_exists( 'course_materials_non_enrolled', $materials ) ) || ( 'on' === $materials['course_materials_non_enrolled'] );

			if ( ( ! $materials_visible_to_non_enrolled ) && ( ! amrlms_lms_has_access( $post->ID, get_current_user_id() ) ) ) {
				return '';
			}
		}

		if ( isset( $materials[ $context . '_materials_enabled' ] ) && 'on' === $materials[ $context . '_materials_enabled' ] ) {
			if ( ( isset( $materials[ $context . '_materials' ] ) ) && ( ! empty( $materials[ $context . '_materials' ] ) ) ) {
				$materials_out = wp_specialchars_decode( strval( $materials[ $context . '_materials' ] ), ENT_QUOTES );
				if ( 'true' === $atts['autop'] ) {
					$materials_out = wpautop( $materials_out );
				}
			}
		}

		if ( ! empty( $materials_out ) ) {
			$amrlms_shortcode_used = true;

			$content .= '<div class="amrlms-wrapper amrlms-wrap amrlms-shortcode-wrap">' . $materials_out . '</div>';
		}
	}

	return $content;
}
add_shortcode( 'al_materials', 'amrlms_materials_shortcode_function', 10, 3 );
