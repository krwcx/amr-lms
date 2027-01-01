<?php
/**
 * AmrLms Custom Label class.
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class to test the class-al-custom-label.php file.
 */
class AmrLms_Custom_Label {
	/**
	 * Button take this course.
	 *
	 * @since 4.5.0
	 *
	 * @var string
	 */
	public static $button_take_course = 'button_take_this_course';

	/**
	 * Button take this group.
	 *
	 * @since 4.5.0
	 *
	 * @var string
	 */
	public static $button_take_group = 'button_take_this_group';

	/**
	 * Button skip event.
	 *
	 * @since 4.12.0
	 *
	 * @var string
	 */
	public static $button_skip_event = 'button_skip_event';

	/**
	 * Get label based on key name.
	 *
	 * @param string $key Key name of setting field.
	 *
	 * @return string Label entered on settings page.
	 */
	public static function get_label( string $key ): string {
		$key = strtolower( $key );

		// Transactions have been renamed to Orders in version 4.19.0, so we need to support this case.
		switch ( $key ) {
			case 'order':
				$key = 'transaction';
				break;
			case 'orders':
				$key = 'transactions';
				break;
			default:
				break;
		}

		$labels = get_option( 'amrlms_settings_custom_labels', array() );
		if ( ! is_array( $labels ) ) {
			$labels = array();
		}

		if ( ! empty( $labels[ $key ] ) ) {
			$label = $labels[ $key ];
		} else {
			switch ( $key ) {
				case 'course':
					$label = esc_html__( 'Course', 'amrlms' );
					break;

				case 'courses':
					$label = esc_html__( 'Courses', 'amrlms' );
					break;

				case 'lesson':
					$label = esc_html__( 'Lesson', 'amrlms' );
					break;

				case 'lessons':
					$label = esc_html__( 'Lessons', 'amrlms' );
					break;

				case 'topic':
					$label = esc_html__( 'Topic', 'amrlms' );
					break;

				case 'topics':
					$label = esc_html__( 'Topics', 'amrlms' );
					break;

				case 'exam':
					$label = esc_html__( 'Challenge Exam', 'amrlms' );
					break;

				case 'exams':
					$label = esc_html__( 'Challenge Exams', 'amrlms' );
					break;

				case 'coupon':
					$label = esc_html__( 'Coupon', 'amrlms' );
					break;

				case 'coupons':
					$label = esc_html__( 'Coupons', 'amrlms' );
					break;

				case 'quiz':
					$label = esc_html__( 'Quiz', 'amrlms' );
					break;

				case 'quizzes':
					$label = esc_html__( 'Quizzes', 'amrlms' );
					break;

				case 'question':
					$label = esc_html__( 'Question', 'amrlms' );
					break;

				case 'questions':
					$label = esc_html__( 'Questions', 'amrlms' );
					break;

				case 'transaction':
					$label = esc_html__( 'Order', 'amrlms' );
					break;

				case 'transactions':
					$label = esc_html__( 'Orders', 'amrlms' );
					break;

				case 'group':
					$label = esc_html__( 'Group', 'amrlms' );
					break;

				case 'groups':
					$label = esc_html__( 'Groups', 'amrlms' );
					break;

				case 'group_leader':
					$label = esc_html__( 'Group Leader', 'amrlms' );
					break;

				case 'assignment':
					$label = esc_html__( 'Assignment', 'amrlms' );
					break;

				case 'assignments':
					$label = esc_html__( 'Assignments', 'amrlms' );
					break;

				case 'essay':
					$label = esc_html__( 'Essay', 'amrlms' );
					break;

				case 'essays':
					$label = esc_html__( 'Essays', 'amrlms' );
					break;

				case 'certificate':
					$label = esc_html__( 'Certificate', 'amrlms' );
					break;

				case 'certificates':
					$label = esc_html__( 'Certificates', 'amrlms' );
					break;

				case 'virtual_instructor':
					$label = esc_html__( 'Virtual Instructor', 'amrlms' );
					break;

				case 'virtual_instructors':
					$label = esc_html__( 'Virtual Instructors', 'amrlms' );
					break;

				case self::$button_take_course:
					$label = esc_html__( 'Take this Course', 'amrlms' );
					break;

				case self::$button_take_group:
					$label = esc_html__( 'Enroll in Group', 'amrlms' );
					break;

				case 'button_mark_complete':
					$label = esc_html__( 'Mark Complete', 'amrlms' );
					break;

				case self::$button_skip_event:
					$label = esc_html__( 'Skip Event', 'amrlms' );
					break;

				case 'button_click_here_to_continue':
					$label = esc_html__( 'Continue', 'amrlms' );
					break;

				case 'terms_of_service':
					$label = esc_html__( 'Terms of Service', 'amrlms' );
					break;

				case 'privacy_policy':
					$label = esc_html__( 'Privacy Policy', 'amrlms' );
					break;

				default:
					$label = '';
			}
		}

		/**
		 * Filters the value of label settings entered on the settings page.
		 * Used to filter label value in get_label function.
		 *
		 * @param string $label Label entered on settings page.
		 * @param string $key   Key name of setting field.
		 */
		return apply_filters( 'amrlms_get_label', $label, $key );
	}

