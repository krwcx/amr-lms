<?php
/**
 * AmrLms AL30 Displays a user's profile.
 *
 * Available Variables:
 *
 * @var int                    $user_id          Current User ID.
 * @var WP_User                $current_user     Currently logged in user object.
 * @var array<int>             $user_courses     Array of course ID's of the current user.
 * @var array<int, mixed>      $quiz_attempts    Array of quiz attempts of the current user.
 * @var array<string, mixed>   $shortcode_atts   Array of values passed to shortcode.
 * @var bool                   $show_saved_cards Whether to show the saved cards.
 *
 * @since 3.0.0
 * @version 4.25.3
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\Models\User;
use AmrLms\Core\Repositories\Subscription;
use AmrLms\Core\Template\Template;
use AmrLms\Core\Utilities\Cast;

global $amrlms_assets_loaded;
$amrlms_shortcode_data_json = htmlspecialchars( wp_json_encode( $shortcode_atts ) );

/**
 * Logic to load assets as needed
 *
 * @var [type]
 */

if ( ! isset( $amrlms_assets_loaded['scripts']['amrlms_template_script_js'] ) ) :
	$amrlms_template_script_filepath = amrlms_LMS::get_template( 'amrlms_template_script.js', null, null, true );
	if ( ! empty( $amrlms_template_script_filepath ) ) :
		wp_enqueue_script( 'amrlms_template_script_js', amrlms_template_url_from_path( $amrlms_template_script_filepath ), array( 'jquery' ), AMRLMS_SCRIPT_VERSION_TOKEN, true );
		$amrlms_assets_loaded['scripts']['amrlms_template_script_js'] = __FUNCTION__;

		$amrlms_data            = array();
		$amrlms_data['ajaxurl'] = admin_url( 'admin-ajax.php' );
		$amrlms_data            = array( 'json' => wp_json_encode( $amrlms_data ) );
		wp_localize_script( 'amrlms_template_script_js', 'amrlms_data', $amrlms_data );
	endif;
endif;


/**
 * We don't want to include this if this is a paginated or search view as we'll end up with duplicates
 *
 * @var $_GET['action'] (string)    is set to 'al30_ajax_pager' if paginating or set to 'al30_ajax_profile_search' on search.
 */

if ( ! isset( $_GET['action'] ) || ! in_array( $_GET['action'], array( 'al30_ajax_pager', 'al30_ajax_profile_search' ), true ) ) :
	al_QuizPro::showModalWindow();
endif; ?>

