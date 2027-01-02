<?php
/**
 * Amr LMS course reviews settings integration.
 *
 * Applies the "Course Reviews" settings (verified owner label, verified owners
 * only and AJAX submission) to the course reviews module.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMRLMS_REVIEWS_OPTION' ) ) {
	define( 'AMRLMS_REVIEWS_OPTION', 'amrlms_settings_reviews' );
}

if ( ! function_exists( 'amrlms_reviews_get_setting' ) ) {
	/**
	 * Returns a course reviews setting.
	 *
	 * @since 5.5.0
	 *
	 * @param string $key     Setting key: verified_owner_label, verified_owners_only, ajax_reviews.
	 * @param string $default Default value when the option was never saved.
	 *
	 * @return string
	 */
	function amrlms_reviews_get_setting( string $key, string $default = '' ): string {
		$settings = get_option( AMRLMS_REVIEWS_OPTION, null );

		if ( ! is_array( $settings ) ) {
			return $default;
		}

		return isset( $settings[ $key ] ) ? (string) $settings[ $key ] : '';
	}
}

if ( ! function_exists( 'amrlms_reviews_is_verified_owner' ) ) {
	/**
	 * Whether a user is a verified owner of a course (purchased/enrolled).
	 *
	 * @since 5.5.0
	 *
	 * @param int $course_id Course post ID.
	 * @param int $user_id   Optional. User ID. Defaults to the current user.
	 *
	 * @return bool
	 */
	function amrlms_reviews_is_verified_owner( int $course_id, int $user_id = 0 ): bool {
		$user_id = $user_id > 0 ? $user_id : get_current_user_id();

		if ( $user_id <= 0 || $course_id <= 0 ) {
			return false;
		}

		// The customer must have access to the course, not just any logged in user.
		return (bool) amrlms_lms_has_access( $course_id, $user_id );
	}
}

/**
 * Hides the review form for non verified owners when the setting is enabled.
 *
 * @since 5.5.0
 *
 * @param bool $show      Whether to show the review form.
 * @param int  $course_id Course post ID.
 *
 * @return bool
 */
function amrlms_reviews_filter_show_form( $show, $course_id = 0 ): bool {
	if ( 'on' !== amrlms_reviews_get_setting( 'verified_owners_only', '' ) ) {
		return (bool) $show;
	}

	if ( amrlms_reviews_is_verified_owner( (int) $course_id ) ) {
		return (bool) $show;
	}

	return false;
}
add_filter( 'amrlms_course_reviews_show_review_form', 'amrlms_reviews_filter_show_form', 10, 2 );

/**
 * Blocks review submissions from non verified owners when the setting is enabled.
 *
 * @since 5.5.0
 *
 * @param bool            $allowed Whether the request is allowed.
 * @param WP_REST_Request $request REST request.
 *
 * @return bool
 */
function amrlms_reviews_filter_permission( $allowed, $request = null ): bool {
	if ( 'on' !== amrlms_reviews_get_setting( 'verified_owners_only', '' ) ) {
		return (bool) $allowed;
	}

	if ( ! $request instanceof WP_REST_Request ) {
		return (bool) $allowed;
	}

	$course_id = (int) $request->get_param( 'course_id' );

	return (bool) $allowed && amrlms_reviews_is_verified_owner( $course_id );
}
add_filter( 'amrlms_course_reviews_permission_callback_add_review', 'amrlms_reviews_filter_permission', 10, 2 );

/**
 * Adds the "Verified owner" label to reviews written by verified owners.
 *
 * @since 5.5.0
 *
 * @param string $author_link Comment author HTML.
 * @param string $author      Comment author name.
 * @param int    $comment_id  Comment ID.
 *
 * @return string
 */
function amrlms_reviews_verified_owner_label( $author_link, $author = '', $comment_id = 0 ) {
	if ( 'on' !== amrlms_reviews_get_setting( 'verified_owner_label', 'on' ) ) {
		return $author_link;
	}

	$comment_id = (int) $comment_id;

	if ( $comment_id <= 0 ) {
		return $author_link;
	}

	$comment = get_comment( $comment_id );

	if ( ! $comment instanceof WP_Comment ) {
		return $author_link;
	}

	$post_id = (int) $comment->comment_post_ID;

	if ( ! function_exists( 'amrlms_is_course_post' ) || ! amrlms_is_course_post( $post_id ) ) {
		return $author_link;
	}

	$user_id = (int) $comment->user_id;

	if ( $user_id <= 0 ) {
		$user = $comment->comment_author_email ? get_user_by( 'email', $comment->comment_author_email ) : null;

		if ( $user instanceof WP_User ) {
			$user_id = (int) $user->ID;
		}
	}

	if ( ! amrlms_reviews_is_verified_owner( $post_id, $user_id ) ) {
		return $author_link;
	}

	return $author_link . ' <span class="al-review__verified-owner">' . esc_html__( 'Verified owner', 'amrlms' ) . '</span>';
}
add_filter( 'get_comment_author_link', 'amrlms_reviews_verified_owner_label', 10, 3 );

/**
 * Dequeues the AJAX reviews script when "Submit reviews via AJAX" is disabled.
 *
 * @since 5.5.0
 *
 * @return void
 */
function amrlms_reviews_maybe_dequeue_ajax() {
	if ( 'on' === amrlms_reviews_get_setting( 'ajax_reviews', 'on' ) ) {
		return;
	}

	wp_dequeue_script( 'amrlms-course-reviews' );
}
add_action( 'wp_enqueue_scripts', 'amrlms_reviews_maybe_dequeue_ajax', 100 );
