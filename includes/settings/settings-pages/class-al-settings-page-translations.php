<?php
/**
 * AmrLms Settings Page Translations.
 *
 * @since 2.5.2
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_Translations' ) ) ) {
	/**
	 * Class AmrLms Settings Page Translations.
	 *
	 * @since 2.5.2
	 */
	class AmrLms_Settings_Page_Translations extends AmrLms_Settings_Page {
		/**
		 * Option key
		 *
		 * @var string
		 */
		private $al_options_key = 'al-translatation-message'; // cspell:disable-line.

		/**
		 * Public constructor for class
		 *
		 * @since 2.5.2
		 */
		public function __construct() {
			$this->parent_menu_page_url  = 'admin.php?page=amrlms_lms_settings';
			$this->menu_page_capability  = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id      = 'amrlms_lms_translations';
			$this->settings_page_title   = esc_html__( 'Translations', 'amrlms' );
			$this->settings_tab_title    = $this->settings_page_title;
			$this->settings_tab_priority = 40;

			$this->show_submit_meta = false;
			parent::__construct();
		}

		/**
		 * On load function to load resources needed to page functionality.
		 *
		 * @since 2.5.2
		 */
		public function load_settings_page() {
			global $amrlms_assets_loaded;

			wp_enqueue_style(
				'amrlms-admin-settings-page-translations-style',
				AMRLMS_LMS_PLUGIN_URL . 'assets/css/amrlms-admin-settings-page-translations' . amrlms_min_asset() . '.css',
				array(),
				AMRLMS_SCRIPT_VERSION_TOKEN
			);
			wp_style_add_data( 'amrlms-admin-settings-page-translations-style', 'rtl', 'replace' );
			$amrlms_assets_loaded['styles']['amrlms-admin-settings-page-translations-style'] = __FUNCTION__;

			wp_enqueue_script(
				'amrlms-admin-settings-page-translations-script',
				AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-admin-settings-page-translations' . amrlms_min_asset() . '.js',
				array( 'jquery' ),
				AMRLMS_SCRIPT_VERSION_TOKEN,
				true
			);
			$amrlms_assets_loaded['scripts']['amrlms-admin-settings-page-translations-script'] = __FUNCTION__;

			add_action( 'admin_notices', array( $this, 'handle_translation_message' ) );
			$this->handle_translation_actions();

			parent::load_settings_page();
		}

		/**
		 * Class utility function to return the form wrapper. Supports
		 * the beginning <form> an ending </form>.
		 *
		 * @since 2.5.2
		 *
		 * @param boolean $start Flag to indicate if showing start or end of form.
		 *
		 * @return string form HTML.
		 */
		public function get_admin_page_form( $start = true ) {
			if ( true === $start ) {
				return '';
			} else {
				return '';
			}
		}

		/**
		 * Handle Translation Message
		 *
		 * @since 2.5.2
		 */
		public function handle_translation_message() {
			$reply = get_option( $this->al_options_key, array() );
			if ( ! empty( $reply ) ) {
				// Delete the option we don't need anymore.
				delete_option( $this->al_options_key );

				if ( ( isset( $reply['status'] ) ) && ( isset( $reply['message'] ) ) ) {
					if ( true === $reply['status'] ) {
						?>
						<div class="notice notice-success is-dismissible">
							<?php echo wp_kses_post( $reply['message'] ); ?>
							<button type="button" class="notice-dismiss">
								<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice.', 'amrlms' ); ?></span>
							</button>
						</div>
						<?php
					} else {
						?>
						<div class="notice notice-error is-dismissible">
							<?php echo wp_kses_post( $reply['message'] ); ?>
							<button type="button" class="notice-dismiss">
								<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice.', 'amrlms' ); ?></span>
							</button>
						</div>
						<?php
					}
				}
			}
		}

		/**
		 * Handle Translation Actions
		 *
		 * @since 2.5.2
		 */
		public function handle_translation_actions() {
			if ( isset( $_GET['action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$action = esc_attr( $_GET['action'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
			}

			if ( isset( $_GET['project'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$project = esc_attr( $_GET['project'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
			} else {
				$project = '';
			}

			if ( isset( $_GET['locale'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$locale = esc_attr( $_GET['locale'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
			} else {
				$locale = '';
			}

			if ( isset( $_GET['al-translation-nonce'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$nonce = esc_attr( $_GET['al-translation-nonce'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
			} else {
				$nonce = '';
			}

			if ( ! empty( $action ) ) {
				switch ( $action ) {
					case 'pot_download':
						if ( ( ! empty( $project ) ) && ( ! empty( $nonce ) ) ) {
							if ( wp_verify_nonce( $nonce, 'al-translation-' . $action . '-' . $project ) ) {
								$reply = AmrLms_Translations::download_pot_file( $project );
							}
						}
						break;

					case 'po_download':
						if ( ( ! empty( $project ) ) && ( ! empty( $locale ) ) && ( ! empty( $nonce ) ) ) {
							if ( wp_verify_nonce( $nonce, 'al-translation-' . $action . '-' . $project . '-' . $locale ) ) {
								$reply = AmrLms_Translations::download_po_file( $project, $locale );
							}
						}
						break;

					case 'install':
						if ( ( ! empty( $project ) ) && ( ! empty( $locale ) ) && ( ! empty( $nonce ) ) ) {
							if ( wp_verify_nonce( $nonce, 'al-translation-' . $action . '-' . $project . '-' . $locale ) ) {
									$reply = AmrLms_Translations::install_translation( $project, $locale );
							}
						}
						break;

					case 'update':
						if ( ( ! empty( $project ) ) && ( ! empty( $locale ) ) && ( ! empty( $nonce ) ) ) {
							if ( wp_verify_nonce( $nonce, 'al-translation-' . $action . '-' . $project . '-' . $locale ) ) {
								$reply = AmrLms_Translations::update_translation( $project, $locale );
							}
						}
						break;

					case 'remove':
						if ( ( ! empty( $project ) ) && ( ! empty( $locale ) ) && ( ! empty( $nonce ) ) ) {
							if ( wp_verify_nonce( $nonce, 'al-translation-' . $action . '-' . $project . '-' . $locale ) ) {
								$reply = AmrLms_Translations::remove_translation( $project, $locale );
							}
						}
						break;

					case 'refresh':
						if ( wp_verify_nonce( $nonce, 'al-translation-' . $action ) ) {
							$reply = AmrLms_Translations::refresh_translations();
						}
						break;

					default:
						break;
				}

				if ( ( isset( $reply ) ) && ( ! empty( $reply ) ) ) {
					update_option( $this->al_options_key, $reply );
				}

				$redirect_url = remove_query_arg( array( 'action', 'project', 'locale', 'al-translation-nonce' ) );
				if ( ! empty( $redirect_url ) ) {
					amrlms_safe_redirect( $redirect_url );
				}
			}
		}

		// End of functions.
	}
}
add_action(
	'amrlms_settings_pages_init',
	function() {
		AmrLms_Settings_Page_Translations::add_page_instance();
	}
);



