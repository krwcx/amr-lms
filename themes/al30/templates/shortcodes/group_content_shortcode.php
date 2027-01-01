<?php
/**
 * AmrLms AL30 Displays content of Group
 *
 * Available Variables:
 * $group_id				: (int) ID of the group
 * $group					: (object) Post object of the group
 * $user_id					: Current User ID
 * $group_courses			: (array) Courses in the group
 * $group_status			: Group Status
 * $has_access				: User has access to course or is enrolled.
 * $has_group_content		: Group has course content
 *
 * @since 4.0.0
 * @version 4.21.4
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="al-item-list al-lesson-list">
	<div class="al-section-heading">
		<h2>
		<?php
		printf(
			// translators: placeholders: Group, Courses.
			esc_html_x( '%1$s %2$s', 'placeholders: Group, Courses', 'amrlms' ),
			esc_attr( AmrLms_Custom_Label::get_label( 'group' ) ),
			esc_attr( AmrLms_Custom_Label::get_label( 'courses' ) )
		);
		?>
		</h2>

		<?php if ( true === $has_access ) { ?>
		<div class="al-item-list-actions" data-al-expand-list="true">
			<?php
			// Only display if there is something to expand.
			if ( ( isset( $group_courses ) ) && ( ! empty( $group_courses ) ) ) {
				$group_course_container_ids = implode(
					' ',
					array_map(
						function( $course_id ) {
							return "al-course-list-item-{$course_id}-container";
						},
						$group_courses
					)
				);

				?>
				<button
					aria-controls="<?php echo esc_attr( $group_course_container_ids ); ?>"
					aria-expanded="false"
					class="al-expand-button al-primary-background"
					data-al-collapse-text="<?php echo esc_attr_e( 'Collapse All', 'amrlms' ); ?>"
					data-al-expand-text="<?php echo esc_attr_e( 'Expand All', 'amrlms' ); ?>"
					data-al-expands="<?php echo esc_attr( $group_course_container_ids ); ?>"
					id="<?php echo esc_attr( 'al-expand-button-' . $group_id ); ?>"
				>
					<span class="al-icon-arrow-down al-icon"></span>
					<span class="al-text"><?php echo esc_html_e( 'Expand All', 'amrlms' ); ?></span>

					<span class="screen-reader-text">
						<?php echo esc_html( amrlms_get_custom_label( 'courses' ) ); ?>
					</span>
				</button> <!--/.al-expand-button-->
				<?php
			}
			?>
		</div> <!--/.al-item-list-actions-->
		<?php } ?>
	</div> <!--/.al-section-heading-->
	<?php
	amrlms_LMS::get_template(
		'group/listing.php',
		array(
			'group_id'             => $group_id,
			'user_id'              => $user_id,
			'group_courses'        => $group_courses,
			'has_access'           => $has_access,
			'course_pager_results' => $course_pager_results,
		),
		true
	);
	?>

</div> <!--/.al-item-list-->