	/**
	 * Get slug-ready string.
	 *
	 * @param string $key Key name of setting field.
	 *
	 * @return string Lowercase string.
	 */
	public static function label_to_lower( string $key ): string {
		$label = mb_strtolower(
			self::get_label( $key )
		);

		/**
		 * Filters value of label after converting it to the lowercase. Used to filter label values in label_to_lower function.
		 *
		 * @param string $label Label entered on settings page.
		 * @param string $key   Key name of setting field.
		 */
		return apply_filters( 'amrlms_label_to_lower', $label, $key );
	}

	/**
	 * Get slug-ready string.
	 *
	 * @param string $key Key name of setting field.
	 *
	 * @return string Slug-ready string.
	 */
	public static function label_to_slug( string $key ): string {
		$label = sanitize_title(
			self::get_label( $key )
		);

		/**
		 * Filters the value of the slug after the conversion from the label. Used to filter slug value in label_to_slug function.
		 *
		 * @deprecated 4.5.0 Use the {@see 'amrlms_label_to_slug'} filter instead.
		 *
		 * @param string $label Label entered on settings page.
		 * @param string $key   Key name of setting field.
		 */
		$label = apply_filters_deprecated(
			'label_to_slug',
			array( $label, $key ),
			'4.5.0',
			'amrlms_label_to_slug'
		);

		/**
		 * Filters the value of the slug after the conversion from the label. Used to filter slug value in label_to_slug function.
		 *
		 * @since 4.5.0
		 *
		 * @param string $label Label entered on settings page.
		 * @param string $key   Key name of setting field.
		 */
		return apply_filters( 'amrlms_label_to_slug', $label, $key );
	}
}

/**
 * Utility function to get a custom field label.
 *
 * @since 2.6.0
 *
 * @param string $field Field label to retrieve.
 *
 * @return string Field label. Empty of none found.
 */
function amrlms_get_custom_label( string $field ): string {
	return AmrLms_Custom_Label::get_label( $field );
}

/**
 * Utility function to get a custom field label lowercase.
 *
 * @since 2.6.0
 *
 * @param string $field Field label to retrieve.
 *
 * @return string Field label. Empty of none found.
 */
function amrlms_get_custom_label_lower( string $field ): string {
	return AmrLms_Custom_Label::label_to_lower( $field );
}

/**
 * Utility function to get a custom field label slug.
 *
 * @since 2.6.0
 *
 * @param string $field Field label to retrieve.
 *
 * @return string Field label. Empty of none found.
 */
function amrlms_get_custom_label_slug( string $field ): string {
	return AmrLms_Custom_Label::label_to_slug( $field );
}

/**
 * Get Course Step "Back to ..." label.
 *
 * @since 3.0.7
 *
 * @param string  $step_post_type The post_type slug of the post to return label for.
 * @param boolean $plural         True if the label should be the plural label. Default is false for single.
 *
 * @return string label.
 */
