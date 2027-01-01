<?php
/**
 * AmrLms AL30 Displays a Course Prev/Next navigation.
 *
 * Available Variables:
 *
 * $course_id        : (int) ID of Course
 * $course_step_post : (object) WP_Post instance of lesson/topic post
 * $user_id          : (int) ID of User
 * $course_settings  : (array) Settings specific to current course
 * $can_complete     : (bool) Can the user mark this lesson/topic complete?
 * $context		     : (string) Context of the usage. Either 'lesson', 'topic' or 'focus' use for Focus Mode header navigation.
 *
 * @since 3.0.0
 * @version 4.21.1
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! isset( $can_complete ) ) {
	$can_complete = false;
}


// TODO @37designs this is a bit confusing still, as you can still navigate left / right on lessons even with topics.
if ( ( isset( $course_step_post ) ) && ( is_a( $course_step_post, 'WP_Post' ) ) && ( in_array( $course_step_post->post_type, amrlms_get_post_types( 'course' ), true ) ) ) {
	if ( amrlms_get_post_type_slug( 'lesson' ) === $course_step_post->post_type ) {
		$parent_id = absint( $course_id	);
	} else {
		$parent_id = amrlms_course_get_single_parent_step( $course_id, $course_step_post->ID );
	}
} else {
	$parent_id = ( get_post_type() === 'amrlms-lessons' ? absint( $course_id ) : amrlms_course_get_single_parent_step( $course_id, get_the_ID() ) );
}

// If parent ID is empty then the parent is the course.
if ( empty( $parent_id ) ) {
	$parent_id = absint( $course_id );
}

$amrlms_previous_step_id = amrlms_previous_post_link( null, 'id', $course_step_post );
$amrlms_next_step_id     = '';

$button_class           = 'al-button ' . ( 'focus' === $context ? 'al-button-transparent' : '' );

/*
 * See details for filter 'amrlms_show_next_link' at 
 *
 * @since version 2.3
 */

$current_complete = false;

if ( ( empty( $course_settings ) ) && ( ! empty( $course_id ) ) ) {
	$course_settings = amrlms_get_setting( $course_id );
}

if ( AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::TOPIC ) === $course_step_post->post_type ) {
	$current_complete = amrlms_is_topic_complete( $user_id, $course_step_post->ID, $course_id );
} elseif ( AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::LESSON ) === $course_step_post->post_type ) {
	$current_complete = amrlms_is_lesson_complete( $user_id, $course_step_post->ID, $course_id );
}elseif ( AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::QUIZ ) === $course_step_post->post_type ) {
	$current_complete = amrlms_is_quiz_complete( $user_id, $course_step_post->ID, $course_id );
}

if ( amrlms_lesson_hasassignments( $course_step_post ) ) {
	$user_assignments     = amrlms_get_user_assignments( $course_step_post->ID, $user_id, absint( $course_id ), 'ids' );
	$approved_assignments = amrlms_assignment_list_approved( $user_assignments, $course_step_post->ID, $user_id );
	if ( ! $approved_assignments ) {
		$current_complete = false;
	}
}

$amrlms_maybe_show_next_step_link = $current_complete;
//if ( ( isset( $course_settings['course_disable_lesson_progression'] ) ) && ( 'on' === $course_settings['course_disable_lesson_progression'] ) ) {

$course_lesson_progression_enabled = amrlms_lesson_progression_enabled( $course_id );
if ( ! $course_lesson_progression_enabled ) {
	$amrlms_maybe_show_next_step_link = true;
}

if ( $amrlms_maybe_show_next_step_link !== true ) {
	$bypass_course_limits_admin_users = amrlms_can_user_bypass( $user_id, 'amrlms_course_progression' );
	if ( true === $bypass_course_limits_admin_users ) {
		$amrlms_maybe_show_next_step_link = true;
	}
}

/**
 * Filters whether to show the next link in the course navigation.
 *
 * This filter is not applied in the AL30 Modern mode.
 * If you want to hide the next link in AL30 Modern mode, use the hooks available in the `AmrLms\Core\Template` class.
 *
 * @since 2.3.0
 *
 * @param bool $show_next_link Whether to show next link.
 * @param int  $user_id        User ID.
 * @param int  $step_id        ID of the lesson/topic post.
 *
 * @return bool
 */
$amrlms_maybe_show_next_step_link = apply_filters( 'amrlms_show_next_link', $amrlms_maybe_show_next_step_link, $user_id, $course_step_post->ID );

// Only complete lessons/topics or external quizzes.
if (
	! in_array(
		$course_step_post->post_type,
		amrlms_get_post_type_slug(
			[
				AMRLMS_Post_Types::LESSON,
				AMRLMS_Post_Types::TOPIC,
			]
		),
		true
	)
	&& ! (
		$course_step_post->post_type === AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::QUIZ )
		&& amrlms_course_steps_is_external( $course_step_post->ID )
	)
) {
	$can_complete                        = false;
	$current_complete                    = false;
	$amrlms_maybe_show_next_step_link = false;
}

