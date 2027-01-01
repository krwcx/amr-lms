<?php
/**
 * Settings class.
 *
 * @package AmrLms\Notifications
 */

/**
 * Don't include this file directly.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * AmrLms_Notifications_Settings class
 *
 * This class is responsible for managing plugin settings.
 *
 * @since 5.2.0
 */
class AmrLms_Notifications_Settings {
	/**
	 * Plugin options
	 *
	 * @since 5.2.0
	 * @var array
	 */
	protected $options;

	/**
	 * Class __construct function
	 *
	 * @since 5.2.0
	 */
	public function __construct() {
		$this->options = get_option( 'amrlms_notifications_settings', [] );

		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_scripts' ], 100 );
		add_filter( 'amrlms_submenu', [ $this, 'submenu_item' ] );
		add_action( 'amrlms_admin_tabs_set', [ $this, 'admin_tabs_set' ], 10, 2 );
	}

	/**
	 * Add zapier submenu in AmrLms menu
	 *
	 * @param array $submenu Existing submenu
	 *
	 * @return array           New submenu
	 */
	public function submenu_item( $submenu ) {
		$menu = [
			'al-notifications' => [
				'name' => __( 'Notifications', 'amrlms' ),
				'cap'  => 'manage_options', // @TODO Need to confirm this capability on the menu.
				'link' => 'edit.php?post_type=al-notification',
			],
		];

		array_splice( $submenu, 9, 0, $menu );

		return $submenu;
	}

	/**
	 * Add tabs to achievement pages
	 *
	 * @param string $current_screen_parent_file Current screen parent
	 * @param object $tabs AmrLms_Admin_Menus_Tabs object
	 */
	public function admin_tabs_set( $current_screen_parent_file, $tabs ) {
		$screen = get_current_screen();

		if ( $current_screen_parent_file == 'amrlms-lms' && $screen->post_type == 'al-notification' ) {
			$tabs->add_admin_tab_item(
				$current_screen_parent_file,
				[
					'link' => 'post-new.php?post_type=al-notification',
					'name' => __( 'Add New', 'amrlms' ),
					'id'   => 'al-notification',
				],
				1
			);

			$tabs->add_admin_tab_item(
				$current_screen_parent_file,
				[
					'link' => 'edit.php?post_type=al-notification',
					'name' => __( 'Notifications', 'amrlms' ),
					'id'   => 'edit-al-notification',
				],
				2
			);

			$tabs->add_admin_tab_item(
				$current_screen_parent_file,
				[
					'link' => 'admin.php?page=al-notifications-status',
					'name' => __( 'Status', 'amrlms' ),
					'id'   => 'al-notifications-settings',
				],
				3
			);
			$tabs->add_admin_tab_item(
				$current_screen_parent_file,
				[
					'link' => 'admin.php?page=amrlms_lms_advanced&section-advanced=amrlms_logs',
					'name' => __( 'Logs', 'amrlms' ),
					'id'   => 'al-notifications-settings',
				],
				5
			);
		} elseif ( $current_screen_parent_file == 'edit.php?post_type=al-notification' ) {
			$tabs->add_admin_tab_item(
				$current_screen_parent_file,
				[
					'link' => 'post-new.php?post_type=al-notification',
					'name' => __( 'Add New', 'amrlms' ),
					'id'   => 'al-notification',
				],
				1
			);

			$tabs->add_admin_tab_item(
				$current_screen_parent_file,
				[
					'link' => 'edit.php?post_type=al-notification',
					'name' => __( 'Notifications', 'amrlms' ),
					'id'   => 'edit-al-notification',
				],
				2
			);
		}
	}

