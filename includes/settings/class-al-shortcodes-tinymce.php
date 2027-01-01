<?php
/**
 * AmrLms Admin Shortcodes TinyMCE Class.
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Shortcodes_TinyMCE' ) ) {

	/**
	 * Class for AmrLms Admin Shortcodes TinyMCE.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Shortcodes_TinyMCE {

		/**
		 * Shortcode assets
		 *
		 * @var array amrlms_admin_shortcodes_assets
		 */
		protected $amrlms_admin_shortcodes_assets = array();

		/**
		 * Public constructor for class.
		 *
		 * @since 2.4.0
		 */
		public function __construct() {
			add_action( 'wp_enqueue_editor', array( $this, 'wp_enqueue_editor' ) );

			add_filter( 'mce_external_plugins', array( $this, 'add_tinymce_plugin' ), 1 );
			add_filter( 'mce_buttons', array( $this, 'register_button' ), 1 );

			add_action( 'admin_enqueue_scripts', array( $this, 'load_admin_scripts' ) );
			add_action( 'admin_print_footer_scripts', array( $this, 'qt_button_script' ) );
			add_action( 'wp_ajax_amrlms_generate_shortcodes_content', array( $this, 'amrlms_generate_shortcodes_content' ) );
		}

		/**
		 * Shortcodes assets init
		 *
		 * @since 3.0.7
		 */
		protected function shortcodes_assets_init() {
			global $typenow, $pagenow, $post;

			if ( empty( $this->amrlms_admin_shortcodes_assets ) ) {
				$this->amrlms_admin_shortcodes_assets['popup_title'] = esc_html__( 'Amr LMS Shortcodes', 'amrlms' );

				/**
				 * Filters TinyMCE shortcode popup type.
				 *
				 * @param string $popup_type Type of the popup for TinyMCE.
				 */
				$this->amrlms_admin_shortcodes_assets['popup_type'] = apply_filters( 'amrlms_shortcodes_popup_type', AMRLMS_ADMIN_POPUP_STYLE );
				$this->amrlms_admin_shortcodes_assets['typenow']    = $typenow;
				$this->amrlms_admin_shortcodes_assets['pagenow']    = $pagenow;
				$this->amrlms_admin_shortcodes_assets['nonce']      = wp_create_nonce( 'amrlms_admin_shortcodes_assets_nonce_' . get_current_user_id() . '_' . $pagenow );
			}
		}

		/**
		 * Enqueue Editor
		 *
		 * Fires on `wp_enqueue_editor` hook.
		 *
		 * @since 3.0.7
		 *
		 * @param array $editor_args Editor args array.
		 */
		public function wp_enqueue_editor( $editor_args = array() ) {
			$this->shortcodes_assets_init();

			if ( 'thickbox' === $this->amrlms_admin_shortcodes_assets['popup_type'] ) {
				wp_enqueue_style( 'thickbox' );
				wp_enqueue_script( 'thickbox' );
			} elseif ( 'jQuery-dialog' === $this->amrlms_admin_shortcodes_assets['popup_type'] ) {
				wp_enqueue_script( 'jquery-ui-dialog' ); // jquery and jquery-ui should be dependencies, didn't check though...
				wp_enqueue_style( 'wp-jquery-ui-dialog' );
			}

			if ( ( isset( $editor_args['tinymce'] ) ) && ( true === $editor_args['tinymce'] ) ) {
				$this->add_button();
			}

			if ( ( isset( $editor_args['quicktags'] ) ) && ( true === $editor_args['quicktags'] ) ) {
				add_action( 'admin_print_footer_scripts', array( $this, 'qt_button_script' ) );
			}
		}

		/**
		 * Quicktags hooks
		 *
		 * Fires on `admin_print_footer_scripts` hook.
		 *
		 * @since 2.4.0
		 */
		public function qt_button_script() {
			?>
			<script type="text/javascript">
				if (typeof QTags !== 'undefined') {
					QTags.addButton( 'amrlms_shortcodes', '[al]', amrlms_shortcodes_qt_callback, '', '', '', 'Amr LMS Shortcodes' );

					// In the QTags.addButton we need to call this intermediate function because amrlms_shortcodes is now loaded yet.
					function amrlms_shortcodes_qt_callback() {
						amrlms_shortcodes.qt_callback();
					}
				}
			</script>
			<?php
		}

		/**
		 * Add TinyMCE buttons
		 *
		 * @since 2.4.0
		 */
		public function add_button() {
			add_filter( 'mce_external_plugins', array( $this, 'add_tinymce_plugin' ), 1 );
			add_filter( 'mce_buttons', array( $this, 'register_button' ), 1 );
		}

		/**
		 * Add TinyMCE support
		 *
		 * @since 2.4.0
		 *
		 * @param array $plugin_array Array of TinyMCE plugins.
		 *
		 * @return array
		 */
		public function add_tinymce_plugin( $plugin_array ) {
			$plugin_array['amrlms_shortcodes_tinymce'] = AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-admin-shortcodes-tinymce' . amrlms_min_asset() . '.js';

			return $plugin_array;
		}

		/**
		 * Register TinyMCE button callback
		 *
		 * @since 2.4.0
		 *
		 * @param array $buttons Array of buttons.
		 */
		public function register_button( $buttons ) {
			array_push( $buttons, 'amrlms_shortcodes_tinymce' );
			return $buttons;
		}

		/**
		 * Load admin scripts
		 *
		 * @since 2.4.0
		 */
		public function load_admin_scripts() {
			global $typenow, $pagenow;
			global $amrlms_assets_loaded;

			wp_enqueue_style(
				'amrlms-module-style',
				AMRLMS_LMS_PLUGIN_URL . 'assets/css/amrlms-module' . amrlms_min_asset() . '.css',
				array(),
				AMRLMS_SCRIPT_VERSION_TOKEN
			);
			$amrlms_assets_loaded['styles']['amrlms-module-style'] = __FUNCTION__;

			wp_enqueue_script(
				'amrlms-module-script',
				AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-module' . amrlms_min_asset() . '.js',
				array( 'jquery' ),
				AMRLMS_SCRIPT_VERSION_TOKEN,
				true
			);
			$amrlms_assets_loaded['scripts']['amrlms-module-script'] = __FUNCTION__;

			$data            = array();
			$data['ajaxurl'] = admin_url( 'admin-ajax.php' );

			$data = array( 'json' => wp_json_encode( $data ) );
			wp_localize_script( 'amrlms-module-script', 'amrlms_data', $data );

			wp_enqueue_style(
				'amrlms_admin_shortcodes_style',
				AMRLMS_LMS_PLUGIN_URL . 'assets/css/amrlms-admin-shortcodes' . amrlms_min_asset() . '.css',
				array(),
				AMRLMS_SCRIPT_VERSION_TOKEN
			);
			wp_style_add_data( 'amrlms_admin_shortcodes_style', 'rtl', 'replace' );
			$amrlms_assets_loaded['styles']['amrlms_shortcodes_admin_style'] = __FUNCTION__;

			$this->shortcodes_assets_init();

			wp_enqueue_script(
				'amrlms_admin_shortcodes_script',
				AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-admin-shortcodes' . amrlms_min_asset() . '.js',
				array( 'jquery' ),
				AMRLMS_SCRIPT_VERSION_TOKEN,
				true
			);
			$amrlms_assets_loaded['styles']['amrlms_admin_shortcodes_script'] = __FUNCTION__;
			wp_localize_script( 'amrlms_admin_shortcodes_script', 'amrlms_admin_shortcodes_assets', $this->amrlms_admin_shortcodes_assets );

			if ( 'jQuery-dialog' === $this->amrlms_admin_shortcodes_assets['popup_type'] ) {
				// Hold until after AMR LMS 3.0 release.
				amrlms_admin_settings_page_assets();
			}
		}

		/**
		 * Button callback content
		 *
		 * @since 2.4.0
		 */
		public function amrlms_generate_shortcodes_content() {
			if ( ( ! isset( $_POST['atts'] ) ) || ( empty( $_POST['atts'] ) ) ) {
				die();
			}

			$fields_args = array(
				'typenow' => '',
				'pagenow' => '',
				'nonce'   => '',
			);

			// The wp_verify_nonce() call is just a few lines below.
			// phpcs:ignore WordPress.Security.NonceVerification.Missing
			$fields_args = shortcode_atts( $fields_args, $_POST['atts'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing

			if ( ( empty( $fields_args['nonce'] ) ) || ( empty( $fields_args['pagenow'] ) ) ) {
				die();
			}

			if ( ( empty( $fields_args['post_type'] ) ) && ( ! empty( $fields_args['typenow'] ) ) ) { // @phpstan-ignore-line -- false positive of does not exist.
				$fields_args['post_type'] = $fields_args['typenow'];
			}

			if ( ! wp_verify_nonce( $fields_args['nonce'], 'amrlms_admin_shortcodes_assets_nonce_' . get_current_user_id() . '_' . $fields_args['pagenow'] ) ) {
				die();
			}

			$shortcode_sections = array();

			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/class-al-shortcodes-sections.php';

			if ( 'amrlms-certificates' !== $fields_args['typenow'] ) {

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_login.php';
				$shortcode_sections['amrlms_login'] = new AmrLms_Shortcodes_Section_amrlms_login( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_profile.php';
				$shortcode_sections['al_profile'] = new AmrLms_Shortcodes_Section_al_profile( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_course_list.php';
				$shortcode_sections['al_course_list'] = new AmrLms_Shortcodes_Section_al_course_list( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_lesson_list.php';
				$shortcode_sections['al_lesson_list'] = new AmrLms_Shortcodes_Section_al_lesson_list( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_topic_list.php';
				$shortcode_sections['al_topic_list'] = new AmrLms_Shortcodes_Section_al_topic_list( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_quiz_list.php';
				$shortcode_sections['al_quiz_list'] = new AmrLms_Shortcodes_Section_al_quiz_list( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_course_progress.php';
				$shortcode_sections['amrlms_course_progress'] = new AmrLms_Shortcodes_Section_amrlms_course_progress( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/visitor.php';
				$shortcode_sections['visitor'] = new AmrLms_Shortcodes_Section_visitor( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/student.php';
				$shortcode_sections['student'] = new AmrLms_Shortcodes_Section_student( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/course_complete.php';
				$shortcode_sections['course_complete'] = new AmrLms_Shortcodes_Section_course_complete( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/course_inprogress.php';
				$shortcode_sections['course_inprogress'] = new AmrLms_Shortcodes_Section_course_inprogress( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/course_notstarted.php';
				$shortcode_sections['course_notstarted'] = new AmrLms_Shortcodes_Section_course_notstarted( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_course_resume.php';
				$shortcode_sections['al_course_resume'] = new AmrLms_Shortcodes_Section_al_course_resume( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_course_info.php';
				$shortcode_sections['al_course_info'] = new AmrLms_Shortcodes_Section_al_course_info( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_user_course_points.php';
				$shortcode_sections['al_user_course_points'] = new AmrLms_Shortcodes_Section_al_user_course_points( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/user_groups.php';
				$shortcode_sections['user_groups'] = new AmrLms_Shortcodes_Section_user_groups( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_group.php';
				$shortcode_sections['al_group'] = new AmrLms_Shortcodes_Section_al_group( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_group_list.php';
				$shortcode_sections['al_group_list'] = new AmrLms_Shortcodes_Section_al_group_list( $fields_args );


				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/course_content.php';
				$shortcode_sections['course_content'] = new AmrLms_Shortcodes_Section_course_content( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_navigation.php';
				$shortcode_sections['al_navigation'] = new AmrLms_Shortcodes_Section_al_navigation( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_course_expire_status.php';
				$shortcode_sections['al_course_expire_status'] = new AmrLms_Shortcodes_Section_al_course_expire_status( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_certificate.php';
				$shortcode_sections['al_certificate'] = new AmrLms_Shortcodes_Section_al_certificate( $fields_args );

				require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_quiz_complete.php';
				$shortcode_sections['al_quiz_complete'] = new AmrLms_Shortcodes_Section_al_quiz_complete( $fields_args );

				if ( ( 'amrlms-lessons' === $fields_args['typenow'] ) || ( 'amrlms-topic' === $fields_args['typenow'] ) ) {
					require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_video.php';
					$shortcode_sections['al_video'] = new AmrLms_Shortcodes_Section_al_video( $fields_args );
				}
			}

			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/courseinfo.php';
			$shortcode_sections['courseinfo'] = new AmrLms_Shortcodes_Section_courseinfo( $fields_args );

			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/groupinfo.php';
			$shortcode_sections['groupinfo'] = new AmrLms_Shortcodes_Section_groupinfo( $fields_args );

			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/quizinfo.php';
			$shortcode_sections['quizinfo'] = new AmrLms_Shortcodes_Section_quizinfo( $fields_args );

			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/usermeta.php';
			$shortcode_sections['usermeta'] = new AmrLms_Shortcodes_Section_usermeta( $fields_args );


			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_infobar.php';
			$shortcode_sections['al_infobar'] = new AmrLms_Shortcodes_Section_al_infobar( $fields_args );

			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_materials.php';
			$shortcode_sections['al_materials'] = new AmrLms_Shortcodes_Section_al_materials( $fields_args );

			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/shortcodes-sections/al_user_status.php';
			$shortcode_sections['amrlms_user_status'] = new AmrLms_Shortcodes_Section_amrlms_user_status( $fields_args );

				/**
				 * Filters TinyMCE shortcode content arguments.
				 *
				 * @param array $shortcode_content The shortcode content arguments.
				 */
				$shortcode_sections = apply_filters( 'amrlms_shortcodes_content_args', $shortcode_sections );

			?>
				<div id="amrlms_shortcodes_wrap" class="wrap amrlms_options">
					<div id="amrlms_shortcodes_tabs">
						<ul>
							<?php foreach ( $shortcode_sections as $section ) { ?>
							<li><a data-nav="<?php echo esc_attr( $section->get_shortcodes_section_key() ); ?>" href="#"><?php echo wp_kses_post( $section->get_shortcodes_section_title() ); ?></a></li>
							<?php } ?>
						</ul>
					</div>

					<div id="amrlms_shortcodes_sections">
						<?php foreach ( $shortcode_sections as $section ) { ?>
							<div id="tabs-<?php echo esc_attr( $section->get_shortcodes_section_key() ); ?>" class="hidable wrap" style="display: none;">
								<?php echo $section->show_section_fields(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML. ?>
							</div>
						<?php } ?>
					</div>
				</div>
					<?php
					// }
					die();
		}

		// End of functions.

	}
}

add_action(
	'plugins_loaded',
	function() {
		new AmrLms_Shortcodes_TinyMCE();
	}
);