if ( true === (bool) $amrlms_maybe_show_next_step_link ) {
	$amrlms_next_step_id = amrlms_next_post_link( null, 'id', $course_step_post );
} elseif ( ( ! is_user_logged_in() ) && ( empty( $amrlms_next_step_id ) ) ) {
	$amrlms_next_step_id = amrlms_next_post_link( null, 'id', $course_step_post );

	if ( ! empty( $amrlms_next_step_id ) ) {
		if ( ! amrlms_is_sample( $amrlms_next_step_id ) ) {
			if ( ( ! isset( $course_settings['course_price_type'] ) ) || ( 'open' !== $course_settings['course_price_type'] ) ) {
				$amrlms_next_step_id = '';
			}
		}
	}
}

/**
 * Filters to override next step post ID.
 *
 * This filter is not applied in the AL30 Modern mode.
 * If you want to override the next step post ID in AL30 Modern mode, use the `amrlms_model_{$post_type_key}_next_step` filter instead.
 *
 * @since 3.1.2
 *
 * @param int $amrlms_next_step_id The next step post ID.
 * @param int $course_step_post       The current step WP_Post ID.
 * @param int $course_id              The current Course ID.
 * @param int $user_id                The current User ID.
 *
 * @return int $amrlms_next_step_id
 */
$amrlms_next_step_id = apply_filters( 'amrlms_next_step_id', $amrlms_next_step_id, $course_step_post->ID, $course_id, $user_id );

/**
 * Check if we need to show the Mark Complete form. see AMRLMS-4722
 */
$parent_lesson_id = 0;
if ( $course_step_post->post_type == 'amrlms-lessons' ) {
	$parent_lesson_id = $course_step_post->ID;
} elseif ( $course_step_post->post_type == 'amrlms-topic' || $course_step_post->post_type == 'amrlms-quiz' ) {
	if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Builder', 'shared_steps' ) == 'yes' ) {
		$parent_lesson_id = amrlms_course_get_single_parent_step( $course_id, $course_step_post->ID );
	} else {
		$parent_lesson_id = amrlms_get_setting( $course_step_post, 'lesson' );
	}
}
if ( ! empty( $parent_lesson_id ) ) {
	$lesson_access_from = al_lesson_access_from( $parent_lesson_id, $user_id, $course_id );
	if ( ( empty( $lesson_access_from ) ) || ( ! empty( $bypass_course_limits_admin_users ) ) ) {
		$complete_button = amrlms_mark_complete( $course_step_post );
	} else {
		$complete_button = '';

	}
} else {
	$complete_button = amrlms_mark_complete( $course_step_post );
}

if ( ( true === $current_complete ) && ( is_a( $course_step_post, 'WP_Post' ) ) ){
	$incomplete_button = amrlms_show_mark_incomplete( $course_step_post );
} else {
	$incomplete_button = '';
}