	/**
	 * Enqueue admin scripts and styles
	 */
	public function enqueue_scripts() {
		global $post_type;

		if ( ! is_admin() || 'al-notification' != $post_type ) {
			return;
		}

		wp_register_style( 'amrlms_notifications_jquery_ui_base_theme', 'https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css', [], '1.13.1', 'all' );

		wp_enqueue_script( 'amrlms_notifications_admin_scripts', AMRLMS_NOTIFICATIONS_PLUGIN_URL . 'assets/js/admin-scripts.js', [ 'jquery', 'amrlms-select2-jquery-script', 'jquery-ui-accordion' ], AMRLMS_SCRIPT_VERSION_TOKEN, false );

		wp_enqueue_style( 'amrlms_notifications_admin_styles', AMRLMS_NOTIFICATIONS_PLUGIN_URL . 'assets/css/admin-styles.css', [ 'amrlms_notifications_jquery_ui_base_theme' ], AMRLMS_SCRIPT_VERSION_TOKEN );

		wp_enqueue_style( 'amrlms_style', plugins_url() . '/amrlms-lms/assets/css/style.css' );

		wp_enqueue_style( 'amrlms-module-style', plugins_url() . '/amrlms-lms/assets/css/amrlms-module.css' );

		wp_enqueue_script( 'amrlms-module-script', plugins_url() . '/amrlms-lms/assets/js/amrlms-module.js', [ 'jquery' ] );

		wp_localize_script(
			'amrlms_notifications_admin_scripts',
			'AmrLms_Notifications_Vars',
			[
				'ajaxurl'                          => admin_url( 'admin-ajax.php' ),
				'nonce'                            => wp_create_nonce( 'al_notifications_nonce' ),
				// translators: %s: Group label.
				'select_group'                     => sprintf( _x( '-- Select %s --', 'Group label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'group' ) ),
				// translators: %s: Course label.
				'select_course'                    => sprintf( _x( '-- Select %s --', 'Course label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
				// translators: %s: Lesson label.
				'select_lesson'                    => sprintf( _x( '-- Select %s --', 'Lesson label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
				// translators: %s: Topic label.
				'select_topic'                     => sprintf( _x( '-- Select %s --', 'Topic label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'topic' ) ),
				// translators: %s: Quiz label.
				'select_quiz'                      => sprintf( _x( '-- Select %s --', 'Quiz label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'quiz' ) ),
				// translators: %s: Course label.
				'select_course_first'              => sprintf( _x( '-- Select %s First --', 'Course label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
				// translators: %s: Lesson label.
				'select_lesson_first'              => sprintf( _x( '-- Select %s First --', 'Lesson label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
				// translators: %s: Topic label.
				'select_topic_first'               => sprintf( _x( '-- Select %s First --', 'Topic label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'topic' ) ),
				// translators: %s: Quiz label.
				'select_quiz_first'                => sprintf( _x( '-- Select %s First --', 'Quiz label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'quiz' ) ),
				'select_course_lesson_topic_first' => sprintf(
					// translators: %1$s: Course label, %2$s: Lesson label, %3$s: Topic label.
					_x( '-- Select %1$s, %2$s, or %3$s First --', 'Course, lesson, or topic label', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'course' ),
					AmrLms_Custom_Label::get_label( 'lesson' ),
					AmrLms_Custom_Label::get_label( 'topic' )
				),
				// translators: %s: Lesson label.
				'all_lessons'                      => sprintf( _x( 'Any %s', 'Lesson label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
				// translators: %s: Topic label.
				'all_topics'                       => sprintf( _x( 'Any %s', 'Topic label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'topic' ) ),
				// translators: %s: Quiz label.
				'all_quizzes'                      => sprintf( _x( 'Any %s', 'Quiz label', 'amrlms' ), AmrLms_Custom_Label::get_label( 'quiz' ) ),
				'templates'                        => [
					'condition_field' => amrlms_notifications_get_condition_field(),
				],
			]
		);
		wp_localize_script( 'amrlms-module-script', 'amrlms_data', [] );

		wp_dequeue_script( 'autosave' );
	}
}

new AmrLms_Notifications_Settings();
