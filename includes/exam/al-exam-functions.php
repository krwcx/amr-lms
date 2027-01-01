<?php
/**
 * Exam functions
 *
 * @since 4.0.0
 *
 * @package AmrLms\Exams
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMRLMS_EXAM_CHALLENGE_POST_META_KEY' ) ) {
	define( 'AMRLMS_EXAM_CHALLENGE_POST_META_KEY', '_al_exam_challenge' );
}

/**
 * Redirect the user to the associate challenge exam from the course.
 *
 * Processing wil redirect the user to the Exam URL or return to
 * calling function.
 *
 * @since 4.0.0
 * @param int $course_id Course ID.
 * @return void
 */
function amrlms_course_exam_challenge_redirect( $course_id = 0 ) {
	if ( empty( $course_id ) ) {
		return;
	}

	// We check the price_type because "open" courses do not requires the user to login.
	$course_price_type = amrlms_get_setting( $course_id, 'course_price_type' );
	if ( 'open' === $course_price_type ) {
		return;
	}

	// Ensure the user is logged in.
	$user_id = get_current_user_id();
	if ( empty( $user_id ) ) {
		return;
	}

	// Ensure the user is enrolled in the course.
	$course_access = amrlms_lms_has_access( $course_id, $user_id );
	if ( true !== $course_access ) {
		return;
	}

	// If the user completed the course we can't trigger the exam challenge.
	$course_status = amrlms_course_status( $course_id, $user_id, true );
	if ( 'completed' === $course_status ) {
		return;
	}

	if ( ! amrlms_is_course_prerequities_completed( $course_id, $user_id ) ) { // cspell:disable-line -- prerequities are prerequisites...
		return;
	}

	if ( ! amrlms_check_user_course_points_access( $course_id, $user_id ) ) {
		return;
	}

	$exam_id = (int) amrlms_get_course_exam_challenge( $course_id );
	if ( ! empty( $exam_id ) ) {
		if ( ! is_post_publicly_viewable( $exam_id ) ) {
			return;
		}

		if ( true === amrlms_can_user_bypass(
			$user_id,
			'amrlms_course_exam_challenge_redirect',
			array(
				'user_id'       => $user_id,
				'course_id'     => $course_id,
				'exam_id'       => $exam_id,
				'course_status' => $course_status,
			)
		) ) {
			return;
		}

		$exam_status = amrlms_get_user_course_exam_challenge_status( $user_id, $course_id );
		if ( 'not_taken' === $exam_status ) {
			$exam_show_new_enroll = amrlms_get_setting( $exam_id, 'show_new_enroll' );
			if ( ( 'on' === $exam_show_new_enroll ) && ( 'not_started' !== $course_status ) ) {
				return;
			}

			$exam_link = get_permalink( $exam_id );

			/**
			 * Filters the Exam redirect URL.
			 *
			 * @param string $exam_link The Exam URL.
			 * @param int    $course_id Course Post ID.
			 * @param int    $exam_id   Exam Post ID.
			 * @param int    $user_id   User ID.
			 */
			$exam_link = apply_filters( 'amrlms_course_to_exam_challenge_redirect', $exam_link, $course_id, $exam_id, $user_id );
			if ( ! empty( $exam_link ) ) {
				amrlms_safe_redirect( $exam_link );
			}
		}
	}
}

/**
 * Check user access to Exam posts.
 *
 * This function will check if the user has access to the Exam post.
 *
 * @since 4.0.0
 *
 * @param int $exam_id Exam Post ID.
 */