?>
<div class="al-content-actions">

	<?php
	/**
	 * Fires before the course steps (all locations).
	 *
	 * @since 3.0.0
	 *
	 * @param string|false $post_type Post type slug.
	 * @param int          $course_id Course ID.
	 * @param int          $user_id   User ID.
	 */
	do_action( 'amrlms-all-course-steps-before', get_post_type(), $course_id, $user_id );

	/**
	 * Fires before the course steps for any context.
	 *
	 * The dynamic portion of the hook name, `$context`, refers to the context for which the hook is fired,
	 * such as `course`, `lesson`, `topic`, `quiz`, etc.
	 *
	 * @since 3.0.0
	 *
	 * @param string|false $post_type Post type slug.
	 * @param int          $course_id Course ID.
	 * @param int          $user_id   User ID.
	 */
	do_action( 'amrlms-' . $context . '-course-steps-before', get_post_type(), $course_id, $user_id );
	//$amrlms_current_post_type = get_post_type();
	?>
	<div class="al-content-action <?php if ( ! $amrlms_previous_step_id ) : ?>al-empty<?php endif; ?>">
	<?php if ( $amrlms_previous_step_id ) : ?>
		<a class="<?php echo esc_attr( $button_class ); ?>" href="<?php echo esc_url( amrlms_get_step_permalink( $amrlms_previous_step_id, $course_id ) ); ?>">
			<?php if ( is_rtl() ) { ?>
			<span class="al-icon al-icon-arrow-right"></span>
			<?php } else { ?>
			<span class="al-icon al-icon-arrow-left"></span>
			<?php } ?>
			<span class="al-text"><?php echo esc_html( amrlms_get_label_course_step_previous( get_post_type( $amrlms_previous_step_id ) ) ); ?></span>
		</a>
	<?php endif; ?>
	</div>

	<?php

	if ( $parent_id && 'focus' !== $context ) :
		if ( $amrlms_maybe_show_next_step_link ) :
			?>
			<div class="al-content-action">
			<?php
			if ( ( true === $can_complete ) && ( true !== $current_complete ) && ( ! empty( $complete_button ) ) ) :
				echo amrlms_mark_complete( $course_step_post );
			elseif ( ( true === $can_complete ) && ( true === $current_complete ) &&  ( ! empty( $incomplete_button ) ) ) :
				echo $incomplete_button;
				?>

			<?php endif; ?>
			<a href="<?php echo esc_url( amrlms_get_step_permalink( $parent_id, $course_id ) ); ?>" class="al-primary-color al-course-step-back"><?php echo amrlms_get_label_course_step_back( get_post_type( $parent_id ) ); ?></a>
			</div>
			<div class="al-content-action <?php if ( ( ! $amrlms_next_step_id ) ) : ?>al-empty<?php endif; ?>">
			<?php if ( $amrlms_next_step_id ) : ?>
				<a class="<?php echo esc_attr( $button_class ); ?>" href="<?php echo esc_url( amrlms_get_step_permalink( $amrlms_next_step_id, $course_id ) ); ?>">
					<span class="al-text"><?php echo amrlms_get_label_course_step_next( get_post_type( $amrlms_next_step_id ) ); ?></span>
					<?php if ( is_rtl() ) { ?>
						<span class="al-icon al-icon-arrow-left"></span>
						<?php } else { ?>
						<span class="al-icon al-icon-arrow-right"></span>
					<?php } ?>
				</a>
			<?php endif; ?>
			</div>
			<?php else : ?>
				<div class="al-content-action">
					<a href="<?php echo esc_attr( amrlms_get_step_permalink( $parent_id, $course_id ) ); ?>" class="al-primary-color al-course-step-back">
						<?php echo amrlms_get_label_course_step_back( get_post_type( $parent_id ) ); ?>
					</a>
				</div>
			<div class="al-content-action <?php if ( ( ! $can_complete ) && ( ! $amrlms_next_step_id ) ) : ?>al-empty<?php endif; ?>">
				<?php
				if ( ( true === $can_complete ) && ( true !== $current_complete ) && ( ! empty( $complete_button ) ) ) :
					echo $complete_button;
				elseif ( $amrlms_next_step_id ) :
					?>
					<a class="<?php echo esc_attr( $button_class ); ?>" href="<?php echo esc_attr( amrlms_get_step_permalink( $amrlms_next_step_id, $course_id ) ); ?>">
					<span class="al-text"><?php echo amrlms_get_label_course_step_next( get_post_type( $amrlms_next_step_id ) ); ?></span>
						<?php if ( is_rtl() ) { ?>
						<span class="al-icon al-icon-arrow-left"></span>
						<?php } else { ?>
						<span class="al-icon al-icon-arrow-right"></span>
						<?php } ?>
					</a>
			<?php endif; ?>
			</div>
		<?php endif; ?>
	<?php elseif ( $parent_id && 'focus' === $context ) : ?>
	<div class="al-content-action <?php if ( ( ! $can_complete ) && ( ! $amrlms_next_step_id ) ) : ?>al-empty<?php endif; ?>">
		<?php
		if ( ( true === $can_complete ) && ( true !== $current_complete ) && ( ! empty( $complete_button ) ) ) :
			echo amrlms_mark_complete( $course_step_post );
		elseif ( ( true === $can_complete ) && ( true === $current_complete ) &&  ( ! empty( $incomplete_button ) ) ) :
			echo $incomplete_button;
		elseif ( $amrlms_next_step_id ) :
			?>
			<a class="<?php echo esc_attr( $button_class ); ?>" href="<?php echo esc_attr( amrlms_get_step_permalink( $amrlms_next_step_id, $course_id ) ); ?>">
				<span class="al-text"><?php echo amrlms_get_label_course_step_next( get_post_type( $amrlms_next_step_id ) ); ?></span>
				<?php if ( is_rtl() ) { ?>
				<span class="al-icon al-icon-arrow-left"></span>
				<?php } else { ?>
				<span class="al-icon al-icon-arrow-right"></span>
				<?php } ?>
			</a>
		<?php endif; ?>
	</div>
	<?php endif; ?>
	<?php
	/**
	 * Fires after the course steps (all locations).
	 *
	 * @since 3.0.0
	 *
	 * @param string|false $post_type Post type slug.
	 * @param int          $course_id Course ID.
	 * @param int          $user_id   User ID.
	 */
	do_action( 'amrlms-all-course-steps-after', get_post_type(), $course_id, $user_id );

	/**
	 * Fires after the course steps for any context.
	 *
	 * The dynamic portion of the hook name, `$context`, refers to the context for which the hook is fired,
	 * such as `course`, `lesson`, `topic`, `quiz`, etc.
	 *
	 * @since 3.0.0
	 *
	 * @param string|false $post_type Post type slug.
	 * @param int          $course_id Course ID.
	 * @param int          $user_id   User ID.
	 */
	do_action( 'amrlms-' . $context . '-course-steps-after', get_post_type(), $course_id, $user_id );
	?>

</div> <!--/.al-topic-actions-->

<?php
//endif;
