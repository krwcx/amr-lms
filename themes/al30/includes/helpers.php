<?php
/**
 * AmrLms AL30 Helper functions.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Utilities\Cast;
use AmrLms\Core\Utilities\Color;
use StellarWP\AmrLms\StellarWP\Assets\Asset;
use StellarWP\AmrLms\StellarWP\Assets\Assets as Base_Assets;
use StellarWP\AmrLms\StellarWP\DB\DB;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amrlms_30_defs = array(
	'al_30_TEMPLATE_DIR' => AMRLMS_LMS_PLUGIN_DIR . 'themes/al30/templates/',
	'al_30_VER'          => '1.0',
);

foreach ( $amrlms_30_defs as $amrlms_30_definition => $amrlms_30_value ) {
	if ( ! defined( $amrlms_30_definition ) ) {
		define( $amrlms_30_definition, $amrlms_30_value ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.VariableConstantNameFound -- Used inside foreach loop
	}
}

require_once AMRLMS_LMS_PLUGIN_DIR . 'themes/al30/includes/shortcodes.php';

/**
 * Gets the breadcrumbs hierarchy.
 *
 * Builds an array of breadcrumbs for the current AmrLms post.
 *
 * @since 3.0.0
 *
 * @global WP_Post $post Global post object.
 *
 * @param int|WP_Post|null $post `WP_Post` object. Default to global $post.
 * @param array|false      $args Arguments used to generate breadcrumbs. Default is false.
 *
 * @return array The hierarchy of breadcrumbs.
 */