function amrlms_exam_challenge_view_permission( $exam_id = 0 ) {
	$user_id = get_current_user_id();
	if ( ( ! empty( $user_id ) ) && ( ! empty( $exam_id ) ) ) {
		// Allow Admin to bypass redirect and view exam.
		if ( true === amrlms_can_user_bypass(
			$user_id,
			'amrlms_exam_challenge_view_permission',
			array(
				'user_id' => $user_id,
				'exam_id' => $exam_id,
			)
		) ) {
			return;
		}

		// Check if the Exam has an associated "show" course, we send the user back to the course archive.
		$course_id_show = (int) amrlms_get_setting( $exam_id, 'exam_challenge_course_show' );
		if ( ! empty( $course_id_show ) ) {
			$exam_status = amrlms_get_user_course_exam_challenge_status( $user_id, $course_id_show );
			// If the user has not taken the exam we pass them one to it.
			if ( 'not_taken' === $exam_status ) {
				return;
			} elseif ( 'passed' === $exam_status ) {
				$course_id_passed = (int) amrlms_get_setting( $exam_id, 'exam_challenge_course_passed' );
				if ( ( ! empty( $course_id_passed ) ) && ( $course_id_passed !== $course_id_show ) && ( is_post_publicly_viewable( $course_id_passed ) ) ) {
					$course_passed_link = get_permalink( $course_id_passed );
					if ( ! empty( $course_passed_link ) ) {
						/**
						 * Filters the Exam to Passed Course redirect URL.
						 *
						 * @param string $course_link The Course Passed URL.
						 * @param int    $course_id   Course Post ID.
						 * @param int    $exam_id     Exam Post ID.
						 * @param int    $user_id     User ID.
						 * @param string $exam_status Exam Status slug.
						*/
						$course_passed_link = apply_filters( 'amrlms_exam_challenge_to_course_passed_redirect', $course_passed_link, $course_id_passed, $exam_id, $user_id, $exam_status );
						if ( ! empty( $course_passed_link ) ) {
							amrlms_safe_redirect( $course_passed_link );
						}
					}
				}

				if ( is_post_publicly_viewable( $course_id_show ) ) {
					$course_show_link = get_permalink( $course_id_show );
					if ( ! empty( $course_show_link ) ) {
						/**
						 * Filters the Exam to Show Course redirect URL.
						 *
						 * @param string $course_link The Course Show URL.
						 * @param int    $course_id   Course Post ID.
						 * @param int    $exam_id     Exam Post ID.
						 * @param int    $user_id     User ID.
						 * @param string $exam_status Exam Status slug.
						*/
						$course_show_link = apply_filters( 'amrlms_exam_challenge_to_course_show_redirect', $course_show_link, $course_id_show, $exam_id, $user_id, $exam_status );
						if ( ! empty( $course_show_link ) ) {
							amrlms_safe_redirect( $course_show_link );
						}
					}
				}
			} elseif ( 'failed' === $exam_status ) {
				if ( is_post_publicly_viewable( $course_id_show ) ) {
					$course_show_link = get_permalink( $course_id_show );
					if ( ! empty( $course_show_link ) ) {
						/**
						 * Filters the Exam to Show Course redirect URL.
						 *
						 * @param string $course_link The Course Show URL.
						 * @param int    $course_id   Course Post ID.
						 * @param int    $exam_id     Exam Post ID.
						 * @param int    $user_id     User ID.
						 * @param string $exam_status Exam Status slug.
						*/
						$course_show_link = apply_filters( 'amrlms_exam_challenge_to_course_show_redirect', $course_show_link, $course_id_show, $exam_id, $user_id, $exam_status );
						if ( ! empty( $course_show_link ) ) {
							amrlms_safe_redirect( $course_show_link );
						}
					}
				}
			}
		}

		// Allow viewing of the exam if the user has access to the course.
		if ( current_user_can( 'edit_post', $exam_id ) ) {
			return;
		}
	}

	// If not returned via any of the above logic, we redirect the user to the course archive or home URL.
	$course_archive_link = get_post_type_archive_link( amrlms_get_post_type_slug( 'course' ) );
	if ( ! empty( $course_archive_link ) ) {
		amrlms_safe_redirect( $course_archive_link );
	}
	amrlms_safe_redirect( get_home_url() );
}

/**
 * Get the Course to Exam challenge association.
 *
 * @since 4.0.0
 *
 * @param int $course_id Course ID.
 *
 * @return int The Exam ID if found, zero if not.
 */
function amrlms_get_course_exam_challenge( $course_id = 0 ) {
	$course_id = absint( $course_id );
	$exam_id   = 0;

	if ( ! empty( $course_id ) ) {
		$exam_id        = get_post_meta( $course_id, AMRLMS_EXAM_CHALLENGE_POST_META_KEY, true );
		$exam_id        = absint( $exam_id );
		$exam_post_type = get_post_type( $exam_id );

		if ( amrlms_get_post_type_slug( 'exam' ) !== get_post_type( $exam_id ) ) {
			$exam_id = 0;
		}
	}

	return $exam_id;
}

/**
 * Updates the Course to Exam challenge association.
 *
 * @since 4.0.0
 *
 * @param int     $course_id Course ID.
 * @param int     $exam_id   Exam ID.
 * @param boolean $remove    Optional. Whether to remove the exam from the course. Default false.
 *
 * @return boolean true on action success otherwise false.
 */
