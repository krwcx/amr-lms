<?php
/**
 * AmrLms Settings Page for Certificate Shortcodes.
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_Certificates_Shortcodes' ) ) ) {
	/**
	 * Class AmrLms Settings Page for Certificate Shortcodes.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Settings_Page_Certificates_Shortcodes extends AmrLms_Settings_Page {

		/**
		 * Public constructor for class
		 *
		 * @since 2.4.0
		 */
		public function __construct() {
			$this->parent_menu_page_url = 'edit.php?post_type=amrlms-certificates';
			$this->menu_page_capability = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id     = 'amrlms-lms-certificate_shortcodes';
			$this->settings_page_title  = esc_html__( 'Shortcodes', 'amrlms' );
			$this->settings_columns     = 1;

			parent::__construct();
		}

		/**
		 * Custom function to show settings page output
		 *
		 * @since 2.4.0
		 */
		public function show_settings_page() {
			?>
			<div  id="certificate-shortcodes"  class="wrap">
				<h1><?php esc_html_e( 'Certificate Shortcodes', 'amrlms' ); ?></h1>
				<div class="amrlms_options_wrapper amrlms_settings_left">
					<div class="postbox" id="amrlms-certificate_shortcodes_howto">
						<h2 class="hndle"><?php esc_html_e( 'How to use these shortcodes', 'amrlms' ); ?></h2>
						<div class="inside">
							<p><?php esc_html_e( 'Certificate shortcodes display a certificate download link or button for a learner. Add them to a page, post, certificate template, or widget.', 'amrlms' ); ?></p>
							<ol>
								<li><?php esc_html_e( 'Open the page or post where the certificate should appear.', 'amrlms' ); ?></li>
								<li><?php esc_html_e( 'Add a Shortcode block (or type the shortcode into the content).', 'amrlms' ); ?></li>
								<li><?php esc_html_e( 'Set the course_id, group_id, or quiz_id (and user_id if not the current user) to target the right certificate.', 'amrlms' ); ?></li>
								<li><?php esc_html_e( 'Publish or update. The shortcode shows the certificate only if the learner has earned it.', 'amrlms' ); ?></li>
							</ol>
						</div>
					</div>
					<div class="postbox" id="amrlms-certificate_shortcodes_list">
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
								$amrlms_certificate_shortcodes = array(
									array(
										'code' => '[al_certificate]',
										'desc' => __( 'Displays a certificate download button or banner for a course, group, or quiz.', 'amrlms' ),
										'atts' => __( 'course_id, group_id, quiz_id, user_id, label, class, display_as (button | banner), context', 'amrlms' ),
									),
									array(
										'code' => '[al_course_certificate]',
										'desc' => __( 'Displays a link to the earned course certificate for the current user.', 'amrlms' ),
										'atts' => __( 'course_id', 'amrlms' ),
									),
								);
								foreach ( $amrlms_certificate_shortcodes as $amrlms_shortcode ) :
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
					<div class="postbox" id="amrlms-certificate_shortcodes_examples">
						<h2 class="hndle"><?php esc_html_e( 'Examples', 'amrlms' ); ?></h2>
						<div class="inside">
							<p><?php esc_html_e( 'Show the certificate button for a specific course:', 'amrlms' ); ?></p>
							<pre><code>[al_certificate course_id="123"]</code></pre>
							<p><?php esc_html_e( 'Show a certificate banner for a specific group:', 'amrlms' ); ?></p>
							<pre><code>[al_certificate group_id="45" display_as="banner"]</code></pre>
							<p><?php esc_html_e( 'Show a link to the course certificate for the current user:', 'amrlms' ); ?></p>
							<pre><code>[al_course_certificate course_id="123"]</code></pre>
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
		AmrLms_Settings_Page_Certificates_Shortcodes::add_page_instance();
	}
);
