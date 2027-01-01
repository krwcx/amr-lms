<?php
/**
 * AmrLms Theme Helper functions.
 *
 * @since 4.6.0
 *
 * @package AmrLms\Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the AmrLms content wrapper CSS class.
 * Filterable function to add a class to all AmrLms content, allows conditional adding of additional classes.
 *
 * // TODO: Add tests for this function.
 *
 * @since 3.0.0
 * @since 4.6.0 Added the optional `$additional_classes` parameter.
 * @since 4.21.0 Ensured `$additional_classes` gets added to the returned value and added a new Post Type-specific wrapper class for AmrLms Content Types.
 *
 * @global WP_Post $post Global post object.
 *
 * @param int|WP_Post|null $post               `WP_Post` object or post ID. Default to global $post.
 * @param string           $additional_classes Additional classes to add to the wrapper.
 *
 * @return string Wrapper CSS class.
 */
function amrlms_get_wrapper_class( $post = null, string $additional_classes = '' ): string {
	if ( null === $post ) {
		global $post;
	}

	if ( is_numeric( $post ) ) {
		$post = get_post( (int) $post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- I suppose it's what they wanted.
	}

	$wrapper_class = 'amrlms-wrapper';

	if (
		$post instanceof WP_Post
		&& in_array(
			$post->post_type,
			AMRLMS_Post_Types::get_post_types(),
			true
		)
	) {
		$wrapper_class .= ' amrlms-wrapper--' . AMRLMS_Post_Types::get_post_type_key( $post->post_type );
	}

	if ( ! empty( $additional_classes ) ) {
		$wrapper_class .= ' ' . trim( $additional_classes );
	}

	/**
	 * Filters AmrLms content wrapper class.
	 *
	 * @since 3.0.0
	 * @since 4.6.0 Added the optional `$additional_classes` parameter.
	 * @since 4.21.0 Added a Post Type-specific default class for AmrLms Content Types: `amrlms-wrapper--{$post_type_key}`.
	 *
	 * @param string     $wrapper_class      Wrapper class.
	 * @param int|object $post               Post ID or post object.
	 * @param string     $additional_classes Additional classes to add to the wrapper.
	 */
	return apply_filters( 'amrlms_wrapper_class', $wrapper_class, $post, $additional_classes );
}

/**
 * Escapes and outputs the amrlms_get_wrapper_class function result.
 *
 * @since 3.0.0
 * @since 4.6.0 Added the optional `$additional_classes` parameter.
 *
 * @param int|WP_Post|null $post               `WP_Post` object or post ID. Default to global $post.
 * @param string           $additional_classes Additional classes to add to the wrapper.
 *
 * @return void Outputs the AmrLms content wrapper CSS class.
 */
function amrlms_the_wrapper_class( $post = null, string $additional_classes = '' ): void {
	echo esc_attr(
		amrlms_get_wrapper_class( $post, $additional_classes )
	);
}
