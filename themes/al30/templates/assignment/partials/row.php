<?php
/**
 * AmrLms AL30 Display lesson/topic assignment uploads listing row
 *
 * Available Variables:
 *
 * $course_step_post: WP_Post object for the Lesson/Topic being shown
 *
 * @since 3.0.0
 * @version 5.3.2
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amrlms_assignment_link = amrlms_assignment_get_download_url( $assignment->ID );

$assignment_points = amrlms_get_points_awarded_array( $assignment->ID ); ?>

<div class="al-table-list-item">
	<div class="al-table-list-item-preview">

		<?php
		/**
		 * Fires before the assignment list.
		 *
		 * @since 3.0.0
		 *
		 * @param WP_Post $assignment WP_Post object for assignment.
		 * @param int     $post_id    Post ID.
		 * @param int     $course_id  Course ID.
		 * @param int     $user_id    User ID.
		 */
		do_action( 'amrlms-assignment-row-before', $assignment, get_the_ID(), $course_id, $user_id );
		?>

		<div class="al-table-list-title">

			<?php
			/**
			 * Fires before the assignment delete link.
			 *
			 * @since 3.0.0
			 *
			 * @param WP_Post $assignment WP_Post object for assignment.
			 * @param int     $post_id    Post ID.
			 * @param int     $course_id  Course ID.
			 * @param int     $user_id    User ID.
			 */
			do_action( 'amrlms-assignment-row-delete-before', $assignment, get_the_ID(), $course_id, $user_id );

			// Delete assignment link.
			if ( ! amrlms_is_assignment_approved_by_meta( $assignment->ID ) ) :
				if ( ( isset( $post_settings['lesson_assignment_deletion_enabled'] ) && 'on' === $post_settings['lesson_assignment_deletion_enabled'] && absint( $assignment->post_author ) === absint( $user_id ) ) || ( amrlms_is_admin_user( $user_id ) ) || ( amrlms_is_group_leader_of_user( $user_id, $assignment->post_author ) ) ) :
					?>
				<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'amrlms_delete_attachment', $assignment->ID ), 'amrlms_delete_attachment_' . $assignment->ID ) ); ?>" title="<?php esc_html_e( 'Delete this uploaded Assignment', 'amrlms' ); ?>">
					<span class="al-icon al-icon-delete" aria-label="<?php esc_html_e( 'Delete Assignment', 'amrlms' ); ?>"></span>
				</a>
					<?php
				endif;
			endif;

			/**
			 * Fires before the assignment title and link.
			 *
			 * @since 3.0.0
			 *
			 * @param WP_Post $assignment WP_Post object for assignment.
			 * @param int     $post_id    Post ID.
			 * @param int     $course_id  Course ID.
			 * @param int     $user_id    User ID.
			 */
			do_action( 'amrlms-assignment-row-title-before', $assignment, get_the_ID(), $course_id, $user_id );
			?>

			<a href='<?php echo esc_url( $amrlms_assignment_link ); ?>' target="_blank">
				<span class="al-item-icon">
					<span class="al-icon al-icon-download" aria-label="<?php esc_html_e( 'Download Assignment', 'amrlms' ); ?>"></span>
				</span>
			</a>

			<?php
			$assignment_link = ( true === (bool) $assignment_post_type_object->publicly_queryable ? get_permalink( $assignment->ID ) : $amrlms_assignment_link );
			?>

			<a href="<?php echo esc_url( $assignment_link ); ?>"><?php echo esc_html( get_the_title( $assignment->ID ) ); ?></a>

			<?php
			/**
			 * Fires after the assignment title and link.
			 *
			 * @since 3.0.0
			 *
			 * @param WP_Post $assignment WP_Post object for assignment.
			 * @param int     $post_id    Post ID.
			 * @param int     $course_id  Course ID.
			 * @param int     $user_id    User ID.
			 */
			do_action( 'amrlms-assignment-row-title-after', $assignment, get_the_ID(), $course_id, $user_id );
			?>

		</div> <!--/.al-table-list-title-->

		<div class="al-table-list-columns">

			<?php
			// Use an array so it can be filtered later.
			$row_columns = array();

			/**
			 * Fires before the assignment post link.
			 *
			 * @since 3.0.0
			 *
			 * @param WP_Post $assignment WP_Post object for assignment.
			 * @param int     $post_id    Post ID.
			 * @param int     $course_id  Course ID.
			 * @param int     $user_id    User ID.
			 */
			do_action( 'amrlms-assignment-row-columns-before', $assignment, get_the_ID(), $course_id, $user_id );

			ob_start();
			?>

			<?php
			/**
			 * Fires before assignment comment count & link.
			 *
			 * @since 3.0.0
			 *
			 * @param WP_Post $assignment WP_Post object for assignment.
			 * @param int     $post_id    Post ID.
			 * @param int     $course_id  Course ID.
			 * @param int     $user_id    User ID.
			 */
			do_action( 'amrlms-assignment-row-comments-before', $assignment, get_the_ID(), $course_id, $user_id );

			/** This filter is documented in https://developer.wordpress.org/reference/hooks/comments_open/ */
			if ( post_type_supports( 'amrlms-assignment', 'comments' ) && apply_filters( 'comments_open', $assignment->comment_status, $assignment->ID ) ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WP Core filter

				if ( true === (bool) $assignment_post_type_object->publicly_queryable ) : ?>
					<div class="al-tooltip">
						<a
							href="<?php echo esc_url( get_comments_link( $assignment->ID ) ); ?>"
							aria-describedby="al-assignment__row-comments-tooltip--<?php echo esc_attr( $assignment->ID ); ?>"
						>
				<?php endif;
					echo esc_html( get_comments_number( $assignment->ID ) ); ?><span class="al-icon al-icon-comments"></span>
				<?php if ( true === (bool) $assignment_post_type_object->publicly_queryable ) : ?>
						</a>

						<div
							class="al-tooltip__text"
							id="al-assignment__row-comments-tooltip--<?php echo esc_attr( $assignment->ID ); ?>"
							role="tooltip"
						>
							<?php
							echo sprintf(
								// translators: placeholder: comment count.
								esc_html_x( '%d Comments', 'placeholder: comment count', 'amrlms' ),
								esc_html( get_comments_number( $assignment->ID ) ) // get_comments_number returns a number. Adding escaping just in case somebody changes the template.
							);
							?>
						</div>
					</div>
				<?php endif;
			} else {
				echo '';
			};

			// Add the markup to the array.
			$row_columns['comments'] = ob_get_clean();
			ob_flush();

			/**
			 * Fires after the assignment comment count & link.
			 *
			 * @since 3.0.0
			 *
			 * @param WP_Post $assignment WP_Post object for assignment.
			 * @param int     $post_id    Post ID.
			 * @param int     $course_id  Course ID.
			 * @param int     $user_id    User ID.
			 */
			do_action( 'amrlms-assignment-row-comments-after', $assignment, get_the_ID(), $course_id, $user_id );

			if ( ! amrlms_is_assignment_approved_by_meta( $assignment->ID ) && ! $assignment_points ) :
				ob_start();
				?>

				<span class="al-status al-status-waiting al-tertiary-background">
					<span class="al-icon al-icon-calendar"></span>
					<span class="al-text"><?php esc_html_e( 'Waiting Review', 'amrlms' ); ?></span>
				</span> <!--/.al-status-waiting-->

				<?php
				$row_columns['status'] = ob_get_clean();
				ob_flush();

			elseif ( $assignment_points || amrlms_is_assignment_approved_by_meta( $assignment->ID ) ) :

				ob_start();
				?>

				<span class="al-status al-status-complete">
					<span class="al-icon al-icon-checkmark"></span>
					<?php
					if ( $assignment_points ) :
						echo sprintf(
							// translators: placeholders: points current, points max.
							esc_html_x( '%1$s/%2$s Points Awarded ', 'placeholders: points current, points max', 'amrlms' ),
							esc_html( $assignment_points['current'] ),
							esc_html( $assignment_points['max'] )
						) . ' - ';
					endif;

					esc_html_e( 'Approved', 'amrlms' );
					?>
				</span>

				<?php
				$row_columns['status'] = ob_get_clean();
				ob_flush();

			endif;

			/**
			 * Filters assignment list columns content.
			 *
			 * @since 3.0.0
			 *
			 * @param array $row_columns Array of assignment row columns content
			 */
			$row_columns = apply_filters( 'amrlms-assignment-list-columns-content', $row_columns );
			if ( ! empty( $row_columns ) ) :
				foreach ( $row_columns as $slug => $content ) :

					/**
					 * Fires before an assignment row.
					 *
					 * The dynamic part of the hook `$slug` refers to the slug of the column.
					 *
					 * @since 3.0.0
					 *
					 * @param WP_Post $assignment WP_Post object for assignment.
					 * @param int     $post_id    Post ID.
					 * @param int     $course_id  Course ID.
					 * @param int     $user_id    User ID.
					 */
					do_action( 'amrlms-assignment-row-' . $slug . '-before', $assignment, get_the_ID(), $course_id, $user_id );
					?>
				<div class="<?php echo esc_attr( 'al-table-list-column al-' . $slug . '-column' ); ?>">
					<?php
					/**
					 * Fires before an assignment row content.
					 *
					 * The dynamic part of the hook `$slug` refers to the slug of the column.
					 *
					 * @since 3.0.0
					 *
					 * @param WP_Post $assignment WP_Post object for assignment.
					 * @param int     $post_id    Post ID.
					 * @param int     $course_id  Course ID.
					 * @param int     $user_id    User ID.
					 */
					do_action( 'amrlms-assignment-row-' . $slug . '-inside-before', $assignment, get_the_ID(), $course_id, $user_id );

					echo wp_kses_post( $content );

					/**
					 * Fires after an assignment row content.
					 *
					 * The dynamic part of the hook `$slug` refers to the slug of the column.
					 *
					 * @since 3.0.0
					 *
					 * @param WP_Post $assignment WP_Post object for assignment.
					 * @param int     $post_id    Post ID.
					 * @param int     $course_id  Course ID.
					 * @param int     $user_id    User ID.
					 */
					do_action( 'amrlms-assignment-row-' . $slug . '-inside-after', $assignment, get_the_ID(), $course_id, $user_id );
					?>
				</div>
					<?php

					/**
					 * Fires after an assignment row.
					 *
					 * The dynamic part of the hook `$slug` refers to the slug of the column.
					 *
					 * @since 3.0.0
					 *
					 * @param WP_Post $assignment WP_Post object for assignment.
					 * @param int     $post_id    Post ID.
					 * @param int     $course_id  Course ID.
					 * @param int     $user_id    User ID.
					 */
					do_action( 'amrlms-assignment-row-' . $slug . '-after', $assignment, get_the_ID(), $course_id, $user_id );
					?>
					<?php
				endforeach;
			endif;
			?>

		</div> <!--/.al-table-list-columns-->

	<?php
	/**
	 * Fires after all the assignment row content.
	 *
	 * @since 3.0.0
	 *
	 * @param WP_Post $assignment WP_Post object for assignment.
	 * @param int     $post_id    Post ID.
	 * @param int     $course_id  Course ID.
	 * @param int     $user_id    User ID.
	 */
	do_action( 'amrlms-assignment-row-after', $assignment, get_the_ID(), $course_id, $user_id );
	?>
	</div>
</div>