function amrlms_get_breadcrumbs( $post = null, $args = false ) {
	if ( null === $post ) {
		global $post;
	}

	if ( is_numeric( $post ) ) {
		$post = get_post( $post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- I suppose it's what they wanted.
	}

	if ( $args ) {
		extract( $args ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- Bad idea, but better keep it for now.
	}

	// Get the course ID of the current element.
	$course_id = amrlms_get_course_id( $post->ID );
	if ( empty( $course_id ) ) {
		return array();
	}

	$breadcrumbs = array(
		'course'  => array(
			'permalink' => amrlms_get_step_permalink( $course_id ),
			'title'     => get_the_title( $course_id ),
		),
		'current' => array(
			'permalink' => amrlms_get_step_permalink( $post->ID ),
			'title'     => get_the_title( $post->ID ),
		),
	);

	// If this is a topic or a quiz we might need a third hierarchy.
	switch ( get_post_type( $post->ID ) ) {
		case 'amrlms-topic':
			$lesson_id             = amrlms_course_get_single_parent_step( $course_id, $post->ID );
			$breadcrumbs['lesson'] = array(
				'permalink' => amrlms_get_step_permalink( $lesson_id ),
				'title'     => get_the_title( $lesson_id ),
			);
			break;
		case 'amrlms-quiz':
			// A quiz can have a parent of a course, lesson or topic...
			$parent_ids = amrlms_course_get_all_parent_step_ids( $course_id, $post->ID );
			if ( ! empty( $parent_ids ) ) {
				foreach ( $parent_ids as $parent_id ) {
					if ( get_post_type( $parent_id ) === amrlms_get_post_type_slug( 'topic' ) ) {
						$key = 'topic';
					} elseif ( get_post_type( $parent_id ) === amrlms_get_post_type_slug( 'lesson' ) ) {
						$key = 'lesson';
					} else {
						$key = '';
					}

					if ( ! empty( $key ) ) {
						$breadcrumbs[ $key ] = array(
							'permalink' => amrlms_get_step_permalink( $parent_id ),
							'title'     => get_the_title( $parent_id ),
						);
					}
				}
			}
			break;
	}

	/**
	 * Filters Breadcrumbs for the AmrLms post.
	 *
	 * @since 3.0.0
	 *
	 * @param array $breadcrumbs Hierarchy of breadcrumbs.
	 */
	$breadcrumbs = apply_filters( 'amrlms_breadcrumbs', $breadcrumbs );

	return $breadcrumbs;
}

/**
 * Gets the essay details.
 *
 * Returns details about essay such as points details and status.
 *
 * @since 3.0.0
 *
 * @param int|null $post_id Post ID of the essay.
 *
 * @return array|false An array of essay details.
 */
function amrlms_get_essay_details( $post_id = null ) {
	if ( null === $post_id ) {
		return false;
	}

	$essay = get_post( $post_id );

	if ( ! $essay || empty( $essay ) ) {
		return false;
	}

	$details = array(
		'points' => array(
			'awarded' => 0.0,
			'total'   => 0.0,
		),
		'status' => $essay->post_status,
	);

	$quiz_id     = get_post_meta( $post_id, 'quiz_id', true );
	$question_id = get_post_meta( $post_id, 'question_id', true );

	if ( ! empty( $quiz_id ) ) {
		$question_mapper = new WpProQuiz_Model_QuestionMapper();
		$question        = $question_mapper->fetchById( intval( $question_id ), null );
		if ( $question instanceof WpProQuiz_Model_Question ) {
			$submitted_essay_data = amrlms_get_submitted_essay_data( $quiz_id, $question_id, $essay );

			$details['points']['total'] = amrlms_format_course_points( $question->getPoints() );

			if ( isset( $submitted_essay_data['points_awarded'] ) ) {
				$details['points']['awarded'] = amrlms_format_course_points( $submitted_essay_data['points_awarded'] );
			}
		}
	}

	return $details;
}

/**
 * Checks if any AmrLms content type is complete.
 *
 * Works on lessons or topics, single function for simpler logic in the templates.
 *
 * @since 3.0.0
 *
 * @global WP_Post $post Global post object.
 *
 * @param int|WP_Post|null $post      `WP_Post` object. Default to global $post.
 * @param int|null         $user_id   The user to check against.
 * @param int|null         $course_id The course to check against (required for reusable content).
 *
 * @return bool Returns true if the item is complete otherwise false.
 */
function amrlms_is_item_complete( $post = null, $user_id = null, $course_id = null ) {
	$complete = false;

	if ( null === $post ) {
		global $post;
	}

	if ( is_numeric( $post ) ) {
		$post = get_post( $post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- I suppose it's what they wanted.
	}

	if ( null === $user_id ) {
		$user    = wp_get_current_user();
		$user_id = $user->ID;
	}

	if ( null === $course_id ) {
		$course_id = amrlms_get_course_id( $post->ID );
	}

	switch ( get_post_type( $post ) ) {
		case ( 'amrlms-lessons' ):
			$complete = amrlms_is_lesson_complete( $user_id, $post->ID, $course_id );
			break;
		case ( 'amrlms-topic' ):
			$complete = amrlms_is_topic_complete( $user_id, $post->ID, $course_id );
			break;
		case ( 'amrlms-quiz' ):
			break;
	}

	/**
	 * Filters whether the AmrLms content type is complete or not.
	 *
	 * @since 3.0.0
	 *
	 * @param bool $complete  Whether any AmrLms content is complete or not.
	 * @param int  $user_id   User ID.
	 * @param int  $post_id   Post ID.
	 * @param int  $course_id Course ID.
	 */
	return apply_filters( 'amrlms_is_item_complete', $complete, $user_id, $post->ID, $course_id );
}

/**
 * Gets the assignment progress.
 *
 * Returns details of assignment progress.
 *
 * @since 3.0.0
 *
 * @param array $assignments An array of assignment `WP_Post` objects.
 *
 * @return array An Associative array of assignment statistics with keys total, complete.
 */
function amrlms_get_assignment_progress( $assignments = null ) {
	$stats = array(
		'total'    => 0,
		'complete' => 0,
	);

	if ( null === $assignments || empty( $assignments ) ) {
		/**
		 * Filters progress of an assignment.
		 *
		 * @since 3.0.0
		 *
		 * @param array $stats An Associative array of assignment statistics with keys total, complete.
		 */
		return apply_filters( 'amrlms_get_assignment_progress', $stats );
	}

	foreach ( $assignments as $assignment ) {
		++$stats['total'];

		if ( amrlms_is_assignment_approved_by_meta( $assignment->ID ) ) {
			++$stats['complete'];
		}
	}

	/** This filter is documented in themes/al30/includes/helpers.php */
	return apply_filters( 'amrlms_get_assignment_progress', $stats );
}

/**
 * Gets the Lesson Progress.
 *
 * Return stats about the user's current progress within a lesson.
 *
 * @since 3.0.0
 *
 * @global WP_Post $post Global post object.
 *
 * @param int|WP_Post $post      Lesson `WP_Post` object or post ID. Default to global $post.
 * @param int         $course_id The course ID of the lesson.
 *
 * @return array{percentage: int, completed: int, total: int} An array of total steps, completed steps and percentage complete.
 */
function amrlms_lesson_progress( $post = null, $course_id = null ) {
	if ( null === $post ) {
		global $post;
	}

	if ( is_numeric( $post ) ) {
		$post = get_post( $post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- I suppose it's what they wanted.
	}

	if ( null === $course_id ) {
		$course_id = amrlms_get_course_id( $post->ID );
	}

	if ( 'amrlms-lessons' === get_post_type( $post->ID ) ) {
		$lesson_id = $post->ID;
	} else {
		$lesson_id = amrlms_course_get_single_parent_step( $course_id, $post->ID );
	}

	$topics = amrlms_topic_dots( $lesson_id, false, 'array', null, $course_id );

	if ( ! $topics || empty( $topics ) ) {
		return false;
	}

	$progress = array(
		'total'      => 0,
		'completed'  => 0,
		'percentage' => 0,
	);

	foreach ( $topics as $key => $topic ) {
		++$progress['total'];

		if ( isset( $topic->completed ) && $topic->completed ) {
			++$progress['completed'];
		}
	}

	/**
	 * Note: Since we're not counting quizzes at all in the lessons or topics we don't need to count quizzes
	 *
	 * @var [type]
	 */

	if ( 0 !== absint( $progress['completed'] ) ) {
		$progress['percentage'] = floor( $progress['completed'] / $progress['total'] * 100 );
	}

	/**
	 * Filters stats about the user's current progress within a lesson
	 *
	 * @since 3.0.0
	 *
	 * @param array{percentage: int, completed: int, total: int} $progress Lesson progress.
	 * @param WP_Post                                            $post     Post.
	 */
	return apply_filters( 'amrlms_lesson_progress', $progress, $post );
}

/**
 * Gets the count of the number of topics and quizzes for a lesson.
 *
 * Counts the number of topics, topic quizzes and lesson quizzes, and returns them as an array.
 *
 * @since 3.0.0
 *
 * @param int|WP_Post $lesson    Lesson `WP_Post` object.
 * @param int         $course_id The course ID of the lesson.
 *
 * @return array Count of topics and quizzes.
 */
function amrlms_get_lesson_content_count( $lesson, $course_id ) {
	$count = array(
		'topics'  => 0,
		'quizzes' => 0,
	);

	$quizzes       = amrlms_get_lesson_quiz_list( $lesson['post']->ID, get_current_user_id(), $course_id );
	$lesson_topics = amrlms_topic_dots( $lesson['post']->ID, false, 'array', null, $course_id );

	if ( ! empty( $quizzes ) ) {
		$count['quizzes'] += count( $quizzes );
	}

	if ( ! empty( $lesson_topics ) ) {
		foreach ( $lesson_topics as $topic ) {
			++$count['topics'];

			$quizzes = amrlms_get_lesson_quiz_list( $topic, null, $course_id );

			if ( ! $quizzes || empty( $quizzes ) ) {
				continue;
			}

			$count['quizzes'] += count( $quizzes );
		}
	}

	return $count;
}

/**
 * Outputs lesson row CSS class.
 *
 * Filterable string of class names populated based on lesson status and attributes.
 *
 * @since 3.0.0
 *
 * @param int|WP_Post $lesson     Lesson `WP_Post` object or post ID. Default to global $post.
 * @param int         $has_access Whether the lesson is accessible or not.
 * @param array       $topics     Topics within the Lesson.
 * @param array       $quizzes    Quizzes within the lesson.
 *
 * @return string|void Lesson row CSS class names.
 */
function amrlms_lesson_row_class( $lesson = null, $has_access = false, $topics = array(), $quizzes = array() ) {
	if ( null === $lesson ) {
		return;
	}

	/**
	 * Base classes.
	 *
	 * Class al-item-list-item   -- for styling
	 * Class al-item-lesson-item -- more specific
	 * Class al-lesson-item-{post_id}
	 * Class is_sample (if sample)
	 */
	$lesson_class = 'al-item-list-item al-item-lesson-item al-lesson-item-' . $lesson['post']->ID . ' ' . $lesson['sample'];

	$bypass_course_limits_admin_users = amrlms_can_user_bypass( get_current_user_id(), 'amrlms_course_lesson_not_available' );
	if ( true !== $bypass_course_limits_admin_users ) {
		$lesson_class .= ( ! empty( $lesson['lesson_access_from'] ) || ! $has_access ? ' amrlms-not-available' : '' );
	}
	// Complete or not complete.
	$lesson_class .= ' ' . ( 'completed' === $lesson['status'] ? 'amrlms-complete' : 'amrlms-incomplete' );

	// If expandable or not.
	if ( ! empty( $topics ) || ! empty( $quizzes ) ) {
		$lesson_class .= ' al-expandable';
	}

	if ( ( isset( $_GET['widget_instance']['widget_instance']['current_lesson_id'] ) && absint( $_GET['widget_instance']['widget_instance']['current_lesson_id'] ) === absint( $lesson['post']->ID ) ) ) {  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Data is only used for conditional and not further processed.
		$lesson_class .= ' al-current-lesson';
	}

	/**
	 * Filters lesson row CSS class names.
	 *
	 * @since 3.0.0
	 * @deprecated 4.5.0
	 *
	 * @param string $lesson_class Lesson row CSS class names.
	 * @param object $lesson       The lesson post object to evaluate
	 */
	$lesson_class = apply_filters_deprecated(
		'amrlms-lesson-row-class',
		array( $lesson_class, $lesson ),
		'4.5.0',
		'amrlms_lesson_row_class'
	);

	/**
	 * Filters lesson row CSS class names.
	 *
	 * @since 4.5.0
	 *
	 * @param string $lesson_class Lesson row CSS class names.
	 * @param object $lesson       The lesson post object to evaluate
	 */
	$lesson_class = apply_filters( 'amrlms_lesson_row_class', $lesson_class, $lesson );

	echo esc_attr( $lesson_class );
}

/**
 * Outputs the quiz row CSS classes.
 *
 * @since 3.0.0
 *
 * @param array  $quiz    The quiz details array.
 * @param string $context The context where quiz is shown.
 *
 * @return array{wrapper: string, preview: string, anchor: string} Quiz row CSS classes.
 */
function amrlms_quiz_row_classes( $quiz = null, $context = 'course' ) {
	$classes = array(
		'wrapper' => '',
		'anchor'  => '',
		'preview' => '',
	);

	if ( 'course' === $context ) {
		$classes['wrapper'] .= 'al-item-list-item al-item-list-item-quiz';
		$classes['preview'] .= 'al-item-list-item-preview';
		$classes['anchor']  .= 'al-item-name al-primary-color-hover';
	} else {
		$classes['wrapper'] .= 'al-table-list-item';
		$classes['preview'] .= 'al-table-list-item-quiz';
		$classes['anchor']  .= 'al-table-list-item-preview al-topic-row al-primary-color-hover';
	}

	$classes['wrapper'] .= ' ' . $quiz['sample'] . ' ' . ( 'completed' === $quiz['status'] ? 'amrlms-complete' : 'amrlms-incomplete' );

	/**
	 * Filters quiz row CSS classes.
	 *
	 * @since 3.0.0
	 *
	 * @param array{wrapper: string, preview: string, anchor: string} $classes Array of CSS classes with keys wrapper, preview, and anchor.
	 * @param array                                                   $quiz    The quiz array
	 * @param string                                                  $context The context where the quiz is being shown.
	 *
	 * @return array{wrapper: string, preview: string, anchor: string}
	 */
	return apply_filters( 'amrlms_quiz_row_classes', $classes, $quiz, $context );
}

/**
 * Gets the course step attributes.
 *
 * Populates an array of attributes about the step, if it's a sample or if it isn't currently available
 *
 * @since 4.2.0
 *
 * @param int $step_id   Post ID.
 * @param int $course_id Optional. Course ID.
 * @param int $user_id   Optional. User ID.
 *
 * @return array{icon: string, class: string, label: string}[] Array of step attributes.
 */
function amrlms_get_course_step_attributes( $step_id = 0, $course_id = 0, $user_id = 0 ) {
	$attributes = array();

	$step_id   = absint( $step_id );
	$course_id = absint( $course_id );
	$user_id   = absint( $user_id );

	if ( ! empty( $step_id ) ) {
		$step_post_type = get_post_type( $step_id );
		if ( in_array( $step_post_type, amrlms_get_post_types( 'course_steps' ), true ) ) {
			if ( empty( $course_id ) ) {
				$course_id = amrlms_get_course_id( $step_id );
			}

			if ( empty( $user_id ) ) {
				$user_id = get_current_user_id();
			}

			if ( amrlms_get_post_type_slug( 'lesson' ) === $step_post_type ) {
				$show_sample = true;
				$is_sample   = (bool) amrlms_is_sample( $step_id );
				if ( ( ! empty( $course_id ) ) && ( ! empty( $user_id ) ) ) {
					$has_access = (bool) amrlms_lms_has_access( $course_id, $user_id );
					if ( ( true === $has_access ) && ( true === $is_sample ) ) {
						$show_sample = false;

						/**
						 * Filters attributes of the step. Used to modify details about a lesson like label, icon and class name
						 *
						 * @since 4.2.0
						 *
						 * @param bool $show_sample True to show sample attributes. Default is false.
						 * @param int  $step_id     The step ID.
						 * @param int  $course_id   The step course ID.
						 * @param int  $user_id     The user ID.
						 */
						$show_sample = (bool) apply_filters( 'amrlms_course_step_attributes_show_sample', $show_sample, $step_id, $course_id, $user_id );
					}
				}
				if ( ( true === $is_sample ) && ( true === $show_sample ) ) {
					$attributes[] = array(
						// translators: placeholder: Lesson.
						'label' => sprintf( esc_html_x( 'Sample %s', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
						'icon'  => 'al-icon-unlocked',
						'class' => 'al-status-unlocked al-primary-color',
					);
				}
			}

			// External steps.

			if ( amrlms_course_steps_is_external( $step_id ) ) {
				$external_type = amrlms_course_steps_get_external_type( $step_id );

				$attendance_label = amrlms_course_steps_is_external_attendance_required( $step_id )
									? esc_html__( '(Required)', 'amrlms' )
									: esc_html__( '(Optional)', 'amrlms' );

				$attributes[] = [
					'label' => amrlms_course_steps_map_external_type_to_label( $external_type ) . ' ' . $attendance_label,
					'icon'  => 'al-icon-alert',
					'class' => 'al-status-alert',
				];
			}

			$bypass_course_limits_admin_users = amrlms_can_user_bypass( get_current_user_id(), 'amrlms_course_lesson_not_available' );
			if ( true !== $bypass_course_limits_admin_users ) {
				$step_access_from = al_lesson_access_from( $step_id, $user_id, $course_id );

				if ( ! empty( $step_access_from ) ) {
					$attributes[] = array(
						'label' => sprintf(
							// translators: placeholder: Date when lesson will be available.
							esc_html_x( 'Available on %s', 'placeholder: Date when lesson will be available', 'amrlms' ),
							amrlms_adjust_date_time_display( $step_access_from )
						),
						'class' => 'al-status-waiting al-tertiary-background',
						'icon'  => 'al-icon-calendar',
					);
				}
			}

			/**
			 * Filters attributes of the step. Used to modify details about a lesson like label, icon and class name
			 *
			 * @since 3.0.0
			 *
			 * @param array $attributes Array of lesson attributes.
			 * @param int   $step_id    The step ID.
			 * @param int   $course_id  The step course ID.
			 * @param int   $user_id    The user ID.
			 */
			$attributes = apply_filters( 'amrlms_course_step_attributes', $attributes, $step_id, $course_id, $user_id );
		}
	}

	return $attributes;
}

/**
 * Gets the template Part.
 *
 * Function to facilitate including sub-templates.
 *
 * @since 3.0.0
 *
 * @param string                   $filepath The path to the template file to include.
 * @param array<string,mixed>|null $args     Any variables to pass along to the template.
 * @param boolean                  $echo     Whether to print or return the template output. Default is false.
 *
 * @return ($echo is false ? string : void )
 */
function amrlms_get_template_part( $filepath, $args = null, $echo = false ) {
	// Keep this in the logic from AMR LMS core to allow the same overrides.
	$filepath = amrlms_LMS::get_template( $filepath, $args, null, true );

	if ( ( ! empty( $filepath ) ) && ( file_exists( $filepath ) ) ) {
		$args = is_null( $args ) ? array() : $args;

		ob_start();
		extract( $args ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- Bad idea, but better keep it for now.
		include $filepath;
		$output = ob_get_clean();

		if ( $echo ) {
			echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputting HTML from templates
		} else {
			return $output;
		}
	}
}

/**
 * Gets or prints the AmrLms status icon.
 *
 * Output the status icon for a course element. Simplifies template logic.
 *
 * @since 3.0.0
 *
 * @param string  $status    The current item's status, either not-completed or completed (based on current logic and labeling).
 * @param string  $post_type What post type we're checking against so this can be used for courses, lessons, topics, and quizzes.
 * @param array   $args      The arguments to get the status icon.
 * @param boolean $echo      True to print the output and false to return the output.
 *
 * @return void|string Returns the status icon markup if echo is false.
 */
function amrlms_status_icon( $status = 'not-completed', $post_type = null, $args = null, $echo = false ) {
	$class = 'al-status-icon ';

	$markup = '';

	if ( 'amrlms-quiz' !== $post_type ) {
		switch ( $status ) {
			case ( 'not-completed' ):
				$class .= 'al-status-incomplete';
				$markup = '<div class="' . $class . '" role="img" aria-label="' . esc_attr__( 'Not completed', 'amrlms' ) . '"></div>';
				break;
			case ( 'completed' ):
				$class .= 'al-status-complete al-secondary-background';
				$markup = '<div class="' . $class . '" role="img" aria-label="' . esc_attr__( 'Completed', 'amrlms' ) . '"><span class="al-icon-checkmark al-icon" aria-hidden="true"></span></div>';
				break;
			case ( 'progress' ):
			case ( 'in-progress' ):
				$class .= 'al-status-in-progress al-secondary-in-progress-icon';
				$markup = '<div class="' . $class . '" role="img" aria-label="' . esc_attr__( 'In progress', 'amrlms' ) . '"></div>';
				break;
			case ( 'not-started' ):
			default:
				$class .= 'al-status-incomplete';
				$markup = '<div class="' . $class . '" role="img" aria-label="' . esc_attr__( 'Not started', 'amrlms' ) . '"></div>';
				break;
		}
	} else {
		switch ( $status ) {
			case ( 'notcompleted' ):
			case ( 'failed' ):
				$text = esc_attr__( 'Incomplete', 'amrlms' );
				if ( $status === 'failed' ) {
					$text = esc_attr__( 'Failed', 'amrlms' );
				}

				$class .= 'al-quiz-incomplete';
				$markup = '<div class="' . $class . '" role="img" aria-label="' . esc_attr( $text ) . '"><span class="al-icon al-icon-quiz" aria-hidden="true"></span></div>';
				break;
			case ( 'completed' ):
			case ( 'passed' ):
				$text = esc_attr__( 'Completed', 'amrlms' );
				if ( $status === 'passed' ) {
					$text = esc_attr__( 'Passed', 'amrlms' );
				}

				$class .= 'al-quiz-complete al-secondary-color';
				$markup = '<div class="' . $class . '" role="img" aria-label="' . esc_attr( $text ) . '"><span class="al-icon al-icon-quiz" aria-hidden="true"></span></div>';
				break;
			case ( 'pending' ):
				$class .= 'al-quiz-pending';
				$markup = '<div class="' . $class . '" role="img" aria-label="' . esc_attr__( 'Pending', 'amrlms' ) . '"><span class="al-icon al-icon-quiz" aria-hidden="true"></span></div>';
				break;
		}
	}

	/**
	 * Filters status icon markup for the course element.
	 *
	 * @since 3.0.0
	 *
	 * @param string $markup    Icon markup.
	 * @param string $status    The current item's status.
	 * @param string $post_type What post type we're checking against so this can be used for courses, lessons, topics, and quizzes.
	 * @param array   $args      The arguments to get the status icon.
	 * @param boolean $echo      True to print the output and false to return the output.
	 */
	$markup = apply_filters( 'amrlms_status_icon', $markup, $status, $post_type, $args, $echo );

	if ( $echo ) {
		echo wp_kses_post( $markup );
	}

	return $markup;
}

/**
 * Gets or prints the AmrLms status bubble.
 * Output the status bubble of an element. Simplifies template logic.
 *
 * @since 3.0.0
 *
 * @param string $status  The current item's status, either incomplete or complete. Default 'incomplete'.
 * @param string $context The current context the bubble is being output, used for color management.
 * @param bool   $echo    True to print the output. Default true.
 *
 * @return ( $echo is true ? void : string ) Returns the status bubble markup or echoes it if $echo is true.
 */
function amrlms_status_bubble( $status = 'incomplete', $context = null, $echo = true ) {
	$bubble = '';

	switch ( $status ) {
		case 'In Progress':
		case 'progress':
		case 'incomplete':
			$bubble = '<div class="al-status al-status-progress al-primary-background">' . esc_html_x( 'In Progress', 'In Progress item status', 'amrlms' ) . '</div>';
			break;

		case 'complete':
		case 'completed':
		case 'Completed':
			$bubble = '<div class="al-status al-status-complete al-secondary-background">' . esc_html_x( 'Complete', 'In Progress item status', 'amrlms' ) . '</div>';
			break;

		case 'graded':
			$bubble = '<div class="al-status al-status-complete al-secondary-background">' . esc_html_x( 'Graded', 'In Progress item status', 'amrlms' ) . '</div>';
			break;

		case 'not_graded':
			$bubble = '<div class="al-status al-status-progress al-primary-background">' . esc_html_x( 'Not Graded', 'In Progress item status', 'amrlms' ) . '</div>';
			break;

		case '':
		default:
			break;
	}

	/**
	 * Filters item status bubble markup.
	 *
	 * @since 3.0.0
	 *
	 * @param string $bubble Status bubble markup.
	 * @param string $status The current item status
	 */
	$bubble = apply_filters( 'amrlms_status_bubble', $bubble, $status );

	if ( $echo ) {
		echo wp_kses_post( $bubble );
	} else {
		return $bubble;
	}
}

/**
 * Gets the course assignments.
 *
 * Returns `WP_query` object to get course assignments.
 *
 * @since 3.0.0
 *
 * @param int|null $course_id Course ID.
 * @param int|null $user_id   User ID.
 *
 * @return WP_Query|false Return `WP_Query` object if there are assignments in course otherwise false.
 */
function amrlms_get_course_assignments( $course_id = null, $user_id = null ) {
	if ( null === $course_id ) {
		$course_id = get_the_ID();
	}

	if ( null === $user_id ) {
		$user    = wp_get_current_user();
		$user_id = $user->ID;
	}

	$args = array(
		'posts_per_page' => -1,
		'post_type'      => 'amrlms-assignment',
		'meta_query'     => array(
			'relation' => 'AND',
			array(
				'key'   => 'course_id',
				'value' => $course_id,
			),
			array(
				'key'   => 'user_id',
				'value' => $user_id,
			),
		),
	);

	$assignments = new WP_Query( $args );

	if ( ! $assignments->have_posts() ) {
		return false;
	}

	return $assignments;
}

add_action( 'wp_enqueue_scripts', 'amrlms_30_remove_legacy_css' );
/**
 * Removes the legacy css.
 *
 * Fires on `wp_enqueue_scripts` hook.
 *
 * @since 3.1.4
 */
function amrlms_30_remove_legacy_css() {
	$styles = array(
		'amrlms_front_css',
		'amrlms_style',
		'amrlms_quiz_front',
	);

	foreach ( $styles as $handle ) {
		wp_dequeue_style( $handle );
	}
}

/**
 * Gets the user statistics.
 *
 * @since 3.0.0
 *
 * @param int|null $user_id The ID of the user. Defaults to current logged in user.
 *
 * @return array{
 *     courses: int,
 *     completed: int,
 *     points: int,
 *     certificates: int
 * } An array of user statistics.
 */
function amrlms_get_user_stats( $user_id = null ) {
	$user_id    = null === $user_id ? get_current_user_id() : absint( $user_id );
	$course_ids = amrlms_user_get_enrolled_courses(
		$user_id,
		[
			'post_status' => 'publish',
		],
		true
	);

	$stats = array(
		'courses'      => count( $course_ids ),
		'points'       => amrlms_get_user_course_points( $user_id ),
		'certificates' => amrlms_get_certificate_count( $user_id ),
		'completed'    => 0,
	);

	if ( ! empty( $course_ids ) ) {
		$user_activity_table_name = AMRLMS_DB::get_table_name( 'user_activity' );

		$stats['completed'] = DB::table( DB::raw( $user_activity_table_name ) )
			->whereIn( 'post_id', $course_ids )
			->where( 'user_id', Cast::to_string( $user_id ) )
			->where( 'activity_type', 'course' )
			->where( 'activity_completed', '0', '>' )
			->count();
	}

	/**
	 * Filters AmrLms user stats. Used to modify user details like courses, points, certificates.
	 *
	 * @since 3.0.0
	 *
	 * @param array{
	 *      courses: int,
	 *      completed: int,
	 *      points: int,
	 *      certificates: int
	 *  }         $stats   User statistics.
	 * @param int $user_id User ID.
	 */
	$stats = apply_filters_deprecated(
		'amrlms-get-user-stats',
		[ $stats, $user_id ],
		'4.5.0',
		'amrlms_user_statistics'
	);

	/**
	 * Filters AmrLms user stats. Used to modify user details like courses, points, certificates.
	 *
	 * @since 4.5.0
	 *
	 * @param array{
	 *      courses: int,
	 *      completed: int,
	 *      points: int,
	 *      certificates: int
	 *  }         $stats   User statistics.
	 * @param int $user_id User ID.
	 */
	return apply_filters( 'amrlms_user_statistics', $stats, $user_id );
}

global $amrlms_in_focus_mode;
$amrlms_in_focus_mode = false;

add_filter( 'template_include', 'amrlms_30_focus_mode', 99 );

/**
 * Returns the focus template path if the focus mode is enabled.
 *
 * Fires on `template_include` hook.
 *
 * @since 3.0.0
 *
 * @param string $template The path of the template to include.
 *
 * @return string The path of the template to include.
 */
function amrlms_30_focus_mode( $template ) {
	$focus_mode = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'focus_mode_enabled' );
	if ( 'yes' !== $focus_mode ) {
		/**
		 * Seems this is only used here and above this function.
		 * Not sure what setting this global to true controls. Why set to true if FM is not enabled.
		 */
		global $amrlms_in_focus_mode;
		$amrlms_in_focus_mode = true;
	} else {
		$post_types = array(
			'amrlms-lessons',
			'amrlms-topic',
			'amrlms-assignment',
			'amrlms-quiz',
		);

		if ( in_array( get_post_type(), $post_types, true ) && is_singular( $post_types ) ) {
			$focus_index_template = amrlms_LMS::get_template( 'focus/index.php', null, false, true );
			if ( empty( $focus_index_template ) ) {
				$active_theme_base_dir = AmrLms_Theme_Register::get_active_theme_base_dir();
				if ( ( ! empty( $active_theme_base_dir ) ) && ( file_exists( trailingslashit( $active_theme_base_dir ) . 'templates/focus/index.php' ) ) ) {
					$focus_index_template = trailingslashit( $active_theme_base_dir ) . 'templates/focus/index.php';
				}
			}

			/**
			 * Allow override of the Focus Mode index template.
			 *
			 * @since 3.2.0
			 *
			 * @param string $focus_index_template Path to Focus Mode Index Template.
			 */
			$template = apply_filters( 'amrlms_al30_focus_mode_template_index', $focus_index_template );
		}
	}

	return $template;
}

add_filter( 'amrlms_template_filename', 'amrlms_30_template_filename', 1000, 5 );

/**
 * Gets the template file path by name.
 * Fires on `amrlms_template_filename` hook.
 *
 * Features specific to the Modern AL30 theme will filter at a later priority.
 * As a result, they will expect the alternate filepath defined by this method.
 *
 * @since 3.0.3
 *
 * @param string  $filepath         Template file path.
 * @param string  $name            Template name.
 * @param array   $args            Template data.
 * @param boolean $echo            Whether to echo the template output or not.
 * @param boolean $return_file_path Whether to return file or path or not.
 *
 * @return string Returns template file path.
 */
function amrlms_30_template_filename( $filepath = '', $name = '', $args = array(), $echo = false, $return_file_path = false ) {
	/**
	 * The Transition Routes array contains the legacy template filename as the key
	 * and the value is the alternate filename to be used.
	 */
	$transition_template_filenames = array(
		// AMR LMS Core templates.
		'course.php'                                  => 'course.php',
		'lesson.php'                                  => 'lesson.php',
		'topic.php'                                   => 'topic.php',
		'quiz.php'                                    => 'quiz.php',

		// AMR LMS Core Shortcode templates.
		'profile.php'                                 => 'shortcodes/profile.php',
		'al_course_list.php'                          => 'shortcodes/al_course_list.php',
		'course_list_template.php'                    => 'shortcodes/course_list_template.php',
		'al_topic_list.php'                           => 'shortcodes/al_topic_list.php',
		'user_groups_shortcode.php'                   => 'shortcodes/user_groups_shortcode.php',
		'course_content_shortcode.php'                => 'shortcodes/course_content_shortcode.php',

		// AMR LMS Core Widgets.
		'course_navigation_widget.php'                => 'widgets/course-navigation.php',
		'course_progress_widget.php'                  => 'widgets/course-progress.php',

		// AMR LMS Core Messages.
		'amrlms_course_prerequisites_message.php'  => 'modules/messages/prerequisites.php',
		'amrlms_course_points_access_message.php'  => 'modules/messages/course-points.php',
		'amrlms_course_lesson_not_available.php'   => 'modules/messages/lesson-not-available.php',

		// AMR LMS Core Modules.
		'amrlms_lesson_video.php'                  => 'modules/lesson-video.php',

		'amrlms_lesson_assignment_upload_form.php' => false,

	);

	if ( ( ! empty( $filepath ) ) && ( isset( $transition_template_filenames[ $filepath ] ) ) ) {
		$filepath = $transition_template_filenames[ $filepath ];
	}

	return $filepath;
}

add_action( 'wp_enqueue_scripts', 'amrlms_30_template_assets' );

/**
 * Enqueues the al30 theme template assets.
 *
 * Fires on `wp_enqueue_scripts` hook.
 *
 * @since 3.0.0
 */
function amrlms_30_template_assets() {
	// If this function is being called then we are the active theme.
	$theme_template_url = AmrLms_Theme_Register::get_active_theme_base_url();

	// These assets really should be moved to the /templates directory since they are part of the theme.
	wp_register_style(
		'amrlms-front',
		$theme_template_url . '/assets/css/amrlms' . amrlms_min_asset() . '.css',
		[ 'dashicons' ],
		AMRLMS_SCRIPT_VERSION_TOKEN
	);

	wp_register_script( 'amrlms-front', $theme_template_url . '/assets/js/amrlms.js', array( 'jquery' ), AMRLMS_SCRIPT_VERSION_TOKEN, true );

	if ( get_post_type() === amrlms_get_post_type_slug( 'exam' ) ) {
		wp_register_script( 'amrlms-exam', $theme_template_url . '/assets/js/amrlms-exam' . amrlms_min_asset() . '.js', array(), AMRLMS_SCRIPT_VERSION_TOKEN, true );
	}

	// Enqueue the breakpoints asset.

	$breakpoint_asset = Base_Assets::instance()->get( 'amrlms-breakpoints' );

	if ( $breakpoint_asset instanceof Asset ) {
		$breakpoint_asset->enqueue();
	}

	wp_register_style( 'amrlms-quiz-front', $theme_template_url . '/assets/css/amrlms.quiz.front' . amrlms_min_asset() . '.css', array(), AMRLMS_SCRIPT_VERSION_TOKEN );

	wp_enqueue_style( 'amrlms-front' );
	wp_style_add_data( 'amrlms-front', 'rtl', 'replace' );
	wp_enqueue_script( 'amrlms-front' );

	if ( get_post_type() === amrlms_get_post_type_slug( 'exam' ) ) {
		wp_enqueue_script( 'amrlms-exam' );
	}

	wp_localize_script(
		'amrlms-front',
		'ldVars',
		array(
			'postID'      => get_the_ID(),
			'videoReqMsg' => esc_html__( 'You must watch the video before accessing this content', 'amrlms' ),
			'ajaxurl'     => admin_url( 'admin-ajax.php' ),
		)
	);

	if ( get_post_type() == 'amrlms-quiz' ) {
		wp_enqueue_style( 'amrlms-quiz-front' );
		wp_style_add_data( 'amrlms-quiz-front', 'rtl', 'replace' );
	}

	$dequeue_styles = array(
		'amrlms_pager_css',
		'amrlms_template_style_css',
	);

	foreach ( $dequeue_styles as $style ) {
		wp_dequeue_style( $style );
	}
}

add_action( 'enqueue_block_assets', 'amrlms_30_editor_scripts' );
/**
 * Enqueues the al30 theme editor scripts.
 *
 * Fires on `enqueue_block_assets` hook.
 *
 * @since 3.0.0
 */
function amrlms_30_editor_scripts() {
	if ( ! is_admin() ) {
		return;
	}

	amrlms_30_template_assets();
}

add_action( 'init', 'amrlms_30_nav_menus' );
/**
 * Registers the al30 theme nav menus.
 *
 * Fires on `init` hook.
 *
 * @since 3.0.0
 */
function amrlms_30_nav_menus() {
	register_nav_menus(
		/**
		 * Filters nav menu locations
		 *
		 * @since 3.0.0
		 *
		 * @param array $locations An Associative array of menu location identifiers (like a slug) and descriptive text.
		 */
		apply_filters(
			'amrlms_30_nav_menus',
			array(
				'al30_focus_mode' => esc_html__( 'Amr LMS: Focus Mode Dropdown', 'amrlms' ),
			)
		)
	);
}

/**
 * Gets the al30 theme position of the sidebar.
 *
 * @since 4.1.0
 *
 * @return string A string with the sidebar position.
 */
function amrlms_30_get_focus_mode_sidebar_position() {
	$sidebar_position = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'focus_mode_sidebar_position', 'default' );

	if ( is_rtl() ) {
		$sidebar_position = 'right' === $sidebar_position ? 'left' : $sidebar_position;
		return 'al-focus-position-rtl-' . $sidebar_position;
	}

	$sidebar_position = 'left' === $sidebar_position ? 'right' : $sidebar_position;
	return 'al-focus-position-' . $sidebar_position;
}

/**
 * Gets the al30 theme arrow class of the sidebar.
 *
 * @since 4.1.0
 *
 * @return string A string with the sidebar arrow class.
 */
function amrlms_30_get_focus_mode_sidebar_arrow_class() {
	$arrows = array(
		'al-focus-position-rtl-default' => 'al-icon-arrow-right',
		'al-focus-position-rtl-left'    => 'al-icon-arrow-left',
		'al-focus-position-default'     => 'al-icon-arrow-left',
		'al-focus-position-right'       => 'al-icon-arrow-right',
	);

	$sidebar_position = amrlms_30_get_focus_mode_sidebar_position();

	return isset( $arrows[ $sidebar_position ] ) ? $arrows[ $sidebar_position ] : 'al-icon-arrow-left';
}

/**
 * Gets the al30 theme custom focus menu items.
 *
 * @since 3.0.0
 *
 * @return array|false An array of menu items, otherwise false.
 */
function amrlms_30_get_custom_focus_menu_items() {
	$theme_locations = get_nav_menu_locations();

	if ( ! isset( $theme_locations['al30_focus_mode'] ) ) {
		return false;
	}

	$menu_obj = get_term( $theme_locations['al30_focus_mode'], 'nav_menu' );

	if ( ! $menu_obj || ! isset( $menu_obj->term_id ) ) {
		return false;
	}

	return wp_get_nav_menu_items( $menu_obj->term_id );
}

add_action( 'wp_enqueue_scripts', 'amrlms_30_custom_colors' );

/**
 * Enqueues the al30 theme custom colors style.
 *
 * Fires on `wp_enqueue_scripts` hook.
 *
 * @since 3.0.0
 */
function amrlms_30_custom_colors() {
	/**
	 * Grabs the set colors from the settings.
	 *
	 * If the set colors are invalid or empty, try to pull the colors from the matching Constants.
	 *
	 * If the Constants are empty or invalid, then the key will not exist in the resulting Array.
	 */
	$colors = wp_parse_args(
		array_filter(
			[
				'primary'   => sanitize_hex_color( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'color_primary' ) ),
				'secondary' => sanitize_hex_color( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'color_secondary' ) ),
				'tertiary'  => sanitize_hex_color( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'color_tertiary' ) ),
			]
		),
		array_filter(
			[
				'primary'   => sanitize_hex_color( constant( 'al_30_COLOR_PRIMARY' ) ),
				'secondary' => sanitize_hex_color( constant( 'al_30_COLOR_SECONDARY' ) ),
				'tertiary'  => sanitize_hex_color( constant( 'al_30_COLOR_TERTIARY' ) ),
			]
		)
	);

	// Protects against an edge case where al_30_COLOR_PRIMARY is empty or invalid.
	if ( ! empty( $colors['primary'] ) ) {
		// Attempt to pick a button text color that is accessible based on the chosen background color.
		$colors['primary_button_text'] = Color::pick_foreground_color( $colors['primary'], '#ffffff', '#000000' );
	}

	/**
	 * Filters default custom colors used in settings to set accent color, progress color, and notifications settings.
	 *
	 * @since 3.0.0
	 *
	 * @param array $custom_colors An Associative array of color name and values in hex code.
	 */
	$colors = apply_filters(
		'amrlms_30_custom_colors',
		$colors
	);

	/**
	 * Filters responsive videos setting value. Override the value of responsive video set in settings.
	 *
	 * @since 3.0.1
	 *
	 * @param string|int $responsive_video_setting Value is yes if enabled and empty string if disabled. Default is set to 0.
	 */
	$responsive_video = apply_filters( 'amrlms_30_responsive_video', AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'responsive_video_enabled' ) );

	/**
	 * Filters focus mode width setting value. Override the focus mode width set in settings.
	 *
	 * @since 3.0.5
	 *
	 * @param string $focus_width_setting Focus mode width. Default value is default.
	 */
	$focus_width = apply_filters( 'amrlms_30_focus_mode_width', AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'focus_mode_content_width' ) );

	ob_start();
	if ( ( isset( $colors['primary'] ) ) && ( ! empty( $colors['primary'] ) ) && ( al_30_COLOR_PRIMARY != $colors['primary'] ) ) {
		// Convert HEX to RGB for use with rgba().
		list( $r, $g, $b ) = sscanf( $colors['primary'], '#%02x%02x%02x' );

		$primary_rgb = "$r, $g, $b";
		?>
		.amrlms-wrapper .al-item-list .al-item-list-item.al-is-next,
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_questionListItem label:focus-within {
			border-color: <?php echo esc_attr( $colors['primary'] ); ?>;
		}

		/*
		.amrlms-wrapper a:not(.al-button):not(#quiz_continue_link):not(.al-focus-menu-link):not(.btn-blue):not(#quiz_continue_link):not(.al-js-register-account):not(#al-focus-mode-course-heading):not(#btn-join):not(.al-item-name):not(.al-table-list-item-preview):not(.al-lesson-item-preview-heading),
		 */

		.amrlms-wrapper .al-breadcrumbs a,
		.amrlms-wrapper .al-lesson-item.al-is-current-lesson .al-lesson-item-preview-heading,
		.amrlms-wrapper .al-lesson-item.al-is-current-lesson .al-lesson-title,
		.amrlms-wrapper .al-primary-color-hover:hover,
		.amrlms-wrapper .al-primary-color,
		.amrlms-wrapper .al-primary-color-hover:hover,
		.amrlms-wrapper .al-primary-color,
		.amrlms-wrapper .al-tabs .al-tabs-navigation .al-tab.al-active,
		.amrlms-wrapper .al-button.al-button-transparent,
		.amrlms-wrapper .al-button.al-button-reverse,
		.amrlms-wrapper .al-icon-certificate,
		.amrlms-wrapper .al-certificate-verification-link,
		.amrlms-wrapper .al-login-modal .al-login-modal-login .al-modal-heading,
		#wpProQuiz_user_content a,
		.amrlms-wrapper .al-item-list .al-item-list-item a.al-item-name:hover,
		.amrlms-wrapper .al-focus-comments__heading-actions .al-expand-button,
		.amrlms-wrapper .al-focus-comments__heading a,
		.amrlms-wrapper .al-focus-comments .comment-respond a,
		.amrlms-wrapper .al-focus-comment .al-comment-reply a.comment-reply-link:hover,
		.amrlms-wrapper .al-expand-button.al-button-alternate {
			color: <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}

		.amrlms-wrapper .al-focus-comment.bypostauthor>.al-comment-wrapper,
		.amrlms-wrapper .al-focus-comment.role-group_leader>.al-comment-wrapper,
		.amrlms-wrapper .al-focus-comment.role-administrator>.al-comment-wrapper {
			background-color:rgba(<?php echo esc_attr( $primary_rgb ); ?>, 0.03) !important;
		}


		.amrlms-wrapper .al-primary-background,
		.amrlms-wrapper .al-tabs .al-tabs-navigation .al-tab.al-active:after {
			background: <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}



		.amrlms-wrapper .al-course-navigation .al-lesson-item.al-is-current-lesson .al-status-incomplete,
		.amrlms-wrapper .al-focus-comment.bypostauthor:not(.ptype-amrlms-assignment) >.al-comment-wrapper>.al-comment-avatar img,
		.amrlms-wrapper .al-focus-comment.role-group_leader>.al-comment-wrapper>.al-comment-avatar img,
		.amrlms-wrapper .al-focus-comment.role-administrator>.al-comment-wrapper>.al-comment-avatar img {
			border-color: <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}



		.amrlms-wrapper .al-loading::before {
			border-top:3px solid <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}

		.amrlms-wrapper .al-button:hover:not([disabled]):not(.al-button-transparent):not(.al--ignore-inline-css),
		#amrlms-tooltips .al-tooltip:after,
		#amrlms-tooltips .al-tooltip,
		.al-tooltip:not(.al-tooltip--modern) [role="tooltip"],
		.amrlms-wrapper .al-primary-background,
		.amrlms-wrapper .btn-join:not(.al--ignore-inline-css),
		.amrlms-wrapper #btn-join:not(.al--ignore-inline-css),
		.amrlms-wrapper .al-button:not([disabled]):not(.al-button-reverse):not(.al-button-transparent):not(.al--ignore-inline-css),
		.amrlms-wrapper .al-expand-button:not([disabled]),
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button:not([disabled]):not(.wpProQuiz_button_reShowQuestion):not(.wpProQuiz_button_restartQuiz),
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button2:not([disabled]),
		.amrlms-wrapper .al-focus .al-focus-sidebar .al-course-navigation-heading,
		.amrlms-wrapper .al-focus-comments .form-submit #submit,
		.amrlms-wrapper .al-login-modal input[type='submit']:not([disabled]),
		.amrlms-wrapper .al-login-modal .al-login-modal-register:not([disabled]),
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_certificate a.btn-blue:not([disabled]),
		.amrlms-wrapper .al-focus .al-focus-header .al-user-menu .al-user-menu-items a:not([disabled]),
		#wpProQuiz_user_content table.wp-list-table thead th,
		#wpProQuiz_overlay_close:not([disabled]),
		.amrlms-wrapper .al-expand-button.al-button-alternate:not([disabled]) .al-icon {
			background-color: <?php echo esc_attr( $colors['primary'] ); ?> !important;
			color: <?php echo esc_attr( $colors['primary_button_text'] ); ?>;
		}

		.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:not([disabled]):not(:hover):not(:focus) .al-icon {
			background-color: <?php echo esc_attr( $colors['primary'] ); ?>;
		}

		.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:hover .al-icon,
		.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:focus .al-icon {
			border-color: <?php echo esc_attr( $colors['primary'] ); ?>;
			color: <?php echo esc_attr( $colors['primary'] ); ?>;
		}

		.amrlms-wrapper .al-button:focus:not(.al-button-transparent):not(.al--ignore-inline-css),
		.amrlms-wrapper .btn-join:focus:not(.al--ignore-inline-css),
		.amrlms-wrapper #btn-join:focus:not(.al--ignore-inline-css),
		.amrlms-wrapper .al-expand-button:focus,
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button:not(.wpProQuiz_button_reShowQuestion):focus:not(.wpProQuiz_button_restartQuiz),
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button2:focus,
		.amrlms-wrapper .al-focus-comments .form-submit #submit,
		.amrlms-wrapper .al-login-modal input[type='submit']:focus,
		.amrlms-wrapper .al-login-modal .al-login-modal-register:focus,
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_certificate a.btn-blue:focus {
			opacity: 0.75; /* Replicates the hover/focus states pre-4.21.3. */
			outline-color: <?php echo esc_attr( $colors['primary'] ); ?>;
		}

		.amrlms-wrapper .al-button:hover:not(.al-button-transparent):not(.al--ignore-inline-css),
		.amrlms-wrapper .btn-join:hover:not(.al--ignore-inline-css),
		.amrlms-wrapper #btn-join:hover:not(.al--ignore-inline-css),
		.amrlms-wrapper .al-expand-button:hover,
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button:not(.wpProQuiz_button_reShowQuestion):hover:not(.wpProQuiz_button_restartQuiz),
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button2:hover,
		.amrlms-wrapper .al-focus-comments .form-submit #submit,
		.amrlms-wrapper .al-login-modal input[type='submit']:hover,
		.amrlms-wrapper .al-login-modal .al-login-modal-register:hover,
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_certificate a.btn-blue:hover {
			background-color: <?php echo esc_attr( $colors['primary'] ); ?>; /* Replicates the hover/focus states pre-4.21.3. */
			opacity: 0.85; /* Replicates the hover/focus states pre-4.21.3. */
		}

		.amrlms-wrapper .al-item-list .al-item-search .al-closer:focus {
			border-color: <?php echo esc_attr( $colors['primary'] ); ?>;
		}

		.amrlms-wrapper .al-focus .al-focus-header .al-user-menu .al-user-menu-items:before {
			border-bottom-color: <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}

		.amrlms-wrapper .al-button.al-button-transparent:hover {
			background: transparent !important;
		}

		.amrlms-wrapper .al-button.al-button-transparent:focus {
			outline-color: <?php echo esc_attr( $colors['primary'] ); ?>;
		}

		.amrlms-wrapper .al-focus .al-focus-header .amrlms-mark-complete .amrlms_mark_complete_button:not(.al--ignore-inline-css),
		.amrlms-wrapper .al-focus .al-focus-header #amrlms-mark-complete #amrlms_mark_complete_button,
		.amrlms-wrapper .al-button.al-button-transparent,
		.amrlms-wrapper .al-button.al-button-alternate,
		.amrlms-wrapper .al-expand-button.al-button-alternate {
			background-color:transparent !important;
		}

		.amrlms-wrapper .al-focus-header .al-user-menu .al-user-menu-items a,
		.amrlms-wrapper .al-button.al-button-reverse:hover,
		.amrlms-wrapper .al-alert-success .al-alert-icon.al-icon-certificate,
		.amrlms-wrapper .al-alert-warning .al-button,
		.amrlms-wrapper .al-primary-background.al-status {
			color:white !important;
		}

		.amrlms-wrapper .al-status.al-status-unlocked {
			background-color: <?php echo esc_attr( amrlms_hex2rgb( $colors['primary'], '0.2' ) ); ?> !important;
			color: <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}

		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_addToplist {
			background-color: <?php echo esc_attr( amrlms_hex2rgb( $colors['primary'], '0.1' ) ); ?> !important;
			border: 1px solid <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}

		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_toplistTable th {
			background: <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}

		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_toplistTrOdd {
			background-color: <?php echo esc_attr( amrlms_hex2rgb( $colors['primary'], '0.1' ) ); ?> !important;
		}


		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_time_limit .wpProQuiz_progress {
			background-color: <?php echo esc_attr( $colors['primary'] ); ?> !important;
		}
		<?php
	}

	if ( ( isset( $colors['secondary'] ) ) && ( ! empty( $colors['secondary'] ) ) && ( al_30_COLOR_SECONDARY != $colors['secondary'] ) ) {
		?>

		.amrlms-wrapper #quiz_continue_link,
		.amrlms-wrapper .al-secondary-background,
		.amrlms-wrapper .amrlms_mark_complete_button:not(.al--ignore-inline-css),
		.amrlms-wrapper #amrlms_mark_complete_button,
		.amrlms-wrapper .al-status-complete,
		.amrlms-wrapper .al-alert-success .al-button,
		.amrlms-wrapper .al-alert-success .al-alert-icon {
			background-color: <?php echo esc_attr( $colors['secondary'] ); ?> !important;
		}

		.amrlms-wrapper #quiz_continue_link:focus,
		.amrlms-wrapper .amrlms_mark_complete_button:focus:not(.al--ignore-inline-css),
		.amrlms-wrapper #amrlms_mark_complete_button:focus,
		.amrlms-wrapper .al-alert-success .al-button:focus {
			outline-color: <?php echo esc_attr( $colors['secondary'] ); ?>;
		}

		.amrlms-wrapper .wpProQuiz_content a#quiz_continue_link {
			background-color: <?php echo esc_attr( $colors['secondary'] ); ?> !important;
		}

		.amrlms-wrapper .wpProQuiz_content a#quiz_continue_link:focus {
			outline-color: <?php echo esc_attr( $colors['secondary'] ); ?>;
		}

		.amrlms-wrapper .course_progress .sending_progress_bar {
			background: <?php echo esc_attr( $colors['secondary'] ); ?> !important;
		}

		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button_reShowQuestion:hover, .amrlms-wrapper .wpProQuiz_content .wpProQuiz_button_restartQuiz:hover {
			background-color: <?php echo esc_attr( $colors['secondary'] ); ?> !important;
			opacity: 0.75;
		}

		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button_reShowQuestion:focus,
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_button_restartQuiz:focus {
			outline-color: <?php echo esc_attr( $colors['secondary'] ); ?>;
		}

		.amrlms-wrapper .al-secondary-color-hover:hover,
		.amrlms-wrapper .al-secondary-color,
		.amrlms-wrapper .al-focus .al-focus-header .amrlms-mark-complete .amrlms_mark_complete_button:not(.al--ignore-inline-css),
		.amrlms-wrapper .al-focus .al-focus-header #amrlms-mark-complete #amrlms_mark_complete_button,
		.amrlms-wrapper .al-focus .al-focus-header .amrlms-mark-complete:after {
			color: <?php echo esc_attr( $colors['secondary'] ); ?> !important;
		}

		.amrlms-wrapper .al-secondary-in-progress-icon {
			border-left-color: <?php echo esc_attr( $colors['secondary'] ); ?> !important;
			border-top-color: <?php echo esc_attr( $colors['secondary'] ); ?> !important;
		}

		.amrlms-wrapper .al-alert-success {
			border-color: <?php echo esc_attr( $colors['secondary'] ); ?>;
			background-color: transparent !important;
			color: <?php echo esc_attr( $colors['secondary'] ); ?>;
		}

		<?php
	}

	if ( ( isset( $colors['tertiary'] ) ) && ( ! empty( $colors['tertiary'] ) ) && ( al_30_COLOR_TERTIARY != $colors['tertiary'] ) ) {
		?>

		.amrlms-wrapper .al-alert-warning {
			background-color:transparent;
		}

		.amrlms-wrapper .al-status-waiting,
		.amrlms-wrapper .al-alert-warning .al-alert-icon {
			background-color: <?php echo esc_attr( $colors['tertiary'] ); ?> !important;
		}

		.amrlms-wrapper .al-tertiary-color-hover:hover,
		.amrlms-wrapper .al-tertiary-color,
		.amrlms-wrapper .al-alert-warning {
			color: <?php echo esc_attr( $colors['tertiary'] ); ?> !important;
		}

		.amrlms-wrapper .al-tertiary-background {
			background-color: <?php echo esc_attr( $colors['tertiary'] ); ?> !important;
		}

		.amrlms-wrapper .al-alert-warning {
			border-color: <?php echo esc_attr( $colors['tertiary'] ); ?> !important;
		}

		.amrlms-wrapper .al-tertiary-background,
		.amrlms-wrapper .al-alert-warning .al-alert-icon {
			color:white !important;
		}

		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_reviewQuestion li.wpProQuiz_reviewQuestionReview,
		.amrlms-wrapper .wpProQuiz_content .wpProQuiz_box li.wpProQuiz_reviewQuestionReview {
			background-color: <?php echo esc_attr( $colors['tertiary'] ); ?> !important;
		}

		<?php
	}

	if ( isset( $focus_width ) && ! empty( $focus_width ) && 'default' !== $focus_width ) {
		?>
		.amrlms-wrapper .al-focus .al-focus-main .al-focus-content {
			max-width: <?php echo esc_attr( $focus_width ); ?>;
		}
		<?php
	}

	$custom_css = ob_get_clean();

	if ( ! empty( $custom_css ) ) {
		wp_add_inline_style( 'amrlms-front', $custom_css );
	}
}

