<?php
/**
 * AmrLms AL30 Displays the course navigation widget.
 *
 * @since 3.0.0
 * @version 4.21.4
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filter to allow override of widget instance arguments.
 */
if ( ! isset( $widget_instance ) ) {
	$widget_instance = array();
}

global $course_pager_results;

$has_access         = amrlms_lms_has_access( $course_id );
$has_lesson_quizzes = amrlms_30_has_lesson_quizzes( $course_id, $lessons );
$has_topics         = amrlms_30_has_topics( $course_id, $lessons );

if ( isset( $widget_instance['show_lesson_quizzes'] ) && true !== (bool) $widget_instance['show_lesson_quizzes'] ) {
	$has_lesson_quizzes = false;
}

/**
 * Filters Course navigation widget arguments
 *
 * @since 2.3.3
 *
 * @param array $widget_instance The widget instance.
 * @param int   $course_id       Course ID.
 */
$widget_instance = apply_filters( 'amrlms_course_navigation_widget_args', $widget_instance, $course_id );
$widget_data     = array(
	'course_id'       => $course_id,
	'widget_instance' => $widget_instance,
);

if ( ! isset( $user_id ) ) {
	$cuser   = wp_get_current_user();
	$user_id = $cuser->ID;
}

$widget_data_json = htmlspecialchars( wp_json_encode( $widget_data ) ); ?>

<div class="<?php echo esc_attr( amrlms_the_wrapper_class() ); ?>">

	<?php if ( false !== (bool) $widget_instance['show_widget_wrapper'] ) : ?>
		<?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above ?>
		<div class="al-course-navigation <?php echo esc_attr( 'al-course-nav-' . $course_id ); ?>" data-widget_instance="<?php echo $widget_data_json; ?>">
	<?php endif; ?>

		<div class="al-course-navigation-heading">
			<div class="al-course-navigation-actions">
				<a class="al-home-link" href="<?php echo esc_url( get_permalink( $course->ID ) ); ?>"><?php printf( // phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentBeforeOpen,Squiz.PHP.EmbeddedPhp.ContentAfterOpen
					// translators: placeholder: Course Navigation Home Label.
					esc_html_x( '%s Home', 'Course Navigation Home Label', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
				); ?></a> <?php // phpcs:ignore Generic.WhiteSpace.ScopeIndent.Incorrect,Squiz.PHP.EmbeddedPhp.ContentBeforeEnd,Squiz.PHP.EmbeddedPhp.ContentAfterEnd,PEAR.Functions.FunctionCallSignature.Indent,PEAR.Functions.FunctionCallSignature.CloseBracketLine ?>
				<?php if ( $has_lesson_quizzes || $has_topics ) :
					$lesson_container_ids = implode(
						' ',
						array_filter(
							array_map(
								function( $lesson ) use ( $user_id, $course_id ) {
									$topics  = amrlms_get_topic_list( $lesson['post']->ID, $course_id );
									$quizzes = amrlms_get_lesson_quiz_list( $lesson['post']->ID, $user_id, $course_id );

									// Ensure we only include this ID if there is something to collapse/expand.
									if (
										empty( $topics )
										&& empty( $quizzes )
									) {
										return '';
									}

									return "al-nav-content-list-{$lesson['post']->ID}";
								},
								$lessons
							)
						)
					);
					?>

					<button
						aria-controls="<?php echo esc_attr( $lesson_container_ids ); ?>"
						aria-expanded="false"
						class="al-expand-button al-button-alternate"
						data-al-collapse-text="<?php esc_html_e( 'Collapse All', 'amrlms' ); ?>"
						data-al-expand-text="<?php esc_html_e( 'Expand All', 'amrlms' ); ?>"
						data-al-expands="<?php echo esc_attr( $lesson_container_ids ); ?>"
					>
						<span class="al-icon-arrow-down al-icon al-primary-background"></span>
						<span class="al-text al-primary-color"><?php esc_html_e( 'Expand All', 'amrlms' ); ?></span>

						<span class="screen-reader-text">
							<?php echo esc_html( amrlms_get_custom_label( 'lessons' ) ); ?>
						</span>
					</button>
				<?php endif; ?>
			</div> <!--/.al-course-navigation-actions-->
		</div> <!--/.al-course-navigation-heading-->

		<div class="al-lesson-navigation">
			<div class="al-lesson-items" data-al-expand-list="true" id="<?php echo esc_attr( 'al-lesson-list-' . $course->ID ); ?>">
				<?php
				amrlms_get_template_part(
					'widgets/navigation/rows.php',
					array(
						'course_id'            => $course_id,
						'widget_instance'      => $widget_instance,
						'lessons'              => $lessons,
						'course_pager_results' => $course_pager_results,
						'has_access'           => $has_access,
						'user_id'              => $user_id,
					),
					true
				);

				if ( ! empty( $widget_instance['current_step_id'] ) && $widget_instance['current_step_id'] != $course->ID ) :
					?>
					<div class="widget_course_return">
						<?php esc_html_e( 'Return to', 'amrlms' ); ?>
						<a href='<?php echo esc_url( get_permalink( $course_id ) ); ?>'><?php echo wp_kses_post( apply_filters( 'the_title', $course->post_title, $course->ID ) ); ?> </a> <?php // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound ?>
					</div>
				<?php endif; ?>

			</div> <!--/.al-lesson-items-->
		</div> <!--/.al-lesson-navigation-->

	<?php if ( false !== (bool) $widget_instance['show_widget_wrapper'] ) : ?>

		</div> <!-- Closing <div id='course_navigation'> -->
		<?php
		/** This filter is documented in themes/al30/templates/course.php */
		if ( apply_filters( 'amrlms_course_steps_expand_all', false, $course_id, 'course_navigation_widget' ) ) :
			?>
			<script>
				jQuery( function() {
					setTimeout(function(){
						jQuery(".course_navigation .list_arrow").trigger('click');
					}, 1000);
				});
			</script>
			<?php
			endif;
		endif;
	?>
</div>