function amrlms_update_course_exam_challenge( $course_id = 0, $exam_id = 0, $remove = false ) {
	$action_success = false;

	$course_id = absint( $course_id );
	$exam_id   = absint( $exam_id );

	if ( ( empty( $exam_id ) ) && ( true !== $remove ) ) {
		$remove = true;
	}

	if ( true === $remove ) {
		$exam_enrolled = amrlms_get_course_exam_challenge( $course_id );
		$exam_enrolled = absint( $exam_enrolled );
		if ( ! empty( $exam_enrolled ) ) {
			$action_success = (bool) delete_post_meta( $course_id, AMRLMS_EXAM_CHALLENGE_POST_META_KEY );
			if ( true === $action_success ) {
				/**
				 * Fires after the exam challenge is removed from the course meta.
				 *
				 * @since 4.0.0
				 *
				 * @param int $course_id Course ID.
				 * @param int $exam_id   Exam ID.
				 */
				do_action( 'amrlms_removed_course_exam_challenge', $course_id, $exam_enrolled );
			}
		}
	} elseif ( ( true !== $remove ) && ( ! empty( $course_id ) ) && ( ! empty( $exam_id ) ) ) {
		$action_success = (bool) update_post_meta( $course_id, AMRLMS_EXAM_CHALLENGE_POST_META_KEY, $exam_id );
		if ( true === $action_success ) {
			/**
			 * Fires after the course is added to the exam challenge meta.
			 *
			 * @since 4.0.0
			 *
			 * @param int $course_id Course ID.
			 * @param int $exam_id   Exam ID.
			 */
			do_action( 'amrlms_added_course_exam_challenge', $course_id, $exam_id );
		}
	}

	return $action_success;
}

/**
 * Get the Course Exam Challenge Status label from slug.
 *
 * @since 4.0.0
 *
 * @param string $status_slug Course Exam Challenge Status slug.
 *
 * @return string|null.
 */
function amrlms_course_exam_challenge_status_label( $status_slug = '' ) {
	global $amrlms_exam_challenge_statuses;

	if ( ( ! empty( $status_slug ) ) && ( isset( $amrlms_exam_challenge_statuses[ $status_slug ] ) ) ) {
		return $amrlms_exam_challenge_statuses[ $status_slug ];
	}
}

/**
 * Get the user's course exam challenge status.
 *
 * @since 4.0.0
 *
 * @param int $user_id      User ID.
 * @param int $course_id    Course ID.
 *
 * @return string key from $amrlms_exam_challenge_statuses or empty.
 */
function amrlms_get_user_course_exam_challenge_status( $user_id = 0, $course_id = 0 ) {
	$user_id   = absint( $user_id );
	$course_id = absint( $course_id );

	if ( ( empty( $user_id ) ) || ( empty( $course_id ) ) ) {
		return '';
	}

	$exam_id = (int) amrlms_get_course_exam_challenge( $course_id );
	if ( empty( $exam_id ) ) {
		return '';
	}

	$exam_activity = amrlms_get_user_course_exam_activity( $user_id, $course_id, $exam_id );
	return amrlms_grade_user_course_exam_activity( $exam_activity );
}

/**
 * Returns the question stats for a course challenge exam.
 *
 * @since 5.0.0
 *
 * @param int                       $exam_id       The exam ID.
 * @param AMRLMS_Model_Activity|null $exam_activity The exam activity object or null.
 *
 * @return array{total: int, correct: int, incorrect: int, percentage: float} The question stats.
 */
function amrlms_course_challenge_exam_get_questions_stats( int $exam_id, ?AMRLMS_Model_Activity $exam_activity ): array {
	$question_stats = [
		'total'      => 0,
		'correct'    => 0,
		'incorrect'  => 0,
		'percentage' => 0.,
	];

	$exam_model = AMRLMS_Factory_Post::exam( $exam_id );

	if (
		! $exam_model
		|| ! $exam_model instanceof AMRLMS_Model_Exam
	) {
		return $question_stats;
	}

	$question_stats['total'] = $exam_model->get_questions_count();

	// Loop through the activity meta to grab the questions stats.

	if ( $exam_activity instanceof AMRLMS_Model_Activity ) {
		foreach ( $exam_activity->activity_meta as $activity ) {
			switch ( $activity->activity_meta_key ) {
				case 'questions_correct':
					$question_stats['correct'] = Cast::to_int( $activity->activity_meta_value );
					break;
				case 'questions_percentage':
					$question_stats['percentage'] = Cast::to_float( $activity->activity_meta_value );
					break;
				default:
					break;
			}
		}

		$question_stats['incorrect'] = $question_stats['total'] - $question_stats['correct'];
	}

	return $question_stats;
}

