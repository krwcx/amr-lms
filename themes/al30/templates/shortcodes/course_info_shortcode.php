<?php
/**
 * AmrLms AL30 Displays course information for a user
 *
 * Available:
 * $user_id
 * $courses_registered: course
 * $course_progress: Progress in courses
 * $quizzes
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Course registered
 */

global $pagenow;

$shortcode_atts_json = htmlspecialchars( wp_json_encode( $shortcode_atts ) );
?>

<div class="amrlms-wrapper">
	<?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above ?>
	<div class="al-course-info" data-shortcode-atts="<?php echo $shortcode_atts_json; ?>">

		<?php
		if ( 'profile.php' !== $pagenow && 'user-edit.php' !== $pagenow && $courses_registered ) :
			?>
			<div class="al-course-info-courses">
				<span class="al-section-heading">
				<?php
				echo sprintf(
					// translators: placeholder: courses.
					esc_html_x( 'You are registered for the following %s', 'placeholder: courses', 'amrlms' ),
					esc_html( amrlms_get_custom_label_lower( 'courses' ) )
				);
				?>
				</span>
				<div class="al-item-list">
					<div class="al-item-list-items">
						<?php
						foreach ( $courses_registered as $course_id ) :
							amrlms_get_template_part(
								'shortcodes/course-info/course-row.php',
								array(
									'user_id'            => $user_id,
									'courses_registered' => $courses_registered,
									'shortcode_atts'     => $shortcode_atts,
									'course_progress'    => $course_progress,
									'course_id'          => $course_id,
								),
								true
							);
						endforeach;
						?>
					</div> <!--/.al-item-list-items-->
				</div> <!--/.al-item-list-->
			</div> <!--/.al-course-info-courses-->
			<?php
			echo amrlms_LMS::get_template( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputting an HTML template
				'amrlms_pager.php',
				array(
					'pager_results' => $courses_registered_pager,
					'pager_context' => 'course_info_courses',
				)
			);
		endif;
		?>
	<!-- End Course info shortcode -->
	</div> <!--/.al-course-info-->
</div>
