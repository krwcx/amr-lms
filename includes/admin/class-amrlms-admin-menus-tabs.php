<?php
/**
 * AmrLms Settings Admin Menus and Tabs class.
 *
 * @since 2.4.0
 * @package AmrLms\Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\App;
use AmrLms\Core\Utilities\Cast;
use StellarWP\AmrLms\StellarWP\SuperGlobals\SuperGlobals;
use AmrLms\Core\Modules\Quiz\Question;

if ( ! class_exists( 'AmrLms_Admin_Menus_Tabs' ) ) {
	/**
	 * Class to create the settings section.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Admin_Menus_Tabs {
		/**
		 * Holder variable for instances of this class.
		 *
		 * @var object $instance Instance of this class object.
		 */
		private static $instance;

		/**
		 * Admin tab sets
		 *
		 * @var array
		 */
		protected $admin_tab_sets = array();

		/**
		 * Admin Tab Priorities
		 *
		 * @var array
		 */
		public $admin_tab_priorities = array(
			'private'  => 0,
			'high'     => 10,
			'normal'   => 20,
			'taxonomy' => 30,
			'misc'     => 100,
		);

		/**
		 * Public constructor for class
		 *
		 * @since 2.4.0
		 */
		public function __construct() {
			// We first add this hook so we are calling 'admin_menu' early.
			add_action( 'admin_menu', array( $this, 'amrlms_admin_menu_early' ), 0 );

			/**
			 * Then within the 'wp_loaded' handler we add another hook into
			 * 'admin_menu' to be in the last-est position where we add all
			 * the misc menu items.
			 */
			add_action( 'wp_loaded', array( $this, 'wp_loaded' ), 1000 );

			add_action( 'in_admin_header', array( $this, 'amrlms_admin_tabs' ), 20 );
		}

		/**
		 * Get instance of class
		 *
		 * @since 2.4.0
		 */
		final public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * We hook into the 'wp_loaded' action which comes just before the
		 * 'admin_menu' action. The reason for this we want to add a special
		 * 'admin_menu' and ensure it is the last action taken on the menu.
		 *
		 * @since 2.4.0
		 */
		public function wp_loaded() {
			global $wp_filter;

			/***********************************************************************
			 * Admin_menu
			 ***********************************************************************
			*/
			// Set a default priority.
			$top_priority = 100;
			if ( defined( 'AMRLMS_SUBMENU_SETTINGS_PRIORITY' ) ) {
				$top_priority = intval( AMRLMS_SUBMENU_SETTINGS_PRIORITY );
			}

			/**
			 * Filters AmrLms settings submenu priority.
			 *
			 * @param int $priority Settings submenu priority.
			 */
			$top_priority = apply_filters( 'amrlms_submenu_settings_priority', $top_priority );

			add_action( 'admin_menu', array( $this, 'amrlms_admin_menu_last' ), $top_priority );
		}

		/**
		 * Menu Args
		 *
		 * @since 2.4.0
		 *
		 * @param array $menu_args Menu args.
		 */
		public function amrlms_menu_args( $menu_args = array() ) {
			if ( ( is_array( $menu_args['admin_tabs'] ) ) && ( ! empty( $menu_args['admin_tabs'] ) ) ) {
				foreach ( $menu_args['admin_tabs'] as &$admin_tab_item ) {
					// Similar to the logic from admin_menu above.
					// We need to convert the 'edit.php?post_type=amrlms-courses&page=amrlms-lms_amrlms_lms.php_post_type_amrlms-courses'
					// menu_links to 'admin.php?page=amrlms_lms_settings' so all the AmrLms > Settings tabs connect
					// to that menu instead.
					if ( 'edit.php?post_type=amrlms-courses&page=amrlms-lms_amrlms_lms.php_post_type_amrlms-courses' === $admin_tab_item['menu_link'] ) {
						$admin_tab_item['menu_link'] = 'admin.php?page=amrlms_lms_settings';
					}
				}
			}

			$menu_args['admin_tabs_on_page']['admin_page_amrlms_lms_settings'] = $menu_args['admin_tabs_on_page']['amrlms-courses_page_amrlms-lms_amrlms_lms_post_type_amrlms-courses'];

			$menu_args['admin_tabs_on_page']['amrlms-courses_page_amrlms-lms_amrlms_lms_post_type_amrlms-courses'] = $menu_args['admin_tabs_on_page']['edit-amrlms-courses'];

			return $menu_args;
		}

		/**
		 * Admin menu tabs
		 *
		 * @since 2.4.0
		 *
		 * @param array $menu_args Menu args.
		 */
		public function amrlms_admin_menu_tabs( $menu_args = array() ) {
			$menu_item_tabs = array();

			// Now we take the current page id and collect all the tab items. This is the newer
			// form of the tab logic instead of them being global.
			$current_page_id = $menu_args['current_page_id'];
			if ( isset( $menu_args['admin_tabs_on_page'][ $current_page_id ] ) ) {
				$menu_link = '';

				foreach ( $menu_args['admin_tabs_on_page'][ $current_page_id ] as $admin_tabs_on_page_id ) {
					if ( isset( $menu_args['admin_tabs'][ $admin_tabs_on_page_id ] ) ) {
						if ( empty( $menu_link ) ) {
							$menu_link = $menu_args['admin_tabs'][ $admin_tabs_on_page_id ]['menu_link'];
						}

						$menu_item_tabs[ $admin_tabs_on_page_id ] = $menu_args['admin_tabs'][ $admin_tabs_on_page_id ];
					}
				}

				foreach ( $menu_args['admin_tabs'] as $admin_tab_id => $admin_tab ) {
					if ( $admin_tab['menu_link'] == $menu_link ) {
						if ( ! isset( $menu_item_tabs[ $admin_tab_id ] ) ) {
							$menu_item_tabs[ $admin_tab_id ] = $admin_tab;
						}
					}
				}
			}

			return $menu_item_tabs;
		}

		/**
		 * Add admin tab set
		 *
		 * @since 2.4.0
		 *
		 * @param string $menu_slug Menu slug.
		 * @param array  $menu_item Menu item. See WP $submenu global.
		 */
		public function add_admin_tab_set( $menu_slug, $menu_item ) {
			global $amrlms_post_types, $amrlms_taxonomies;

			$url_parts = wp_parse_url( $menu_slug );
			if ( ( isset( $url_parts['path'] ) ) && ( 'edit.php' === $url_parts['path'] ) && ( isset( $url_parts['query'] ) ) && ( ! empty( $url_parts['query'] ) ) ) {
				$menu_query_args = array();
				parse_str( $url_parts['query'], $menu_query_args );
				if ( ( isset( $menu_query_args['post_type'] ) ) && ( in_array( $menu_query_args['post_type'], $amrlms_post_types, true ) ) ) {
					if ( ! isset( $this->admin_tab_sets[ $menu_slug ] ) ) {
						$this->admin_tab_sets[ $menu_slug ] = array();
					}

					foreach ( $menu_item as $menu_item_section ) {
						$url_parts = wp_parse_url( html_entity_decode( $menu_item_section[2] ) );
						if ( ( isset( $url_parts['query'] ) ) && ( ! empty( $url_parts['query'] ) ) ) {
							parse_str( $url_parts['query'], $link_params );
						} else {
							$link_params = array(
								'post_type' => $menu_query_args['post_type'],
								'taxonomy'  => '',
							);
						}

						// Edit - We add in the 1 position.
						if ( substr( $menu_item_section[2], 0, strlen( 'edit.php?' ) ) == 'edit.php?' ) {
							$all_title = $menu_item_section[0];
							if ( ( isset( $link_params['post_type'] ) ) && ( ! empty( $link_params['post_type'] ) ) ) {
								$post_type_object = get_post_type_object( strval( $link_params['post_type'] ) );
								if ( $post_type_object ) {
									$all_title = $post_type_object->labels->all_items;
								}
							}

							$this->admin_tab_sets[ $menu_slug ][1] = array(
								'id'   => 'edit-' . strval( $link_params['post_type'] ),
								'name' => $all_title,
								'cap'  => $menu_item_section[1],
								'link' => $menu_item_section[2],
							);
						} elseif ( 'edit-tags.php?' === substr( $menu_item_section[2], 0, strlen( 'edit-tags.php?' ) ) ) {
							$menu_priority = 50;
							if ( 'amrlms-quiz' === $menu_query_args['post_type'] ) {
								$menu_priority = 23;
							} elseif ( ( isset( $link_params['taxonomy'] ) ) && ( ! empty( $link_params['taxonomy'] ) ) ) {
								if ( in_array( $link_params['taxonomy'], $amrlms_taxonomies, true ) ) {
									$menu_priority = 40;
								}
							}

							$this->add_admin_tab_item(
								$menu_slug,
								array(
									'id'   => 'edit-' . strval( $link_params['taxonomy'] ),
									'name' => $menu_item_section[0],
									'cap'  => $menu_item_section[1],
									'link' => $menu_item_section[2],
								),
								$menu_priority
							);
						}
					}
				}
			}
		}

		/**
		 * Add admin tab item
		 *
		 * @since 2.4.0
		 *
		 * @param string  $menu_slug     Menu slug.
		 * @param array   $menu_item     Menu item. See WP $submenu global.
		 * @param integer $menu_priority Tab priority.
		 */
		public function add_admin_tab_item( $menu_slug, $menu_item, $menu_priority = 20 ) {
			if ( ! isset( $this->admin_tab_sets[ $menu_slug ] ) ) {
				$this->admin_tab_sets[ $menu_slug ] = array();
			} else {
				ksort( $this->admin_tab_sets[ $menu_slug ] );
			}

			if ( ! isset( $menu_item['cap'] ) ) {
				$menu_item['cap'] = AMRLMS_ADMIN_CAPABILITY_CHECK;
			}

			while ( true ) {
				if ( ! isset( $this->admin_tab_sets[ $menu_slug ][ $menu_priority ] ) ) {
					$this->admin_tab_sets[ $menu_slug ][ $menu_priority ] = $menu_item;
					break;
				}
				++$menu_priority;
			}
		}


		/**
		 * The purpose of this early function is to setup the main 'amrlms-lms' menu page. Then
		 * re-position the various custom post type submenu items to be found under it.
		 *
		 * @since 2.4.0
		 */
		public function amrlms_admin_menu_early() {
			if ( ! is_admin() ) {
				return;
			}

			global $submenu, $menu;

			$add_submenu = array();

			if ( current_user_can( 'edit_courses' ) ) {
				if ( isset( $submenu['edit.php?post_type=amrlms-courses'] ) ) {
					$add_submenu['amrlms-courses'] = array(
						'name'  => AmrLms_Custom_Label::get_label( 'courses' ),
						'cap'   => 'edit_courses',
						'link'  => 'edit.php?post_type=amrlms-courses',
						'class' => 'submenu-amrlms-courses',
					);
					$this->add_admin_tab_set( 'edit.php?post_type=amrlms-courses', $submenu['edit.php?post_type=amrlms-courses'] );
				}

				if ( isset( $submenu['edit.php?post_type=amrlms-lessons'] ) ) {
					$add_submenu['amrlms-lessons'] = array(
						'name'  => AmrLms_Custom_Label::get_label( 'lessons' ),
						'cap'   => 'edit_courses',
						'link'  => 'edit.php?post_type=amrlms-lessons',
						'class' => 'submenu-amrlms-lessons',
					);
					$this->add_admin_tab_set( 'edit.php?post_type=amrlms-lessons', $submenu['edit.php?post_type=amrlms-lessons'] );
				}

				if ( isset( $submenu['edit.php?post_type=amrlms-topic'] ) ) {
					$add_submenu['amrlms-topic'] = array(
						'name'  => AmrLms_Custom_Label::get_label( 'topics' ),
						'cap'   => 'edit_courses',
						'link'  => 'edit.php?post_type=amrlms-topic',
						'class' => 'submenu-amrlms-topics',
					);
					$this->add_admin_tab_set( 'edit.php?post_type=amrlms-topic', $submenu['edit.php?post_type=amrlms-topic'] );
				}

				if ( isset( $submenu['edit.php?post_type=amrlms-quiz'] ) ) {
					$add_submenu['amrlms-quiz'] = array(
						'name'  => AmrLms_Custom_Label::get_label( 'quizzes' ),
						'cap'   => 'edit_courses',
						'link'  => 'edit.php?post_type=amrlms-quiz',
						'class' => 'submenu-amrlms-quizzes',
					);
					$this->add_admin_tab_set( 'edit.php?post_type=amrlms-quiz', $submenu['edit.php?post_type=amrlms-quiz'] );
				}

				if ( ( true === amrlms_is_data_upgrade_quiz_questions_updated() ) && ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Quizzes_Builder', 'enabled' ) === 'yes' ) ) {
					if ( isset( $submenu[ 'edit.php?post_type=' . amrlms_get_post_type_slug( 'question' ) ] ) ) {
						$add_submenu['amrlms-question'] = array(
							'name'  => AmrLms_Custom_Label::get_label( 'questions' ),
							'cap'   => 'edit_courses',
							'link'  => add_query_arg(
								'post_type',
								amrlms_get_post_type_slug( 'question' ),
								'edit.php'
							),
							'class' => 'submenu-amrlms-questions',
						);

						if ( isset( $_GET['quiz_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							$quiz_id = absint( $_GET['quiz_id'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							if ( ! empty( $quiz_id ) ) {
								foreach ( $submenu[ 'edit.php?post_type=' . amrlms_get_post_type_slug( 'question' ) ] as &$link ) {
									$link[2] = add_query_arg( 'quiz_id', $quiz_id, $link[2] );
								}
							}
						}

						$this->add_admin_tab_set(
							add_query_arg(
								'post_type',
								amrlms_get_post_type_slug( 'question' ),
								'edit.php'
							),
							$submenu[ 'edit.php?post_type=' . amrlms_get_post_type_slug( 'question' ) ]
						);
					}
				}

				if ( isset( $submenu['edit.php?post_type=amrlms-certificates'] ) ) {
					$add_submenu['amrlms-certificates'] = array(
						'name'  => esc_html_x( 'Certificates', 'Certificates Menu Label', 'amrlms' ),
						'cap'   => 'edit_courses',
						'link'  => 'edit.php?post_type=amrlms-certificates',
						'class' => 'submenu-amrlms-certificates',
					);
					$this->add_admin_tab_set( 'edit.php?post_type=amrlms-certificates', $submenu['edit.php?post_type=amrlms-certificates'] );
				}
			}

			if ( current_user_can( 'edit_groups' ) ) {
				if ( isset( $submenu['edit.php?post_type=groups'] ) ) {
					$add_submenu['groups'] = array(
						'name'  => AmrLms_Custom_Label::get_label( 'groups' ),
						'cap'   => 'edit_groups',
						'link'  => 'edit.php?post_type=groups',
						'class' => 'submenu-amrlms-groups',
					);
					$this->add_admin_tab_set( 'edit.php?post_type=groups', $submenu['edit.php?post_type=groups'] );
				}
			}

			// Exams.

			$exam_post_type_slug = amrlms_get_post_type_slug( 'exam' );
			$exam_post_type_url  = 'edit.php?post_type=' . $exam_post_type_slug;
			if ( isset( $submenu[ $exam_post_type_url ] ) ) {
				$add_submenu[ $exam_post_type_slug ] = array(
					'name'  => AmrLms_Custom_Label::get_label( 'exams' ),
					'cap'   => 'edit_courses',
					'link'  => $exam_post_type_url,
					'class' => 'submenu-amrlms-exams',
				);
				$this->add_admin_tab_set( $exam_post_type_url, $submenu[ $exam_post_type_url ] );
			}

			// Reports.

			$add_submenu['reports'] = array(
				'name'  => __( 'Reports', 'amrlms' ),
				'cap'   => AMRLMS_ADMIN_CAPABILITY_CHECK,
				'link'  => 'admin.php?page=' . App::getVar( 'amrlms_settings_reports_page_id' ),
				'class' => 'submenu-amrlms-reports',
			);

			// Assignments.

			if ( current_user_can( 'edit_assignments' ) ) {
				if ( isset( $submenu['edit.php?post_type=amrlms-assignment'] ) ) {
					$add_submenu['amrlms-assignment'] = array(
						'name'  => esc_html_x( 'Assignments', 'Assignments Menu Label', 'amrlms' ),
						'cap'   => 'edit_assignments',
						'link'  => 'edit.php?post_type=amrlms-assignment',
						'class' => 'submenu-amrlms-assignments',
					);
					$this->add_admin_tab_set( 'edit.php?post_type=amrlms-assignment', $submenu['edit.php?post_type=amrlms-assignment'] );
				}
			}

			// Essays.

			if ( amrlms_is_group_leader_user() ) {
				$add_submenu['amrlms-essays'] = array(
					'name'  => esc_html_x( 'Submitted Essays', 'Submitted Essays Menu Label', 'amrlms' ),
					'cap'   => 'group_leader',
					'link'  => 'edit.php?post_type=amrlms-essays',
					'class' => 'submenu-amrlms-essays',
				);
			}

			/**
			 * Filters submenu array before it is registered.
			 *
			 * @since 2.1.0
			 *
			 * @param array $add_submenu An array of submenu items.
			 */
			$add_submenu = apply_filters( 'amrlms_submenu', $add_submenu );

			if ( ! empty( $add_submenu ) ) {
				$menu_position = 2;
				if ( defined( 'AMRLMS_MENU_POSITION' ) ) {
					$menu_position = intval( AMRLMS_MENU_POSITION );
				}

				/**
				 * Filters AmrLms settings submenu menu position.
				 *
				 * @since 2.4.0
				 *
				 * @param int $menu_position Menu position.
				 */
				$menu_position = apply_filters( 'amrlms-menu-position', $menu_position ); // phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores

				add_menu_page(
					esc_html__( 'Amr LMS', 'amrlms' ),
					'Amr LMS', // Do not translate this text, it is used in the screen ID generation and must stay static. The menu label is updated via a hook.
					'read',
					'amrlms-lms',
					null, // @phpstan-ignore-line
					'dashicons-welcome-learn-more',
					$menu_position
				);

				$location = 0;

				foreach ( $add_submenu as $key => $add_submenu_item ) {
					if ( current_user_can( $add_submenu_item['cap'] ) ) {
						$_tmp_menu_item = array( $add_submenu_item['name'], $add_submenu_item['cap'], $add_submenu_item['link'] );
						if ( ( isset( $add_submenu_item['class'] ) ) && ( ! empty( $add_submenu_item['class'] ) ) ) {
							$_tmp_menu_item[4] = $add_submenu_item['class'];
						}
						$submenu['amrlms-lms'][ $location++ ] = $_tmp_menu_item; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					}
				}

				/**
				 * Fires after the AmrLms menu and submenu are added.
				 *
				 * Action added to trigger add-ons when AMR LMS menu and submenu items have been added to the system.
				 * This works better than trying to fiddle with priority on WP 'admin_menu' hook.
				 *
				 * @since 2.4.0
				 *
				 * @param string $parent_slug AmrLms menu parent slug.
				 */
				do_action( 'amrlms_admin_menu', 'amrlms-lms' );
			}

			global $amrlms_post_types;
			foreach ( $amrlms_post_types as $al_post_type ) {
				$menu_slug = 'edit.php?post_type=' . $al_post_type;
				if ( isset( $submenu[ $menu_slug ] ) ) {
					remove_menu_page( $menu_slug );
				}
			}
		}

		/**
		 * Admin menu last or late items.
		 *
		 * @since 2.4.0
		 */
		public function amrlms_admin_menu_last() {
			global $submenu, $menu, $_wp_real_parent_file, $_wp_submenu_nopriv, $_registered_pages, $_parent_pages;
			$_parent_file = get_admin_page_parent();
			$add_submenu  = array();

			if ( ( isset( $submenu['amrlms-lms-non-existant'] ) ) && ( ! empty( $submenu['amrlms-lms-non-existant'] ) ) ) { // cspell:disable-line.
				foreach ( $submenu['amrlms-lms-non-existant'] as $submenu_idx => $submenu_item ) { // cspell:disable-line.
					if ( isset( $_parent_pages[ $submenu_item[2] ] ) ) {
						$_parent_pages[ $submenu_item[2] ] = 'admin.php?page=amrlms_lms_settings'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

						$submenu['admin.php?page=amrlms_lms_settings'][] = $submenu_item; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					}
				}
			}

			/**
			 * Filters admin last submenu.
			 *
			 * @since 2.5.6
			 *
			 * @param array $add_submenu An array of submenu items.
			 */
			$add_submenu = apply_filters( 'amrlms_submenu_last', $add_submenu );

			$add_submenu['settings'] = array(
				'name' => esc_html_x( 'Settings', 'Settings Menu Label', 'amrlms' ),
				'cap'  => AMRLMS_ADMIN_CAPABILITY_CHECK,
				'link' => 'admin.php?page=amrlms_lms_settings',
			);

			foreach ( $add_submenu as $key => $add_submenu_item ) {
				if ( current_user_can( $add_submenu_item['cap'] ) ) {
					$submenu['amrlms-lms'][] = array( $add_submenu_item['name'], $add_submenu_item['cap'], $add_submenu_item['link'] ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				}
			}
		}

		/**
		 * Set up admin tabs for each admin menu page under AmrLms
		 *
		 * @since 2.4.0
		 */
		public function amrlms_admin_tabs() {
			if ( ! is_admin() ) {
				return;
			}
			global $submenu, $menu, $parent_file;
			global $amrlms_current_page_link;
			$amrlms_current_page_link = '';

			$current_screen  = get_current_screen();
			$current_page_id = $current_screen->id;

			if ( $parent_file ) {
				$current_screen_parent_file = $parent_file;
			} else {
				$current_screen_parent_file = $current_screen->parent_file;
			}

			if ( 'amrlms-lms' === $current_screen_parent_file ) {
				if ( 'amrlms-lms_page_amrlms-lms-reports' === $current_screen->id ) {
					$current_screen_parent_file = 'admin.php?page=amrlms-lms-reports';
				} // phpcs:ignore Squiz.ControlStructures.ControlSignature.SpaceAfterCloseBrace

				/**
				 * The above IF should work. However what we are seeing in AMRLMS-3661 is
				 * due to the translation of 'Amr LMS' the screen ID gets changed by WP
				 * to something like 'lms-amrlms_page_amrlms-lms-reports' in the French
				 * or something entirely different in other languages. So we add a secondary
				 * check on the 'page' query string param.
				 *
				 * @since 3.0.7
				 */
				elseif ( ( isset( $_GET['page'] ) ) && ( 'amrlms-lms-reports' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$current_screen_parent_file = 'admin.php?page=amrlms-lms-reports';
				}

				// See AMRLMS-581:
				// In a normal case when viewing the AmrLms > Courses > All Courses tab the screen ID is set to 'edit-amrlms-courses' and the parent_file is set ''edit.php?post_type=amrlms-courses'.
				// However when the Admin Menu Editor plugin is installed it somehow sets the parent_file to 'amrlms-lms'. So below we need to change the value back. Note this is just for the
				// listing URL. The Add New and other tabs are not effected.
				if ( 'edit-amrlms-courses' === $current_screen->id ) {
					$current_screen_parent_file = 'edit.php?post_type=amrlms-courses';
				}

				if ( 'edit-amrlms-lessons' === $current_screen->id ) {
					$current_screen_parent_file = 'edit.php?post_type=amrlms-lessons';
				}

				if ( 'edit-amrlms-topic' === $current_screen->id ) {
					$current_screen_parent_file = 'edit.php?post_type=amrlms-topic';
				}

				if ( 'edit-amrlms-quiz' === $current_screen->id ) {
					$current_screen_parent_file = 'edit.php?post_type=amrlms-quiz';
				}

				if ( 'edit-amrlms-question' === $current_screen->id ) {
					$current_screen_parent_file = 'edit.php?post_type=amrlms-question';
				}

				if ( 'edit-amrlms-certificates' === $current_screen->id ) {
					$current_screen_parent_file = 'edit.php?post_type=amrlms-certificates';
				}

				if ( 'edit-groups' === $current_screen->id ) {
					$current_screen_parent_file = 'edit.php?post_type=groups';
				}

				if ( 'edit-amrlms-assignment' === $current_screen->id ) {
					$current_screen_parent_file = 'edit.php?post_type=amrlms-assignment';
				}

				if ( amrlms_is_group_leader_user() ) {
					if ( 'edit-amrlms-essays' === $current_screen->id ) {
						$current_screen_parent_file = 'edit.php?post_type=amrlms-essays';
					}
				}
			}

			if ( ( 'edit.php?post_type=amrlms-quiz' === $current_screen_parent_file ) || ( 'edit.php?post_type=amrlms-essays' === $current_screen_parent_file ) ) {
				$post_id = ! empty( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : ( empty( $_GET['post'] ) ? 0 : absint( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

				if ( ! empty( $_GET['module'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$current_page_id = $current_page_id . '_' . sanitize_text_field( wp_unslash( $_GET['module'] ) );  // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				} elseif ( ! empty( $post_id ) ) {
					$current_page_id = $current_page_id . '_edit';
				}

				$menu_user_cap = AMRLMS_ADMIN_CAPABILITY_CHECK;
				$menu_parent   = 'edit.php?post_type=amrlms-quiz';

				if ( amrlms_is_admin_user() ) {
					$menu_user_cap = AMRLMS_ADMIN_CAPABILITY_CHECK;
					$menu_parent   = 'edit.php?post_type=amrlms-quiz';
				} elseif ( amrlms_is_group_leader_user() ) {
					$menu_user_cap = AMRLMS_GROUP_LEADER_CAPABILITY_CHECK;
					$menu_parent   = 'amrlms-lms';
				}
				$this->add_admin_tab_item(
					'edit.php?post_type=amrlms-quiz',
					array(
						'link'             => 'edit.php?post_type=amrlms-essays',
						'name'             => esc_html_x( 'Submitted Essays', 'Quiz Submitted Essays Tab Label', 'amrlms' ),
						'id'               => 'edit-amrlms-essays',
						'cap'              => $menu_user_cap,
						'parent_menu_link' => $menu_parent,
					),
					$this->admin_tab_priorities['normal']
				);
			}

			// Somewhat of a kludge. The essays are shown within the quiz post type menu section. So we can't just use
			// the default logic. But we can (below) copy the quiz tab items to a new tab set for essays.
			if ( 'edit.php?post_type=amrlms-essays' === $current_screen_parent_file ) {
				if ( 'admin.php?page=amrlms_lms_settings' !== $current_screen_parent_file ) {
					/**
					 * Fires after admin tabs are set.
					 */
					do_action( 'amrlms_admin_tabs_set', $current_screen_parent_file, $this );
				}

				$post_id = ! empty( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : ( empty( $_GET['post'] ) ? 0 : absint( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				if ( ! empty( $post_id ) ) {
					$current_page_id = 'edit-amrlms-essays';
				}

				$this->admin_tab_sets['edit.php?post_type=amrlms-essays'] = array();

				foreach ( $this->admin_tab_sets['edit.php?post_type=amrlms-quiz'] as $menu_key => $menu_item ) {
					$this->admin_tab_sets['edit.php?post_type=amrlms-essays'][ $menu_key ] = $menu_item;
				}
			}

			if ( 'edit.php?post_type=amrlms-quiz' === $current_screen_parent_file ) {
				if ( ( empty( $post_id ) ) && ( ! empty( $_GET['quiz_id'] ) ) && ( 'admin_page_ldAdvQuiz' === $current_page_id ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$post_id = amrlms_get_quiz_id_by_pro_quiz_id( absint( $_GET['quiz_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				}

				if ( ! empty( $post_id ) ) {
					$quiz_id = amrlms_get_setting( $post_id, 'quiz_pro' );
					if ( ! empty( $quiz_id ) ) {
						$this->add_admin_tab_item(
							(string) $current_screen->parent_file,
							array(
								'link' => 'post.php?post=' . $post_id . '&action=edit',
								'name' => sprintf(
									// translators: placeholder: Edit Quiz Label.
									esc_html_x( 'Edit %s', 'Edit Quiz Label', 'amrlms' ),
									AmrLms_Custom_Label::get_label( 'quiz' )
								),
								'id'   => 'amrlms-quiz_edit',
							),
							$this->admin_tab_priorities['misc']
						);

						if ( ( true === amrlms_is_data_upgrade_quiz_questions_updated() ) && ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Quizzes_Builder', 'enabled' ) === 'yes' ) ) {
							$question_tab_url = add_query_arg(
								array(
									'post_type' => amrlms_get_post_type_slug( 'question' ),
									'quiz_id'   => $post_id,
								),
								'edit.php'
							);
						} else {
							$question_tab_url = add_query_arg(
								array(
									'page'    => 'ldAdvQuiz',
									'module'  => 'question',
									'quiz_id' => $quiz_id,
									'post_id' => $post_id,
								),
								'admin.php'
							);
						}

						if ( amrlms_get_setting( $post_id, 'statisticsOn' ) ) {
							$this->add_admin_tab_item(
								(string) $current_screen->parent_file,
								array(
									'link' => 'admin.php?page=ldAdvQuiz&module=statistics&id=' . $quiz_id . '&post_id=' . $post_id,
									'name' => esc_html_x( 'Statistics', 'Quiz Statistics Tab Label', 'amrlms' ),
									'id'   => 'amrlms-quiz_page_ldAdvQuiz_statistics',
								),
								$this->admin_tab_priorities['misc']
							);
						}

						if ( amrlms_get_setting( $post_id, 'toplistActivated' ) ) {
							$this->add_admin_tab_item(
								(string) $current_screen->parent_file,
								array(
									'link' => 'admin.php?page=ldAdvQuiz&module=toplist&id=' . $quiz_id . '&post_id=' . $post_id,
									'name' => esc_html_x( 'Leaderboard', 'Quiz Leaderboard Tab Label', 'amrlms' ),
									'id'   => 'amrlms-quiz_page_ldAdvQuiz_toplist',
								),
								$this->admin_tab_priorities['misc']
							);
						}
					}
				}
			}

			if ( 'edit.php?post_type=groups' === $current_screen_parent_file ) {
				if ( current_user_can( 'edit_groups' ) ) {
					$user_group_ids = amrlms_get_administrators_group_ids( get_current_user_id(), true );
					if ( ! empty( $user_group_ids ) ) {
						$this->add_admin_tab_item(
							$current_screen_parent_file,
							array(
								'id'   => 'groups_page_group_admin_page',
								'name' => sprintf(
									// translators: Group.
									esc_html_x( '%s Administration', 'placeholder: Group', 'amrlms' ),
									AmrLms_Custom_Label::get_label( 'group' )
								),
								'link' => 'admin.php?page=group_admin_page',
								'cap'  => 'edit_groups',
							),
							$this->admin_tab_priorities['high']
						);
					}
				}
			}

			if ( 'amrlms-lms_page_group_admin_page' === $current_screen->id ) {
				$this->add_admin_tab_item(
					$current_screen_parent_file,
					array(
						'id'   => 'amrlms-lms_page_group_admin_page',
						'name' => AmrLms_Custom_Label::get_label( 'groups' ),
						'link' => 'admin.php?page=group_admin_page',
						'cap'  => AMRLMS_GROUP_LEADER_CAPABILITY_CHECK,
					),
					$this->admin_tab_priorities['high']
				);
			}

			/**
			 * Filters admin setting tabs.
			 *
			 * @since 2.4.0
			 *
			 * @param array $admin_tabs An array of admin setting tabs data.
			 */
			$admin_tabs_legacy = apply_filters( 'amrlms_admin_tabs', array() );
			foreach ( $admin_tabs_legacy as $tab_idx => $tab_item ) {
				if ( empty( $tab_item ) ) {
					unset( $admin_tabs_legacy[ $tab_idx ] );
				} elseif ( 'edit.php?post_type=amrlms-courses&page=amrlms-lms_amrlms_lms.php_post_type_amrlms-courses' === $admin_tabs_legacy[ $tab_idx ]['menu_link'] ) {
						$admin_tabs_legacy[ $tab_idx ]['menu_link'] = 'admin.php?page=amrlms_lms_settings';
				}
			}

			if ( 'amrlms-lms-non-existant' === $current_screen_parent_file ) { // cspell:disable-line.
				$menu_link = '';
				foreach ( $admin_tabs_legacy as $tab_idx => $tab_item ) {
					if ( $tab_item['id'] === $current_page_id ) {
						$current_screen_parent_file = $tab_item['menu_link'];
						break;
					}
				}
			}

			if ( 'admin.php?page=amrlms_lms_settings' === $current_screen_parent_file ) {
				/** This action is documented in includes/admin/class-amrlms-admin-menus-tabs.php */
				do_action( 'amrlms_admin_tabs_set', $current_screen_parent_file, $this );

				// Here we add the legacy tabs to the end of the existing tabs.
				if ( ! empty( $admin_tabs_legacy ) ) {
					foreach ( $admin_tabs_legacy as $tab_idx => $tab_item ) {
						if ( $tab_item['menu_link'] === $current_screen_parent_file ) {
							$this->add_admin_tab_item(
								$current_screen_parent_file,
								$tab_item,
								80
							);
						}
					}
				}
			}

			if ( ( 'edit.php?post_type=amrlms-essays' !== $current_screen_parent_file ) && ( 'admin.php?page=amrlms_lms_settings' !== $current_screen_parent_file ) ) {
				/** This action is documented in includes/admin/class-amrlms-admin-menus-tabs.php */
				do_action( 'amrlms_admin_tabs_set', $current_screen_parent_file, $this );
			}

			$admin_tabs_on_page_legacy = array();
			$admin_tabs_on_page_legacy['amrlms-courses_page_amrlms-lms_amrlms_lms_post_type_amrlms-courses'] = array();

			/**
			 * Filters List of admin tabs on a page.
			 *
			 * @since 2.4.0
			 *
			 * @param array  $admin_tabs      An array of admin tabs on a page.
			 * @param array  $array           Unused filter parameter.
			 * @param string $current_page_id Current page id.
			 */
			$admin_tabs_on_page_legacy = apply_filters( 'amrlms_admin_tabs_on_page', $admin_tabs_on_page_legacy, $array = array(), $current_page_id );
			foreach ( $admin_tabs_on_page_legacy as $tab_idx => $tab_set ) {
				if ( empty( $tab_set ) ) {
					unset( $admin_tabs_on_page_legacy[ $tab_idx ] );
				}
			}

			if ( isset( $admin_tabs_on_page_legacy[ $current_page_id ] ) ) {
				$admin_tabs_on_page_legacy_set = $admin_tabs_on_page_legacy[ $current_page_id ];
				if ( ( ! empty( $admin_tabs_on_page_legacy_set ) ) && ( is_array( $admin_tabs_on_page_legacy_set ) ) ) {
					foreach ( $admin_tabs_on_page_legacy_set as $admin_tab_idx ) {
						if ( isset( $admin_tabs_legacy[ $admin_tab_idx ] ) ) {
							$admin_tab_item             = $admin_tabs_legacy[ $admin_tab_idx ];
							$current_screen_parent_file = $admin_tab_item['menu_link'];
							$this->add_admin_tab_item(
								$admin_tab_item['menu_link'],
								$admin_tab_item,
								80
							);
							unset( $admin_tabs_legacy[ $admin_tab_idx ] );
						}
						unset( $admin_tabs_on_page_legacy_set[ $admin_tab_idx ] );
					}
				}
			}

			// Get tabs data to new tabs system.
			$this->show_admin_tabs( $current_screen_parent_file, $current_page_id );
		}

		/**
		 * Get admin tabs data to new tabs system.
		 *
		 * @since 3.0.0
		 *
		 * @param string $menu_tab_key    The menu tab key.
		 * @param string $current_page_id The current page id.
		 *
		 * @return array
		 */
		public function get_admin_tabs( $menu_tab_key = '', $current_page_id = '' ) {
			if ( isset( $this->admin_tab_sets[ $menu_tab_key ] ) ) {
				if ( ! empty( $this->admin_tab_sets[ $menu_tab_key ] ) ) {
					ksort( $this->admin_tab_sets[ $menu_tab_key ] );

					/**
					 * Filters current admin tab set.
					 *
					 * @since 2.5.0
					 *
					 * @param array  $admin_tab_sets  An array of admin tab sets data.
					 * @param string $menu_tab_key    The menu tab key.
					 * @param string $current_page_id The current page id.
					 */
					$this->admin_tab_sets[ $menu_tab_key ] = apply_filters( 'amrlms_admin_tab_sets', $this->admin_tab_sets[ $menu_tab_key ], $menu_tab_key, $current_page_id );

					if ( ! empty( $this->admin_tab_sets[ $menu_tab_key ] ) ) {
						global $amrlms_current_page_link;
						if ( ( isset( $this->admin_tab_sets[ $menu_tab_key ]['parent_menu_link'] ) ) && ( ! empty( $this->admin_tab_sets[ $menu_tab_key ]['parent_menu_link'] ) ) ) {
							$amrlms_current_page_link = trim( $this->admin_tab_sets[ $menu_tab_key ]['parent_menu_link'] );
						} else {
							$amrlms_current_page_link = $menu_tab_key;
						}
						add_action( 'admin_footer', 'amrlms_select_menu' );

						return $this->admin_tab_sets[ $menu_tab_key ];
					}
				}
			}

			return array();
		}

		/**
		 * Show admin tabs
		 *
		 * @since 2.4.0
		 *
		 * @param string $menu_tab_key    Menu tab key.
		 * @param string $current_page_id Current Page ID.
		 */
		public function show_admin_tabs( $menu_tab_key = '', $current_page_id = '' ) {
			/**
			 * Control if admin tabs should be displayed.
			 *
			 * @param array $flag Defines if tabs should be displayed.
			 */
			if ( isset( $this->admin_tab_sets[ $menu_tab_key ] ) ) {
				if ( ! empty( $this->admin_tab_sets[ $menu_tab_key ] ) ) {
					ksort( $this->admin_tab_sets[ $menu_tab_key ] );

					/** This filter is documented in includes/admin/class-amrlms-admin-menus-tabs.php */
					$this->admin_tab_sets[ $menu_tab_key ] = apply_filters( 'amrlms_admin_tab_sets', $this->admin_tab_sets[ $menu_tab_key ], $menu_tab_key, $current_page_id );
					if ( ! empty( $this->admin_tab_sets[ $menu_tab_key ] ) ) {
						global $amrlms_current_page_link;
						if ( ( isset( $this->admin_tab_sets[ $menu_tab_key ]['parent_menu_link'] ) ) && ( ! empty( $this->admin_tab_sets[ $menu_tab_key ]['parent_menu_link'] ) ) ) {
							$amrlms_current_page_link = trim( $this->admin_tab_sets[ $menu_tab_key ]['parent_menu_link'] );
						} elseif ( 'edit.php?post_type=amrlms-essays' === $menu_tab_key ) {
							if ( true !== amrlms_is_group_leader_user() ) {
								$amrlms_current_page_link = 'edit.php?post_type=amrlms-quiz';
							}
						} else {
							$amrlms_current_page_link = $menu_tab_key;
						}
						add_action( 'admin_footer', 'amrlms_select_menu' );

						/**
						 * Filters whether to show admin settings header panel or not.
						 *
						 * @since 3.0.0
						 *
						 * @param boolean $setting_header_panel Whether to show admin header panel or not.
						 */
						if ( ( defined( 'AMRLMS_SETTINGS_HEADER_PANEL' ) ) && ( true === apply_filters( 'amrlms_settings_header_panel', AMRLMS_SETTINGS_HEADER_PANEL ) ) ) {
							$this->admin_header_panel( $menu_tab_key );
						} else {
							echo '<h1 class="nav-tab-wrapper">';

							$post_id = ! empty( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : ( empty( $_GET['post'] ) ? 0 : absint( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

							foreach ( $this->admin_tab_sets[ $menu_tab_key ] as $admin_tab_item ) {
								if ( ! isset( $admin_tab_item['id'] ) ) {
									$admin_tab_item['id'] = '';
								}

								if ( ! empty( $admin_tab_item['id'] ) ) {
									if ( $admin_tab_item['id'] == $current_page_id ) {
										$class = 'nav-tab nav-tab-active';

										global $amrlms_current_page_link;
										if ( ( isset( $admin_tab_item['parent_menu_link'] ) ) && ( ! empty( $admin_tab_item['parent_menu_link'] ) ) ) {
											$amrlms_current_page_link = trim( $admin_tab_item['parent_menu_link'] );
										} else {
											$amrlms_current_page_link = $menu_tab_key;
										}

										add_action( 'admin_footer', 'amrlms_select_menu' );
									} else {
										$class = 'nav-tab';
									}

									$target = ! empty( $admin_tab_item['target'] ) ? 'target="' . esc_attr( $admin_tab_item['target'] ) . '"' : '';

									$url = '';
									if ( ( isset( $admin_tab_item['external_link'] ) ) && ( ! empty( $admin_tab_item['external_link'] ) ) ) {
										$url = $admin_tab_item['external_link'];
									} elseif ( ( isset( $admin_tab_item['link'] ) ) && ( ! empty( $admin_tab_item['link'] ) ) ) {
										$url = $admin_tab_item['link'];
									} else {
										$pos = strpos( $admin_tab_item['id'], 'amrlms-lms_page_' );
										if ( false !== $pos ) {
											$url_page = str_replace( 'amrlms-lms_page_', '', $admin_tab_item['id'] );
											$url      = add_query_arg( array( 'page' => $url_page ), 'admin.php' );
										}
									}

									if ( ! empty( $url ) ) {
										echo '<a href="' . esc_url( $url ) . '" class="' . esc_attr( $class ) . ' nav-tab-' . esc_attr( $admin_tab_item['id'] ) . '"  ' . $target . '>' . esc_html( $admin_tab_item['name'] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $target escaped when defined
									}
								}
							}
							echo '</h1>';
						}
					}
				}
			}
		}

		/**
		 * Show the new Admin header panel
		 *
		 * @since 3.0.0
		 *
		 * @param string $menu_tab_key Current tab key to show.
		 */
		protected function admin_header_panel( $menu_tab_key = '' ) {
			global $pagenow, $post, $typenow;
			global $amrlms_assets_loaded;
			global $amrlms_metaboxes;

			if ( ( empty( $menu_tab_key ) ) || ( ! isset( $this->admin_tab_sets[ $menu_tab_key ] ) ) || ( empty( $this->admin_tab_sets[ $menu_tab_key ] ) ) ) {
				return;
			}

			$screen = get_current_screen();

			$header_data = array(
				'buttons'        => [],
				'tabs'           => array(),
				'currentTab'     => $screen->id,
				'editing'        => 1,
				'ajaxurl'        => admin_url( 'admin-ajax.php' ),
				'adminurl'       => admin_url( 'edit.php' ),
				'quizImportUrl'  => admin_url( 'admin.php?page=ldAdvQuiz' ),
				'postadminurl'   => admin_url( 'post.php' ),
				'back_to_title'  => '',
				'back_to_url'    => '',
				'error_messages' => array(
					'builder' => esc_html__( 'There was an unexpected error while loading. Please try refreshing the page. If the error continues, contact Amr LMS support.', 'amrlms' ),
					'header'  => esc_html__( 'There was an unexpected error while loading. Please try refreshing the page. If the error continues, contact Amr LMS support.', 'amrlms' ),
				),
				'labels'         => [
					'section-heading'     => esc_html__( 'Section Heading', 'amrlms' ),
					'section-headings'    => esc_html__( 'Section Headings', 'amrlms' ),
					'answer'              => esc_html__( 'answer', 'amrlms' ),
					'answers'             => esc_html__( 'answers', 'amrlms' ),
					'certificate'         => esc_html__( 'Certificate', 'amrlms' ),
					'certificates'        => esc_html__( 'Certificates', 'amrlms' ),
					'course'              => AmrLms_Custom_Label::get_label( 'course' ),
					'courses'             => AmrLms_Custom_Label::get_label( 'courses' ),
					'group'               => AmrLms_Custom_Label::get_label( 'group' ),
					'groups'              => AmrLms_Custom_Label::get_label( 'groups' ),
					'lesson'              => AmrLms_Custom_Label::get_label( 'lesson' ),
					'lessons'             => AmrLms_Custom_Label::get_label( 'lessons' ),
					'topic'               => AmrLms_Custom_Label::get_label( 'topic' ),
					'topics'              => AmrLms_Custom_Label::get_label( 'topics' ),
					'quiz'                => AmrLms_Custom_Label::get_label( 'quiz' ),
					'quizzes'             => AmrLms_Custom_Label::get_label( 'quizzes' ),
					'question'            => AmrLms_Custom_Label::get_label( 'question' ),
					'questions'           => AmrLms_Custom_Label::get_label( 'questions' ),
					'virtual_instructor'  => AmrLms_Custom_Label::get_label( 'virtual_instructor' ),
					'virtual_instructors' => AmrLms_Custom_Label::get_label( 'virtual_instructors' ),
					'amrlms-course'         => AmrLms_Custom_Label::get_label( 'course' ),
					'amrlms-courses'        => AmrLms_Custom_Label::get_label( 'courses' ),
					'amrlms-lesson'         => AmrLms_Custom_Label::get_label( 'lesson' ),
					'amrlms-lessons'        => AmrLms_Custom_Label::get_label( 'lessons' ),
					'amrlms-topic'          => AmrLms_Custom_Label::get_label( 'topic' ),
					'amrlms-topics'         => AmrLms_Custom_Label::get_label( 'topics' ),
					'amrlms-quiz'           => AmrLms_Custom_Label::get_label( 'quiz' ),
					'amrlms-quizzes'        => AmrLms_Custom_Label::get_label( 'quizzes' ),
					'amrlms-question'       => AmrLms_Custom_Label::get_label( 'question' ),
					'amrlms-certificates'   => esc_html__( 'Certificates', 'amrlms' ),
					'start-adding-lesson' => sprintf(
						// translators: placeholder: Lesson.
						esc_html_x( 'Start by adding a %s.', 'placeholder: Lesson', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'lesson' )
					),
				],
				'variant'        => 'legacy', // @since 4.20.0.
				'amrlmsMap'        => array(
					'lesson'   => 'amrlms-lessons',
					'topic'    => 'amrlms-topic',
					'quiz'     => 'amrlms-quiz',
					'question' => 'amrlms-question',
				),
				'rest'           => array(
					'namespace' => AMRLMS_REST_API_NAMESPACE . '/v1',
					'base'      => array(
						'lessons'  => \AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'amrlms-lessons' ),
						'topic'    => \AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'amrlms-topic' ),
						'quiz'     => \AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'amrlms-quiz' ),
						'question' => 'amrlms-questions',
					),
					'root'      => esc_url_raw( rest_url() ),
					'nonce'     => wp_create_nonce( 'wp_rest' ),
				),
				'post_data'      => array(
					'builder_post_id'    => 0,
					'builder_post_title' => '',
					'builder_post_type'  => '',
				),
				'posts_per_page' => 0,
				'lessons'        => array(),
				'topics'         => array(),
				'quizzes'        => array(),
				'questions'      => array(),
				'i18n'           => array(
					'back_to'                            => esc_html_x( 'Back to', 'Link back to the post type overview', 'amrlms' ),
					'actions'                            => esc_html_x( 'Actions', 'Builder actions dropdown', 'amrlms' ),
					'expand'                             => esc_html_x( 'Expand All', 'Builder elements', 'amrlms' ),
					'collapse'                           => esc_html_x( 'Collapse All', 'Builder elements', 'amrlms' ),
					'error'                              => esc_html__( 'An error occurred while submitting your request. Please try again.', 'amrlms' ),
					'cancel'                             => esc_html__( 'Cancel', 'amrlms' ),
					'edit'                               => esc_html__( 'Edit', 'amrlms' ),
					'remove'                             => esc_html__( 'Remove', 'amrlms' ),
					'save'                               => esc_html__( 'Save', 'amrlms' ),
					'settings'                           => esc_html__( 'Settings', 'amrlms' ),
					'edit_question'                      => sprintf(
						// translators: placeholder: question.
						esc_html_x( 'Click here to edit the %s', 'placeholder: question.', 'amrlms' ),
						amrlms_get_custom_label_lower( 'question' )
					),
					'correct_answer_message'             => esc_html__( 'Message for correct answer - optional', 'amrlms' ),
					'different_incorrect_answer_message' => esc_html__( 'Use different message for incorrect answer', 'amrlms' ),
					'same_answer_message'                => esc_html__( 'Currently same message is displayed as above.', 'amrlms' ),
					'incorrect_answer_message'           => esc_html__( 'Message for incorrect answer - optional', 'amrlms' ),

					'essay_answer_message'               => esc_html__( 'Message after Essay is submitted - optional', 'amrlms' ),
					'solution_hint'                      => esc_html__( 'Solution hint', 'amrlms' ),
					'different_points_for_each_answer'   => esc_html__( 'Different points for each answer', 'amrlms' ),
					'points'                             => esc_html__( 'points', 'amrlms' ),
					'edit_answer'                        => esc_html__( 'Click here to edit the answer', 'amrlms' ),
					'update_answer'                      => esc_html__( 'Update Answer', 'amrlms' ),
					'answer_missing'                     => esc_html__( 'Answer is missing', 'amrlms' ),
					'correct_answer_missing'             => esc_html__( 'Required correct answer is missing', 'amrlms' ),
					'allow_html'                         => esc_html__( 'Allow HTML', 'amrlms' ),
					'correct'                            => esc_html__( 'Correct', 'amrlms' ),
					'correct_1st'                        => wp_kses_post( _x( '1<sup>st</sup>', 'First sort answer correct', 'amrlms' ) ),
					'correct_2nd'                        => wp_kses_post( _x( '2<sup>nd</sup>', 'Second sort answer correct', 'amrlms' ) ),
					'correct_3rd'                        => wp_kses_post( _x( '3<sup>rd</sup>', 'Third sort answer correct', 'amrlms' ) ),
					'correct_nth'                        => '<sup>' . esc_html_x( 'th', 'nth sort answer correct', 'amrlms' ) . '</sup>',
					'answer_updated'                     => esc_html__( 'Answer updated', 'amrlms' ),
					'edit_answer_settings'               => esc_html__( 'Edit answer settings', 'amrlms' ),
					'answer'                             => esc_html__( 'Answer:', 'amrlms' ),
					'edit_matrix'                        => esc_html__( 'Click here to edit the matrix', 'amrlms' ),
					'new_element_labels'                 => array(
						'question'        => sprintf(
							/* translators: placeholders: Question. */
							esc_html_x( 'New %1$s', 'placeholder: Question', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'question' )
						),
						'quiz'            => sprintf(
							/* translators: placeholders: Quiz. */
							esc_html_x( 'New %1$s', 'placeholder: Quiz', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'quiz' )
						),
						'topic'           => sprintf(
							/* translators: placeholders: Topic. */
							esc_html_x( 'New %1$s', 'placeholder: Topic', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'topic' )
						),
						'lesson'          => sprintf(
							/* translators: placeholders: Lesson. */
							esc_html_x( 'New %1$s', 'placeholder: Lesson', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'lesson' )
						),
						'answer'          => esc_html__( 'New answer', 'amrlms' ),
						'section-heading' => esc_html__( 'New Section Heading', 'amrlms' ),
					),
					'enter_title'                        => esc_html_x( 'Enter a title', 'Title for the new course, lesson, quiz', 'amrlms' ),
					'enter_answer'                       => esc_html_x( 'Enter an answer', 'Answer for a question', 'amrlms' ),
					'please_wait'                        => esc_html_x( 'Please wait...', 'Please wait while the form is loading', 'amrlms' ),
					'add_element'                        => esc_html_x( 'Add', 'Add lesson, topic, quiz...', 'amrlms' ),
					'add_element_labels'                 => array(
						'question'        => sprintf(
							/* translators: placeholders: Question. */
							esc_html_x( 'Add %1$s', 'placeholder: Question', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'question' )
						),
						'questions'       => sprintf(
							/* translators: placeholders: Question. */
							esc_html_x( 'Add %1$s', 'placeholder: Questions', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'questions' )
						),
						'quiz'            => sprintf(
							/* translators: placeholders: Quiz. */
							esc_html_x( 'Add %1$s', 'placeholder: Quiz', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'quiz' )
						),
						'topic'           => sprintf(
							/* translators: placeholders: Topic. */
							esc_html_x( 'Add %1$s', 'placeholder: Topic', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'topic' )
						),
						'lesson'          => sprintf(
							/* translators: placeholders: Lesson. */
							esc_html_x( 'Add %1$s', 'placeholder: Lesson', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'lesson' )
						),
						'answer'          => esc_html__( 'Add answer', 'amrlms' ),
						'section-heading' => esc_html__( 'Add Section Heading', 'amrlms' ),
					),
					'move_up'                            => esc_html_x( 'Move up', 'Move the current element up in the builder interface', 'amrlms' ),
					'question_empty'                     => sprintf(
						/* translators: placeholders: question */
						esc_html_x( 'The %s is empty.', 'Warning when no question was entered', 'amrlms' ),
						amrlms_get_custom_label_lower( 'question' )
					),
					'question_data_invalid'              => sprintf(
						/* translators: placeholders: question */
						esc_html_x( 'The %s data is invalid.', 'placeholders: question', 'amrlms' ),
						amrlms_get_custom_label_lower( 'question' )
					),
					'move_down'                          => esc_html_x( 'Move down', 'Move the current element down in the builder interface', 'amrlms' ),
					'rename'                             => esc_html_x( 'Rename', 'Rename the current element in the builder interface', 'amrlms' ),
					'search_element_labels'              => array(
						'lesson'   => sprintf(
							/* translators: placeholders: Lessons. */
							esc_html_x( 'Search %1$s', 'placeholders: lessons', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'lessons' )
						),
						'quiz'     => sprintf(
							/* translators: placeholders: Quizzes */
							esc_html_x( 'Search %1$s', 'placeholders: quizzes', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'quizzes' )
						),
						'topic'    => sprintf(
							/* translators: placeholders: Topics. */
							esc_html_x( 'Search %1$s', 'placeholders: topics', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'topics' )
						),
						'question' => sprintf(
							/* translators: placeholders: Questions. */
							esc_html_x( 'Search %1$s', 'placeholders: questions', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'questions' )
						),
					),
					'recent'                             => esc_html_x( 'Recent', 'List of recent lessons, topics, quizzes or questions', 'amrlms' ),
					'view_all'                           => esc_html_x( 'View all', 'Lesson, Topic, Quiz or Question posts', 'amrlms' ),
					'start_adding_element_labels'        => array(
						'lesson'   => sprintf(
							/* translators: placeholders: Lesson. */
							esc_html_x( 'Start adding your first %1$s', 'placeholders: Lesson', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'lesson' )
						),
						'quiz'     => sprintf(
							/* translators: placeholders: Quiz. */
							esc_html_x( 'Start adding your first %1$s', 'placeholders: Quiz', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'quiz' )
						),
						'topic'    => sprintf(
							/* translators: placeholders: Topic. */
							esc_html_x( 'Start adding your first %1$s', 'placeholders: Topic', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'topic' )
						),
						'question' => sprintf(
							/* translators: placeholders: Question. */
							esc_html_x( 'Start adding your first %1$s', 'placeholders: Question', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'question' )
						),
					),
					'all_elements_added_labels'          => array(
						'lesson'   => sprintf(
							/* translators: placeholders: Lessons. */
							esc_html_x( 'All available %1$s have been added.', 'placeholders: Lessons', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'lessons' )
						),
						'quiz'     => sprintf(
							/* translators: placeholders: Quizzes. */
							esc_html_x( 'All available %1$s have been added.', 'placeholders: Quizzes', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'quizzes' )
						),
						'topic'    => sprintf(
							/* translators: placeholders: Topics. */
							esc_html_x( 'All available %1$s have been added.', 'placeholders: Topics', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'topics' )
						),
						'question' => sprintf(
							/* translators: placeholders: Questions. */
							esc_html_x( 'All available %1$s have been added.', 'placeholders: Questions', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'questions' )
						),
					),
					'start_adding'                       => esc_html_x( 'Start adding your first', 'Lesson, Topic, Quiz or Question', 'amrlms' ),
					'refresh'                            => esc_html_x( 'Refresh', 'Builder - Refresh list of  Lessons, Topics, Quizzes or Questions', 'amrlms' ),
					'load_more'                          => esc_html_x( 'Load More', 'Builder - Load more Lessons, Topics, Quizzes or Questions', 'amrlms' ),
					'add_selected'                       => esc_html_x( 'Add Selected', 'Builder - Add selected Lessons, Topics, Quizzes or Questions', 'amrlms' ),
					'undo'                               => esc_html_x( 'Undo', 'Undo action in the builder', 'amrlms' ),
					'criterion'                          => esc_html_x( 'Criterion', 'Matrix answer Criterion', 'amrlms' ),
					'sort_element'                       => esc_html_x( 'Sort element', 'Sort matrix answer element', 'amrlms' ),
					'question_settings'                  => esc_html_x( 'Settings', 'Question settings. Placeholder in JavaScript', 'amrlms' ),
					'select_option'                      => esc_html_x( 'Select', 'Select an option', 'amrlms' ),
					'nothing_found'                      => esc_html_x( 'Nothing matches your search', 'No matching Lesson, Topic, Quiz or Question found', 'amrlms' ),
					'drop_lessons'                       => sprintf(
						/* translators: placeholders: Lessons. */
						esc_html_x( 'Drop %1$s here', 'placeholder: Lessons', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'lessons' )
					),
					'drop_question'                      => sprintf(
						/* translators: placeholders: Question. */
						esc_html_x( 'Drop %1$s here', 'placeholder: Question', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'question' )
					),
					'drop_quizzes'                       => sprintf(
						/* translators: placeholders: Quizzes. */
						esc_html_x( 'Drop %1$s here', 'placeholder: Quizzes', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'quizzes' )
					),
					'drop_quizzes_topics'                => sprintf(
						/* translators: placeholders: Topics, Quizzes. */
						esc_html_x( 'Drop %1$s or %2$s here', 'placeholder: Topics, Quizzes', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'topics' ),
						AmrLms_Custom_Label::get_label( 'quizzes' )
					),
					'step'                               => esc_html_x( 'step', 'singular - Amount of steps in a course or quiz', 'amrlms' ),
					'steps'                              => esc_html_x( 'steps', 'plural - Amount of steps in a course or quiz', 'amrlms' ),
					'in_this'                            => esc_html_x( 'in this', 'Amount of steps in this course or quiz', 'amrlms' ),
					'final_quiz'                         => esc_html_x( 'Final', 'Builder - Final quiz. Placeholder in JavaScript', 'amrlms' ),
					'quiz_no_questions'                  => sprintf(
						// translators: placeholders: Quiz, Questions.
						esc_html_x( 'This %1$s has no %2$s yet', 'placeholders: Quiz, Questions', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'quiz' ),
						AmrLms_Custom_Label::get_label( 'questions' )
					),
					'question_empty_edit'                => sprintf(
						/* translators: placeholders: question. */
						esc_html_x( 'The %s is empty, click here to edit it.', 'Warning when no question was entered', 'amrlms' ),
						amrlms_get_custom_label_lower( 'question' )
					),
					'unsaved_changes'                    => esc_html__( 'You have unsaved changes. If you proceed, they will be lost.', 'amrlms' ),
					'manage_questions_builder'           => sprintf(
						/* translators: placeholders: Questions */
						esc_html_x( 'Manage %1$s in builder', 'Manage Questions in builder', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'questions' )
					),
					'total_points'                       => esc_html_x( 'TOTAL:', 'Total points', 'amrlms' ),
					'no_content'                         => esc_html_x( 'has no content yet.', 'Displayed when the post type, e.g. course, has no content', 'amrlms' ),
					'add_content'                        => esc_html_x( 'Add a new', 'Content type, e.g. lesson', 'amrlms' ),
					'add_from_sidebar'                   => esc_html_x( 'or add an existing one from the sidebar', 'Content type, e.g. lesson', 'amrlms' ),
					'essay_answer_format'                => esc_html_x( 'Answer format', 'Type of essay answer', 'amrlms' ),
					'essay_text_answer'                  => esc_html_x( 'Text entry', 'Submit essay answer in a text box', 'amrlms' ),
					'essay_file_upload_answer'           => esc_html_x( 'File upload', 'Submit essay answer as an upload', 'amrlms' ),
					'essay_after_submission'             => sprintf(
						/* translators: placeholder: quiz */
						esc_html_x( 'What should happen on %s submission?', 'What grading options should be used after essay submission', 'amrlms' ),
						amrlms_get_custom_label_lower( 'quiz' )
					),
					'essay_not_graded_no_points'         => esc_html_x( 'Not Graded, No Points Awarded', 'Essay answer grading option', 'amrlms' ),
					'essay_not_graded_full_points'       => esc_html_x( 'Not Graded, Full Points Awarded', 'Essay answer grading option', 'amrlms' ),
					'essay_graded_full_points'           => esc_html_x( 'Graded, Full Points Awarded', 'Essay answer grading option', 'amrlms' ),
					'essay_not_set'                      => esc_html_x( 'Not set', 'Essay answer grading option has not been set', 'amrlms' ),
					'supported_media_in_answers'         => esc_html_x( 'Only image, video and audio files are supported.', 'Supported media formats in question answers', 'amrlms' ),
					'matrix_sort_answer_accessibility_warning_html' => Question\Admin\Edit::get_matrix_sort_answer_accessibility_warning(),
					'matrix_sort_answer_accessibility_warning_label' => Question\Admin\Edit::get_matrix_sort_answer_accessibility_warning( false ),
				),
			);

			$action_menu = array();

			$screen_post_type = '';
			if ( ! empty( $typenow ) ) {
				$screen_post_type = $typenow;
			} else {
				$menu_tab_parts = wp_parse_url( $menu_tab_key );
				if ( ( isset( $menu_tab_parts['query'] ) ) && ( ! empty( $menu_tab_parts['query'] ) ) ) {
					parse_str( $menu_tab_parts['query'], $menu_tab_url_parts );
					if ( ( isset( $menu_tab_url_parts['post_type'] ) ) && ( ! empty( $menu_tab_url_parts['post_type'] ) ) ) {
						$screen_post_type = $menu_tab_url_parts['post_type'];
					}
				}
			}

			if ( ! empty( $screen_post_type ) ) {
				$screen_post_type_object = get_post_type_object( $screen_post_type );
			}

			$header_data['post_data']['builder_post_id'] = get_the_ID();
			if ( ! empty( $header_data['post_data']['builder_post_id'] ) ) {
				$header_data['post_data']['builder_post_title'] = get_the_title( $header_data['post_data']['builder_post_id'] );
			}

			$header_data['post_data']['builder_post_type'] = $screen_post_type;

			$logic_control = '';

			if ( ( isset( $_GET['page'] ) ) && ( strtolower( $_GET['page'] ) === strtolower( 'ldAdvQuiz' ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				$logic_control = 'post';
			} elseif ( 'amrlms-courses_page_courses-builder' === $screen->id ) {
				$header_data['currentTab'] = 'amrlms_course_builder';
				$header_data['tabs']       = array();

				$header_data['back_to_title'] = amrlms_get_label_course_step_back( amrlms_get_post_type_slug( 'course' ), true );
				$header_data['back_to_url']   = admin_url( 'edit.php?post_type=amrlms-courses' );

				if ( isset( $_GET['course_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$header_data['tabs'][] = array(
						'id'         => 'post-body-content',
						'name'       => amrlms_get_label_course_step_page( amrlms_get_post_type_slug( 'course' ) ),
						'link'       => get_edit_post_link( absint( $_GET['course_id'] ) ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						'isExternal' => 'true',
					);
				}

				if ( 'yes' === AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Builder', 'enabled' ) ) {
					$header_data['tabs'][] = array(
						'id'        => 'amrlms_course_builder',
						'name'      => esc_html__( 'Builder', 'amrlms' ),
						'metaboxes' => array( 'amrlms_courses_builder_courses_builder' ),
					);
				}

				if ( isset( $_GET['course_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$header_data['tabs'][] = array(
						'id'         => 'amrlms-courses',
						'name'       => esc_html__( 'Settings', 'amrlms' ),
						'link'       => get_edit_post_link( absint( $_GET['course_id'] ) ) . '&currentTab=amrlms-courses', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						'isExternal' => 'true',
					);
				}
			} elseif ( in_array( $pagenow, array( 'edit.php', 'edit-tags.php', 'admin.php', 'options-general.php' ), true ) ) {
				$logic_control = 'archive';
			} elseif ( in_array( $pagenow, array( 'post.php', 'post-new.php' ), true ) ) {
				$logic_control = 'post';
			}

			if ( 'archive' === $logic_control ) {
				if ( amrlms_is_admin_user() ) {
					$header_data['back_to_title'] = '';
					$header_data['back_to_url']   = '';
				} else {
					$header_data['back_to_title'] = '';
					$header_data['back_to_url']   = '';
				}

				if ( 'admin.php?page=amrlms_lms_settings' === $screen->parent_file ) {
					$header_data['post_data']['builder_post_title'] = esc_html__( 'Settings', 'amrlms' );
				}

				if ( amrlms_get_post_type_slug( 'essay' ) === $screen_post_type ) {
					if ( amrlms_is_group_leader_user() ) {
						$header_data['post_data']['builder_post_title'] = $screen_post_type_object->labels->name; // @phpstan-ignore-line
					} else {
						$header_data['post_data']['builder_post_title'] = amrlms_get_custom_label( 'quizzes' );
					}
				} elseif ( ( isset( $screen_post_type_object ) ) && ( is_a( $screen_post_type_object, 'WP_Post_Type' ) ) ) {
					$header_data['post_data']['builder_post_title'] = $screen_post_type_object->labels->name;
				}

				if ( amrlms_get_post_type_slug( 'quiz' ) === $screen_post_type ) {
					$action_menu[] = array(
						'title'      => esc_html_x( 'Import/Export', 'Quiz Import/Export Tab Label', 'amrlms' ),
						'link'       => 'admin.php?page=ldAdvQuiz',
						'isExternal' => 'false',
					);
				}

				if ( ( 'groups_page_group_admin_page' === $screen->id ) || ( 'amrlms-lms_page_group_admin_page' === $screen->id ) ) {
					if ( ( isset( $_GET['group_id'] ) ) && ( ! empty( $_GET['group_id'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						if ( ( isset( $_GET['user_id'] ) ) && ( ! empty( $_GET['user_id'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							$user = get_user_by( 'id', absint( $_GET['user_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							if ( ( $user ) && ( is_a( $user, 'WP_User' ) ) ) {
								if ( ! empty( $user->display_name ) ) {
									$user_name = $user->display_name;
								} else {
									$user_name = $user->first_name . ' ' . $user->last_name;
								}
								$header_data['post_data']['builder_post_title'] = $user_name;
								$header_data['back_to_title']                   = get_the_title( absint( $_GET['group_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
								$header_data['back_to_url']                     = add_query_arg(
									array(
										'group_id' => absint( $_GET['group_id'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
										'page'     => 'group_admin_page',
									),
									admin_url( 'admin.php' )
								);
							}
						} else {
							$header_data['post_data']['builder_post_title'] = get_the_title( absint( $_GET['group_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							$header_data['back_to_title']                   = sprintf(
								// translators: Group.
								esc_html_x( '%s Administration', 'placeholder: Group', 'amrlms' ),
								AmrLms_Custom_Label::get_label( 'group' )
							);
							$header_data['back_to_url'] = add_query_arg(
								array(
									'page' => 'group_admin_page',
								),
								admin_url( 'admin.php' )
							);
						}
					} elseif ( 'amrlms-lms_page_group_admin_page' === $screen->id ) {
							$header_data['post_data']['builder_post_title'] = AmrLms_Custom_Label::get_label( 'groups' );
					} else {
						$header_data['post_data']['builder_post_title'] = sprintf(
							// translators: Group.
							esc_html_x( '%s Administration', 'placeholder: Group', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'group' )
						);
					}
				}

				foreach ( $this->admin_tab_sets[ $menu_tab_key ] as $menu_item ) {
					if ( ( isset( $menu_item['link'] ) ) && ( ! empty( $menu_item['link'] ) ) ) {
						$link_parts = wp_parse_url( $menu_item['link'] );
						if ( ( ! isset( $menu_item['cap'] ) ) || ( ! current_user_can( $menu_item['cap'] ) ) ) {
							continue;
						}

						if ( ( isset( $amrlms_metaboxes[ $screen->id ] ) ) && ( ! empty( $amrlms_metaboxes[ $screen->id ] ) ) ) {
							$metaboxes = array_keys( $amrlms_metaboxes[ $screen->id ] );
						} else {
							$metaboxes = array();
						}

						if ( ( isset( $link_parts['path'] ) ) && ( ! empty( $link_parts['path'] ) ) ) {
							if ( 'edit.php' === $link_parts['path'] ) {
								$header_data['tabs'][] = array(
									'id'         => $menu_item['id'],
									'name'       => $menu_item['name'],
									'link'       => admin_url( $menu_item['link'] ),
									'isExternal' => 'true',
									'actions'    => array(),
									'metaboxes'  => $metaboxes,
								);
							} elseif ( ( 'admin.php' === $link_parts['path'] ) || ( 'options-general.php' === $link_parts['path'] ) ) {
								$header_data['tabs'][] = array(
									'id'         => $menu_item['id'],
									'name'       => $menu_item['name'],
									'link'       => admin_url( $menu_item['link'] ),
									'isExternal' => 'true',
									'actions'    => array(),
									'metaboxes'  => $metaboxes,
								);
							} elseif ( 'edit-tags.php' === $link_parts['path'] ) {
								$action_menu[] = array(
									'title'      => $menu_item['name'],
									'link'       => $menu_item['link'],
									'isExternal' => 'false',
									'metaboxes'  => $metaboxes,
								);
							}
						}
					}
				}

				if ( ( 'amrlms-lms_page_amrlms-lms-reports' === $screen->id ) || ( ( isset( $_GET['page'] ) ) && ( 'amrlms-lms-reports' === $_GET['page'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					if ( isset( $header_data['tabs'][0] ) ) {
						$header_data['currentTab'] = $header_data['tabs'][0]['id'];
					}
				}

			} elseif ( 'post' === $logic_control ) {
				$header_data['back_to_title'] = esc_html__( 'Back', 'amrlms' );
				$header_data['back_to_url']   = admin_url( 'edit.php?post_type=' . $screen_post_type );

				if ( ( isset( $_GET['currentTab'] ) ) && ( ! empty( $_GET['currentTab'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$header_data['currentTab'] = sanitize_text_field( wp_unslash( $_GET['currentTab'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				} else {
					$header_data['currentTab'] = 'post-body-content';
				}

				$header_data['post_data']['builder_post_id'] = get_the_ID();
				if ( ! $header_data['post_data']['builder_post_id'] ) {
					if ( ( isset( $_GET['post'] ) ) && ( ! empty( $_GET['post'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						$post_id = absint( $_GET['post'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						if ( get_post_type( $post_id ) === amrlms_get_post_type_slug( 'quiz' ) ) {
							$header_data['post_data']['builder_post_id'] = $post_id;
						}
					} elseif ( ( isset( $_GET['post_id'] ) ) && ( ! empty( $_GET['post_id'] ) ) ) {
						// phpcs:ignore WordPress.Security.NonceVerification.Recommended
							$post_id = absint( $_GET['post_id'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						if ( get_post_type( $post_id ) === amrlms_get_post_type_slug( 'quiz' ) ) {
							$header_data['post_data']['builder_post_id'] = $post_id;
						}
					}
				}

				$header_data['post_data']['builder_post_title'] = '';
				if ( ! empty( $header_data['post_data']['builder_post_id'] ) ) {
					$header_data['post_data']['builder_post_title'] = get_the_title( $header_data['post_data']['builder_post_id'] );
				}

				$header_data['post_data']['builder_post_type'] = $screen_post_type;
				$header_data['back_to_title']                  = amrlms_get_label_course_step_back( $screen_post_type, true );
				$header_data['tabs']                           = array(
					array(
						'id'      => 'post-body-content',
						'name'    => amrlms_get_label_course_step_page( $screen_post_type ),
						'actions' => array(),
					),
				);

				if ( ( isset( $_GET['page'] ) ) && ( 'ldAdvQuiz' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					if ( ( isset( $_GET['post_id'] ) ) && ( ! empty( $_GET['post_id'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						if ( ( isset( $_GET['module'] ) ) && ( 'question' === $_GET['module'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							if ( ( isset( $_GET['action'] ) ) && ( 'addEdit' === $_GET['action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
								$header_data['currentTab']    = $screen->id;
								$header_data['back_to_title'] = amrlms_get_label_course_step_back( amrlms_get_post_type_slug( 'question' ), true );
								$header_data['back_to_url']   = add_query_arg(
									array(
										'page'    => 'ldAdvQuiz',
										'module'  => 'question',
										'quiz_id' => isset( $_GET['quiz_id'] ) ? absint( $_GET['quiz_id'] ) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Recommended
										'post_id' => absint( $_GET['post_id'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
									),
									'admin.php'
								);

								$header_data['currentTab'] = $screen->id;

								$header_data['tabs'] = array(
									array(
										'id'      => $screen->id,
										'name'    => amrlms_get_label_course_step_page( amrlms_get_post_type_slug( 'question' ) ),
										'actions' => array(),
									),
								);
							} else {
								$header_data['back_to_title'] = amrlms_get_label_course_step_back( amrlms_get_post_type_slug( 'quiz' ), true );
								$header_data['back_to_url']   = admin_url( 'edit.php?post_type=' . amrlms_get_post_type_slug( 'quiz' ) );
								$header_data['currentTab']    = $screen->id;

								$header_data['tabs'] = array(
									array(
										'id'      => $screen->id,
										'name'    => amrlms_get_custom_label( 'questions' ),
										'actions' => array(),
									),
								);
							}
						} else {
							$header_data['back_to_title'] = amrlms_get_label_course_step_page( amrlms_get_post_type_slug( 'quiz' ) );
							$header_data['back_to_url']   = get_edit_post_link( absint( $_GET['post_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							$header_data['currentTab']    = $screen->id;
						}
					} else {
						// Quiz Import.Export page.
						$header_data['currentTab'] = 'import-export';
						$header_data['tabs']       = array(
							array(
								'id'         => $header_data['currentTab'],
								'name'       => 'Import/Export Page',
								'link'       => admin_url( 'admin.php?page=ldAdvQuiz' ),
								'isExternal' => 'true',
								'actions'    => array(),
							),
						);
					}

					if ( ( isset( $_GET['post'] ) ) && ( ! empty( $_GET['post'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended

						$action_menu = array_merge(
							$action_menu,
							array(
								array(
									'title'      => sprintf(
										// translators: placeholders: Quiz, Questions.
										esc_html_x( 'Reprocess %1$s %2$s', 'placeholders: Quiz, Questions', 'amrlms' ),
										AmrLms_Custom_Label::get_label( 'Quiz' ),
										AmrLms_Custom_Label::get_label( 'Questions' )
									),
									'link'       => add_query_arg( 'quiz_id', absint( $_GET['post'] ), admin_url( 'admin.php?page=amrlms_data_upgrades' ) ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
									'isExternal' => 'true',
								),
							)
						);

						if ( current_user_can( 'wpProQuiz_export' ) ) {
							$action_menu = array_merge(
								$action_menu,
								array(
									array(
										'title'      => sprintf(
											// translators: placeholder: Quiz.
											esc_html_x( 'Export %s', 'placeholder: Quiz', 'amrlms' ),
											AmrLms_Custom_Label::get_label( 'quiz' )
										),
										'link'       => add_query_arg(
											array(
												'page'    => 'ldAdvQuiz',
												'quiz_id' => absint( $_GET['post'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
											),
											admin_url( 'admin.php' )
										),
										'isExternal' => 'true',
									),
								)
							);
						}

						if ( amrlms_get_setting( absint( $_GET['post'] ), 'statisticsOn' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							$action_menu = array_merge(
								$action_menu,
								array(
									array(
										'title'      => esc_html__( 'Statistics', 'amrlms' ),
										'link'       => add_query_arg(
											array(
												'module' => 'statistics',
												'currentTab' => 'statistics',
											),
											$this->get_quiz_base_url()
										),
										'isExternal' => 'false',
									),
								)
							);
						}

						if ( amrlms_get_setting( absint( $_GET['post'] ), 'toplistActivated' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							$action_menu = array_merge(
								$action_menu,
								array(
									array(
										'title'      => esc_html__( 'Leaderboard', 'amrlms' ),
										'link'       => add_query_arg(
											array(
												'module' => 'toplist',
												'currentTab' => 'leaderboard',
											),
											$this->get_quiz_base_url()
										),
										'isExternal' => 'false',
									),
								)
							);
						}
					}

					if ( ( isset( $_GET['module'] ) ) && ( 'statistics' === $_GET['module'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						$header_data['tabs'] = array(
							array(
								'id'      => $screen->id,
								'name'    => esc_html__( 'Statistics', 'amrlms' ),
								'actions' => $action_menu,
							),
						);
					} elseif ( ( isset( $_GET['module'] ) ) && ( 'toplist' === $_GET['module'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						$header_data['tabs'] = array(
							array(
								'id'      => $screen->id,
								'name'    => esc_html__( 'Leaderboard', 'amrlms' ),
								'actions' => $action_menu,
							),
						);
					}
				} elseif ( amrlms_get_post_type_slug( 'course' ) === $screen_post_type ) {
					if ( 'yes' === AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Builder', 'enabled' ) ) {
						$header_data['tabs'] = array_merge(
							$header_data['tabs'],
							array(
								array(
									'id'   => 'amrlms_course_builder',
									'name' => esc_html__( 'Builder', 'amrlms' ),
								),
							)
						);
					}

					$header_data['tabs'] = array_merge(
						$header_data['tabs'],
						[
							[
								'id'                  => 'amrlms_' . $screen_post_type . '_dashboard',
								'name'                => esc_html__( 'Dashboard', 'amrlms' ),
								'metaboxes'           => [ 'amrlms-course-dashboard' ],
								'showDocumentSidebar' => 'false',
							],
							[
								'id'                  => 'amrlms_' . $screen_post_type . '_access_extending',
								'name'                => esc_html__( 'Extend Access', 'amrlms' ),
								'metaboxes'           => [ 'amrlms-course-access-extending' ],
								'showDocumentSidebar' => 'false',
							],
							[
								'id'                  => $screen_post_type . '-settings',
								'name'                => esc_html__( 'Settings', 'amrlms' ),
								'metaboxes'           => [
									'amrlms-courses',
									'amrlms-course-enrollment',
									'amrlms-course-access-settings',
									'amrlms-course-completion-awards',
									'amrlms-course-display-content-settings',
									'amrlms-course-navigation-settings',
									'amrlms-course-users-settings',
									'amrlms-course-grid-meta-box',
								],
								'showDocumentSidebar' => 'false',
							],
						]
					);

					if ( ( current_user_can( 'edit_groups' ) ) && ( amrlms_get_total_post_count( amrlms_get_post_type_slug( 'group' ) ) !== 0 ) ) {
						/**
						 * Filters whether to show course groups metabox or not.
						 *
						 * @since 3.1.0
						 *
						 * @param boolean $show_metabox Whether to show course groups metaboxes or not.
						 */
						if ( true === apply_filters( 'amrlms_show_metabox_course_groups', true ) ) {
							$header_data['tabs'] = array_merge(
								$header_data['tabs'],
								array(
									array(
										'id'        => 'amrlms_course_groups',
										'name'      => AmrLms_Custom_Label::get_label( 'groups' ),
										'metaboxes' => array( 'amrlms-course-groups' ),
										'showDocumentSidebar' => 'false',
									),
								)
							);
						}
					}
				} elseif ( amrlms_get_post_type_slug( 'quiz' ) === $screen_post_type ) {
					$header_data['tabs'] = array_merge(
						$header_data['tabs'],
						[
							[
								'id'                  => $screen_post_type . '-settings',
								'name'                => esc_html__( 'Settings', 'amrlms' ),
								'metaboxes'           => [
									$screen_post_type,
									'amrlms-quiz-access-settings',
									'amrlms-quiz-progress-settings',
									'amrlms-quiz-display-content-settings',
									'amrlms-quiz-results-options',
									'amrlms-quiz-admin-data-handling-settings',
									'amrlms-course-grid-meta-box',
								],
								'showDocumentSidebar' => 'false',
							],
						]
					);

					if ( ( true === amrlms_is_data_upgrade_quiz_questions_updated() ) && ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Quizzes_Builder', 'enabled' ) === 'yes' ) ) {
						$header_data['tabs'] = array_merge(
							$header_data['tabs'],
							array(
								array(
									'id'   => 'amrlms_quiz_builder',
									'name' => esc_html__( 'Builder', 'amrlms' ),
								),
							)
						);
					}

					if ( ( true !== amrlms_is_data_upgrade_quiz_questions_updated() ) || ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Quizzes_Builder', 'enabled' ) !== 'yes' ) ) {
						$pro_quiz_id = amrlms_get_setting( get_the_ID(), 'quiz_pro' );
						if ( ! empty( $pro_quiz_id ) ) {
							$header_data['tabs'] = array_merge(
								$header_data['tabs'],
								array(
									array(
										'id'         => 'amrlms_quiz_questions',
										'name'       => esc_html__( 'Questions', 'amrlms' ),
										'link'       => add_query_arg(
											array(
												'page'    => 'ldAdvQuiz',
												'module'  => 'question',
												'quiz_id' => $pro_quiz_id,
												'post_id' => absint( $_GET['post'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
											),
											admin_url( 'admin.php' )
										),
										'isExternal' => 'true',
									),
								)
							);
						}
					}
					/** This filter is documented in includes/class-al-semper-fi-module.php */
					if ( apply_filters( 'amrlms_settings_metaboxes_legacy_quiz', AMRLMS_SETTINGS_METABOXES_LEGACY_QUIZ, $screen_post_type ) ) {
						$header_data['tabs'] = array_merge(
							$header_data['tabs'],
							array(
								array(
									'id'                  => 'amrlms_quiz_advanced_aggregated',
									'name'                => esc_html__( 'Advanced Settings', 'amrlms' ),
									'metaboxes'           => array( 'amrlms_quiz_advanced_aggregated' ),
									'showDocumentSidebar' => 'false',
								),
							)
						);
					}

					$action_menu = array_merge(
						$action_menu,
						array(
							array(
								'title'      => sprintf(
									// translators: placeholders: Quiz, Questions.
									esc_html_x( 'Reprocess %1$s %2$s', 'placeholders: Quiz, Questions', 'amrlms' ),
									AmrLms_Custom_Label::get_label( 'Quiz' ),
									AmrLms_Custom_Label::get_label( 'Questions' )
								),
								'link'       => add_query_arg( 'quiz_id', $post->ID, admin_url( 'admin.php?page=amrlms_data_upgrades' ) ),
								'isExternal' => 'true',
							),
						)
					);

					if ( current_user_can( 'wpProQuiz_export' ) ) {
						$action_menu = array_merge(
							$action_menu,
							array(
								array(
									'title'      => sprintf(
										// translators: placeholder: Quiz.
										esc_html_x( 'Export %s', 'placeholder: Quiz', 'amrlms' ),
										AmrLms_Custom_Label::get_label( 'quiz' )
									),
									'link'       => add_query_arg(
										array(
											'page'    => 'ldAdvQuiz',
											'quiz_id' => $post->ID,
										),
										admin_url( 'admin.php' )
									),
									'isExternal' => 'true',
								),
							)
						);
					}

					if ( amrlms_get_setting( $post->ID, 'statisticsOn' ) ) {
						$action_menu = array_merge(
							$action_menu,
							array(
								array(
									'title'      => esc_html__( 'Statistics', 'amrlms' ),
									'link'       => add_query_arg(
										array(
											'module'     => 'statistics',
											'currentTab' => 'statistics',
										),
										$this->get_quiz_base_url()
									),
									'isExternal' => 'false',
								),
							)
						);
					}

					if ( amrlms_get_setting( $post->ID, 'toplistActivated' ) ) {
						$action_menu = array_merge(
							$action_menu,
							array(
								array(
									'title'      => esc_html__( 'Leaderboard', 'amrlms' ),
									'link'       => add_query_arg(
										array(
											'module'     => 'toplist',
											'currentTab' => 'leaderboard',
										),
										$this->get_quiz_base_url()
									),
									'isExternal' => 'false',
								),
							)
						);
					}
				} elseif ( in_array(
					$screen_post_type,
					array(
						amrlms_get_post_type_slug( 'lesson' ),
						amrlms_get_post_type_slug( 'topic' ),
						amrlms_get_post_type_slug( 'question' ),
						amrlms_get_post_type_slug( 'group' ),
						amrlms_get_post_type_slug( 'exam' ),
					),
					true
				) ) {
					/* The above code is adding the metaboxes to the post type. */
					$post_settings_metaboxes = array();

					switch ( $screen_post_type ) {
						case amrlms_get_post_type_slug( 'lesson' ):
							$post_settings_metaboxes = array_merge(
								$post_settings_metaboxes,
								array(
									$screen_post_type,
									'amrlms-lesson-display-content-settings',
									'amrlms-lesson-access-settings',
									'amrlms-course-grid-meta-box',
								)
							);
							break;

						case amrlms_get_post_type_slug( 'topic' ):
							$post_settings_metaboxes = array_merge(
								$post_settings_metaboxes,
								array(
									$screen_post_type,
									'amrlms-topic-display-content-settings',
									'amrlms-topic-access-settings',
									'amrlms-course-grid-meta-box',
								)
							);
							break;

						case amrlms_get_post_type_slug( 'question' ):
							if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Quizzes_Builder', 'shared_questions' ) !== 'yes' ) {
								$post_settings_metaboxes = array_merge(
									$post_settings_metaboxes,
									array(
										$screen_post_type,
									)
								);
							}

							if ( ! empty( $header_data['post_data']['builder_post_id'] ) ) {
								$question_pro_id = (int) get_post_meta( $header_data['post_data']['builder_post_id'], 'question_pro_id', true );
								if ( ! empty( $question_pro_id ) ) {
									$question_mapper   = new WpProQuiz_Model_QuestionMapper();
									$pro_question_edit = $question_mapper->fetch( $question_pro_id );
									if ( ( $pro_question_edit ) && is_a( $pro_question_edit, 'WpProQuiz_Model_Question' ) ) {
										$header_data['post_data']['builder_post_title'] = $pro_question_edit->getTitle();
									}
								}
							}

							break;

						case amrlms_get_post_type_slug( 'group' ):
							$post_settings_metaboxes = array_merge(
								$post_settings_metaboxes,
								array(
									$screen_post_type,
									'amrlms-group-display-content-settings',
									'amrlms-group-access-settings',
								)
							);

							$header_data['tabs'] = array_merge(
								$header_data['tabs'],
								[
									[
										'id'        => 'amrlms_' . $screen_post_type . '_access_extending',
										'name'      => esc_html__( 'Extend Access', 'amrlms' ),
										'metaboxes' => [ 'amrlms-group-access-extending' ],
										'showDocumentSidebar' => 'false',
									],
								]
							);

							/**
							 * Filters whether to show group courses metabox or not.
							 *
							 * @since 3.2.0
							 *
							 * @param boolean $show_metabox Whether to show group courses metaboxes or not.
							 */
							if ( true === apply_filters( 'amrlms_show_metabox_group_courses', true ) ) {
								$header_data['tabs'] = array_merge(
									$header_data['tabs'],
									array(
										array(
											'id'        => 'amrlms_group_courses',
											'name'      => AmrLms_Custom_Label::get_label( 'courses' ),
											'metaboxes' => array( 'amrlms_group_courses', 'amrlms_group_courses_enroll' ),
											'showDocumentSidebar' => 'false',
										),
									)
								);
							}

							/**
							 * Filters whether to show group users metabox or not.
							 *
							 * @since 3.2.0
							 *
							 * @param boolean $show_metabox Whether to show group users metaboxes or not.
							 */
							if ( true === apply_filters( 'amrlms_show_metabox_group_users', true ) ) {
								$header_data['tabs'] = array_merge(
									$header_data['tabs'],
									array(
										array(
											'id'        => 'amrlms_group_users',
											'name'      => esc_html__( 'Users', 'amrlms' ),
											'metaboxes' => array( 'amrlms_group_users', 'amrlms_group_leaders' ),
											'showDocumentSidebar' => 'false',
										),
									)
								);
							}

							break;

						case amrlms_get_post_type_slug( 'exam' ):
							$post_settings_metaboxes = array_merge(
								$post_settings_metaboxes,
								array(
									$screen_post_type,
									'amrlms-exam-display-content-settings',
								)
							);

							break;
					}

					if ( ! empty( $post_settings_metaboxes ) ) {
						$header_data['tabs'] = array_merge(
							$header_data['tabs'],
							array(
								array(
									'id'                  => $screen_post_type . '-settings',
									'name'                => esc_html__( 'Settings', 'amrlms' ),
									'metaboxes'           => $post_settings_metaboxes,
									'showDocumentSidebar' => 'false',
								),
							)
						);
					}
				}
			}

			// Reorder tabs Content, Builder, Settings, Anything else.
			if ( ( ! empty( $header_data['tabs'] ) ) && ( in_array( $pagenow, array( 'post.php', 'post-new.php' ), true ) ) ) {
				$header_data_tabs     = array();
				$header_data_tabs_ids = wp_list_pluck( $header_data['tabs'], 'id' );

				/** This filter is documented in includes/admin/class-amrlms-admin-posts-edit.php */
				$dashboard_tab_is_default = apply_filters( 'amrlms_dashboard_tab_is_default', true, $screen_post_type );

				if ( $dashboard_tab_is_default ) {
					$prioritized_tab_ids = [
						'amrlms_' . $screen_post_type . '_dashboard',
						'post-body-content',
					];
				} else {
					$prioritized_tab_ids = [
						'post-body-content',
						'amrlms_' . $screen_post_type . '_dashboard',
					];
				}

				$prioritized_tab_ids = array_merge(
					$prioritized_tab_ids,
					[
						'amrlms_course_builder',
						'amrlms_' . $screen_post_type . '_access_extending',
						$screen_post_type . '-settings',
					]
				);

				foreach ( $prioritized_tab_ids as $tab_id ) {
					$index_found = array_search( $tab_id, $header_data_tabs_ids, true );
					if ( false !== $index_found ) {
						$header_data_tabs[] = $header_data['tabs'][ $index_found ];
						unset( $header_data['tabs'][ $index_found ] );
					}
				}

				if ( ! empty( $header_data['tabs'] ) ) {
					$header_data_tabs = array_merge( $header_data_tabs, $header_data['tabs'] );
				}

				$header_data['tabs'] = $header_data_tabs;
			}

			/**
			 * Filters admin settings header buttons shown before the Actions dropdown.
			 *
			 * @since 4.17.0
			 *
			 * @param array{text: string, href?: string, target?: string, data?: array<int|string,mixed>[], class?: string}[] $buttons An array of header button arrays.
			 * @param string                                                                                                  $menu_tab_key     Menu tab key.
			 * @param string                                                                                                  $screen_post_type Screen post type slug.
			 *
			 * @return array{text: string, href?: string, target?: string, data?: array<int|string,mixed>, class?: string}[]
			 */
			$header_data['buttons'] = apply_filters( 'amrlms_header_buttons', [], $menu_tab_key, $screen_post_type );

			/**
			 * Filters admin settings header action menu.
			 *
			 * @since 3.0.0
			 *
			 * @param array  $action_menu      An array of header action menu items.
			 * @param string $menu_tab_key     Menu tab key.
			 * @param string $screen_post_type Screen post type slug.
			 * @param array  $header_tabs_data An array of header tabs data.
			 */
			$action_menu = apply_filters( 'amrlms_header_action_menu', $action_menu, $menu_tab_key, $screen_post_type, $header_data['tabs'] );
			if ( ! empty( $action_menu ) ) {
				if ( ! empty( $header_data['tabs'] ) ) {
					foreach ( $header_data['tabs'] as &$header_menu_item ) {
						$header_menu_item['actions'] = $action_menu;
					}
				}
			}

			/**
			 * Filters the list of header tabs data.
			 *
			 * @since 3.0.0
			 *
			 * @param array  $header_tabs_data An array of header tabs data.
			 * @param string $menu_tab_key     Menu tab key.
			 * @param string $screen_post_type Screen post type slug.
			 */
			$header_data['tabs'] = apply_filters( 'amrlms_header_tab_menu', $header_data['tabs'], $menu_tab_key, $screen_post_type );

			/**
			 * Filters the admin header variant.
			 * Available options are 'legacy', 'modern'.
			 *
			 * @since 4.20.0
			 *
			 * @param string $header_variant The header variant. Default is 'legacy'.
			 *
			 * @return string
			 */
			$header_data['variant'] = apply_filters( 'amrlms_header_variant', $header_data['variant'] );

			if ( 'amrlms-courses' === $screen_post_type ) {
				$header_data['posts_per_page'] = \AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Builder', 'per_page' ); // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page
			} elseif ( 'amrlms-quiz' === $screen_post_type ) {
				$header_data['posts_per_page'] = \AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Quizzes_Builder', 'per_page' ); // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page
			} else {
				$header_data['posts_per_page'] = get_option( 'posts_per_page' ); // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page
			}

			// Load the MO file translations into wp.i18n script hook.
			amrlms_load_inline_script_locale_data();

			/**
			 * Filters AmrLms menu header data.
			 *
			 * May be used to localize dynamic data to AmrLmsData global at front-end.
			 *
			 * @since 3.0.0
			 *
			 * @param array  $header_data    Menu header data.
			 * @param string $menu_tab_key   Menu tab key.
			 * @param array  $admin_tab_sets An array of admin tab sets data.
			 */
			$amrlms_data = apply_filters(
				'amrlms_header_data',
				$header_data,
				$menu_tab_key,
				$this->admin_tab_sets[ $menu_tab_key ]
			);

			if ( ! empty( $amrlms_data ) ) {
				echo '<div id="amrlms-header"></div>';

				if ( ( ! empty( $screen_post_type ) ) && ( in_array( $screen_post_type, AMRLMS_Post_Types::get_post_types(), true ) ) && ( 'edit-' . $screen_post_type === $screen->id ) ) {
					if ( amrlms_get_total_post_count( $screen_post_type ) === 0 ) {
						// If there's an onboarding page, we render it.
						if ( file_exists( AMRLMS_LMS_PLUGIN_DIR . "/includes/admin/onboarding-templates/onboarding-{$screen_post_type}.php" ) ) {
							include_once AMRLMS_LMS_PLUGIN_DIR . "/includes/admin/onboarding-templates/onboarding-{$screen_post_type}.php";
						}
					}
				}

				if ( ! isset( $amrlms_assets_loaded['styles']['amrlms-new-header-style'] ) ) {
					wp_enqueue_style(
						'amrlms-new-header-style',
						AMRLMS_LMS_PLUGIN_URL . 'assets/js/builder/dist/header' . amrlms_min_builder_asset() . '.css',
						array(),
						AMRLMS_SCRIPT_VERSION_TOKEN
					);
					wp_style_add_data( 'amrlms-new-header-style', 'rtl', 'replace' );
					$amrlms_assets_loaded['styles']['amrlms-new-header-style'] = __FUNCTION__;
				}

				$css_lesson_label     = AmrLms_Custom_Label::get_label( 'lesson' )[0];
				$css_topic_label      = AmrLms_Custom_Label::get_label( 'topic' )[0];
				$css_quiz_label       = AmrLms_Custom_Label::get_label( 'quiz' )[0];
				$css_question_label   = AmrLms_Custom_Label::get_label( 'question' )[0];
				$amrlms_custom_css = "
				.amrlms_navigation_lesson_topics_list .lesson > a:before,
				#amrlms-course-lessons h2:before {
					content: '{$css_lesson_label}';
				}
				.amrlms_navigation_lesson_topics_list .topic_item > a > span:before,
				#amrlms-course-topics h2:before {
					content: '{$css_topic_label}';
				}
				.amrlms_navigation_lesson_topics_list .quiz_list_item .lesson > a:before,
				.amrlms_navigation_lesson_topics_list .quiz-item > a > span:before,
				#amrlms-course-quizzes h2:before {
					content: '{$css_quiz_label}';
				}
				#amrlms-quiz-questions h2:before,
				.al-question-overview-widget-item:before {
					content: '{$css_question_label}';
				}
				";
				wp_add_inline_style( 'amrlms-new-header-style', $amrlms_custom_css );

				if ( ! isset( $amrlms_assets_loaded['scripts']['amrlms-new-header-script'] ) ) {
					wp_enqueue_script(
						'amrlms-new-header-script',
						AMRLMS_LMS_PLUGIN_URL . 'assets/js/builder/dist/header' . amrlms_min_builder_asset() . '.js',
						array( 'wp-i18n' ),
						AMRLMS_SCRIPT_VERSION_TOKEN,
						true
					);
					$amrlms_assets_loaded['scripts']['amrlms-new-header-script'] = __FUNCTION__;

					wp_localize_script( 'amrlms-new-header-script', 'AmrLmsData', $amrlms_data );
				}
			}
		}

		/**
		 * Get Quiz base URL
		 *
		 * @since 3.0.0
		 */
		public function get_quiz_base_url() {
			$quiz_post_id = get_the_ID();
			if ( ! $quiz_post_id ) {
				if ( ( isset( $_GET['post'] ) ) && ( ! empty( $_GET['post'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$post_id = absint( $_GET['post'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					if ( get_post_type( $post_id ) === amrlms_get_post_type_slug( 'quiz' ) ) {
						$quiz_post_id = $post_id;
					}
				} elseif ( ( isset( $_GET['post_id'] ) ) && ( ! empty( $_GET['post_id'] ) ) ) {
					// phpcs:ignore WordPress.Security.NonceVerification.Recommended
						$post_id = absint( $_GET['post_id'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					if ( get_post_type( $post_id ) === amrlms_get_post_type_slug( 'quiz' ) ) {
						$header_data['post_data']['builder_post_id'] = $post_id;
					}
				}
			}

			$quiz_id = 0;
			if ( ! empty( $quiz_post_id ) ) {
				$quiz_id = amrlms_get_setting( $quiz_post_id, 'quiz_pro' );
			}

			$url_params = array(
				'page'    => 'ldAdvQuiz',
				'id'      => $quiz_id,
				'post_id' => $quiz_post_id,
				'post'    => $quiz_post_id,
			);

			return add_query_arg( $url_params, admin_url( 'admin.php' ) );
		}
		// End of methods.
	}
}

$al_admin_menus_tabs = AmrLms_Admin_Menus_Tabs::get_instance(); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

/**
 * Add admin tab item interface function
 *
 * @since 2.4.0
 *
 * @param string  $menu_slug     Menu slug.
 * @param array   $menu_item     Menu item. See WP $submenu global.
 * @param integer $menu_priority Tab priority.
 */
function amrlms_add_admin_tab_item( $menu_slug, $menu_item, $menu_priority ) {
	AmrLms_Admin_Menus_Tabs::get_instance()->add_admin_tab_item( $menu_slug, $menu_item, $menu_priority );
}