function amrlms_get_label_course_step_back( string $step_post_type, bool $plural = false ): string {
	$post_type_object = get_post_type_object( $step_post_type );

	if ( $post_type_object && is_a( $post_type_object, 'WP_Post_Type' ) ) {
		switch ( $step_post_type ) {
			case amrlms_get_post_type_slug( 'course' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Courses.
						esc_html_x( 'Back to %s', 'placeholder: Courses', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Course.
						esc_html_x( 'Back to %s', 'placeholder: Course', 'amrlms' ),
						$post_type_object->labels->singular_name
					);
				}
				break;

			case amrlms_get_post_type_slug( 'lesson' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Lessons.
						esc_html_x( 'Back to %s', 'placeholder: Lessons', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Lesson.
						esc_html_x( 'Back to %s', 'placeholder: Lesson', 'amrlms' ),
						$post_type_object->labels->singular_name
					);
				}
				break;

			case amrlms_get_post_type_slug( 'topic' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Topics.
						esc_html_x( 'Back to %s', 'placeholder: Topics', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Topic.
						esc_html_x( 'Back to %s', 'placeholder: Topic', 'amrlms' ),
						$post_type_object->labels->singular_name
					);

				}
				break;

			case amrlms_get_post_type_slug( 'quiz' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Quizzes.
						esc_html_x( 'Back to %s', 'placeholder: Quizzes', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Quiz.
						esc_html_x( 'Back to %s', 'placeholder: Quiz', 'amrlms' ),
						$post_type_object->labels->singular_name
					);
				}
				break;

			case amrlms_get_post_type_slug( 'question' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Questions.
						esc_html_x( 'Back to %s', 'placeholder: Questions', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Question.
						esc_html_x( 'Back to %s', 'placeholder: Question', 'amrlms' ),
						$post_type_object->labels->singular_name
					);

				}
				break;

			case amrlms_get_post_type_slug( 'transaction' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Transactions.
						esc_html_x( 'Back to %s', 'placeholder: Transactions', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Transaction.
						esc_html_x( 'Back to %s', 'placeholder: Transaction', 'amrlms' ),
						$post_type_object->labels->singular_name
					);
				}
				break;

			case amrlms_get_post_type_slug( 'group' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Groups.
						esc_html_x( 'Back to %s', 'placeholder: Groups', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Group.
						esc_html_x( 'Back to %s', 'placeholder: Group', 'amrlms' ),
						$post_type_object->labels->singular_name
					);
				}
				break;

			case amrlms_get_post_type_slug( 'assignment' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Assignments.
						esc_html_x( 'Back to %s', 'placeholder: Assignments', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Assignment.
						esc_html_x( 'Back to %s', 'placeholder: Assignment', 'amrlms' ),
						$post_type_object->labels->singular_name
					);
				}
				break;

			case amrlms_get_post_type_slug( 'essay' ):
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Essays.
						esc_html_x( 'Back to %s', 'placeholder: Essays', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Essay.
						esc_html_x( 'Back to %s', 'placeholder: Essay', 'amrlms' ),
						$post_type_object->labels->singular_name
					);
				}
				break;

			case amrlms_get_post_type_slug( 'certificate' ):
				if ( true === $plural ) {
					$step_label = esc_html__( 'Back to Certificates', 'amrlms' );
				} else {
					$step_label = esc_html__( 'Back to Certificate', 'amrlms' );
				}
				break;

			default:
				if ( true === $plural ) {
					$step_label = sprintf(
						// translators: placeholder: Post Type Plural label.
						esc_html_x( 'Back to %s', 'placeholder: Post Type Plural label', 'amrlms' ),
						$post_type_object->labels->name
					);
				} else {
					$step_label = sprintf(
						// translators: placeholder: Post Type Singular label.
						esc_html_x( 'Back to %s', 'placeholder: Post Type Singular label', 'amrlms' ),
						$post_type_object->labels->singular_name
					);
				}
				break;
		}
	} else {
		$step_label = sprintf(
			// translators: placeholder: Post Type slug.
			esc_html_x( 'Back to %s', 'placeholder: Post Type slug', 'amrlms' ),
			$step_post_type
		);
	}

	/**
	 * Filters value of course step back label. Used to update step back label in amrlms_get_label_course_step_back function.
	 *
	 * @param string  $step_label     Course Step `Back to ...` label.
	 * @param string  $step_post_type The post_type slug of the post to return label for.
	 * @param boolean $plural         True if the label should be the plural label.
	 */
	return apply_filters( 'amrlms_get_label_course_step_back', $step_label, $step_post_type, $plural );
}

