<?php
/**
 * AmrLms Settings Page Overview.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_Overview' ) ) ) {
	/**
	 * Class AmrLms Settings Page Overview.
	 *
	 * @since 3.0.0
	 */
	class AmrLms_Settings_Page_Overview extends AmrLms_Settings_Page {


		/**
		 * Announcement posts feed
		 *
		 * @var array
		 */
		protected $rss_announcements_posts = array();

		/**
		 * License information
		 *
		 * @var array
		 */
		protected $rss_tips_posts = array();

		/**
		 * License information
		 *
		 * @var array
		 */
		protected $rss_sell_posts = array();


		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->parent_menu_page_url  = 'admin.php?page=amrlms_lms_overview';
			$this->menu_page_capability  = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id      = 'amrlms_lms_overview';
			$this->settings_page_title   = esc_html__( 'Amr LMS Overview', 'amrlms' );
			$this->settings_tab_title    = esc_html__( 'Overview', 'amrlms' );
			$this->settings_tab_priority = 0;

			add_filter( 'amrlms_submenu', array( $this, 'submenu_item' ), 200 );

			add_filter( 'amrlms_admin_tab_sets', array( $this, 'amrlms_admin_tab_sets' ), 10, 3 );
			add_filter( 'amrlms_header_data', array( $this, 'admin_header' ), 40, 3 );
			add_action( 'wp_ajax_save_bootcamp_toggle_state', array( $this, 'save_bootcamp_toggle_state' ) );
			add_action( 'wp_ajax_save_bootcamp_mark_complete_state', array( $this, 'save_bootcamp_mark_complete_state' ) );

			parent::__construct();
		}

		/**
		 * Control visibility of submenu items based on license status
		 *
		 * @since 3.0.0
		 *
		 * @param array $submenu Submenu item to check.
		 *
		 * @return array $submenu
		 */
		public function submenu_item( $submenu ) {
			if ( ! isset( $submenu[ $this->settings_page_id ] ) ) {
				$submenu_save = $submenu;
				$submenu      = array();

				$submenu[ $this->settings_page_id ] = array(
					'name'  => $this->settings_tab_title,
					'cap'   => $this->menu_page_capability,
					'link'  => $this->parent_menu_page_url,
					'class' => 'submenu-amrlms-overview',
				);

				$submenu = array_merge( $submenu, $submenu_save );
			}

			return $submenu;
		}

		/**
		 * Filter the admin header data. We don't want to show the header panel on the Overview page.
		 *
		 * @since 3.0.0
		 *
		 * @param array  $header_data Array of header data used by the Header Panel React app.
		 * @param string $menu_key The menu key being displayed.
		 * @param array  $menu_items Array of menu/tab items.
		 *
		 * @return array $header_data.
		 */
		public function admin_header( $header_data = array(), $menu_key = '', $menu_items = array() ) {
			// Clear out $header_data if we are showing our page.
			if ( $menu_key === $this->parent_menu_page_url ) {
				$header_data = array();
			}

			return $header_data;
		}

		/**
		 * Filter for page title wrapper.
		 *
		 * @since 3.0.0
		 */
		public function get_admin_page_title() {

			/** This filter is documented in includes/settings/class-al-settings-pages.php */
			return apply_filters( 'amrlms_admin_page_title', '<h1>' . $this->settings_page_title . '</h1>' );
		}

		/**
		 * Action function called when Add-ons page is loaded.
		 *
		 * @since 3.0.0
		 */
		public function load_settings_page() {

			global $amrlms_assets_loaded;

			wp_enqueue_style(
				'amrlms-admin-overview-page-style',
				AMRLMS_LMS_PLUGIN_URL . 'assets/css/amrlms-admin-overview-page' . amrlms_min_asset() . '.css',
				array(),
				AMRLMS_SCRIPT_VERSION_TOKEN
			);
			wp_style_add_data( 'amrlms-admin-overview-page-style', 'rtl', 'replace' );
			$amrlms_assets_loaded['styles']['amrlms-admin-overview-page-style'] = __FUNCTION__;

			wp_enqueue_script(
				'amrlms-admin-overview-page-script',
				AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-admin-overview-page' . amrlms_min_asset() . '.js',
				array(),
				AMRLMS_SCRIPT_VERSION_TOKEN,
				true
			);
			$amrlms_assets_loaded['scripts']['amrlms-admin-overview-page-script'] = __FUNCTION__;

			$amrlms_admin_overview_page_strings = array(
				'mark_complete'   => esc_html__( 'Mark Complete', 'amrlms' ),
				'mark_incomplete' => esc_html__( 'Mark Incomplete', 'amrlms' ),
			);

			wp_localize_script( 'amrlms-admin-overview-page-script', 'AmrLmsOverviewPageData', $amrlms_admin_overview_page_strings );
		}

		/**
		 * Hide the tab menu items if on add-on page.
		 *
		 * @since 3.0.0
		 *
		 * @param array  $tab_set Tab Set.
		 * @param string $tab_key Tab Key.
		 * @param string $current_page_id ID of shown page.
		 *
		 * @return array $tab_set
		 */
		public function amrlms_admin_tab_sets( $tab_set = array(), $tab_key = '', $current_page_id = '' ) {
			if ( ( ! empty( $tab_set ) ) && ( ! empty( $tab_key ) ) && ( ! empty( $current_page_id ) ) ) {
				if ( 'admin_page_amrlms_lms_overview' === $current_page_id ) {
					?>
					<style> h1.nav-tab-wrapper { display: none; }</style>
					<?php
				}
			}
			return $tab_set;
		}

		/**
		 * Save toggle state of the AmrLms Bootcamp to an option.
		 *
		 * @since 3.0.0
		 */
		public function save_bootcamp_toggle_state() {
			if ( isset( $_POST['action'], $_POST['nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['nonce'] ), 'amrlms-bootcamp-toggle' ) &&
				current_user_can( 'edit_posts' ) && 'save_bootcamp_toggle_state' === $_POST['action'] ) {
				if ( ! empty( $_POST['state'] ) ) {
					update_option( 'amrlms_bootcamp_toggle_state', sanitize_text_field( $_POST['state'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.NonceVerification.Missing
				}
			}
		}

		/**
		 * Save 'mark complete' state of AmrLms Bootcamp sections to an option.
		 *
		 * @since 3.0.0
		 */
		public function save_bootcamp_mark_complete_state() {
			if ( isset( $_POST['action'], $_POST['nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['nonce'] ), 'amrlms-bootcamp-mark-complete' ) &&
				current_user_can( 'edit_posts' ) && 'save_bootcamp_mark_complete_state' === $_POST['action'] ) {
				if ( ( ! empty( $_POST['state'] ) ) && ( ! empty( $_POST['id'] ) ) ) {
					update_option( sanitize_text_field( $_POST['id'] ), sanitize_text_field( $_POST['state'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.NonceVerification.Missing
				}
			}
		}

		/**
		 * Get feeds from amrlms.com and the support site.
		 *
		 * @since 3.0.0
		 */
		public function get_feeds() {
			include_once ABSPATH . WPINC . '/class-simplepie.php';
		}

		/**
		 * Utility function to maybe display the Bootcamp
		 *
		 * @since 3.0.0
		 *
		 * @param string $toggle_state Option value.
		 *
		 * @return string
		 */
		public function maybe_display_bootcamp( $toggle_state ) {
			if ( ! $toggle_state || 'show' === $toggle_state ) {
				return 'block';
			} else {
				return 'none';
			}
		}

		/**
		 * Custom display function for page content.
		 *
		 * @since 3.0.0
		 */
		public function show_settings_page() {
			$toggle_state = get_option( 'amrlms_bootcamp_toggle_state' );
			$this->get_feeds();
			?>
			<div class="wrap amrlms-settings-page-wrap amrlms-overview-page-wrap">
				<div class="al-bootview">
					<h1><?php echo esc_html( $this->settings_tab_title ); ?></h1>

					<div class="al-bootcamp" style="display:<?php echo isset( $toggle_state ) ? esc_attr( $this->maybe_display_bootcamp( $toggle_state ) ) : 'block'; ?>;">
						<div class="al-bootcamp__widget">
							<div class="al-bootcamp__widget--header">
								<h2><?php echo esc_html_x( 'Amr LMS Bootcamp', 'Amr LMS Bootcamp Title', 'amrlms' ); ?></h2>
								<button class="al-bootcamp--toggle" id="al-bootcamp--hide" type="button" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-toggle' ) ); ?>"><?php esc_html_e( 'Hide Amr LMS Bootcamp', 'amrlms' ); ?></button>
							</div>

							<div class="al-bootcamp__widget--body">
								<div class="al-bootcamp__accordion" role="tablist">
									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_2' ) ? '-completed' : ''; ?>">
										<h3>
											<button class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_2" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-2" role="tab">
											<?php esc_html_e( 'Amr LMS Overview', 'amrlms' ); ?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-2" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
										<p>
										<?php esc_html_e( 'In this video we will briefly explain the layout of Amr LMS, our free add-ons, and where you can go to read more details about our features.', 'amrlms' ); ?>
										</p>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/yX5tr5gU_KE" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<p><?php esc_html_e( 'Additional Resources', 'amrlms' ); ?></p>
													<ul>
														<li><?php esc_html_e( 'Amr LMS Documentation', 'amrlms' ); ?></li>
														<li><?php esc_html_e( 'Getting Started [Guide]', 'amrlms' ); ?></li>
														<li><?php esc_html_e( 'Contact Support', 'amrlms' ); ?></li>
													</ul>
												</div>
												<div class="al-bootcamp__mark_complete">
													<button role="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_2" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>

									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_3' ) ? '-completed' : ''; ?>">
										<h3>
											<button type="button" class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_3" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-3" role="tab">
											<?php
											echo sprintf(
												// translators: placeholder: Courses, Course.
												esc_html_x( 'Creating %1$s with the %2$s Builder', 'placeholder: Courses, Course', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'courses' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											)
											?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-3" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
											<p>
											<?php
											echo sprintf(
												// translators: placeholder: course, Course.
												esc_html_x( 'In this video we will demonstrate how you can create a %1$s using the Amr LMS %2$s Builder.', 'placeholder: course, Course.', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'course' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
												</p>
											<div class="al-bootcamp__embed">
													<iframe width="560" height="315" data-src="https://www.youtube.com/embed/cZ61RgRUXnw" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<p><?php esc_html_e( 'Additional Resources:', 'amrlms' ); ?></p>
													<ul>
														<li>
														<?php
														echo sprintf(
															// translators: placeholder: Course.
															esc_html_x( '%s Builder [Article]', 'placeholder: Course', 'amrlms' ),
															AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
														);
														?>
														</li>
													</ul>
												</div>
												<div class="al-bootcamp__mark_complete">
												<button type="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_3" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>

									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_4' ) ? '-completed' : ''; ?>">
										<h3>
											<button type="button" class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_4" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-4" role="tab">
											<?php
											echo sprintf(
												// translators: placeholders: Lessons, Topics.
												esc_html_x( 'Adding Content Using %1$s & %2$s', 'placeholders: Lessons, Topics', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'lessons' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												AmrLms_Custom_Label::get_label( 'topics' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-4" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
											<p>
											<?php
											echo sprintf(
												// translators: placeholders: Course, Lessons, Topics.
												esc_html_x( 'Now that you have your %1$s created, it is time to start adding content via %2$s and %3$s. In this video we will show how to do this and explain the various settings.', 'placeholders: Course, Lessons, Topics', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'course' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												AmrLms_Custom_Label::get_label( 'lessons' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												AmrLms_Custom_Label::get_label( 'topics' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
											</p>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/PD1KKzdakHw" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<p><?php esc_html_e( 'Additional Resources:', 'amrlms' ); ?></p>
													<ul>
														<li>
														<?php
														echo sprintf(
															// translators: placeholder: Lessons.
															esc_html_x( '%s Documentation', 'placeholder: Lessons', 'amrlms' ),
															AmrLms_Custom_Label::get_label( 'lessons' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
														);
														?>
														</li>
														<li>
														<?php
														echo sprintf(
															// translators: placeholder: Topics.
															esc_html_x( '%s Documentation', 'placeholder: Topics', 'amrlms' ),
															AmrLms_Custom_Label::get_label( 'topics' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
														);
														?>
														</li>
													</ul>
													</div>
												<div class="al-bootcamp__mark_complete">
												<button type="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_4" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>

									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_5' ) ? '-completed' : ''; ?>">
										<h3>
											<button type="button" class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_5" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-5" role="tab">
											<?php
											echo sprintf(
												// translators: placeholder: Quizzes.
												esc_html_x( 'Creating %s', 'placeholder: Quizzes', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'quizzes' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-5" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
											<p>
											<?php
											echo sprintf(
												// translators: placeholder: Quizzes, course, quizzes, course, Quiz, Questions.
												esc_html_x( '%1$s are a great way to check if your learners are understanding the %2$s content. You can have one or more %3$s throughout a %4$s, or you can put it at the end. In this video we demonstrate how to create a %5$s and how to add %6$s.', 'placeholder: Quizzes, course, quizzes, course, Quiz, Questions', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'quizzes' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												esc_html( amrlms_get_custom_label_lower( 'course' ) ),
												esc_html( amrlms_get_custom_label_lower( 'quizzes' ) ),
												esc_html( amrlms_get_custom_label_lower( 'course' ) ),
												AmrLms_Custom_Label::get_label( 'quiz' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												AmrLms_Custom_Label::get_label( 'questions' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
											</p>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/eqH-gSum-qA" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/sr24gWa1SbE" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<p><?php esc_html_e( 'Additional Resources:', 'amrlms' ); ?></p>
													<ul>
														<li>
														<?php
														echo sprintf(
															// translators: placeholder: Quizzes.
															esc_html_x( '%s Documentation', 'placeholder: Quizzes.', 'amrlms' ),
															AmrLms_Custom_Label::get_label( 'quizzes' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
														);
														?>
														</li>
														<li><?php esc_html_e( 'Certificate Documentation', 'amrlms' ); ?></li>
													</ul>
													</div>
												<div class="al-bootcamp__mark_complete">
												<button type="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_5" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>
									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_6' ) ? '-completed' : ''; ?>">
										<h3>
											<button type="button" class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_6" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-6" role="tab">
											<?php esc_html_e( 'Setting-up User Registration', 'amrlms' ); ?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-6" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
											<p>
											<?php
											echo sprintf(
												// translators: placeholder: Courses.
												esc_html_x( 'Once you have finished creating your %s it is time to configure user registration so that people can access them! In this video we explain how to create an attractive login and registration form.', 'placeholder: Courses', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'courses' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
											</p>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/4PJKUIUsurs" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<p><?php esc_html_e( 'Additional Resources:', 'amrlms' ); ?></p>
													<ul>
														<li><?php esc_html_e( 'Amr LMS Login & Registration [Guide]', 'amrlms' ); ?></li>
													</ul>
												</div>
												<div class="al-bootcamp__mark_complete">
													<button type="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_6" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>
									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_7' ) ? '-completed' : ''; ?>">
										<h3>
											<button type="button" class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_7" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-7" role="tab">
											<?php
											echo sprintf(
												// translators: placeholder: Courses.
												esc_html_x( 'Selling Your %s', 'placeholder: Courses.', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'courses' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-7" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
											<p>
											<?php
											echo sprintf(
												// translators: placeholders: Courses, courses.
												esc_html_x( 'If you are selling your %1$s then you have many options available to you! In the first video we demonstrate how you can quickly start accepting payments with PayPal and Stripe. In the second video we will show you how to sell %2$s using the popular WordPress shopping cart WooCommerce.', 'placeholders: Courses, courses', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'courses' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												esc_html( amrlms_get_custom_label_lower( 'courses' ) )
											);
											?>
											</p>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/gzGt9pd0eOM" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/38X3Pst5b64" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<p><?php esc_html_e( 'Additional Resources:', 'amrlms' ); ?></p>
													<ul>
														<li>
														<?php
														echo sprintf(
															// translators: placeholder: Course.
															esc_html_x( '%s Access Settings [Article]', 'placeholder: Course.', 'amrlms' ),
															AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
														);
														?>
														</li>
														<li><?php esc_html_e( 'PayPal Settings [Article]', 'amrlms' ); ?></li>
														<li><?php esc_html_e( 'Stripe Integration [Article]', 'amrlms' ); ?></li>
														<li><?php esc_html_e( 'WooCommerce Integration [Article]', 'amrlms' ); ?></li>
													</ul>
												</div>
												<div class="al-bootcamp__mark_complete">
													<button type="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_7" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>
									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_8' ) ? '-completed' : ''; ?>">
										<h3>
											<button type="button" class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_8" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-8" role="tab">
											<?php
											echo sprintf(
												// translators: placeholder: Course.
												esc_html_x( 'Creating a %s Listing', 'placeholder: Course', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-8" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
											<p>
											<?php
											echo sprintf(
												// translators: placeholder: Course, Courses, Course.
												esc_html_x( 'Your %1$s is created and you have also configured registration/login and how you will accept payment (in the event that you are selling your %2$s). It is now time to create a %3$s Listing which is easy to do using the Course Grid Add-on.', 'placeholder: Course, Courses, Course', 'amrlms' ),
												AmrLms_Custom_Label::get_label( 'course' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												AmrLms_Custom_Label::get_label( 'courses' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
												AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
											);
											?>
											</p>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/ZJm7l3vUNRU" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<p><?php esc_html_e( 'Additional Resources:', 'amrlms' ); ?></p>
													<ul>
														<li><?php esc_html_e( 'Course Grid Add-on [Article]', 'amrlms' ); ?></li>
													</ul>
												</div>
												<div class="al-bootcamp__mark_complete">
													<button role="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_8" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>
									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_9' ) ? '-completed' : ''; ?>">
										<h3>
											<button type="button" class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_9" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-9" role="tab">
											<?php esc_html_e( 'Adding a User Profile Page', 'amrlms' ); ?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-9" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
											<p>
											<?php
											echo sprintf(
												// translators: placeholder: courses.
												esc_html_x( 'The final step is to create a User Profile so that your users can instantly see which %s they have access to, their progress, performance, and earned certificates!', 'placeholder: courses', 'amrlms' ),
												esc_html( amrlms_get_custom_label_lower( 'courses' ) )
											);
											?>
											</p>
											<div class="al-bootcamp__embed">
												<iframe width="560" height="315" data-src="https://www.youtube.com/embed/Vn-Lf638UXU" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<p><?php esc_html_e( 'Additional Resources:', 'amrlms' ); ?></p>
													<ul>
														<li><?php esc_html_e( 'User Profiles [Guide]', 'amrlms' ); ?></li>
													</ul>
												</div>
												<div class="al-bootcamp__mark_complete">
													<button type="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_9" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>
									<div class="al-bootcamp__accordion--single <?php echo 'true' === get_option( 'amrlms_bootcamp_mark_complete_section_10' ) ? '-completed' : ''; ?>">
										<h3>
											<button type="button" class="al-bootcamp__mark-complete--toggle-indicator" aria-hidden="true" data-id="amrlms_bootcamp_mark_complete_section_10" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"></button>
											<button class="al-bootcamp__accordion--toggle" type="button" aria-selected="false" aria-expanded="false" aria-controls="al-bootcamp__accordion--content-10" role="tab">
											<?php esc_html_e( 'Important Resources', 'amrlms' ); ?>
											<span class="al-bootcamp__accordion--toggle-indicator"></span>
											</button>
										</h3>

										<div id="al-bootcamp__accordion--content-10" class="al-bootcamp__accordion--content" aria-hidden="true" role="tabpanel">
											<p>
											<?php
											echo sprintf(
												// translators: placeholder: courses.
												esc_html_x( 'Setting up a learning site is no small task – but you are not alone! Below are some resources available to you so that you can get the most out of your Amr LMS powered %s!', 'placeholder: courses', 'amrlms' ),
												esc_html( amrlms_get_custom_label_lower( 'courses' ) )
											);
											?>
											</p>
											<div class="al-bootcamp__resources-box">
												<div class="al-bootcamp__resources">
													<ul>
														<li><a href="https://www.facebook.com/groups/1020920397944393" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Amr LMS Community Facebook Group', 'amrlms' ); ?></a></li>
														<li><a href="https://www.youtube.com/channel/UC1e38G3RVbTDHQrGPe1aVHw" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Amr LMS YouTube Channel', 'amrlms' ); ?></a></li>
														<li><?php esc_html_e( 'How to Get Help [Article]', 'amrlms' ); ?></li>
													</ul>
												</div>
												<div class="al-bootcamp__mark_complete">
													<button type="button" class="al-bootcamp__mark-complete--toggle button-primary" data-id="amrlms_bootcamp_mark_complete_section_10" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms-bootcamp-mark-complete' ) ); ?>"><?php esc_html_e( 'Mark Complete', 'amrlms' ); ?></button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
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
		AmrLms_Settings_Page_Overview::add_page_instance();
	}
);
