<?php
/**
 * AmrLms AL30 Displays a single topic row
 *
 * Available Variables:
 *
 * $user_id   : The current user ID
 * $course_id : The current course ID
 * $lesson    : The current lesson
 * $topic     : The current topic object
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ajax pagination
 *
 * @var [type]
 */
$topic_id = ( isset( $_GET['widget_instance']['widget_instance']['current_step_id'] ) ? intval( $_GET['widget_instance']['widget_instance']['current_step_id'] ) : $topic->ID );
$post_id  = ( isset( $_GET['widget_instance']['widget_instance']['current_step_id'] ) ? $topic->ID : get_the_ID() );

$attributes = amrlms_get_course_step_attributes( $topic_id, $course_id, $user_id );

/**
 * Filters topic row CSS class. Used while listing a topic row.
 *
 * @since 3.0.0
 *
 * @param string $row_class The list of topic row CSS classes.
 * @param object $topic     The Topic object.
 */
$topic_class = apply_filters(
	'amrlms-topic-row-class',
	'al-table-list-item-preview al-primary-color-hover al-topic-row ' .
								( $topic->completed ? 'amrlms-complete' : 'amrlms-incomplete' )
								. ' ' . ( $post_id == $topic_id ? 'al-is-current-item' : '' ),
	$topic
);

/**
 * Filters the status of the topic. Used while listing a topic.
 *
 * @since 3.0.0
 *
 * @param string $topic_status The topic status. The value can be completed or not-completed.
 * @param object $topic        The topic object
 * @param int    $course_id    Course ID
 */
$topic_status = apply_filters( 'amrlms-topic-status', ( $topic->completed ? 'completed' : 'not-completed' ), $topic, $course_id );

$amrlms_topic_class_visible_after = '';
$amrlms_topic_available_date = amrlms_course_step_available_date( $topic->ID, $course_id, $user_id, true );
if ( ! empty( $amrlms_topic_available_date ) ) {
	$amrlms_topic_class_visible_after .= ' amrlms-not-available';
}

/**
 * Fires before a topic row.
 *
 * @since 3.0.0
 *
 * @param int $topic_id  Topic ID.
 * @param int $course_id Course ID.
 * @param int $user_id   User ID.
 */
do_action( 'amrlms-topic-row-before', $topic->ID, $course_id, $user_id ); ?>
<div class="al-table-list-item <?php echo esc_attr( 'al-table-list-item-' . $topic->ID ); ?> <?php echo esc_attr( $amrlms_topic_class_visible_after ); ?>" id="<?php echo esc_attr( 'al-table-list-item-' . $topic->ID ); ?>">
	<a class="<?php echo esc_attr( $topic_class ); ?>" href="<?php echo esc_url( amrlms_get_step_permalink( $topic->ID, $course_id ) ); ?>">
		<?php
		/**
		 * Fires before the topic status.
		 *
		 * @since 3.0.0
		 *
		 * @param int $topic_id  Topic ID.
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-topic-row-status-before', $topic->ID, $course_id, $user_id );
		?>

		<?php amrlms_status_icon( $topic_status, $topic->post_type, null, true ); ?>

		<?php
		/**
		 * Fires before the topic title.
		 *
		 * @since 3.0.0
		 *
		 * @param int $topic_id  Topic ID.
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-topic-row-title-before', $topic->ID, $course_id, $user_id );
		?>
		<span class="al-topic-title"><?php echo wp_kses_post( apply_filters( 'the_title', $topic->post_title, $topic->ID ) ); ?></span> <?php // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound

		/**
		 * Fires after the topic title.
		 *
		 * @since 3.0.0
		 *
		 * @param int $topic_id  Topic ID.
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-topic-row-title-after', $topic->ID, $course_id, $user_id );
		?>
	</a>
	<?php
		if ( ! empty( $attributes ) ) :
			foreach ( $attributes as $attribute ) :
				$al_icon_class = isset( $attribute['icon'] ) && ! empty( $attribute['icon'] )
								? 'al-icon ' . $attribute['icon']
								: '';
				?>
			<span class="<?php echo esc_attr( 'al-status ' . ( $attribute['class'] ?? '' ) ); ?>">
				<span class="<?php echo esc_attr( $al_icon_class ); ?>"></span>
				<?php echo esc_html( $attribute['label'] ); ?>
			</span>
				<?php
			endforeach;
		endif;

	?>
</div> <!--/.al-table-list-item-->
<?php

/**
 * Fires before a topic quiz row.
 *
 * @since 3.0.0
 *
 * @param int $topic_id  Topic ID.
 * @param int $course_id Course ID.
 * @param int $user_id   User ID.
 */
do_action( 'amrlms-topic-quiz-row-before', $topic->ID, $course_id, $user_id );

$topic_quizzes = amrlms_get_lesson_quiz_list( $topic, null, $course_id );

if ( $topic_quizzes && ! empty( $topic_quizzes ) ) :
	foreach ( $topic_quizzes as $quiz ) :
		amrlms_get_template_part(
			'quiz/partials/row.php',
			array(
				'quiz'      => $quiz,
				'context'   => 'topic',
				'course_id' => $course_id,
				'user_id'   => $user_id,
			),
			true
		);
	endforeach;
endif;

/**
 * Fires after a topic quiz row.
 *
 * @since 3.0.0
 *
 * @param int $topic_id  Topic ID.
 * @param int $course_id Course ID.
 * @param int $user_id   User ID.
 */
do_action( 'amrlms-topic-quiz-row-after', $topic->ID, $course_id, $user_id );

/**
 * Fires after topic row.
 *
 * @since 3.0.0
 *
 * @param int $topic_id  Topic ID.
 * @param int $course_id Course ID.
 * @param int $user_id   User ID.
 */
do_action( 'amrlms-topic-row-after', $topic->ID, $course_id, $user_id );