/**
 * Grade the user's course exam activity record.
 *
 * @since 4.0.0
 * @param array $exam_activity AMRLMS_Model_Activity instance or null.
 * @return string status slug of activity. VAlues 'passed', 'failed', 'not_taken'.
 */
function amrlms_grade_user_course_exam_activity( $exam_activity ) {
	if ( is_object( $exam_activity ) && ( is_a( $exam_activity, 'AMRLMS_Model_Activity' ) ) ) {
		if ( true === $exam_activity->activity_status ) {
			return 'passed';
		} else {
			return 'failed';
		}
	} else {
		return 'not_taken';
	}
}

/**
 * Get the User Course Exam Challenge Activity and Meta record.
 *
 * @since 4.0.0
 *
 * @param int $user_id      User ID.
 * @param int $course_id    Course ID.
 * @param int $exam_id      Exam ID.
 *
 * return object|null The activity object (AMRLMS_Model_Activity) or null if not found.
 */
function amrlms_get_user_course_exam_activity( $user_id = 0, $course_id = 0, $exam_id = 0 ) {
	$user_id   = absint( $user_id );
	$course_id = absint( $course_id );
	$exam_id   = absint( $exam_id );

	$activity = null;

	if ( ( ! empty( $user_id ) ) && ( ! empty( $exam_id ) ) ) {
		$args = array(
			'course_id'     => $course_id,
			'user_id'       => $user_id,
			'post_id'       => $exam_id,
			'activity_type' => 'exam',
		);

		$activity = amrlms_get_user_activity( $args );
		if ( ( is_object( $activity ) ) && ( property_exists( $activity, 'activity_id' ) ) && ( ! empty( $activity->activity_id ) ) ) {
			$activity = new AMRLMS_Model_Activity( $activity );

			// If we have an existing activity record we include the meta.
			$activity->activity_meta = (array) amrlms_get_user_activity_meta( $activity->activity_id );
		}
	}

	return $activity;
}

/**
 * Removes blocks from showing on Exam post type
 *
 * @since 4.0.0
 **/
function amrlms_exam_deregister_post_type_blocks() {
	if ( ! is_admin() ) {
		return;
	}

	$post_type = get_post_type( get_the_ID() );
	if ( amrlms_get_post_type_slug( 'exam' ) !== $post_type ) {
		wp_enqueue_script(
			'amrlms-deregister-post-type-blocks',
			plugins_url( 'gutenberg/blocks/deregister-exam-question-block.js', __DIR__ ),
			array( 'wp-blocks', 'wp-dom-ready', 'wp-edit-post' ),
			AMRLMS_SCRIPT_VERSION_TOKEN,
			false
		);
	}
}
add_action( 'enqueue_block_assets', 'amrlms_exam_deregister_post_type_blocks' );

/**
 * Returns message if current active theme is set to Legacy
 *
 * @since 4.0.0
 */
function amrlms_exam_legacy_theme_warning_message() {
	$general_setting_link = '<a href="' . esc_url( add_query_arg( array( 'page' => 'amrlms_lms_settings' ), admin_url( 'admin.php' ) ) . '#' ) . '">' . esc_html__( 'General Settings', 'amrlms' ) . '</a>';

	// translators: placeholders: Challenge Exams.
	$message = '<div class="notice notice-error is-dismissible"><p>' . sprintf( esc_html_x( 'You are using the Legacy Amr LMS theme which does not support %1$s, please visit %2$s to select a newer theme.', 'placeholders: Challenge Exams', 'amrlms' ), esc_html( amrlms_get_custom_label_lower( 'exams' ) ), $general_setting_link ) . '</p></div>';

	/**
	 * Filters message when Legacy theme is set for the exam CPT
	 *
	 * @since 4.0.0
	 *
	 * @param string $message The message when the theme is set to Legacy
	 * @return string $message The message when the theme is set to Legacy
	 */
	return apply_filters( 'amrlms_exam_legacy_theme_warning_message', $message );
}

/**
 * Handle Exam actions via AJAX requests from WP Profile page.
 *
 * @since 4.0.0
 */