/**
 * Mix two hex colors together.
 *
 * @since 4.22.0
 *
 * @param string $hex    Base hex color.
 * @param string $mix    Target hex color to mix in.
 * @param float  $weight Mix weight 0..1 (0 = base, 1 = target).
 * @return string Mixed hex color.
 */
function amrlms_al30_mix_hex( $hex, $mix, $weight ) {
	$hex = ltrim( (string) $hex, '#' );
	$mix = ltrim( (string) $mix, '#' );

	if ( ( 6 !== strlen( $hex ) ) || ( 6 !== strlen( $mix ) ) ) {
		return '#' . $hex;
	}

	$weight = max( 0.0, min( 1.0, (float) $weight ) );

	$r = (int) round( hexdec( substr( $hex, 0, 2 ) ) * ( 1 - $weight ) + hexdec( substr( $mix, 0, 2 ) ) * $weight );
	$g = (int) round( hexdec( substr( $hex, 2, 2 ) ) * ( 1 - $weight ) + hexdec( substr( $mix, 2, 2 ) ) * $weight );
	$b = (int) round( hexdec( substr( $hex, 4, 2 ) ) * ( 1 - $weight ) + hexdec( substr( $mix, 4, 2 ) ) * $weight );

	return sprintf( '#%02x%02x%02x', max( 0, min( 255, $r ) ), max( 0, min( 255, $g ) ), max( 0, min( 255, $b ) ) );
}

