<?php
/**
 * AmrLms AL30 Displays the status of a user's course in the al_profile shortode
 *
 * Available Variables:
 * $course_id                  : (int) ID of the course
 * $course                     : (object) Post object of the course
 * $course_link                : (object) Permalink to the current course
 * $progress                   : (array) Progress of the current user's course
 * $status                     : (string) Status of the current user's course
 * $since                      : (string) Date user gained access to the course
 * $course_class               : (string) CSS class for each course row
 * $user_id                    : (int) ID of the user
 * $course_icon_class          : (string) CSS class for course status icon
 * $components                 : (array) User status components
 *
 * @since 3.0.0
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

$status = ( 100 === absint( $progress['percentage'] ) ) ? 'completed' : 'notcompleted';
$status = ( absint( $progress['percentage'] ) > 0 && 100 !== absint( $progress['percentage'] ) ? 'progress' : $status );
$since  = amrlms_user_group_enrolled_to_course_from( $user_id, $course_id );
if ( empty( $since ) ) {
	$since = al_course_access_from( $course_id, $user_id );
}

/** This filter is documented in themes/al30/templates/shortcodes/profile/course-row.php */
$course_class = apply_filters(
	'amrlms-course-row-class',
	'al-item-list-item al-item-list-item-course al-expandable ' . ( 100 === absint( $progress['percentage'] ) ? 'amrlms-complete' : 'amrlms-incomplete' ),
	$course,
	$user_id
);

/**
 * Filters course icon CSS class.
 *
 * @since 3.0.0
 *
 * @param string              $course_icon_class List of Course icon CSS class.
 * @param \WP_Post|array|null $course            Course Object.
 * @param int                 $user_id           User ID.
 */
$course_icon_class = apply_filters(
	'amrlms-course-icon-class',
	'al-status-icon ' . ( 100 === absint( $progress['percentage'] ) ? 'al-status-complete' : 'al-status-incomplete' ),
	$course,
	$user_id
); ?>

<div class="<?php echo esc_attr( $course_class ); ?>" id="<?php echo esc_attr( 'al-course-list-item-' . $course_id ); ?>">
	<div class="al-item-list-item-preview">

		<a href="<?php echo esc_url( get_the_permalink( $course_id ) ); ?>" class="al-item-name">
			<?php amrlms_status_icon( $status, get_post_type( 'amrlms-courses' ), null, true ); ?>
			<span class="al-item-title">
				<?php
				echo esc_html( get_the_title( $course_id ) );

				$components = array(
					// translators: User Status Course Progress.
					'progress' => sprintf( esc_html_x( '%s%% Complete', 'User Status Course Progress', 'amrlms' ), $progress['percentage'] ),
					// translators: User Status Course Steps.
					'steps'    => sprintf( esc_html_x( '%1$d/%2$d Steps', 'User Status Course Steps', 'amrlms' ), $progress['completed'], $progress['total'] ),
				);

				if ( ! empty( $since ) ) {
					// translators: User Status Course Since.
					$components['since'] = sprintf( esc_html_x( 'Since %s', 'User Status Course Since', 'amrlms' ), amrlms_adjust_date_time_display( $since ) );
				}

				/**
				 * Filters user status course components.
				 *
				 * @since 3.0.0
				 *
				 * @param array $components An Array of user status components.
				 */
				$components = apply_filters( 'amrlms_user_status_course_components', $components );
				?>
				<span class="al-item-components">
					<?php $i = 1; foreach ( $components as $slug => $markup ) : ?>
						<span class="<?php echo esc_attr( 'al-item-component-' . $slug ); ?>">
							<?php echo wp_kses_post( $markup ); ?>
						</span>
						<?php
						if ( count( $components ) !== $i ) :
							?>
							<span class="al-sep">|</span>
							<?php
						endif;
						$i++;
endforeach;
					?>
				</span>
			</span>
		</a> <!--/.al-course-name-->

	</div> <!--/.al-course-preview-->
</div> <!--/.al-course-list-item-->
