<?php
/**
 * AmrLms AL30 Displays a user's profile assignments listing.
 *
 * @since 3.0.0
 * @version 4.21.3
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$assignment_post_type_object = get_post_type_object( 'amrlms-assignment' ); ?>

<div
	aria-label="<?php esc_attr_e( 'Assignments', 'amrlms' ); ?>"
	class="al-table-list al-assignment-list"
	role="table"
>
	<div
		class="al-table-list-header al-primary-background"
		role="rowgroup"
	>
		<div
			class="al-table-list-columns"
			role="row"
		>
			<div
				class="al-table-list-title"
				role="columnheader"
			>
				<?php echo esc_html_e( 'Assignments', 'amrlms' ); ?>
			</div> <!--/.al-table-list-tittle-->

			<?php
			$cols =	array(
				'comments' => esc_html__( 'Comments', 'amrlms' ),
				'status'   => esc_html__( 'Status', 'amrlms' ),
				'date'     => esc_html__( 'Date', 'amrlms' ),
			);

			if ( ! post_type_supports( 'amrlms-assignment', 'comments' ) ) {
				unset( $cols['comments'] );
			}

			/**
			 * Filters assignment columns in user's profile.
			 *
			 * @since 3.0.0
			 *
			 * @param array $assignment_columns An array of profile assignment column fields.
			 */
			$cols = apply_filters(
				'amrlms-profile-assignment-cols',
				$cols
			);
			foreach ( $cols as $slug => $label ) :
				?>
				<div
					class="al-table-list-column <?php echo esc_attr( 'al-column-' . $slug ); ?>"
					role="columnheader"
				>
					<?php echo esc_html( $label ); ?>
				</div>
			<?php endforeach; ?>
		</div> <!--/.al-table-list-columns-->
	</div> <!--/.al-table-list-header-->

	<div
		class="al-table-list-items"
		role="rowgroup"
	>
		<?php
		if ( $assignments->have_posts() ) :
			/** This filter is documented in includes/shortcodes/al_course_list.php */
			if ( apply_filters( 'amrlms_shortcode_course_list_legacy_loop', false, array() ) ) {

				while ( $assignments->have_posts() ) :
					$assignments->the_post();

					global $post;

					amrlms_get_template_part(
						'shortcodes/profile/assignment-row.php',
						array(
							'assignment_post_type_object' => get_post_type_object( 'amrlms-assignment' ),
							'assignment' => $post,
							'course_id'  => $course_id,
							'user_id'    => $user_id,
						),
						true
					);

				endwhile;
			} else {
				foreach ( $assignments->posts as $amrlms_assignment_post ) {
					amrlms_get_template_part(
						'shortcodes/profile/assignment-row.php',
						array(
							'assignment_post_type_object' => get_post_type_object( 'amrlms-assignment' ),
							'assignment' => $amrlms_assignment_post,
							'course_id'  => $course_id,
							'user_id'    => $user_id,
						),
						true
					);
				}
			}

		else :
			// In theory this will never display, but fallback just in case.
			?>
			<div class="al-table-list-item">
				<div class="al-table-list-item-preview">
					<div class="al-table-list-title"><?php esc_html_e( 'No assignments at this time', 'amrlms' ); ?></div>
				</div> <!--/.al-table-list-item-preview-->
			</div> <!--/.al-table-list-item-->
			<?php
		endif;
		wp_reset_query();
		?>
	</div> <!--/.al-table-list-items-->

	<div
		class="al-table-list-footer"
		role="rowgroup"
	>
	</div>
</div> <!--/.al-assignment-list-->
