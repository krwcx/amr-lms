<?php
/**
 * Status page class file.
 *
 * @since 5.2.0
 *
 * @package AmrLms\Notifications
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( class_exists( 'AmrLms_Settings_Page' ) ) :
	/**
	 * Status page class.
	 *
	 * @since 5.2.0
	 */
	class AmrLms_Notifications_Status_Page extends AmrLms_Settings_Page {
		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->parent_menu_page_url  = 'edit.php?post_type=al-notification';
			$this->menu_page_capability  = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id      = 'al-notifications-status';
			$this->settings_page_title   = __( 'Amr LMS Notifications Status', 'amrlms' );
			$this->settings_tab_title    = __( 'Status', 'amrlms' );
			$this->settings_tab_priority = 3;
			add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_tools_scripts' ] );

			parent::__construct();
		}

		/**
		 * Displays the page.
		 *
		 * @since 5.2.0
		 *
		 * @return void
		 */
		public function show_settings_page() {
			global $wpdb;
			$values = get_option( 'amrlms_notifications_status', [] );
			include_once AMRLMS_NOTIFICATIONS_PLUGIN_PATH . 'templates/admin/status-page.php';
		}

		/**
		 * Enqueues admin scripts.
		 *
		 * @since 5.2.0
		 *
		 * @return void
		 */
		public function enqueue_tools_scripts() {
			$screen = get_current_screen();

			if ( $screen->id != 'admin_page_al-notifications-status' ) {
				return;
			}

			wp_enqueue_script( 'amrlms_notifications_tools_scripts', AMRLMS_NOTIFICATIONS_PLUGIN_URL . 'assets/js/tools.js', [ 'jquery' ], AMRLMS_SCRIPT_VERSION_TOKEN, false );

			wp_enqueue_style( 'amrlms_notifications_tools_styles', AMRLMS_NOTIFICATIONS_PLUGIN_URL . 'assets/css/tools.css', [], AMRLMS_SCRIPT_VERSION_TOKEN, 'all' );

			wp_localize_script(
				'amrlms_notifications_tools_scripts',
				'al_Notifications_Tools_Params',
				[
					'text'  => [
						'status'         => __( 'Status', 'amrlms' ),
						'complete'       => __( 'Complete', 'amrlms' ),
						'keep_page_open' => __( 'Please keep this page open until the process is complete.', 'amrlms' ),
						'button'         => __( 'Run', 'amrlms' ),
						'confirm'        => [
							'empty_db_table' => __( 'Are you sure you want to empty scheduled notifications table? You can NOT undo this process. Please back up your database first!', 'amrlms' ),
						],
					],
					'nonce' => [
						'fix_recipient' => wp_create_nonce( 'al_notifications_fix_recipients' ),
					],
				]
			);
		}
	}

	add_action(
		'amrlms_settings_pages_init',
		function () {
			AmrLms_Notifications_Status_Page::add_page_instance();
		}
	);
endif;
