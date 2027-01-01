<?php
/**
 * AmrLms Settings Page Courses Shortcodes.
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_Courses_Shortcodes' ) ) ) {
	/**
	 * Class AmrLms Settings Page Courses Shortcodes.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Settings_Page_Courses_Shortcodes extends AmrLms_Settings_Page {

		/**
		 * Public constructor for class
		 *
		 * @since 2.4.0
		 */
		public function __construct() {

			$this->parent_menu_page_url = 'edit.php?post_type=amrlms-courses';
			$this->menu_page_capability = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id     = 'courses-shortcodes';

			// translators: Course Shortcodes Label.
			$this->settings_page_title   = esc_html_x( 'Shortcodes', 'Course Shortcodes Label', 'amrlms' );
			$this->settings_columns      = 1;
			$this->show_quick_links_meta = false;

			parent::__construct();
		}

		/**
		 * Show settings page output.
		 *
		 * @since 2.4.0
		 */
		public function show_settings_page() {
			?>
			<div  id='course-shortcodes'  class='wrap'>
				<h1>
				<?php
				printf(
					// translators: placeholder: Course Label.
					esc_html_x( '%s Shortcodes', 'placeholder: Course Label', 'amrlms' ),
					esc_attr( AmrLms_Custom_Label::get_label( 'course' ) )
				);
				?>
				</h1>
				<div class="amrlms_options_wrapper amrlms_settings_left">
					<div class="postbox" id="amrlms-course_shortcodes_howto">
						<h2 class="hndle"><?php esc_html_e( 'How to use these shortcodes', 'amrlms' ); ?></h2>
						<div class="inside">
							<p><?php esc_html_e( 'Shortcodes let you output course content anywhere a page, post, or widget accepts text. You can type a shortcode directly into the editor or add it with a Shortcode block.', 'amrlms' ); ?></p>
							<ol>
								<li><?php esc_html_e( 'Open the page, post, or widget where the course content should appear.', 'amrlms' ); ?></li>
								<li><?php esc_html_e( 'Add a Shortcode block (or type the shortcode into the content).', 'amrlms' ); ?></li>
								<li><?php esc_html_e( 'Paste the shortcode and adjust any attributes you need. Attributes are optional unless noted.', 'amrlms' ); ?></li>
								<li><?php esc_html_e( 'Publish or update. The shortcode is replaced by the course output on the front end.', 'amrlms' ); ?></li>
							</ol>
						</div>
					</div>
					<div class="postbox" id="amrlms-course_shortcodes_list">
						<h2 class="hndle"><?php esc_html_e( 'Available shortcodes', 'amrlms' ); ?></h2>
						<div class="inside">
							<table class="widefat striped">
								<thead>
									<tr>
										<th style="width: 24%;"><?php esc_html_e( 'Shortcode', 'amrlms' ); ?></th>
										<th><?php esc_html_e( 'What it does', 'amrlms' ); ?></th>
										<th style="width: 34%;"><?php esc_html_e( 'Attributes', 'amrlms' ); ?></th>
									</tr>
								</thead>
								<tbody>
								<?php
								$amrlms_course_shortcodes = array(
									array(
										'code' => '[al_course_list]',
										'desc' => __( 'Displays a list or grid of courses.', 'amrlms' ),
										'atts' => __( 'mycourses (enrolled | not-enrolled), user_id, num, posts_per_page, order, orderby, course_id, cat, category_name, tag, progress_bar, paged', 'amrlms' ),
									),
									array(
										'code' => '[al_course_info]',
										'desc' => __( 'Shows the course progress and info for the current user.', 'amrlms' ),
										'atts' => __( 'user_id', 'amrlms' ),
									),
									array(
										'code' => '[course_content]',
										'desc' => __( 'Shows the course content (steps) for a course.', 'amrlms' ),
										'atts' => __( 'course_id', 'amrlms' ),
									),
									array(
										'code' => '[amrlms_course_progress]',
										'desc' => __( 'Displays the course progress bar.', 'amrlms' ),
										'atts' => __( 'course_id, user_id, array', 'amrlms' ),
									),
									array(
										'code' => '[al_course_resume]',
										'desc' => __( 'Displays a button to resume the last course step.', 'amrlms' ),
										'atts' => __( 'course_id, user_id, label, html_class, html_id, button', 'amrlms' ),
									),
									array(
										'code' => '[al_course_expire_status]',
										'desc' => __( 'Shows when course access expires for the user.', 'amrlms' ),
										'atts' => __( 'course_id, user_id, format, autop, label_before, label_after', 'amrlms' ),
									),
									array(
										'code' => '[al_course_certificate]',
										'desc' => __( 'Shows a link to the earned course certificate.', 'amrlms' ),
										'atts' => __( 'course_id', 'amrlms' ),
									),
									array(
										'code' => '[al_lesson_list]',
										'desc' => __( 'Displays a list of lessons.', 'amrlms' ),
										'atts' => __( 'course_id', 'amrlms' ),
									),
									array(
										'code' => '[al_topic_list]',
										'desc' => __( 'Displays a list of topics.', 'amrlms' ),
										'atts' => __( 'course_id, lesson_id', 'amrlms' ),
									),
									array(
										'code' => '[al_quiz_list]',
										'desc' => __( 'Displays a list of quizzes.', 'amrlms' ),
										'atts' => __( 'course_id, lesson_id', 'amrlms' ),
									),
									array(
										'code' => '[al_materials]',
										'desc' => __( 'Displays the downloadable course materials.', 'amrlms' ),
										'atts' => __( 'post_id', 'amrlms' ),
									),
									array(
										'code' => '[al_navigation]',
										'desc' => __( 'Displays the course navigation.', 'amrlms' ),
										'atts' => __( 'course_id, post_id, user_id', 'amrlms' ),
									),
									array(
										'code' => '[al_user_course_points]',
										'desc' => __( 'Shows the course points for the user.', 'amrlms' ),
										'atts' => __( 'user_id', 'amrlms' ),
									),
									array(
										'code' => '[al_profile]',
										'desc' => __( 'Shows the profile with course progress.', 'amrlms' ),
										'atts' => __( 'user_id, order, orderby, show_quizzes, show_search', 'amrlms' ),
									),
								);
								foreach ( $amrlms_course_shortcodes as $amrlms_shortcode ) :
									?>
									<tr>
										<td><code><?php echo esc_html( $amrlms_shortcode['code'] ); ?></code></td>
										<td><?php echo esc_html( $amrlms_shortcode['desc'] ); ?></td>
										<td><code><?php echo esc_html( $amrlms_shortcode['atts'] ); ?></code></td>
									</tr>
									<?php
								endforeach;
								?>
								</tbody>
							</table>
						</div>
					</div>
					<div class="postbox" id="amrlms-course_shortcodes_examples">
						<h2 class="hndle"><?php esc_html_e( 'Examples', 'amrlms' ); ?></h2>
						<div class="inside">
							<p><?php esc_html_e( 'List the 10 most recent courses:', 'amrlms' ); ?></p>
							<pre><code>[al_course_list num="10"]</code></pre>
							<p><?php esc_html_e( 'List the courses the current user is enrolled in, with a progress bar:', 'amrlms' ); ?></p>
							<pre><code>[al_course_list mycourses="enrolled" progress_bar="true"]</code></pre>
							<p><?php esc_html_e( 'Show the progress bar for a specific course:', 'amrlms' ); ?></p>
							<pre><code>[amrlms_course_progress course_id="123"]</code></pre>
							<p><?php esc_html_e( 'Show a resume button for a specific course:', 'amrlms' ); ?></p>
							<pre><code>[al_course_resume course_id="123" label="Resume"]</code></pre>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
	}
}
add_action(
	'amrlms_settings_pages_init',
	function() {
		AmrLms_Settings_Page_Courses_Shortcodes::add_page_instance();
	}
);
