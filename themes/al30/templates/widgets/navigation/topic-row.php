<?php
/**
 * AmrLms AL30 Displays the course navigation widget topic row.
 *
 * @since 3.0.0
 * @version 4.21.5
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_current_topic = get_the_ID() === absint( $topic->ID );

/**
 * Filters Navigation widget topic row wrapper CSS class.
 *
 * @since 3.0.0
 *
 * @param string $topic_wrapper_class List of row wrapper CSS classes.
 * @param object $topic               The Topic object
 */
$wrapper_class = apply_filters( 'amrlms-topic-row-wrapper-class', 'al-table-list-item' . ( $topic->completed ? ' amrlms-complete' : ' amrlms-incomplete' ), $topic );
$topic_class   = 'al-table-list-item-preview al-primary-color-hover al-topic-row ' . ( $is_current_topic ? 'al-is-current-item ' : '' );

/** This filter is documented in themes/al30/templates/topic/partials/row.php */
$topic_class = apply_filters( 'amrlms-topic-row-class', $topic_class, $topic );

/** This filter is documented in themes/al30/templates/topic/partials/row.php */
$topic_status = apply_filters( 'amrlms-topic-status', ( $topic->completed ? 'completed' : 'not-completed' ) );

$attributes = amrlms_get_course_step_attributes( $topic->ID, $course_id, $user_id );

$amrlms_available_date = amrlms_course_step_available_date( $topic->ID, $course_id, $user_id, true );
if ( ! empty( $amrlms_available_date ) ) {
	$wrapper_class .= ' amrlms-not-available';
}
?>
<div class="<?php echo esc_attr( $wrapper_class ); ?>">
	<a
		<?php if ( $is_current_topic ) : ?>
			aria-current="page"
		<?php endif; ?>
		class="<?php echo esc_attr( $topic_class ); ?>"
		href="<?php echo esc_url( amrlms_get_step_permalink( $topic->ID, $course_id ) ); ?>"
	>
		<?php amrlms_status_icon( $topic_status, 'amrlms-topic', null, true ); ?>

		<div class="al-topic-title">
		<?php
		echo wp_kses_post( get_the_title( $topic->ID ) );
		if ( ! empty( $attributes ) ) :
			foreach ( $attributes as $attribute ) :
				?>
				<span class="al-status-icon al-tooltip <?php echo esc_attr( $attribute['class'] ?? '' ); ?>">
					<span
						aria-describedby="al-navigation-widget__topic-row-tooltip--<?php echo esc_attr( $topic->ID ); ?>-<?php echo esc_attr( $attribute['icon'] ); ?>"
						class="al-icon <?php echo esc_attr( $attribute['icon'] ); ?>"
						tabindex="0"
					></span>

					<span
						class="al-tooltip__text"
						id="al-navigation-widget__topic-row-tooltip--<?php echo esc_attr( $topic->ID ); ?>-<?php echo esc_attr( $attribute['icon'] ); ?>"
						role="tooltip"
					>
						<?php echo esc_html( $attribute['label'] ); ?>
					</span>
				</span>
				<?php
			endforeach;
		endif;
		?></div>

	</a>
</div>

<?php
if ( isset( $widget_instance['show_topic_quizzes'] ) && true === (bool) $widget_instance['show_topic_quizzes'] ) :

	$quizzes = amrlms_get_lesson_quiz_list( $topic, null, $course_id );

	if ( $quizzes && ! empty( $quizzes ) ) :
		echo '<div id="al-nav-content-list-' . $topic->ID . '">';
		foreach ( $quizzes as $quiz ) :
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
		endforeach;
		echo '</div>';
	endif;

endif; ?>
