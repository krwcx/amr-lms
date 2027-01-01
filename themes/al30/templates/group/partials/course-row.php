<?php
/**
 * AmrLms AL30 Displays the listing of course row content
 *
 * @var int    $group_id            Group ID.
 * @var int    $user_id             User ID.
 * @var int    $course_id           Course ID.
 * @var bool   $has_access          User has access to group or is enrolled.
 *
 * @since 3.1.7
 * @version 4.21.4
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$course      = get_post( $course_id );
$course_link = get_permalink( $course_id );

$progress = amrlms_course_progress(
	array(
		'user_id'   => $user_id,
		'course_id' => $course_id,
		'array'     => true,
	)
);

/**
 * The logic in amrlms_course_progress() should
 * return an array of elements. However, when scanning
 * other calls to this function some check if the returned
 * value is an empty string.
 */
if ( ! is_array( $progress ) ) {
	$progress = array();
}

if ( ! isset( $progress['percentage'] ) ) {
	$progress['percentage'] = 0;
}
if ( ! isset( $progress['completed'] ) ) {
	$progress['completed'] = 0;
}

if ( ! isset( $progress['total'] ) ) {
	// We can set the 'total' to zero because the detail is not displayed.
	$progress['total'] = 0;
}

$has_group_access = false;
$status           = '';

if ( $has_access ) {
	if ( amrlms_is_user_in_group( $user_id, $group_id ) ) {
		$has_group_access = true;
	}

	$status = ( 100 === $progress['percentage'] ) ? 'completed' : 'notcompleted';

	if ( $progress['percentage'] > 0 && 100 !== $progress['percentage'] ) {
		$status = 'progress';
	}
}

$course_class = apply_filters(
	'amrlms-course-row-class',
	'al-item-list-item al-item-list-item-course al-expandable ' . ( 100 === $progress['percentage'] ? 'amrlms-complete' : 'amrlms-incomplete' ),
	$course,
	$user_id
); ?>

<div class="<?php echo esc_attr( $course_class ); ?>" id="<?php echo esc_attr( 'al-course-list-item-' . $course_id ); ?>" data-al-expand-id="<?php echo esc_attr( 'al-course-list-item-' . $course_id ); ?>">
	<div class="al-item-list-item-preview">

		<a href="<?php echo esc_url( get_the_permalink( $course_id ) ); ?>" class="al-item-name">
			<?php amrlms_status_icon( $status, get_post_type(), null, true ); ?>
			<span class="al-course-title"><?php echo esc_html( get_the_title( $course_id ) ); ?></span>
		</a> <!--/.al-course-name-->

		<?php if ( true === $has_group_access ) { ?>
			<div class="al-item-details">
				<?php echo wp_kses_post( amrlms_status_bubble( $status, 'group', false ) ); ?>
				<button
					aria-controls="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
					aria-expanded="false"
					class="al-expand-button al-primary-background al-compact al-not-mobile"
					data-al-expands="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
				>
					<span class="al-icon-arrow-down al-icon"></span>
				</button> <!--/.al-expand-button-->

				<button
					aria-controls="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
					aria-expanded="false"
					class="al-expand-button al-button-alternate al-mobile-only"
					data-al-expands="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
					data-al-expand-text="<?php esc_html_e( 'Expand', 'amrlms' ); ?>" data-al-collapse-text="<?php esc_html_e( 'Collapse', 'amrlms' ); ?>"
				>
					<span class="al-icon-arrow-down al-icon"></span>
					<span class="al-text al-primary-color"><?php esc_html_e( 'Expand', 'amrlms' ); ?></span>

					<span class="screen-reader-text">
						<?php echo esc_html( get_the_title( $course_id ) ); ?>
					</span>
				</button> <!--/.al-expand-button-->

			</div> <!--/.al-course-details-->
			<?php } ?>
	</div> <!--/.al-course-preview-->
	<div
		class="al-item-list-item-expanded"
		id="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
	>

		<?php
		amrlms_get_template_part(
			'shortcodes/profile/course-progress.php',
			array(
				'user_id'   => $user_id,
				'course_id' => $course_id,
				'progress'  => $progress,
			),
			true
		);

		?>

	</div> <!--/.al-course-list-item-expanded-->

</div> <!--/.al-course-list-item-->
