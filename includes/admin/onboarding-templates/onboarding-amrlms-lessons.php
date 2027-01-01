<?php
/**
 * Onboarding Lessons Template.
 *
 * Displayed when no entities were added to help the user.
 *
 * @since 3.0.0
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="al-onboarding-screen">
	<div class="al-onboarding-main">
		<span class="dashicons dashicons-welcome-add-page"></span>
		<h2>
		<?php
		printf(
			// translators: placeholder: Lessons.
			esc_html_x( 'You don\'t have any %s yet', 'placeholder: Lessons', 'amrlms' ),
			\AmrLms_Custom_Label::get_label( 'lessons' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
		);
		?>
		</h2>
		<p>
			<?php
				printf(
					// translators: placeholder: %1$s: Lessons, %2$s: Course, %3$s: Lessons, %4$s: Course, %5$s: Course.
					esc_html_x( '%1$s are where you add your content for your %2$s. You can add %3$s using the %4$s Builder, or you can create them individually and assign them to a %5$s later', 'placeholder: %1$s: Lessons, %2$s: Course, %3$s: Lessons, %4$s: Course, %5$s: Course', 'amrlms' ),
					\AmrLms_Custom_Label::get_label( 'lessons' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
					\AmrLms_Custom_Label::get_label( 'course' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
					\AmrLms_Custom_Label::get_label( 'lessons' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
					\AmrLms_Custom_Label::get_label( 'course' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
					\AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
				);
				?>
		</p>
		<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=amrlms-lessons' ) ); ?>" class="button button-secondary">
			<span class="dashicons dashicons-plus-alt"></span>
			<?php
			printf(
				// translators: placeholder: Lesson.
				esc_html_x( 'Add your first %s', 'placeholder: Lesson', 'amrlms' ),
				\AmrLms_Custom_Label::get_label( 'lesson' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
			);
			?>
		</a>
	</div> <!-- .al-onboarding-main -->

	
</section> <!-- .al-onboarding-screen -->
