<?php
/**
 * AmrLms AL30 Displays group progress
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Action to add custom content before the progress bar
 *
 * @since 3.2.0
 */

$context = ( isset( $context ) ? $context : 'amrlms' );

/**
 * Fires before the progress bar.
 *
 * @since 3.2.0
 *
 * @param int $group_id Group ID.
 * @param int $user_id  User ID.
 */
do_action( 'amrlms-progress-bar-before', $group_id, $user_id );

/**
 * Fires before the progress bar for any context.
 *
 * The dynamic portion of the hook name, `$context`, refers to the context for which the hook is fired,
 * such as `course`, `lesson`, `topic`, `quiz`, etc.
 *
 * @since 3.2.0
 *
 * @param int $group_id Group ID.
 * @param int $user_id  User ID.
 */
do_action( 'amrlms-' . $context . '-progress-bar-before', $group_id, $user_id );

/**
 * In the topic context we're measuring progress through a lesson, not the course itself
 */
if ( 'group' === $context ) {
	$progress = apply_filters( 'amrlms-' . $context . '-progress-stats', amrlms_get_user_group_progress( $group_id, $user_id ) );
	if ( $progress ) {
		/**
		 * This is just here for reference
		 */ ?>
		<div class="al-progress al-progress-inline">
			<div class="al-progress-heading">
				<?php if ( 'topic' === $context ) : ?>
					<div class="al-progress-label">
					<?php
					echo sprintf(
						// translators: placeholder: Group.
						esc_html_x( '%s Progress', 'Placeholder: Group', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'group' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
					);
					?>
					</div>
				<?php endif; ?>
				<div class="al-progress-stats">
					<div class="al-progress-percentage al-secondary-color">
					<?php
					echo sprintf(
						// translators: placeholder: Progress percentage.
						esc_html_x( '%s%% Complete', 'placeholder: Progress percentage', 'amrlms' ),
						esc_html( $progress['percentage'] )
					);
					?>
					</div>
					<div class="al-progress-steps">
						<?php
						echo sprintf(
							// translators: placeholder: completed steps, total steps, Courses.
							esc_html_x( '%1$d/%2$d %3$s', 'placeholder: completed steps, total steps, Courses', 'amrlms' ),
							esc_html( $progress['completed'] ),
							esc_html( $progress['total'] ),
							AmrLms_Custom_Label::get_label( 'courses' )
						);
						?>
					</div>
				</div> <!--/.al-progress-stats-->
			</div>

			<div class="al-progress-bar">
				<div class="al-progress-bar-percentage al-secondary-background" style="<?php echo esc_attr( 'width:' . $progress['percentage'] . '%' ); ?>"></div>
			</div>
		</div> <!--/.al-progress-->
		<?php
	}
}

/**
 * Action to add custom content before the course content progress bar
 *
 * @since 3.0.0
 */
do_action( 'amrlms-' . $context . '-progress-bar-after', $group_id, $user_id );

