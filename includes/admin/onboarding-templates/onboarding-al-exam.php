<?php
/**
 * Onboarding Exam (al-exam)Template. Displayed when no entities were added to help the user.
 *
 * @since   4.0.0
 *
 * @var string $screen_post_type
 *
 * @package AmrLms
 */

namespace AmrLms\Views\Onboarding;

use AmrLms_Custom_Label;

defined( 'ABSPATH' ) || exit;

?>
<section class="al-onboarding-screen">
	<div class="al-onboarding-main">
		<span class="dashicons dashicons-welcome-add-page"></span>

		<h2>
			<?php
			printf(
				// translators: placeholder: exams.
				esc_html_x( 'You don\'t have any %s yet', 'placeholder: exams', 'amrlms' ),
				amrlms_get_custom_label( 'exams' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
			);
			?>
		</h2>
		<p>
			<?php
			printf(
				// translators: placeholder: Exams, Course, Courses.
				esc_html_x(
					'%1$s are a great way to check if your learners are understanding the %2$s content and allow them to skip %3$s they already know.',
					'placeholder: Exams, Course, Courses.',
					'amrlms'
				),
				amrlms_get_custom_label( 'exams' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
				amrlms_get_custom_label( 'course' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
				amrlms_get_custom_label( 'courses' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
			);
			?>
		</p>
		<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . amrlms_get_post_type_slug( 'exam' ) ) ); ?>" class="button button-secondary">
			<span class="dashicons dashicons-plus-alt"></span>
			<?php
			printf(
				// translators: placeholder: Exam.
				esc_html_x( 'Add your first %s', 'placeholder: Exam', 'amrlms' ),
				amrlms_get_custom_label( 'exam' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
			);
			?>
		</a>
	</div> <!-- .al-onboarding-main -->

</section> <!-- .al-onboarding-screen -->
