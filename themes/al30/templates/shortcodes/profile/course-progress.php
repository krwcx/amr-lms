<?php
/**
 * AmrLms AL30 Displays a user's profile course progress.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="al-progress">
	<div class="al-progress-heading">
		<div class="al-progress-label"><?php printf( //phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentAfterOpen,Squiz.PHP.EmbeddedPhp.ContentBeforeOpen
			// translators: Course Progress Overview Label.
			esc_html_x( '%s Progress', 'Course Progress Overview Label', 'amrlms' ),
			AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
		); ?> <?php //phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentBeforeEnd ?>
		</div>
		<div class="al-progress-stats">
			<div class="al-progress-percentage al-secondary-color"><?php printf( //phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentAfterOpen,Squiz.PHP.EmbeddedPhp.ContentBeforeOpen
				// translators: Percentage of course completion.
				esc_html_x( '%s%% Complete', 'Percentage of course completion', 'amrlms' ),
				esc_html( $progress['percentage'] )
			); ?> <?php //phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentBeforeEnd ?>
			</div> <!--/.al-course-progress-percentage-->
			<div class="al-progress-steps"> <?php printf( //phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentAfterOpen,Squiz.PHP.EmbeddedPhp.ContentBeforeOpen
				// translators: placeholders: completed steps, total steps.
				esc_html_x( '%1$d/%2$d Steps', 'placeholders: completed steps, total steps', 'amrlms' ),
				esc_html( $progress['completed'] ),
				esc_html( $progress['total'] )
			); ?> <?php //phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentBeforeEnd ?>
			</div>
		</div> <!--/.al-course-progress-stats-->
	</div> <!--/.al-course-progress-heading-->

	<div class="al-progress-bar">
		<div class="al-progress-bar-percentage al-secondary-background" style="width: <?php echo esc_attr( $progress['percentage'] ); ?>%;"></div>
	</div> <!--/.al-course-progress-bar-->
</div> <!--/.al-course-progress-->