<div class="<?php amrlms_the_wrapper_class( null, 'al-profile' ); ?>">
	<?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped on line 20 ?>
	<div id="al-profile" data-shortcode_instance="<?php echo $amrlms_shortcode_data_json; ?>">
		<?php
		/**
		 * If the user wants to include the summary, they use the shortcode attr summary="true"
		 *
		 * @var [type]
		 */
		if ( isset( $shortcode_atts['show_header'] ) && 'yes' === $shortcode_atts['show_header'] ) :
			?>
			<div class="al-profile-summary">
				<div class="al-profile-card">
					<div class="al-profile-avatar">
						<?php
						/**
						 * Related to the CSS themes/al30/assets/css/amrlms.css
						 * .amrlms-wrapper .al-profile-summary .al-profile-card .al-profile-avatar
						 */
						echo wp_kses_post( get_avatar( $user_id, 150 ) );
						?>
					</div> <!--/.al-profile-avatar-->
					<?php
					if ( ! empty( $current_user->user_lastname ) || ! empty( $current_user->user_firstname ) ) :
						?>
						<h2 class="al-profile-heading">
							<?php echo esc_html( $current_user->user_firstname . ' ' . $current_user->user_lastname ); ?>
						</h2>
					<?php endif; ?>

					<?php
					/**
					 * Filters whether to show the user profile link.
					 *
					 * @since 2.5.8
					 *
					 * @param boolean $show_profile Whether to show profile link.
					 */
					if ( current_user_can( 'read' ) && isset( $shortcode_atts['profile_link'] ) && true === (bool) $shortcode_atts['profile_link'] && apply_filters( 'amrlms_show_profile_link', Cast::to_bool( $shortcode_atts['profile_link'] ) ) ) :
						?>
						<a class="al-profile-edit-link" href='<?php echo esc_url( get_edit_user_link() ); ?>'><?php esc_html_e( 'Edit profile', 'amrlms' ); ?></a>
					<?php endif; ?>
				</div> <!--/.al-profile-card-->
				<div class="al-profile-stats">
					<h3 class="sr-only">
						<?php esc_html_e( 'Your Stats', 'amrlms' ); ?>
					</h3>

					<?php
					$amrlms_user_stats = amrlms_get_user_stats( $user_id );

					$amrlms_profile_stats = array(
						array(
							'title' => AmrLms_Custom_Label::get_label( 'courses' ),
							'value' => $amrlms_user_stats['courses'],
							'class' => 'al-profile-stat-courses',
						),
						array(
							'title' => __( 'Completed', 'amrlms' ),
							'value' => $amrlms_user_stats['completed'],
							'class' => 'al-profile-stat-completed',
						),

						array(
							'title' => __( 'Certificates', 'amrlms' ),
							'value' => $amrlms_user_stats['certificates'],
							'class' => 'al-profile-stat-certificates',
						),
					);

					if ( isset( $shortcode_atts['course_points_user'] ) && 'yes' === $shortcode_atts['course_points_user'] ) {
						$amrlms_profile_stats[] = array(
							'title' => esc_html__( 'Points', 'amrlms' ),
							'value' => $amrlms_user_stats['points'],
							'class' => 'al-profile-stat-points',
						);
					}

					/**
					 * Filters AmrLms user profile statistics.
					 *
					 * @since 3.1.0
					 *
					 * @param array $amrlms_profile_stats An array of profile stats data.
					 * @param int   $user_id                 User ID.
					 */
					$amrlms_profile_stats = apply_filters( 'amrlms_profile_stats', $amrlms_profile_stats, $user_id );
					if ( ( ! empty( $amrlms_profile_stats ) ) && ( is_array( $amrlms_profile_stats ) ) ) {
						foreach ( $amrlms_profile_stats as $amrlms_profile_stat ) {
							$amrlms_stat_class = 'al-profile-stat';
							if ( ( isset( $amrlms_profile_stat['class'] ) ) && ( ! empty( $amrlms_profile_stat['class'] ) ) ) {
								$amrlms_stat_class .= ' ' . $amrlms_profile_stat['class'];
							}
							?>
							<div class="<?php echo esc_attr( $amrlms_stat_class ); ?>">
								<strong><?php echo esc_html( $amrlms_profile_stat['value'] ); ?></strong>
								<span><?php echo esc_html( $amrlms_profile_stat['title'] ); ?></span>
							</div> <!--/.al-profile-stat-->
							<?php
						}
					}
					?>
				</div> <!--/.al-profile-stats-->
			</div>
		<?php endif; ?>

		<div class="al-item-list al-course-list">

			<div class="al-section-heading">
				<h3>
					<?php
					printf(
						// translators: Profile Course Content Label.
						esc_html_x( 'Your %s', 'Profile Course Content Label', 'amrlms' ),
						esc_attr( AmrLms_Custom_Label::get_label( 'courses' ) )
					);
					?>
				</h3>
				<div class="al-item-list-actions">
					<?php if ( isset( $shortcode_atts['show_search'] ) && 'yes' === $shortcode_atts['show_search'] ) { ?>
					<button
						aria-controls="al-course-search"
						aria-expanded="false"
						aria-label="<?php
							printf(
								// translators: placeholder: Profile Search Prompt Label.
								esc_html_x( 'Show %s Search Field', 'placeholder: Profile Search Prompt Label', 'amrlms' ),
								esc_attr( AmrLms_Custom_Label::get_label( 'courses' ) )
							);
						?>"
						class="al-search-prompt al-icon-search al-icon"
						data-al-expands="al-course-search"
					>
					</button> <!--/.al-search-prompt-->
					<?php } ?>

					<?php
						$course_container_ids = implode(
							' ',
							array_map(
								function( $course_id ) {
									return "al-course-list-item-{$course_id}-container";
								},
								$user_courses
							)
						);
					?>

					<?php if ( ! empty( $course_container_ids ) ) { ?>
					<button
						aria-controls="<?php echo esc_attr( $course_container_ids ); ?>"
						aria-expanded="false"
						class="al-expand-button"
						data-al-collapse-text="<?php echo esc_attr_e( 'Collapse All', 'amrlms' ); ?>"
						data-al-expand-text="<?php echo esc_attr_e( 'Expand All', 'amrlms' ); ?>"
						data-al-expands="<?php echo esc_attr( $course_container_ids ); ?>"
					>
						<span class="al-icon-arrow-down al-icon"></span>
						<span class="al-text"><?php echo esc_html_e( 'Expand All', 'amrlms' ); ?></span>

						<span class="screen-reader-text">
							<?php echo esc_html( amrlms_get_custom_label( 'courses' ) ); ?>
						</span>
					</button> <!--/.al-expand-button-->
					<?php } ?>
				</div> <!--/.al-course-list-actions-->
			</div> <!--/.al-section-heading-->
			<?php
			if ( isset( $shortcode_atts['show_search'] ) && 'yes' === $shortcode_atts['show_search'] ) {
				amrlms_get_template_part(
					'shortcodes/profile/search.php',
					array(
						'user_id'      => $user_id,
						'user_courses' => $user_courses,
					),
					true
				);
			}
			?>

			<div class="al-item-list-items" id="al-main-course-list" data-al-expand-list="true" data-al-expand-id="<?php echo esc_attr( 'al-main-course-list' ); ?>">

				<?php
				if ( ! empty( $user_courses ) ) :
					foreach ( $user_courses as $amrlms_course_id ) :

						amrlms_get_template_part(
							'shortcodes/profile/course-row.php',
							array(
								'user_id'        => $user_id,
								'course_id'      => $amrlms_course_id,
								'quiz_attempts'  => $quiz_attempts,
								'shortcode_atts' => $shortcode_atts,
							),
							true
						);

					endforeach;
					else :

						$amrlms_no_courses_found_alert = array(
							'icon'    => 'alert',
							// translators: placeholder: Courses.
							'message' => sprintf( esc_html_x( 'No %s found', 'placeholder: Courses', 'amrlms' ), AmrLms_Custom_Label::get_label( 'courses' ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
							'type'    => 'warning',
							'role'    => $shortcode_atts['alert_role'] ?? 'status',
						);
						amrlms_get_template_part( 'modules/alert.php', $amrlms_no_courses_found_alert, true );

				endif;
					?>

			</div> <!--/.al-course-list-items-->

		</div> <!--/al-course-list-->

		<?php
		$amrlms_profile_search = isset( $_GET['al-profile-search'], $_GET['amrlms_profile_course_search_nonce'] ) &&
									! empty( $_GET['al-profile-search'] ) &&
									wp_verify_nonce( $_GET['amrlms_profile_course_search_nonce'], $amrlms_profile_course_search_nonce_field )
									? sanitize_text_field( $_GET['al-profile-search'] )
									: false;
		amrlms_get_template_part(
			'modules/pagination',
			array(
				'pager_results' => $profile_pager,
				'pager_context' => 'profile',
				'search'        => $amrlms_profile_search,
			),
			true
		);
		?>
	</div> <!--/#al-profile-->

</div> <!--/.al-course-wrapper-->
<?php
/** This filter is documented in themes/al30/templates/course.php */
if ( apply_filters( 'amrlms_course_steps_expand_all', $shortcode_atts['expand_all'], 0, 'profile_shortcode' ) ) :
	?>
	<script>
		jQuery( function() {
			setTimeout(function() {
				jQuery(".al-item-list-actions .al-expand-button").trigger('click');
			}, 1000 );
		});
	</script>
	<?php
endif;
