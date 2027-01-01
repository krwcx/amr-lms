<?php
/**
 * AmrLms AL30 Displays a course
 *
 * Available Variables:
 * $course_id                   : (int) ID of the course
 * $course                      : (object) Post object of the course
 * $course_settings             : (array) Settings specific to current course
 *
 * $courses_options             : Options/Settings as configured on Course Options page
 * $lessons_options             : Options/Settings as configured on Lessons Options page
 * $quizzes_options             : Options/Settings as configured on Quiz Options page
 *
 * $user_id                     : Current User ID
 * $logged_in                   : User is logged in
 * $current_user                : (object) Currently logged in user object
 *
 * $course_status               : Course Status
 * $has_access                  : User has access to course or is enrolled.
 * $materials                   : Course Materials
 * $has_course_content          : Course has course content
 * $lessons                     : Lessons Array
 * $quizzes                     : Quizzes Array
 * $lesson_progression_enabled  : (true/false)
 * $has_topics                  : (true/false)
 * $lesson_topics               : (array) lessons topics
 *
 * @since 3.0.0
 * @version 5.3.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$has_lesson_quizzes = amrlms_30_has_lesson_quizzes( $course_id, $lessons ); ?>

<div class="<?php echo esc_attr( amrlms_the_wrapper_class() ); ?>">

	<?php
	global $course_pager_results;

	/**
	 * Fires before the topic.
	 *
	 * @since 3.0.0
	 *
	 * @param int $post_id   Post ID.
	 * @param int $course_id Course ID.
	 * @param int $user_id   User ID.
	 */
	do_action( 'amrlms-course-before', get_the_ID(), $course_id, $user_id );

	/**
	 * Fires before the course certificate link.
	 *
	 * @since 3.0.0
	 *
	 * @param int $course_id Course ID.
	 * @param int $user_id   User ID.
	 */
	do_action( 'amrlms-course-certificate-link-before', $course_id, $user_id );

	/**
	 * Certificate link
	 */

	if ( ( defined( 'AMRLMS_TEMPLATE_CONTENT_METHOD' ) ) && ( 'shortcode' === AMRLMS_TEMPLATE_CONTENT_METHOD ) ) {
		$shown_content_key = 'amrlms-shortcode-wrap-al_certificate-' . absint( $course_id ) . '_' . absint( $user_id );
		if ( false === strstr( $content, $shown_content_key ) ) {
			$shortcode_out = do_shortcode( '[al_certificate course_id="' . $course_id . '" user_id="' . $user_id . '" display_as="banner"]' );
			if ( ! empty( $shortcode_out ) ) {
				echo $shortcode_out;
			}
		}
	} else {
		if ( ! empty( $course_certficate_link ) ) :
			/** This filter is documented in includes/shortcodes/al_certificate.php */
			$certificate_message = apply_filters( 'amrlms_certificate_notice_message', __( 'You\'ve earned a certificate!', 'amrlms' ), $course_id ?? 0, $user_id ?? 0 );

			amrlms_get_template_part(
				'modules/alert.php',
				array(
					'type'    => 'success al-alert-certificate',
					'icon'    => 'certificate',
					'message' => $certificate_message,
					'button'  => array(
						'url'    => $course_certficate_link,
						'icon'   => 'download',
						'label'  => __( 'Download Certificate', 'amrlms' ),
						'target' => '_new',
					),
				),
				true
			);
		endif;
	}

	/**
	 * Fires after the course certificate link.
	 *
	 * @since 3.0.0
	 *
	 * @param int $course_id Course ID.
	 * @param int $user_id   User ID.
	 */
	do_action( 'amrlms-course-certificate-link-after', $course_id, $user_id );

	if ( ( defined( 'AMRLMS_TEMPLATE_CONTENT_METHOD' ) ) && ( 'shortcode' === AMRLMS_TEMPLATE_CONTENT_METHOD ) ) {
		$shown_content_key = 'amrlms-shortcode-wrap-al_infobar-' . absint( $course_id ) . '_' . (int) get_the_ID() . '_' . absint( $user_id );
		if ( false === strstr( $content, $shown_content_key ) ) {
			$shortcode_out = do_shortcode( '[al_infobar course_id="' . $course_id . '" user_id="' . $user_id . '" post_id="' . get_the_ID() . '"]' );
			if ( ! empty( $shortcode_out ) ) {
				echo $shortcode_out;
			}
		}
	} else {
		/**
		 * Course info bar
		 */
		amrlms_get_template_part(
			'modules/infobar.php',
			array(
				'context'       => 'course',
				'course_id'     => $course_id,
				'user_id'       => $user_id,
				'has_access'    => $has_access,
				'course_status' => $course_status,
				'post'          => $post,
			),
			true
		);
	}
	?>

	<?php
	/** This filter is documented in themes/legacy/templates/course.php */
	echo apply_filters( 'al_after_course_status_template_container', '', amrlms_course_status_idx( $course_status ), $course_id, $user_id );

	/**
	 * Content tabs
	 */
	amrlms_get_template_part(
		'modules/tabs.php',
		array(
			'course_id' => $course_id,
			'post_id'   => get_the_ID(),
			'user_id'   => $user_id,
			'content'   => $content,
			'materials' => $materials,
			'context'   => 'course',
		),
		true
	);

	/**
	 * Identify if we should show the course content listing
	 */
	$show_course_content = ( ! $has_access && 'on' === $course_meta['amrlms-courses_course_disable_content_table'] ? false : true );

	if ( $has_course_content && $show_course_content ) :

		if ( ( defined( 'AMRLMS_TEMPLATE_CONTENT_METHOD' ) ) && ( 'shortcode' === AMRLMS_TEMPLATE_CONTENT_METHOD ) ) {
			$shown_content_key = 'amrlms-shortcode-wrap-course_content-' . absint( $course_id ) . '_' . (int) get_the_ID() . '_' . absint( $user_id );
			if ( false === strstr( $content, $shown_content_key ) ) {
				$shortcode_out = do_shortcode( '[course_content course_id="' . $course_id . '" user_id="' . $user_id . '" post_id="' . get_the_ID() . '"]' );
				if ( ! empty( $shortcode_out ) ) {
					echo $shortcode_out;
				}
			}
		} else {

			?>

			<div class="al-item-list al-lesson-list">
				<div class="al-section-heading">

					<?php
					/**
					 * Fires before the course heading.
					 *
					 * @since 3.0.0
					 *
					 * @param int $course_id Course ID.
					 * @param int $user_id   User ID.
					 */
					do_action( 'amrlms-course-heading-before', $course_id, $user_id );
					?>

					<h2>
					<?php
					printf(
						// translators: placeholder: Course.
						esc_html_x( '%s Content', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
					);
					?>
					</h2>

					<?php
					/**
					 * Fires after the course heading.
					 *
					 * @since 3.0.0
					 *
					 * @param int $course_id Course ID.
					 * @param int $user_id   User ID.
					 */
					do_action( 'amrlms-course-heading-after', $course_id, $user_id );
					?>

					<div class="al-item-list-actions" data-al-expand-list="true">

						<?php
						/**
						 * Fires before the course expand.
						 *
						 * @since 3.0.0
						 *
						 * @param int $course_id Course ID.
						 * @param int $user_id   User ID.
						 */
						do_action( 'amrlms-course-expand-before', $course_id, $user_id );
						?>

						<?php
						// Only display if there is something to expand.
						if ( $has_topics || $has_lesson_quizzes ) :
							$lesson_container_ids = implode(
								' ',
								array_filter(
									array_map(
										function( $lesson_id ) use ( $user_id, $course_id ) {
											$topics  = amrlms_get_topic_list( $lesson_id, $course_id );
											$quizzes = amrlms_get_lesson_quiz_list( $lesson_id, $user_id, $course_id );

											// Ensure we only include this ID if there is something to collapse/expand.
											if (
												empty( $topics )
												&& empty( $quizzes )
											) {
												return '';
											}

											return "al-expand-{$lesson_id}-container";
										},
										array_keys( $lesson_topics )
									)
								)
							);

							?>
							<button
								aria-controls="<?php echo esc_attr( $lesson_container_ids ); ?>"
								aria-expanded="false"
								class="al-expand-button al-primary-background"
								data-al-collapse-text="<?php echo esc_attr_e( 'Collapse All', 'amrlms' ); ?>"
								data-al-expand-text="<?php echo esc_attr_e( 'Expand All', 'amrlms' ); ?>"
								data-al-expands="<?php echo esc_attr( $lesson_container_ids ); ?>"
								id="<?php echo esc_attr( 'al-expand-button-' . $course_id ); ?>"
							>
								<span class="al-icon-arrow-down al-icon"></span>
								<span class="al-text"><?php echo esc_html_e( 'Expand All', 'amrlms' ); ?></span>

								<span class="screen-reader-text">
									<?php echo esc_html( amrlms_get_custom_label( 'lessons' ) ); ?>
								</span>
							</button> <!--/.al-expand-button-->
							<?php
							/**
							 * Filters whether to expand all course steps by default. Default is false.
							 *
							 * @since 2.5.0
							 *
							 * @param boolean $expand_all Whether to expand all course steps.
							 * @param int     $course_id  Course ID.
							 * @param string  $context    The context where course is expanded.
							 */
							if ( apply_filters( 'amrlms_course_steps_expand_all', false, $course_id, 'course_lessons_listing_main' ) ) {
								?>
								<script>
									jQuery( function(){
										setTimeout(function(){
											jQuery("<?php echo esc_attr( '#al-expand-button-' . $course_id ); ?>").trigger('click');
										}, 1000);
									});
								</script>
								<?php
							}
						endif;

						/**
						 * Fires after the course content expand button.
						 *
						 * @since 3.0.0
						 *
						 * @param int $course_id Course ID.
						 * @param int $user_id   User ID.
						 */
						do_action( 'amrlms-course-expand-after', $course_id, $user_id );
						?>

					</div> <!--/.al-item-list-actions-->
				</div> <!--/.al-section-heading-->

				<?php
				/**
				 * Fires before the course content listing
				 *
				 * @since 3.0.0
				 *
				 * @param int $course_id Course ID.
				 * @param int $user_id   User ID.
				 */
				do_action( 'amrlms-course-content-list-before', $course_id, $user_id );

				/**
				 * Content content listing
				 *
				 * @since 3.0.0
				 *
				 * ('listing.php');
				 */
				amrlms_get_template_part(
					'course/listing.php',
					array(
						'course_id'                  => $course_id,
						'user_id'                    => $user_id,
						'lessons'                    => $lessons,
						'lesson_topics'              => ! empty( $lesson_topics ) ? $lesson_topics : [],
						'quizzes'                    => $quizzes,
						'has_access'                 => $has_access,
						'course_pager_results'       => $course_pager_results,
						'lesson_progression_enabled' => $lesson_progression_enabled,
					),
					true
				);

				/**
				 * Fires before the course content listing.
				 *
				 * @since 3.0.0
				 *
				 * @param int $course_id Course ID.
				 * @param int $user_id   User ID.
				 */
				do_action( 'amrlms-course-content-list-after', $course_id, $user_id );
				?>

			</div> <!--/.al-item-list-->

			<?php
		}
	endif;

	/**
	 * Fires before the topic.
	 *
	 * @since 3.0.0
	 *
	 * @param int $post_id   Post ID.
	 * @param int $course_id Course ID.
	 * @param int $user_id   User ID.
	 */
	do_action( 'amrlms-course-after', get_the_ID(), $course_id, $user_id );
	amrlms_load_login_modal_html();
	?>
</div>