/**
 * Outputs `:root` overrides so the AL30 Modern design tokens inherit the
 * colors configured in Amr LMS Settings (Accent / Progress / Notifications / Error).
 *
 * The Modern UI (course, lesson, topic and group views) uses the CSS custom
 * properties from `modern.css` (`--al-color-primitives-*`). That stylesheet is
 * printed in the footer, so these overrides are emitted late in the footer to
 * win by source order.
 *
 * @since 4.22.0
 *
 * @return void
 */
function amrlms_al30_modern_color_tokens() {
	if ( ( ! class_exists( 'AmrLms_Theme_Register' ) ) || ( 'al30' !== AmrLms_Theme_Register::get_active_theme_key() ) ) {
		return;
	}

	$primary   = sanitize_hex_color( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'color_primary' ) );
	$secondary = sanitize_hex_color( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'color_secondary' ) );
	$tertiary  = sanitize_hex_color( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'color_tertiary' ) );
	$error     = sanitize_hex_color( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'color_error' ) );

	if ( empty( $primary ) && defined( 'al_30_COLOR_PRIMARY' ) ) {
		$primary = sanitize_hex_color( al_30_COLOR_PRIMARY );
	}
	if ( empty( $secondary ) && defined( 'al_30_COLOR_SECONDARY' ) ) {
		$secondary = sanitize_hex_color( al_30_COLOR_SECONDARY );
	}
	if ( empty( $tertiary ) && defined( 'al_30_COLOR_TERTIARY' ) ) {
		$tertiary = sanitize_hex_color( al_30_COLOR_TERTIARY );
	}
	if ( empty( $error ) && defined( 'al_30_COLOR_ERROR' ) ) {
		$error = sanitize_hex_color( al_30_COLOR_ERROR );
	}

	$tokens = array();

	// Accent (primary) -> blue primitives.
	if ( ! empty( $primary ) ) {
		$tokens['--al-color-primitives-pink-100'] = amrlms_al30_mix_hex( $primary, '#ffffff', 0.92 );
		$tokens['--al-color-primitives-pink-150'] = amrlms_al30_mix_hex( $primary, '#ffffff', 0.85 );
		$tokens['--al-color-primitives-pink-175'] = amrlms_al30_mix_hex( $primary, '#ffffff', 0.78 );
		$tokens['--al-color-primitives-pink-200'] = amrlms_al30_mix_hex( $primary, '#ffffff', 0.70 );
		$tokens['--al-color-primitives-pink-500'] = $primary;
		$tokens['--al-color-primitives-pink-800'] = amrlms_al30_mix_hex( $primary, '#000000', 0.45 );
	}

	// Progress (secondary) -> green primitives.
	if ( ! empty( $secondary ) ) {
		$tokens['--al-color-primitives-green-100'] = amrlms_al30_mix_hex( $secondary, '#ffffff', 0.88 );
		$tokens['--al-color-primitives-green-200'] = amrlms_al30_mix_hex( $secondary, '#ffffff', 0.75 );
		$tokens['--al-color-primitives-green-250'] = amrlms_al30_mix_hex( $secondary, '#ffffff', 0.60 );
		$tokens['--al-color-primitives-green-300'] = $secondary;
		$tokens['--al-color-primitives-green-500'] = amrlms_al30_mix_hex( $secondary, '#000000', 0.20 );
		$tokens['--al-color-primitives-green-800'] = amrlms_al30_mix_hex( $secondary, '#000000', 0.50 );
	}

	// Notifications / warnings (tertiary) -> yellow primitives.
	if ( ! empty( $tertiary ) ) {
		$tokens['--al-color-primitives-yellow-100'] = amrlms_al30_mix_hex( $tertiary, '#ffffff', 0.88 );
		$tokens['--al-color-primitives-yellow-200'] = amrlms_al30_mix_hex( $tertiary, '#ffffff', 0.70 );
		$tokens['--al-color-primitives-yellow-500'] = $tertiary;
		$tokens['--al-color-primitives-yellow-800'] = amrlms_al30_mix_hex( $tertiary, '#000000', 0.30 );
	}

	// Errors -> red primitives.
	if ( ! empty( $error ) ) {
		$tokens['--al-color-primitives-red-100'] = amrlms_al30_mix_hex( $error, '#ffffff', 0.90 );
		$tokens['--al-color-primitives-red-200'] = amrlms_al30_mix_hex( $error, '#ffffff', 0.72 );
		$tokens['--al-color-primitives-red-250'] = amrlms_al30_mix_hex( $error, '#ffffff', 0.45 );
		$tokens['--al-color-primitives-red-300'] = amrlms_al30_mix_hex( $error, '#ffffff', 0.25 );
		$tokens['--al-color-primitives-red-500'] = $error;
		$tokens['--al-color-primitives-red-800'] = amrlms_al30_mix_hex( $error, '#000000', 0.35 );
	}

	if ( empty( $tokens ) ) {
		return;
	}

	$css = ':root{';
	foreach ( $tokens as $name => $value ) {
		$css .= $name . ':' . $value . ';';
	}
	$css .= '}';

	echo '<style id="amrlms-al30-modern-color-tokens">' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized hex values only.
}
add_action( 'wp_footer', 'amrlms_al30_modern_color_tokens', 99 );