/**
 * Get Course Step "Previous ..." label.
 *
 * @since 3.0.7
 *
 * @param string $step_post_type The post_type slug of the post to return label for.
 *
 * @return string label.
 */
function amrlms_get_label_course_step_previous( string $step_post_type ): string {
	$post_type_object = get_post_type_object( $step_post_type );

	if ( $post_type_object && is_a( $post_type_object, 'WP_Post_Type' ) ) {
		switch ( $step_post_type ) {
			case amrlms_get_post_type_slug( 'course' ):
				$step_label = sprintf(
					// translators: placeholder: Course.
					esc_html_x( 'Previous %s', 'placeholder: Course', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'lesson' ):
				$step_label = sprintf(
					// translators: placeholder: Lesson.
					esc_html_x( 'Previous %s', 'placeholder: Lesson', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'topic' ):
				$step_label = sprintf(
					// translators: placeholder: Topic.
					esc_html_x( 'Previous %s', 'placeholder: Topic', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'quiz' ):
				$step_label = sprintf(
					// translators: placeholder: Quiz.
					esc_html_x( 'Previous %s', 'placeholder: Quiz', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'question' ):
				$step_label = sprintf(
					// translators: placeholder: Question.
					esc_html_x( 'Previous %s', 'placeholder: Question', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'transaction' ):
				$step_label = sprintf(
					// translators: placeholder: Transaction.
					esc_html_x( 'Previous %s', 'placeholder: Transaction', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'group' ):
				$step_label = sprintf(
					// translators: placeholder: Group.
					esc_html_x( 'Previous %s', 'placeholder: Group', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'assignment' ):
				$step_label = sprintf(
					// translators: placeholder: Assignment.
					esc_html_x( 'Previous %s', 'placeholder: Assignment', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'essay' ):
				$step_label = sprintf(
					// translators: placeholder: Essay.
					esc_html_x( 'Previous %s', 'placeholder: Essay', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'certificate' ):
				$step_label = esc_html__( 'Previous Certificate', 'amrlms' );
				break;

			default:
				$step_label = sprintf(
					// translators: placeholder: Post Type Singular label.
					esc_html_x( 'Previous %s', 'placeholder: Post Type Singular label', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;
		}
	} else {
		$step_label = sprintf(
			// translators: placeholder: Post Type slug.
			esc_html_x( 'Previous %s', 'placeholder: Post Type slug', 'amrlms' ),
			$step_post_type
		);
	}

	/**
	 * Filters value of course step previous label. Used to update step previous label in amrlms_get_label_course_step_previous function.
	 *
	 * @param string  $step_label     Course step `Previous ...` label.
	 * @param string  $step_post_type The post_type slug of the post to return label for.
	 */
	return apply_filters( 'amrlms_get_label_course_step_previous', $step_label, $step_post_type );
}

/**
 * Get Course Step "Next ..." label.
 *
 * @since 3.0.7
 *
 * @param string $step_post_type The post_type slug of the post to return label for.
 *
 * @return string label.
 */
function amrlms_get_label_course_step_next( string $step_post_type ): string {
	$post_type_object = get_post_type_object( $step_post_type );

	if ( $post_type_object && is_a( $post_type_object, 'WP_Post_Type' ) ) {
		switch ( $step_post_type ) {
			case amrlms_get_post_type_slug( 'course' ):
				$step_label = sprintf(
					// translators: placeholder: Course.
					esc_html_x( 'Next %s', 'placeholder: Course', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'lesson' ):
				$step_label = sprintf(
					// translators: placeholder: Lesson.
					esc_html_x( 'Next %s', 'placeholder: Lesson', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'topic' ):
				$step_label = sprintf(
					// translators: placeholder: Topic.
					esc_html_x( 'Next %s', 'placeholder: Topic', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'quiz' ):
				$step_label = sprintf(
					// translators: placeholder: Quiz.
					esc_html_x( 'Next %s', 'placeholder: Quiz', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'question' ):
				$step_label = sprintf(
					// translators: placeholder: Question.
					esc_html_x( 'Next %s', 'placeholder: Question', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'transaction' ):
				$step_label = sprintf(
					// translators: placeholder: Transaction.
					esc_html_x( 'Next %s', 'placeholder: Transaction', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'group' ):
				$step_label = sprintf(
					// translators: placeholder: Group.
					esc_html_x( 'Next %s', 'placeholder: Group', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'assignment' ):
				$step_label = sprintf(
					// translators: placeholder: Assignment.
					esc_html_x( 'Next %s', 'placeholder: Assignment', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'essay' ):
				$step_label = sprintf(
					// translators: placeholder: Essay.
					esc_html_x( 'Next %s', 'placeholder: Essay', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'certificate' ):
				$step_label = esc_html__( 'Next Certificate', 'amrlms' );
				break;

			default:
				$step_label = sprintf(
					// translators: placeholder: Post Type Singular label.
					esc_html_x( 'Next %s', 'placeholder: Post Type Singular label', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;
		}
	} else {
		$step_label = sprintf(
			// translators: placeholder: Post Type slug.
			esc_html_x( 'Next %s', 'placeholder: Post Type slug', 'amrlms' ),
			$step_post_type
		);
	}

	/**
	 * Filters value of course step next label. Used to update step next label in amrlms_get_label_course_step_next function.
	 *
	 * @param string  $step_label     Course step `Next ...` label.
	 * @param string  $step_post_type The post_type slug of the post to return label for.
	 */
	return apply_filters( 'amrlms_get_label_course_step_next', $step_label, $step_post_type );
}

/**
 * Get Course Step "... Page" label.
 *
 * This is used on the Admin are when editing a post type. There is a return link in the top-left.
 *
 * @since 3.0.7
 *
 * @param string $step_post_type The post_type slug of the post to return label for.
 *
 * @return string label.
 */
function amrlms_get_label_course_step_page( string $step_post_type ): string {
	$post_type_object = get_post_type_object( $step_post_type );

	if ( $post_type_object && is_a( $post_type_object, 'WP_Post_Type' ) ) {
		switch ( $step_post_type ) {
			case amrlms_get_post_type_slug( 'course' ):
				$step_label = sprintf(
					// translators: placeholder: Course.
					esc_html_x( '%s page', 'placeholder: Course', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'lesson' ):
				$step_label = sprintf(
					// translators: placeholder: Lesson.
					esc_html_x( '%s page', 'placeholder: Lesson', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'topic' ):
				$step_label = sprintf(
					// translators: placeholder: Topic.
					esc_html_x( '%s page', 'placeholder: Topic', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'quiz' ):
				$step_label = sprintf(
					// translators: placeholder: Quiz.
					esc_html_x( '%s page', 'placeholder: Quiz', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'question' ):
				$step_label = sprintf(
					// translators: placeholder: Question.
					esc_html_x( '%s page', 'placeholder: Question', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'transaction' ):
				$step_label = sprintf(
					// translators: placeholder: Transaction.
					esc_html_x( '%s page', 'placeholder: Transaction', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'group' ):
				$step_label = sprintf(
					// translators: placeholder: Group.
					esc_html_x( '%s page', 'placeholder: Group', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'assignment' ):
				$step_label = sprintf(
					// translators: placeholder: Assignment.
					esc_html_x( '%s page', 'placeholder: Assignment', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'essay' ):
				$step_label = sprintf(
					// translators: placeholder: Essay.
					esc_html_x( '%s page', 'placeholder: Essay', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;

			case amrlms_get_post_type_slug( 'certificate' ):
				$step_label = esc_html__( 'Certificate page', 'amrlms' );
				break;

			default:
				$step_label = sprintf(
					// translators: placeholder: Post Type Singular label.
					esc_html_x( '%s page', 'placeholder: Post Type Singular label', 'amrlms' ),
					$post_type_object->labels->singular_name
				);
				break;
		}
	} else {
		$step_label = sprintf(
			// translators: placeholder: Post Type slug.
			esc_html_x( '%s page', 'placeholder: Post Type slug', 'amrlms' ),
			$step_post_type
		);
	}

	/**
	 * Filters value of course step page label. Used to update step page label in amrlms_get_label_course_step_page function.
	 *
	 * @param string  $step_label     Course Step `... Page` label.
	 * @param string  $step_post_type The post_type slug of the post to return label for.
	 */
	return apply_filters( 'amrlms_get_label_course_step_page', $step_label, $step_post_type );
}
