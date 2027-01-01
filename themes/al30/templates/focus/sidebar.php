<?php
/**
 * AmrLms AL30 focus mode sidebar.
 *
 * @since 3.0.0
 * @version 4.21.5
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$has_access = amrlms_lms_has_access( $course_id );
global $course_pager_results;

/** This action is documented in themes/al30/templates/focus/index.php */
do_action( 'amrlms-focus-sidebar-before', $course_id, $user_id ); ?>

<div
	aria-modal="true"
	class="al-focus-sidebar"
	id="al-focus-sidebar"
	role="dialog"
>
	<div class="al-course-navigation-heading">

		<?php
		/**
		 * Fires before the sidebar trigger wrapper in the focus template.
		 *
		 * @since 3.0.0
		 *
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-focus-sidebar-trigger-wrapper-before', $course_id, $user_id );
		?>

		<button
			aria-controls="al-focus-sidebar"
			<?php // This filter is documented in themes/al30/templates/focus/header.php. ?>
			aria-expanded="<?php echo esc_attr( apply_filters( 'amrlms_focus_mode_collapse_sidebar', false ) ? 'false' : 'true' ); ?>"
			aria-label="<?php echo esc_attr_x( 'Toggle sidebar navigation', 'Accessibility label for sidebar toggle button', 'amrlms' ); ?>"
			class="al-focus-sidebar-trigger"
			id="al-focus-sidebar-toggle"
		>
			<?php
			/**
			 * Fires before the sidebar trigger in the focus template.
			 *
			 * @since 3.0.0
			 *
			 * @param int $course_id Course ID.
			 * @param int $user_id   User ID.
			 */
			do_action( 'amrlms-focus-sidebar-trigger-before', $course_id, $user_id );
			?>
			<span class="al-icon <?php echo esc_attr( amrlms_30_get_focus_mode_sidebar_arrow_class() ); ?>"></span>
			<?php
			/**
			 * Fires after the sidebar trigger in the focus template.
			 *
			 * @since 3.0.0
			 *
			 * @param int $course_id Course ID.
			 * @param int $user_id   User ID.
			 */
			do_action( 'amrlms-focus-sidebar-trigger-after', $course_id, $user_id );
			?>
		</button>

		<?php
		/**
		 * Fires after the sidebar trigger wrapper in the focus template.
		 *
		 * @since 3.0.0
		 *
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-focus-sidebar-trigger-wrapper-after', $course_id, $user_id );
		?>

		<?php
		/**
		 * Fires before the sidebar heading in the focus template.
		 *
		 * @since 3.0.0
		 *
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-focus-sidebar-heading-before', $course_id, $user_id );
		?>

		<span class="al-focus-mode-course-heading-wrapper">
			<a href="<?php echo esc_url( get_the_permalink( $course_id ) ); ?>" id="al-focus-mode-course-heading">
				<span class="al-icon al-icon-content"></span>
				<?php echo esc_html( get_the_title( $course_id ) ); ?>
			</a>
		</span>
		<?php
		/**
		 * Fires after the sidebar heading in the focus template.
		 *
		 * @since 3.0.0
		 *
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-focus-sidebar-heading-after', $course_id, $user_id );
		?>
	</div>
	<div class="al-focus-sidebar-wrapper">
		<?php
		/**
		 * Fires inside the sidebar heading navigation in the focus template.
		 *
		 * @since 3.0.0
		 *
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-focus-sidebar-between-heading-navigation', $course_id, $user_id );
		?>
		<nav
			class="al-course-navigation"
			aria-label="<?php echo esc_attr_x( sprintf( '%s', AmrLms_Custom_Label::get_label( 'course' ) ), sprintf( 'Accessibility label for the focus mode %s navigation', AmrLms_Custom_Label::get_label( 'course' ) ), 'amrlms' ); ?>"
		>
			<div class="al-course-navigation-list">
				<div class="al-lesson-navigation">
					<div class="al-lesson-items" id="<?php echo esc_attr( 'al-lesson-list-' . $course_id ); ?>">
						<?php
						/**
						 * Fires before the sidebar nav in the focus template.
						 *
						 * @since 3.0.0
						 *
						 * @param int $course_id Course ID.
						 * @param int $user_id   User ID.
						 */
						do_action( 'amrlms-focus-sidebar-nav-before', $course_id, $user_id );

						$lessons = amrlms_get_course_lessons_list( $course_id, $user_id, amrlms_focus_mode_lesson_query_args( $course_id ) );

						/**
						 * Filters focus mode navigation setting arguments.
						 *
						 * @since 3.0.0
						 *
						 * @param array $navigation_setting_args An array of focus mode navigation settings.
						 */
						$widget_instance = apply_filters(
							'al-focus-mode-navigation-settings',
							array(
								'show_lesson_quizzes' => true,
								'show_topic_quizzes'  => true,
								'show_course_quizzes' => true,
							)
						);

						amrlms_get_template_part(
							'widgets/navigation/rows.php',
							array(
								'course_id'            => $course_id,
								'widget_instance'      => $widget_instance,
								'lessons'              => $lessons,
								'has_access'           => $has_access,
								'user_id'              => $user_id,
								'course_pager_results' => $course_pager_results,
							),
							true
						);

						/**
						 * Fires after the sidebar nav in the focus template.
						 *
						 * @since 3.0.0
						 *
						 * @param int $course_id Course ID.
						 * @param int $user_id   User ID.
						 */
						do_action( 'amrlms-focus-sidebar-nav-after', $course_id, $user_id );
						?>
					</div> <!--/.al-lesson-items-->
				</div> <!--/.al-lesson-navigation-->
			</div> <!--/.al-course-navigation-list-->
		</nav> <!--/.al-course-navigation-->
		<?php
		/**
		 * Fires after the sidebar nav wrapper in the focus template.
		 *
		 * @since 3.0.0
		 *
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-focus-sidebar-after-nav-wrapper', $course_id, $user_id );
		?>
	</div> <!--/.al-focus-sidebar-wrapper-->
</div> <!--/.al-focus-sidebar-->

<?php
/**
 * Fires after the sidebar in the focus template.
 *
 * @since 3.0.0
 *
 * @param int $course_id Course ID.
 * @param int $user_id   User ID.
 */
do_action( 'amrlms-focus-sidebar-after', $course_id, $user_id );
?>
