<?php
/**
 * AmrLms AL30 Displays a lesson not available message.
 *
 * Available Variables:
 *
 * $user_id   :   The current user ID
 * $course_id :   The current course ID
 *
 * $lesson    :   The current lesson
 *
 * $topics    :   An array of the associated topics
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<span class="al-status al-status-waiting al-tertiary-background">
	<?php
	printf(
		// translators: placeholder: Date when lesson will be available.
		esc_html_x( 'Available on %s', 'placeholder: Date when lesson will be available', 'amrlms' ),
		esc_html( $lesson_access_from_date )
	);
	?>
</span>