function amrlms_exam_process_ajax() {
	if ( ! isset( $_POST['action'] ) ) {
		return;
	}
	$exam_action = esc_attr( $_POST['action'] );

	if ( ! isset( $_POST['user_id'] ) ) {
		return;
	}
	$user_id = absint( $_POST['user_id'] );
	if ( empty( $user_id ) ) {
		return;
	}

	if ( ! isset( $_POST['exam_id'] ) ) {
		return;
	}
	$exam_id = absint( $_POST['exam_id'] );
	if ( empty( $user_id ) ) {
		return;
	}

	if ( ! isset( $_POST['course_id'] ) ) {
		return;
	}
	$course_id = absint( $_POST['course_id'] );
	if ( empty( $course_id ) ) {
		return;
	}

	if ( ! isset( $_POST['exam_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( esc_attr( $_POST['exam_nonce'] ), 'amrlms-exam_nonce-' . $user_id . '-' . $exam_id . '-' . $course_id ) ) {
		return;
	}

	$user = get_user_by( 'id', $user_id );
	if ( ( ! $user ) || ( ! is_a( $user, 'WP_User' ) ) ) {
		return;
	}

	$exam = get_post( $exam_id );
	if ( ( ! $exam ) || ( ! is_a( $exam, 'WP_Post' ) ) || ( amrlms_get_post_type_slug( 'exam' ) !== $exam->post_type ) ) {
		return;
	}

	$course = get_post( $course_id );
	if ( ( ! $course ) || ( ! is_a( $course, 'WP_Post' ) ) || ( amrlms_get_post_type_slug( 'course' ) !== $course->post_type ) ) {
		return;
	}

	$course_exam_challenge = (int) amrlms_get_course_exam_challenge( $course_id );
	if ( $course_exam_challenge !== $exam_id ) {
		return;
	}

	$exam_activity_args = array(
		'course_id'     => $course_id,
		'user_id'       => $user_id,
		'post_id'       => $exam_id,
		'activity_type' => 'exam',
	);

	$json_data = array();

	switch ( $exam_action ) {
		case 'amrlms_exam_process_reset':
			$exam_activity = amrlms_get_user_activity( $exam_activity_args );
			if ( ( is_a( $exam_activity, 'AMRLMS_Model_Activity' ) ) && ( property_exists( $exam_activity, 'activity_id' ) ) && ( ! empty( $exam_activity->activity_id ) ) ) {
				amrlms_delete_user_activity( $exam_activity->activity_id );

				$course_exam_challenge_passed = Cast::to_int( amrlms_get_setting( $exam_id, 'exam_challenge_course_passed' ) );

				if ( empty( $course_exam_challenge_passed ) ) {
					$course_exam_challenge_passed = $course_id;
				}

				amrlms_delete_course_progress( $course_exam_challenge_passed, $user_id );

				$json_data['link_text'] = esc_html__( '(pending)', 'amrlms' );
				wp_send_json_success( $json_data );
			}

			break;

		case 'amrlms_exam_process_complete':
			$exam_activity = amrlms_get_user_activity( $exam_activity_args, true );
			if ( ( is_a( $exam_activity, 'AMRLMS_Model_Activity' ) ) && ( property_exists( $exam_activity, 'activity_id' ) ) && ( ! empty( $exam_activity->activity_id ) ) ) {
				$exam_activity = (array) $exam_activity;

				if ( true !== (bool) $exam_activity['activity_status'] ) {
					$exam_activity['activity_status'] = 1;

					$activity_timestamp = time();
					if ( empty( $exam_activity['activity_started'] ) ) {
						$exam_activity['activity_started'] = $activity_timestamp;
					}
					if ( empty( $exam_activity['activity_completed'] ) ) {
						$exam_activity['activity_completed'] = $activity_timestamp;
					}

					amrlms_update_user_activity( $exam_activity );

					// Set an activity meta field so we know the activity was completed manually.
					amrlms_update_user_activity_meta( $exam_activity['activity_id'], 'manual_complete_user_id', get_current_user_id() );
					amrlms_update_user_activity_meta( $exam_activity['activity_id'], 'manual_complete_time', $activity_timestamp );

					// Now set the associated course as complete.
					$course_exam_challenge_passed = (int) amrlms_get_setting( $exam_id, 'exam_challenge_course_passed' );
					if ( empty( $course_exam_challenge_passed ) ) {
						$course_exam_challenge_passed = $course_id;
					}
					amrlms_user_course_complete_all_steps( $user_id, $course_exam_challenge_passed );

					$json_data['link_text'] = esc_html__( '(pending)', 'amrlms' );
					wp_send_json_success( $json_data );
				}
			}

			break;

		default:
			break;
	}
}
add_action( 'wp_ajax_amrlms_exam_process_reset', 'amrlms_exam_process_ajax' );
add_action( 'wp_ajax_amrlms_exam_process_complete', 'amrlms_exam_process_ajax' );