add_action( 'wp_ajax_al30_ajax_profile_search', 'amrlms_30_ajax_profile_search' );

/**
 * Gets the ajax profile search data.
 *
 * Fires on `wp_ajax_al30_ajax_profile_search` and `wp_ajax_nopriv_al30_ajax_profile_search` ajax action.
 *
 * @since 3.0.0
 */
function amrlms_30_ajax_profile_search() {
	if ( ( ! isset( $_GET['al-profile-search-nonce'] ) ) || ( empty( $_GET['al-profile-search-nonce'] ) ) || ( ! wp_verify_nonce( $_GET['al-profile-search-nonce'], 'amrlms_profile_course_search_nonce' ) ) ) {
		wp_send_json_error(
			array(
				'success' => false,
				'message' => __(
					'verify failed',
					'amrlms'
				),
			)
		);
	}

	ob_start();

	if ( ! isset( $_GET['shortcode_instance'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Used for conditional, no data processed
		wp_send_json_error(
			array(
				'success' => false,
				'message' => __(
					'No attributes passed in',
					'amrlms'
				),
			)
		);
	}

	amrlms_ajax_switch_to_site_locale();

	if ( isset( $_GET['profile_search'] ) ) {
		$atts['search']            = sanitize_text_field( $_GET['profile_search'] );
		$_GET['al-profile-search'] = sanitize_text_field( $_GET['profile_search'] );
	}

	/**
	 * Filters ajax profile search attributes.
	 *
	 * @since 3.0.0
	 *
	 * @param array $shortcode_instance Shortcode instance.
	 */
	$atts = apply_filters( 'amrlms_profile_ajax_search_atts', $_GET['shortcode_instance'] );

	$atts['alert_role'] = 'alert';

	echo amrlms_profile( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputs the AmrLms Profile template

	wp_send_json_success(
		array(
			'success' => true,
			'markup'  => ob_get_clean(),
		)
	);
}

add_action( 'wp_ajax_al30_ajax_pager', 'amrlms_30_ajax_pager' );
add_action( 'wp_ajax_nopriv_al30_ajax_pager', 'amrlms_30_ajax_pager' );

/**
 * Gets the al30 theme ajax pagination.
 *
 * Fires on `wp_ajax_al30_ajax_pager` and `wp_ajax_nopriv_al30_ajax_pager` ajax action.
 *
 * @since 3.0.0
 */
function amrlms_30_ajax_pager() {
	if ( ( ! isset( $_GET['pager_nonce'] ) ) || ( empty( $_GET['pager_nonce'] ) ) || ( ! wp_verify_nonce( $_GET['pager_nonce'], 'al30_ajax_pager' ) ) ) {
		wp_send_json_error(
			array(
				'success' => false,
				'message' => __(
					'No Pagination Match',
					'amrlms'
				),
			)
		);
	}

	amrlms_ajax_switch_to_site_locale();

	$course_id = ( isset( $_GET['course_id'] ) ? absint( $_GET['course_id'] ) : false );
	$lesson_id = ( isset( $_GET['lesson_id'] ) ? absint( $_GET['lesson_id'] ) : false );
	$group_id  = ( isset( $_GET['group_id'] ) ? absint( $_GET['group_id'] ) : false );

	$context = ( isset( $_GET['context'] ) ? esc_attr( $_GET['context'] ) : false );

	$widget_instance = ( isset( $_GET['widget_instance'] ) ? $_GET['widget_instance'] : array() );

	// Assumed Course Navigation Widget but always check.
	if ( isset( $widget_instance['widget_instance']['show_lesson_quizzes'] ) ) {
		$widget_instance['widget_instance']['show_lesson_quizzes'] = (bool) $widget_instance['widget_instance']['show_lesson_quizzes'];
	} else {
		$widget_instance['widget_instance']['show_lesson_quizzes'] = true;
	}

	if ( isset( $widget_instance['widget_instance']['show_topic_quizzes'] ) ) {
		$widget_instance['widget_instance']['show_topic_quizzes'] = (bool) $widget_instance['widget_instance']['show_topic_quizzes'];
	} else {
		$widget_instance['widget_instance']['show_topic_quizzes'] = true;
	}

	if ( isset( $widget_instance['widget_instance']['show_course_quizzes'] ) ) {
		$widget_instance['widget_instance']['show_course_quizzes'] = (bool) $widget_instance['widget_instance']['show_course_quizzes'];
	} else {
		$widget_instance['widget_instance']['show_course_quizzes'] = true;
	}

	$user    = wp_get_current_user();
	$user_id = ( is_user_logged_in() ? $user->ID : false );

	global $course_pager_results;

	$contexts_without_course_id = array(
		'profile',
		'profile_quizzes',
		'course_info_courses',
		'group_courses',
	);

	if ( ! in_array( $context, $contexts_without_course_id, true ) && ( ! isset( $course_id ) || empty( $course_id ) ) ) {
		wp_send_json_error(
			array(
				'success' => false,
				'message' => sprintf(
					// translators: placeholder: course.
					esc_html_x(
						'No %s ID supplied',
						'placeholder: course',
						'amrlms'
					),
					amrlms_get_custom_label( 'course' )
				),
			)
		);
	}

	if ( 'group_courses' === $context ) {
		if ( ! empty( $group_id ) ) {
			if ( amrlms_is_user_in_group( $user_id, $group_id ) ) {
				$has_access = true;
			} else {
				$has_access = false;
			}

			$group_course_ids = amrlms_get_group_courses_list( $group_id );
			ob_start();
			amrlms_get_template_part(
				'group/listing.php',
				array(
					'group_id'             => $group_id,
					'user_id'              => $user_id,
					'group_courses'        => $group_course_ids,
					'has_access'           => $has_access,
					'course_pager_results' => $course_pager_results,
				),
				true
			);
			$group_courses_list = ob_get_clean();

			wp_send_json_success(
				array(
					'success' => true,
					'markup'  => $group_courses_list,
				)
			);
		}
	}

	// We're paginating topics.
	if ( isset( $lesson_id ) && ! empty( $lesson_id ) ) {
		$all_topics = amrlms_topic_dots( $lesson_id, $course_id, 'array' );

		/**
		 * Filters topic ajax pagination arguments.
		 *
		 * @since 3.0.0
		 *
		 * @param array $pagination_arguments Topic pagination arguments
		 */
		$topic_pager_args = apply_filters(
			'al30_ajax_topic_pager_args', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Legacy prefix.
			array(
				'course_id' => $course_id,
				'lesson_id' => $lesson_id,
			)
		);

		$topics = amrlms_process_lesson_topics_pager( $all_topics, $topic_pager_args );

		if ( empty( $topics ) || ! $topics ) {
			wp_send_json_error(
				array(
					'success' => false,
					'message' => sprintf(
						// translators: No topics for this lesson.
						esc_html_x( 'No %1$s for this $2$s', 'placeholder: topics, lesson', 'amrlms' ),
						amrlms_get_custom_label_lower( 'topics' ),
						amrlms_get_custom_label_lower( 'lesson' )
					),
				)
			);
		}

		ob_start();

		foreach ( $topics as $key => $topic ) {
			amrlms_get_template_part(
				'topic/partials/row.php',
				array(
					'topic'     => $topic,
					'user_id'   => $user_id,
					'course_id' => $course_id,
				),
				true
			);
		}

		$topic_list = ob_get_clean();

		$nav_topics = '';

		if ( isset( $_GET['widget_instance'] ) ) {
			ob_start();

			foreach ( $topics as $key => $topic ) {
				amrlms_get_template_part(
					'widgets/navigation/topic-row.php',
					array(
						'topic'           => $topic,
						'course_id'       => $course_id,
						'user_id'         => $user_id,
						'widget_instance' => $widget_instance['widget_instance'],
					),
					true
				);
			}

			$nav_topics = ob_get_clean();
		}

		/**
		 * Add in quizzes if needed
		 *
		 * @var [type]
		 */

		$show_lesson_quizzes = true;

		if ( isset( $course_pager_results[ $lesson_id ]['pager'] ) && ! empty( $course_pager_results[ $lesson_id ]['pager'] ) ) :
			$show_lesson_quizzes = ( $course_pager_results[ $lesson_id ]['pager']['paged'] == $course_pager_results[ $lesson_id ]['pager']['total_pages'] ? true : false );
		endif;

		/**
		 * Filters whether to show quiz for a particular lesson or not.
		 *
		 * @since 3.0.0
		 *
		 * @param boolean $show_lesson_quizzes Boolean value determines whether to show a quiz or not.
		 * @param int     $lesson_id           Lesson ID.
		 * @param int     $course_id           Course ID.
		 * @param int     $user_id             User ID.
		 */
		$show_lesson_quizzes = apply_filters( 'amrlms-show-lesson-quizzes', $show_lesson_quizzes, $lesson_id, $course_id, $user_id ); // phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores -- Used in multiple places, better to keep it for now.

		if ( $show_lesson_quizzes ) {
			$quizzes = amrlms_get_lesson_quiz_list( $lesson_id, $user_id, $course_id );

			if ( $quizzes && ! empty( $quizzes ) ) {
				/**
				 * First add them to the lesson listing
				 *
				 * @var [type]
				 */

				ob_start();

				foreach ( $quizzes as $quiz ) {
					amrlms_get_template_part(
						'quiz/partials/row.php',
						array(
							'quiz'      => $quiz,
							'user_id'   => $user_id,
							'course_id' => $course_id,
							'context'   => 'lesson',
						),
						true
					);
				}

				$topic_list .= ob_get_clean();

				/**
				 * See if we should add them to the widget nav
				 *
				 * @var [type]
				 */

				if ( isset( $widget_instance['show_lesson_quizzes'] ) && true === (bool) $widget_instance['show_lesson_quizzes'] ) {
					ob_start();

					foreach ( $quizzes as $quiz ) {
						amrlms_get_template_part(
							'widgets/navigation/quiz-row.php',
							array(
								'course_id' => $course_id,
								'user_id'   => $user_id,
								'context'   => 'lesson',
								'quiz'      => $quiz,
							),
							true
						);
					}

					$nav_topics .= ob_get_clean();
				}
			}
		}

		ob_start();

		amrlms_get_template_part(
			'modules/pagination.php',
			array(
				'pager_results'   => $course_pager_results[ $lesson_id ]['pager'],
				'pager_context'   => 'course_topics',
				'href_query_arg'  => 'al-topic-page',
				'lesson_id'       => $lesson_id,
				'course_id'       => $course_id,
				'href_val_prefix' => $lesson_id . '-',
			),
			true
		);

		$pager = ob_get_clean();

		wp_send_json_success(
			array(
				'success'    => true,
				'context'    => $context,
				'topics'     => $topic_list,
				'nav_topics' => $nav_topics,
				'pager'      => $pager,
				'lesson_id'  => $lesson_id,
			)
		);
	} elseif ( 'course_lessons' === $context ) {
		$lesson_query_args          = amrlms_focus_mode_lesson_query_args( $course_id );
		$lessons                    = amrlms_30_get_course_navigation( $course_id, array(), $lesson_query_args );
		$has_access                 = amrlms_lms_has_access( $course_id );
		$lesson_progression_enabled = amrlms_lesson_progression_enabled( $course_id );
		$lesson_topics              = array();

		if ( ! empty( $lessons ) ) {
			foreach ( $lessons as $lesson ) { // @phpstan-ignore-line -- legacy code with wrong PHPDoc.

				$all_topics = amrlms_topic_dots( $lesson['post']->ID, false, 'array', null, $course_id );

				/** This filter is documented in themes/al30/includes/helpers.php */
				$topic_pager_args = apply_filters(
					'al30_ajax_topic_pager_args', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Legacy prefix.
					array(
						'course_id' => $course_id,
						'lesson_id' => $lesson['post']->ID,
					)
				);

				$lesson_topics[ $lesson['post']->ID ] = amrlms_process_lesson_topics_pager( $all_topics, $topic_pager_args );

				if ( ! empty( $lesson_topics[ $lesson['post']->ID ] ) ) {
					$has_topics = true;
				}
			}
		}

		$quizzes = amrlms_get_course_quiz_list( $course_id );

		ob_start();

		amrlms_get_template_part(
			'course/listing.php',
			array(
				'course_id'                  => $course_id,
				'user_id'                    => $user_id,
				'lessons'                    => $lessons,
				'lesson_topics'              => $lesson_topics,
				'quizzes'                    => $quizzes,
				'has_access'                 => $has_access,
				'course_pager_results'       => $course_pager_results,
				'lesson_progression_enabled' => $lesson_progression_enabled,
			),
			true
		);

		$lesson_list = ob_get_clean();

		// Need to adjust based on widget settings.
		$lessons = amrlms_get_course_lessons_list( $course_id, $user_id, $lesson_query_args );

		ob_start();

		amrlms_get_template_part(
			'widgets/navigation/rows.php',
			array(
				'course_id'            => $course_id,
				'widget_instance'      => ( isset( $widget_instance['widget_instance'] ) ? $widget_instance['widget_instance'] : false ),
				'lessons'              => $lessons,
				'course_pager_results' => $course_pager_results,
				'has_access'           => $has_access,
				'user_id'              => $user_id,
			),
			true
		);

		$nav_lessons = ob_get_clean();

		wp_send_json_success(
			array(
				'success'         => true,
				'context'         => $context,
				'lessons'         => $lesson_list,
				'nav_lessons'     => $nav_lessons,
				'course_id'       => $course_id,
				'widget_instance' => $widget_instance,
			)
		);
	} elseif ( 'profile' === $context ) {
		ob_start();

		if ( ! isset( $_GET['shortcode_instance'] ) ) {
			wp_send_json_error(
				array(
					'success' => false,
					'message' => __(
						'No attributes passed in',
						'amrlms'
					),
				)
			);
		}

		/**
		 * Filters ajax profile search attributes
		 *
		 * @since 3.0.0
		 *
		 * @param array $shortcode_instance Shortcode instance
		 */
		$atts = apply_filters( 'amrlms_profile_ajax_pagination_atts', $_GET['shortcode_instance'] );

		echo amrlms_profile( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputs the AmrLms Profile shortcode

		wp_send_json_success(
			array(
				'success' => true,
				'markup'  => ob_get_clean(),
			)
		);
	} elseif ( 'profile_quizzes' === $context ) {
		$quiz_attempts = amrlms_get_user_profile_quiz_attempts( $user_id );

		$paging_results = $_GET['pager_results'];
		$per_page       = intval( $paging_results['quiz_num'] );
		$course_id      = intval( $paging_results['quiz_course_id'] );

		$posts_per_page   = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_Per_Page', 'per_page' );
		$quizzes_per_page = ( 0 !== $per_page ? $per_page : $posts_per_page );
		if ( isset( $quiz_attempts[ $course_id ] ) ) {
			$quiz_attempts['total_quiz_items'] = count( $quiz_attempts[ $course_id ] );
			$quiz_attempts['total_quiz_pages'] = ceil( count( $quiz_attempts[ $course_id ] ) / $quizzes_per_page );
			$quiz_attempts['quizzes-paged']    = ( isset( $_GET['profile-quizzes'] ) ? intval( $_GET['profile-quizzes'] ) : 1 );
			if ( $quiz_attempts['total_quiz_items'] >= $quiz_attempts['total_quiz_pages'] ) {
				$quiz_attempts[ $course_id ] = array_slice( $quiz_attempts[ $course_id ], ( $quiz_attempts['quizzes-paged'] * $quizzes_per_page ) - $quizzes_per_page, $quizzes_per_page, false );
			}
		}

		ob_start();
		echo '<div class="al-item-contents">';
		// Need to output the quiz attempts template here for paginating across the al_profile quiz attempts for each quiz.
		amrlms_get_template_part(
			'shortcodes/profile/quizzes.php',
			array(
				'user_id'       => $user_id,
				'course_id'     => $course_id,
				'quiz_attempts' => $quiz_attempts,
			),
			true
		);
		$amrlms_profile_quiz_pager = array(
			'paged'          => $quiz_attempts['quizzes-paged'],
			'total_items'    => $quiz_attempts['total_quiz_items'],
			'total_pages'    => $quiz_attempts['total_quiz_pages'],
			'quiz_num'       => $per_page,
			'quiz_course_id' => $course_id,
		);

		if ( isset( $_GET['profile-quizzes'] ) ) {
			amrlms_get_template_part(
				'modules/pagination',
				array(
					'pager_results' => $amrlms_profile_quiz_pager,
					'pager_context' => 'profile_quizzes',
				),
				true
			);
		}
		echo '</div>';
		wp_send_json_success(
			array(
				'success' => true,
				'markup'  => ob_get_clean(),
			)
		);
	} elseif ( 'course_content_shortcode' === $context ) {
		ob_start();

		/**
		 * Filters course content shortcode ajax pagination arguments.
		 *
		 * @since 3.0.0
		 *
		 * @param array $shortcode_instance Shortcode instance
		 */
		$atts = apply_filters( 'amrlms_course_content_shortcode_ajax_pagination_atts', $_GET['shortcode_instance'] );

		if ( isset( $_GET['al-courseinfo-lesson-page'] ) ) {
			$atts['paged'] = intval( $_GET['al-courseinfo-lesson-page'] );
		}

		// On the AJAX Pager logic we don't want to include the outer wrappers.
		$atts['wrapper'] = 0;

		echo amrlms_course_content_shortcode( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputs the AmrLms Course Content shortcode

		wp_send_json_success(
			array(
				'success' => true,
				'markup'  => ob_get_clean(),
			)
		);
	} elseif ( 'course_info_courses' === $context ) {
		$args = array(
			'return' => true,
			'paged'  => ( isset( $_GET['al-user-status'] ) ? intval( $_GET['al-user-status'] ) : 1 ),
		);

		add_filter(
			'amrlms_course_info_paged',
			function ( $paged = 1, $context = '' ) {
				if ( ( 'registered' === $context ) && ( isset( $_GET['al-user-status'] ) ) && ( ! empty( $_GET['al-user-status'] ) ) ) {
					$paged = intval( $_GET['al-user-status'] );
				}

				return $paged;
			},
			10,
			2
		);

		/**
		 * Filters user stats widget ajax pagination arguments.
		 *
		 * @since 3.0.0
		 *
		 * @param array $shortcode_instance Shortcode instance
		 */
		$instance = apply_filters( 'amrlms_user_status_widget_ajax_pagination_atts', $_GET['shortcode_instance'] );

		if ( isset( $instance['registered_num'] ) ) {
			$args['registered_num'] = intval( $instance['registered_num'] );
		}

		if ( isset( $instance['registered_orderby'] ) ) {
			$args['registered_orderby'] = sanitize_text_field( $instance['registered_orderby'] );
		}

		if ( isset( $instance['registered_order'] ) ) {
			$args['registered_order'] = sanitize_text_field( $instance['registered_order'] );
		}

		if ( isset( $instance['isblock'] ) && ! empty( $instance['isblock'] ) ) {
			$instance['isblock'] = '1';
		}

		/*
		If we are using the new AmrLms User Status block, set the right context, else the old User Status widget is being used
		*/
		if ( '1' === $instance['isblock'] ) {
			$context         = 'block';
			$args['isblock'] = 'block';
		} else {
			$context         = 'widget';
			$args['isblock'] = '';
		}

		$course_info = amrlms_LMS::get_course_info( $user_id, $args );

		ob_start();

		amrlms_get_template_part(
			'shortcodes/user-status.php',
			array(
				'course_info'    => $course_info,
				'shortcode_atts' => $args,
				'context'        => $context,
			),
			true
		);

		wp_send_json_success(
			array(
				'success' => true,
				'markup'  => ob_get_clean(),
			)
		);
	}

	wp_send_json_error(
		array(
			'success' => false,
			'message' => __(
				'No Pagination Match',
				'amrlms'
			),
		)
	);
}

/**
 * Gets the focus mode lesson query arguments.
 *
 * @global WP_Post $post Global post object.
 *
 * @since 3.0.0
 *
 * @param int      $course_id               Course ID.
 * @param int|null $course_lessons_per_page Number of course lessons per page.
 *
 * @return array An array of query arguments to get lesson.
 */
function amrlms_focus_mode_lesson_query_args( $course_id, $course_lessons_per_page = null ) {
	global $post;

	$lesson_query_args = array();
	$instance          = array();

	if ( null === $course_lessons_per_page ) {
		$course_lessons_per_page = amrlms_get_course_lessons_per_page( $course_id );
	}

	if ( $course_lessons_per_page > 0 && ( $post instanceof WP_Post ) ) {
		if ( in_array( $post->post_type, array( 'amrlms-lessons', 'amrlms-topic', 'amrlms-quiz' ), true ) ) {
			$instance['current_step_id'] = $post->ID;
			if ( 'amrlms-lessons' === $post->post_type ) {
				$instance['current_lesson_id'] = $post->ID;
			} elseif ( in_array( $post->post_type, array( 'amrlms-topic', 'amrlms-quiz' ), true ) ) {
				$instance['current_lesson_id'] = amrlms_course_get_single_parent_step( $course_id, $post->ID, 'amrlms-lessons' );
				$instance['current_lesson_id'] = absint( $instance['current_lesson_id'] );
			}

			if ( ! empty( $instance['current_lesson_id'] ) ) {
				$course_lesson_ids = amrlms_course_get_steps_by_type( $course_id, 'amrlms-lessons' );
				if ( ! empty( $course_lesson_ids ) ) {
					$course_lessons_paged = array_chunk( $course_lesson_ids, $course_lessons_per_page, true );
					$lessons_paged        = 0;
					foreach ( $course_lessons_paged as $paged => $paged_set ) {
						if ( in_array( $instance['current_lesson_id'], $paged_set, true ) ) {
							$lessons_paged = $paged + 1;
							break;
						}
					}

					if ( ! empty( $lessons_paged ) ) {
						$lesson_query_args['pagination'] = 'true';
						$lesson_query_args['paged']      = $lessons_paged;
					}
				}
			} elseif ( in_array( $post->post_type, array( 'amrlms-quiz' ), true ) ) {
				// If here we have a global Quiz. So we set the pager to the max number.
				$course_lesson_ids = amrlms_course_get_steps_by_type( $course_id, 'amrlms-lessons' );
				if ( ! empty( $course_lesson_ids ) ) {
					$course_lessons_paged       = array_chunk( $course_lesson_ids, $course_lessons_per_page, true );
					$lesson_query_args['paged'] = count( $course_lessons_paged );
				}
			}
		}
	} elseif ( ( $post ) && ( is_a( $post, 'WP_Post' ) ) && ( in_array( $post->post_type, array( 'amrlms-lessons', 'amrlms-topic', 'amrlms-quiz' ), true ) ) ) {
			$instance['current_step_id'] = $post->ID;
		if ( 'amrlms-lessons' === $post->post_type ) {
			$instance['current_lesson_id'] = $post->ID;
		} elseif ( in_array( $post->post_type, array( 'amrlms-topic', 'amrlms-quiz' ), true ) ) {
			$instance['current_lesson_id'] = amrlms_course_get_single_parent_step( $course_id, $post->ID, 'amrlms-lessons' );
		}
	}

	return $lesson_query_args;
}

/**
 * Converts the hex color values to rgb.
 *
 * @since 3.0.0
 *
 * @param string            $color  Color value in hex format.
 * @param float|int|boolean $opacity The opacity of color.
 *
 * @return string Color value in rgb format.
 */
function amrlms_hex2rgb( $color, $opacity = false ) {
	$default = 'rgb(0,0,0)';

	// Return default if no color provided.
	if ( empty( $color ) ) {
		return $default;
	}

	// Sanitize $color if "#" is provided.
	if ( '#' === $color[0] ) {
		$color = substr( $color, 1 );
	}

	// Check if color has 6 or 3 characters and get values.
	if ( strlen( $color ) === 6 ) { // @phpstan-ignore-line -- strlen() returns an int.
		$hex = array( $color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5] );
	} elseif ( strlen( $color ) === 3 ) { // @phpstan-ignore-line -- strlen() returns an int.
		$hex = array( $color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2] );
	} else {
		return $default;
	}

	// Convert hexadecimal to rgb.
	$rgb = array_map( 'hexdec', $hex );

	// Check if opacity is set (rgba or rgb).
	if ( $opacity ) {
		if ( abs( $opacity ) > 1 ) {
			$opacity = 1.0;
		}
		$output = 'rgba(' . implode( ',', $rgb ) . ',' . $opacity . ')';
	} else {
		$output = 'rgb(' . implode( ',', $rgb ) . ')';
	}

	// Return rgb(a) color string.
	return $output;
}

/**
 * Gets the al30 theme course navigation.
 *
 * @since 3.0.0
 *
 * @global array $course_navigation_widget_pager Global course navigation widget pager.
 *
 * @param int   $course_id         Course ID.
 * @param array $widget_instance   An array of widget instance data.
 * @param array $lesson_query_args An array of query arguments to get lesson.
 *
 * @return string|void Course navigation HTML output.
 */
function amrlms_30_get_course_navigation( $course_id, $widget_instance = array(), $lesson_query_args = array() ) {
	$course = get_post( $course_id );

	if ( empty( $course->ID ) || $course_id != $course->ID ) {
		return;
	}

	if ( empty( $course->ID ) || 'amrlms-courses' !== $course->post_type ) {
		return;
	}

	if ( is_user_logged_in() ) {
		$user_id = get_current_user_id();
	} else {
		$user_id = 0;
	}

	$course_navigation_widget_pager = array();

	global $course_navigation_widget_pager;

	add_action(
		'amrlms_course_lessons_list_pager',
		function ( $query_result = null ) {
			global $course_navigation_widget_pager;

			$course_navigation_widget_pager['paged'] = 1;

			if ( ( isset( $query_result->query_vars['paged'] ) ) && ( $query_result->query_vars['paged'] > 1 ) ) {
				$course_navigation_widget_pager['paged'] = $query_result->query_vars['paged'];
			}

			$course_navigation_widget_pager['total_items'] = $query_result->found_posts;
			$course_navigation_widget_pager['total_pages'] = $query_result->max_num_pages;
		}
	);

	$lessons = amrlms_get_course_lessons_list( $course, $user_id, $lesson_query_args );

	return $lessons;
}

/**
 * Gets the al30 theme course sections.
 *
 * @since 3.0.0
 *
 * @param int|null $course_id Course ID.
 *
 * @return array<int, object{order: int, ID: int, post_title: string, type: string, steps: int[]}> An array of sections indexed by the first step.
 */
function amrlms_30_get_course_sections( $course_id = null ) {
	if ( empty( $course_id ) ) {
		$course_id = get_the_ID();
	}

	$course_id = absint( $course_id );

	if ( amrlms_get_post_type_slug( 'course' ) !== get_post_type( $course_id ) ) {
		$course_id = (int) amrlms_get_course_id( $course_id );
	}

	$course_sections = amrlms_course_get_sections( $course_id );
	$sections        = array();

	if ( ! empty( $course_sections ) ) {
		foreach ( $course_sections as $section ) {
			if ( ( property_exists( $section, 'steps' ) ) && ( ! empty( $section->steps ) ) ) {
				$sections[ $section->steps[0] ] = $section;
			}
		}
	}

	return $sections;
}

add_filter( 'body_class', 'amrlms_30_custom_body_classes' );

/**
 * Gets the al30 theme custom body classes.
 *
 * Fires on `body_class` hook.
 *
 * @since 3.0.0
 *
 * @param array $classes An array of body class names.
 *
 * @return array An array of body class names.
 */
function amrlms_30_custom_body_classes( $classes ) {
	$focus_mode = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Theme_AL30', 'focus_mode_enabled' );

	$post_types = array(
		'amrlms-lessons',
		'amrlms-topic',
		'amrlms-quiz',
		'amrlms-assignment',
	);

	if ( 'yes' === $focus_mode && in_array( get_post_type(), $post_types, true ) ) {
		$classes[] = 'al-in-focus-mode';
	}

	return $classes;
}

/**
 * Gets whether the lesson has quiz or not.
 *
 * @since 3.0.0
 *
 * @param int|null $course_id Course ID. Defaults to current post ID in WordPress loop.
 * @param int|null $lessons   An array of lesson `WP_Post` object.
 *
 * @return boolean Returns whether a lesson has quiz or not.
 */
function amrlms_30_has_lesson_quizzes( $course_id = null, $lessons = null ) {
	if ( null === $course_id && get_post_type() == 'amrlms-courses' ) {
		$course_id = get_the_ID();
	} elseif ( null === $course_id ) {
		$course_id = amrlms_get_course_id( get_the_ID() );
	}

	if ( null === $lessons ) {
		$lessons = amrlms_get_course_lessons_list( $course_id );
	}

	foreach ( $lessons as $lesson ) {
		$quizzes = amrlms_get_lesson_quiz_list( $lesson['post']->ID, null, $course_id );

		if ( ! empty( $quizzes ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Gets an array of points awarded for an assignment.
 *
 * @since 3.0.0
 *
 * @param int $assignment_id Assignment ID.
 *
 * @return false|array An array of points awarded for an assignment or false if the points are disabled.
 */
function amrlms_get_points_awarded_array( $assignment_id ) {
	$points_enabled = amrlms_assignment_is_points_enabled( $assignment_id );

	if ( ! $points_enabled ) {
		return false;
	}

	$current = get_post_meta( $assignment_id, 'points', true );

	if ( is_numeric( $current ) ) {
		$assignment_settings_id = intval( get_post_meta( $assignment_id, 'lesson_id', true ) );
		$max_points             = amrlms_get_setting( $assignment_settings_id, 'lesson_assignment_points_amount' );
		$max_points             = intval( $max_points );
		if ( ! empty( $max_points ) ) {
			$percentage = ( intval( $current ) / intval( $max_points ) ) * 100;
			$percentage = round( $percentage, 2 );
		} else {
			$percentage = 0.00;
		}

		/**
		 * Filters Points awarded data. Used to modify points given for any particular assignment.
		 *
		 * @since 3.0.0
		 *
		 * @param array $points_awarded Array for points awarded details.
		 * @param int   $assignment_id  Assignment ID.
		 */
		return apply_filters(
			'amrlms_get_points_awarded_array',
			array(
				'current'    => $current,
				'max'        => $max_points,
				'percentage' => $percentage,
			),
			$assignment_id
		);
	}

	return false;
}

/**
 * Gets whether a lesson has topics or not.
 *
 * @since 3.0.0
 *
 * @param int|null   $course_id Course ID.
 * @param array|null $lessons   An array of lesson objects.
 *
 * @return bool True if the lesson has topics otherwise false.
 */
function amrlms_30_has_topics( $course_id = null, $lessons = null ) {
	$course_id = ( null === $course_id ? amrlms_get_course_id() : $course_id );
	$user_id   = get_current_user_id();

	if ( ! empty( $lessons ) ) {
		foreach ( $lessons as $lesson ) {
			$lesson_topics[ $lesson['post']->ID ] = amrlms_topic_dots( $lesson['post']->ID, false, 'array', $user_id, $course_id );
			if ( ! empty( $lesson_topics[ $lesson['post']->ID ] ) ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Shows the step completed alert after the step (Lesson or Topic) is completed.
 *
 * Quizzes don't have a completion alert, as they have their own completion mechanism (extra page)
 *
 * @since 4.21.3
 * @since 4.21.5. Don't show the alert if automatic progression is enabled.
 *
 * @param int    $step_id   Step ID.
 * @param int    $course_id Course ID.
 * @param int    $user_id   User ID.
 * @param string $context   Context where the alert is shown (lesson or topic).
 *
 * @return void
 */
function amrlms_30_show_step_completed_alert( int $step_id, int $course_id, int $user_id, string $context ): void {
	$course_automatic_progression = AmrLms_Settings_Section::get_section_setting(
		'AmrLms_Settings_Courses_Management_Display',
		'course_automatic_progression'
	);

	if ( $course_automatic_progression === 'yes' ) {
		return; // Bail early if automatic progression is enabled.
	}

	$step_completion_transient_data = amrlms_get_step_completed_transient_data( $step_id, $course_id, $user_id );

	if ( ! $step_completion_transient_data ) {
		return;
	}

	// Define the button label and message based on whether the course is completed.

	if ( $step_completion_transient_data['is_course_completed'] ) {
		$button_label = __( 'Continue', 'amrlms' );
		$message      = sprintf(
			// translators: placeholder: Course title.
			__( 'Congratulations! You just completed %s.', 'amrlms' ),
			get_the_title( $course_id )
		);
	} else {
		$button_label = amrlms_get_label_course_step_next(
			Cast::to_string( get_post_type( $step_completion_transient_data['next_step_id'] ) )
		);
		$message      = sprintf(
			// translators: placeholder: Lesson label.
			__( 'Great Job! You\'ve completed this %s - Keep it going!', 'amrlms' ),
			amrlms_get_custom_label_lower( $context )
		);
	}

	amrlms_get_template_part(
		'modules/alert.php',
		[
			'button'       => [
				'icon'  => 'arrow-right',
				'label' => $button_label,
				'url'   => $step_completion_transient_data['next_step_url'],
			],
			'icon_content' => Template::get_template(
				'components/icons/lesson-complete',
				[
					'is_aria_hidden' => true,
				]
			),
			'message'      => $message,
			'role'         => 'alert',
			'type'         => 'success al-alert--step-completed',
		],
		true
	);
}

/**
 * Genesis doesn't use the normal wp_enqueue_scripts or wp_head so we need to call the enqueue function specifically for Genesis
 */
add_action( 'amrlms-focus-head', 'amrlms_studiopress_compatibility' ); // cspell:disable-line.

/**
 * Enqueues the genesis main stylesheet.
 * Fires on `amrlms-focus-head` hook.
 *
 * @since 3.0.1
 */
function amrlms_studiopress_compatibility() {
	if ( function_exists( 'genesis_enqueue_main_stylesheet' ) ) {
		genesis_enqueue_main_stylesheet();
	}}

add_filter(
	'amrlms_lms_has_access',
	function ( $access, $post_id, $user_id ) {
		if ( ( is_single() ) && ( ! is_admin() ) ) {
			$lesson_id = amrlms_get_lesson_id( $post_id );
			if ( ( true === (bool) $access ) && ( ! empty( $lesson_id ) ) && ( amrlms_is_sample( $lesson_id ) ) ) {
				/**
				 * Filters whether to allow access to the sample lesson or not.
				 *
				 * By default a sample lesson is available even to anonymous users. This
				 * filter will override that access. The filer 'amrlms_can_access_sample'
				 * is also used themes/al30/templates/lesson/partials/row.php to control
				 * visibility of the lesson and sub-steps.
				 *
				 * @since 3.2.0
				 *
				 * @param bool $access    Access status true if the user can access $post_id.
				 * @param int  $lesson_id Lesson ID.
				 * @param int  $post_id   Course step the user is trying to access.
				 * @param int  $user_id   User ID.
				 */
				$access = apply_filters(
					'amrlms_lesson_sample_access',
					$access,
					(int) $lesson_id,
					amrlms_get_course_id(),
					$user_id
				);
			}
		}

		return $access;
	},
	30,
	3
);
