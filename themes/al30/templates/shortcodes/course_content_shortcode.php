<?php
/**
 * AmrLms AL30 Displays content of course
 *
 * Available Variables:
 * $course_id                  : (int) ID of the course
 * $course                     : (object) Post object of the course
 * $course_settings            : (array) Settings specific to current course
 *
 * $courses_options            : Options/Settings as configured on Course Options page
 * $lessons_options            : Options/Settings as configured on Lessons Options page
 * $quizzes_options            : Options/Settings as configured on Quiz Options page
 *
 * $user_id                    : Current User ID
 * $logged_in                  : User is logged in
 * $current_user               : (object) Currently logged in user object
 *
 * $course_status              : Course Status
 * $has_access                 : User has access to course or is enrolled.
 * $has_course_content         : Course has course content
 * $lessons                    : Lessons Array
 * $quizzes                    : Quizzes Array
 * $lesson_progression_enabled : (true/false)
 *
 * @since 3.0.0
 * @version 4.21.4
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( $has_course_content ) :

	$shortcode_instance = ( isset( $atts ) && ! empty( $atts ) ? $atts : array() );
	$shortcode_instance = htmlspecialchars( wp_json_encode( $shortcode_instance ) );

	global $course_pager_results;

	if ( ( isset( $atts['wrapper'] ) ) && ( true === $atts['wrapper'] ) ) {
		?>
		<div class="amrlms-wrapper">
		<?php
	}
	?>
		<?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above?>
		<div class="al-item-list al-lesson-list <?php echo esc_attr( 'al-course-content-' . $course_id ); ?>" data-shortcode_instance="<?php echo $shortcode_instance; ?>">
			<div class="al-section-heading">

				<?php
				/** This action is documented in themes/al30/templates/course.php */
				do_action( 'amrlms-course-heading-before', $course_id, $user_id );
				?>

				<h2>
				<?php
				printf(
					// translators: placeholder: Course.
					esc_html_x( '%s Content', 'placeholder: Course', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
				);
				?>
				</h2>

				<?php
				/** This action is documented in themes/al30/templates/course.php */
				do_action( 'amrlms-course-heading-after', $course_id, $user_id );
				?>

				<div class="al-item-list-actions" data-al-expand-list="true">

					<?php
					/** This action is documented in themes/al30/templates/course.php */
					do_action( 'amrlms-course-expand-before', $course_id, $user_id );
					?>

					<?php
					// Only display if there is something to expand.
					if ( $has_topics ) :
						$lesson_container_ids = implode(
							' ',
							array_filter(
								array_map(
									function( $lesson_id ) use ( $user_id, $course_id ) {
										$topics  = amrlms_get_topic_list( $lesson_id, $course_id );
										$quizzes = amrlms_get_lesson_quiz_list( $lesson_id, $user_id, $course_id );

										// Ensure we only include this ID if there is something to collapse/expand.
										if (
											empty( $topics )
											&& empty( $quizzes )
										) {
											return '';
										}

										return "al-expand-{$lesson_id}-container";
									},
									array_keys( $lesson_topics )
								)
							)
						);

						?>
						<button
							aria-controls="<?php echo esc_attr( $lesson_container_ids ); ?>"
							aria-expanded="false"
							class="al-expand-button al-primary-background"
							id="<?php echo esc_attr( 'al-expand-button-' . $course_id ); ?>"
							data-al-expands="<?php echo esc_attr( $lesson_container_ids ); ?>"
							data-al-expand-text="<?php echo esc_attr_e( 'Expand All', 'amrlms' ); ?>"
							data-al-collapse-text="<?php echo esc_attr_e( 'Collapse All', 'amrlms' ); ?>"
						>
							<span class="al-icon-arrow-down al-icon"></span>
							<span class="al-text"><?php echo esc_html_e( 'Expand All', 'amrlms' ); ?></span>

							<span class="screen-reader-text">
								<?php echo esc_html( amrlms_get_custom_label( 'lessons' ) ); ?>
							</span>
						</button> <!--/.al-expand-button-->
						<?php
						/** This filter is documented in themes/al30/templates/course.php */
						if ( apply_filters( 'amrlms_course_steps_expand_all', false, $course_id, 'course_lessons_listing_main' ) ) :
							?>
							<script>
								jQuery( function(){
									setTimeout(function(){
										jQuery("<?php echo esc_attr( '#al-expand-button-' . $course_id ); ?>").click();
									}, 1000);
								});
							</script>
							<?php
						endif;

					endif;

					/** This action is documented in themes/al30/templates/course.php */
					do_action( 'amrlms-course-expand-after', $course_id, $user_id );
					?>

				</div> <!--/.al-item-list-actions-->
			</div> <!--/.al-section-heading-->

			<?php
			/** This action is documented in themes/al30/templates/course.php */
			do_action( 'amrlms-course-content-list-before', $course_id, $user_id );

			/**
			 * Content content listing
			 *
			 * @since 3.0.0
			 *
			 * ('listing.php');
			 */

			 amrlms_get_template_part(
				'course/listing.php',
				array(
					'course_id'                  => $course_id,
					'user_id'                    => $user_id,
					'lessons'                    => $lessons,
					'lesson_topics'              => ! empty( $lesson_topics ) ? $lesson_topics : [],
					'quizzes'                    => $quizzes,
					'has_access'                 => $has_access,
					'course_pager_results'       => $course_pager_results,
					'lesson_progression_enabled' => $lesson_progression_enabled,
					'context'                    => 'course_content_shortcode',
				),
				true
			);

			/** This action is documented in themes/al30/templates/course.php */
			do_action( 'amrlms-course-content-list-after', $course_id, $user_id );
			?>

		</div> <!--/.al-item-list-->

	<?php
	if ( ( isset( $atts['wrapper'] ) ) && ( true === $atts['wrapper'] ) ) {
		?>
		</div> <!--/.amrlms-wrapper-->
		<?php
	}

endif; ?>
