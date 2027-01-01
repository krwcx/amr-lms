<?php
/**
 * AmrLms Quiz Essays (amrlms-essays) Posts Listing.
 *
 * @since 3.2.3
 * @package AmrLms\Essay\Listing
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Admin_Posts_Listing' ) ) && ( ! class_exists( 'AmrLms_Admin_Essays_Listing' ) ) ) {

	/**
	 * Class AmrLms Quiz Essays (amrlms-essays) Posts Listing.
	 *
	 * @since 3.2.3
	 * @uses AmrLms_Admin_Posts_Listing
	 */
	class AmrLms_Admin_Essays_Listing extends AmrLms_Admin_Posts_Listing {
		const VIEW_AJAX_ACTION = 'amrlms_essay_load_modal_content';

		/**
		 * Public constructor for class
		 *
		 * @since 3.2.3
		 */
		public function __construct() {
			$this->post_type = amrlms_get_post_type_slug( 'essay' );

			parent::__construct();
		}

		/**
		 * Called via the WordPress init action hook.
		 *
		 * @since 3.2.3
		 */
		public function listing_init() {
			if ( $this->listing_init_done ) {
				return;
			}

			$this->selectors = array(
				'author'      => array(
					'type'                     => 'user',
					'show_all_value'           => '',
					'show_all_label'           => esc_html__( 'All Authors', 'amrlms' ),
					'selector_filter_function' => array( $this, 'selector_filter_for_author' ),
					'selector_value_function'  => array( $this, 'selector_value_for_author' ),
					'selector_filters'         => array( 'group_id' ),
				),
				'group_id'    => array(
					'type'                     => 'post_type',
					'post_type'                => amrlms_get_post_type_slug( 'group' ),
					'show_all_value'           => '',
					'show_all_label'           => sprintf(
						// translators: placeholder: Groups.
						esc_html_x( 'All %s', 'placeholder: Groups', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'groups' )
					),
					'listing_query_function'   => array( $this, 'listing_filter_by_group' ),
					'selector_filter_function' => array( $this, 'selector_filter_for_group' ),
					'selector_value_function'  => array( $this, 'selector_value_for_group' ),
				),
				'course_id'   => array(
					'type'                     => 'post_type',
					'post_type'                => amrlms_get_post_type_slug( 'course' ),
					'show_all_value'           => '',
					'show_all_label'           => sprintf(
						// translators: placeholder: Courses.
						esc_html_x( 'All %s', 'placeholder: Courses', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'courses' )
					),
					'listing_query_function'   => array( $this, 'listing_filter_by_course' ),
					'selector_filter_function' => array( $this, 'selector_filter_for_course' ),
					'selector_value_function'  => array( $this, 'selector_value_for_course' ),
					'selector_filters'         => array( 'group_id' ),
				),
				'lesson_id'   => array(
					'type'                     => 'post_type',
					'post_type'                => amrlms_get_post_type_slug( 'lesson' ),
					'show_all_value'           => '',
					'show_all_label'           => sprintf(
						// translators: placeholder: Lessons.
						esc_html_x( 'All %s', 'placeholder: Lessons', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'lessons' )
					),
					'listing_query_function'   => array( $this, 'listing_filter_by_lesson' ),
					'selector_filter_function' => array( $this, 'selector_filter_for_lesson' ),
					'selector_value_function'  => array( $this, 'selector_value_integer' ),
					'selector_filters'         => array( 'course_id' ),
				),
				'topic_id'    => array(
					'type'                     => 'post_type',
					'post_type'                => amrlms_get_post_type_slug( 'topic' ),
					'show_all_value'           => '',
					'show_all_label'           => sprintf(
						// translators: placeholder: Topics.
						esc_html_x( 'All %s', 'placeholder: Topics', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'topics' )
					),
					'listing_query_function'   => array( $this, 'listing_filter_by_topic' ),
					'selector_filter_function' => array( $this, 'selector_filter_for_topic' ),
					'selector_value_function'  => array( $this, 'selector_value_integer' ),
					'selector_filters'         => array( 'course_id', 'lesson_id' ),
				),
				'quiz_id'     => array(
					'type'                     => 'post_type',
					'post_type'                => amrlms_get_post_type_slug( 'quiz' ),
					'show_all_value'           => '',
					'show_all_label'           => sprintf(
						// translators: placeholder: Quizzes.
						esc_html_x( 'All %s', 'placeholder: Quizzes', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'quizzes' )
					),
					'listing_query_function'   => array( $this, 'filter_by_essay_quiz' ),
					'selector_filter_function' => array( $this, 'selector_filter_for_essay_quiz' ),
					'selector_value_function'  => array( $this, 'selector_value_integer' ),
					'selector_filters'         => array( 'course_id', 'lesson_id', 'topic_id' ),
				),
				'question_id' => array(
					'type'                     => 'post_type',
					'post_type'                => amrlms_get_post_type_slug( 'question' ),
					'show_all_value'           => '',
					'show_all_label'           => sprintf(
						// translators: placeholder: Questions.
						esc_html_x( 'All %s', 'placeholder: Questions', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'questions' )
					),
					'display'                  => array( $this, 'show_essay_question_selector' ),
					'listing_query_function'   => array( $this, 'filter_by_essay_question' ),
					'selector_filter_function' => array( $this, 'selector_filter_for_essay_question' ),
					'selector_value_function'  => array( $this, 'selector_value_integer' ),
					'selector_filters'         => array( 'quiz_id' ),
				),
			);

			$this->columns = array(
				'title'           => array(
					'label' => sprintf(
						// translators: placeholder: Essay Question Title.
						esc_html_x( 'Essay %s Title', 'placeholder: Essay Question Title', 'amrlms' ),
						amrlms_get_custom_label( 'question' )
					),
				),
				'author'          => array(
					'label' => esc_html__( 'Submitted By', 'amrlms' ),
				),
				'approval_status' => array(
					'label'   => esc_html__( 'Status / Points', 'amrlms' ),
					'after'   => 'author',
					'display' => array( $this, 'show_column_approval_status' ),
				),
				'quiz'            => array(
					'label'   => sprintf(
						// translators: Assigned Quiz Label.
						esc_html_x( 'Assigned %s', 'Assigned Quiz Label', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'quiz' )
					),
					'after'   => 'approval_status',
					'display' => array( $this, 'show_column_essay_quiz' ),
				),
				'question'        => array(
					'label'   => sprintf(
						// translators: Assigned Question Label.
						esc_html_x( 'Assigned %s', 'Assigned Question Label', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'question' )
					),
					'after'   => 'quiz',
					'display' => array( $this, 'show_column_essay_question' ),
				),
				'course'          => array(
					'label'    => sprintf(
						// translators: Assigned Course Label.
						esc_html_x( 'Assigned %s', 'Assigned Course Label', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' )
					),
					'after'    => 'question',
					'display'  => array( $this, 'show_column_essay_course' ),
					'required' => false,
				),
				'lesson_topic'    => array(
					'label'   => sprintf(
						// translators: Placeholders: Lesson, Topic.
						esc_html_x( 'Assigned %1$s / %2$s', 'Placeholders: Lesson, Topic', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'lesson' ),
						AmrLms_Custom_Label::get_label( 'topic' )
					),
					'after'   => 'course',
					'display' => array( $this, 'show_column_step_lesson_or_topic' ),
				),
			);

			parent::listing_init();

			$this->listing_init_done = true;

			add_filter(
				'amrlms_listing_selector_user_selector_query_args',
				array( $this, 'amrlms_listing_selector_user_query_args_essays' ),
				30,
				2
			);
		}

		/**
		 * Call via the WordPress load sequence for admin pages.
		 *
		 * @since 3.2.3
		 */
		public function on_load_listing() {
			if ( $this->post_type_check() ) {

				parent::on_load_listing();

				add_action( 'admin_footer', array( $this, 'essay_bulk_actions' ), 30 );
				add_filter( 'amrlms_admin_settings_data', array( $this, 'add_amrlms_admin_settings_data' ) );
				add_filter( 'post_row_actions', array( $this, 'add_inline_actions' ), 30, 2 );
				add_filter( 'amrlms_listing_table_query_vars_filter', array( $this, 'listing_table_query_vars_filter_essays' ), 30, 3 );
				add_filter( 'default_hidden_columns', array( $this, 'hide_not_needed_columns_by_default' ) );
				add_action( 'admin_footer', array( $this, 'add_view_modal' ) );

				$this->essay_bulk_actions_approve();
			}
		}

		/**
		 * Listing table query vars
		 *
		 * @since 3.2.3
		 *
		 * @param array  $q_vars    Array of query vars.
		 * @param string $post_type Post Type being displayed.
		 * @param array  $query     Main Query.
		 */
		public function listing_table_query_vars_filter_essays( $q_vars, $post_type, $query ) {
			if ( $post_type === $this->post_type ) {

				// If we are viewing the "All" items then exclude the "draft" items.
				if ( ( ! isset( $_GET['post_status'] ) ) && ( ! isset( $_GET['author'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$q_vars['post_status'] = array( 'graded', 'not_graded' );
				}

				$author_selector = $this->get_selector( 'author' );
				$group_selector  = $this->get_selector( 'group_id' );
				if ( ( isset( $author_selector['selected'] ) ) && ( ! empty( $author_selector['selected'] ) ) ) {
					if ( amrlms_is_admin_user() ) {
						$q_vars['author__in'] = array( $author_selector['selected'] );
					} elseif ( ( amrlms_is_group_leader_user( get_current_user_id() ) ) && ( 'advanced' !== amrlms_get_group_leader_manage_users() ) ) {
						if ( amrlms_is_group_leader_of_user( get_current_user_id(), $author_selector['selected'] ) ) {
							$q_vars['author__in'] = array( $author_selector['selected'] );
						} else {
							$q_vars['author__in'] = array( 0 );
						}
					} else {
						$q_vars['author__in'] = array( get_current_user_id() );
					}
				} elseif ( ( isset( $group_selector['selected'] ) ) && ( ! empty( $group_selector['selected'] ) ) ) {
					$user_ids = amrlms_get_groups_user_ids( absint( $group_selector['selected'] ) );
					if ( ! empty( $user_ids ) ) {
						if ( ! empty( $q_vars['author__in'] ) ) {
							$user_ids_intersect = array_intersect( $q_vars['author__in'], $user_ids );
							if ( ! empty( $user_ids_intersect ) ) {
								$q_vars['author__in'] = $user_ids_intersect;
							} else {
								$q_vars['author__in'] = array( 0 );
							}
						} else {
							$q_vars['author__in'] = $user_ids;
						}
					} else {
						$q_vars['author__in'] = array( 0 );
					}
				} else {
					if ( ! amrlms_is_admin_user() ) {
						if ( ( amrlms_is_group_leader_user( get_current_user_id() ) ) && ( 'advanced' !== amrlms_get_group_leader_manage_users() ) ) {
							$gl_user_ids = amrlms_get_groups_administrators_users( get_current_user_id() );
							if ( ! empty( $gl_user_ids ) ) {
								$q_vars['author__in'] = $gl_user_ids;
							} else {
								$q_vars['author__in'] = array( 0 );
							}
						} else {
							$q_vars['author__in'] = get_current_user_id();
						}
					}
				}
			}

			return $q_vars;
		}

		/**
		 * Listing user selector filter
		 *
		 * @since 3.2.3
		 *
		 * @param array  $q_vars    Array of query vars.
		 * @param string $post_type Post Type being displayed.
		 */
		public function amrlms_listing_selector_user_query_args_essays( $q_vars, $post_type ) {
			if ( $post_type === $this->post_type ) {
				$group_selector = $this->get_selector( 'group_id' );
				if ( ( isset( $group_selector['selected'] ) ) && ( ! empty( $group_selector['selected'] ) ) ) {
					$user_ids = amrlms_get_groups_user_ids( absint( $group_selector['selected'] ) );
					if ( ! empty( $user_ids ) ) {
						if ( ! empty( $q_vars['include'] ) ) {
							$user_ids_intersect = array_intersect( $q_vars['include'], $user_ids );
							if ( ! empty( $user_ids_intersect ) ) {
								$q_vars['include'] = $user_ids_intersect;
							} else {
								$q_vars['include'] = array( 0 );
							}
						} else {
							$q_vars['include'] = $user_ids;
						}
					} else {
						$q_vars['include'] = array( 0 );
					}
				}
			}

			return $q_vars;
		}

		/**
		 * Filter the main query listing by the course_id
		 *
		 * @since 3.2.3.4
		 *
		 * @param  object $q_vars   Query vars used for the table listing.
		 * @param  array  $selector Array of attributes used to display the filter selector.
		 *
		 * @return object $q_vars.
		 */
		protected function listing_filter_by_course( $q_vars, $selector = array() ) {
			if ( ( isset( $selector['selected'] ) ) && ( ! empty( $selector['selected'] ) ) ) {
				if ( ( amrlms_is_group_leader_user( get_current_user_id() ) ) && ( 'advanced' !== amrlms_get_group_leader_manage_users() ) ) {
					$gl_course_ids = amrlms_get_groups_administrators_courses( get_current_user_id() );
					$gl_course_ids = array_map( 'absint', $gl_course_ids );
					if ( ! in_array( $selector['selected'], $gl_course_ids, true ) ) {
						$selector['selected'] = 0;
					}
				}

				if ( ! empty( $selector['selected'] ) ) {

					if ( ! isset( $q_vars['meta_query'] ) ) {
						$q_vars['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					}

					$q_vars['meta_query'][] = array(
						'key'   => 'course_id',
						'value' => absint( $selector['selected'] ),
					);
				}
			} elseif ( ( amrlms_is_group_leader_user( get_current_user_id() ) ) && ( 'advanced' !== amrlms_get_group_leader_manage_users() ) ) {
				$gl_course_ids = amrlms_get_groups_administrators_courses( get_current_user_id() );
				$gl_course_ids = array_map( 'absint', $gl_course_ids );
				if ( ! isset( $q_vars['meta_query'] ) ) {
					$q_vars['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				}

				if ( ! empty( $gl_course_ids ) ) {
					$q_vars['meta_query'][] = array(
						'key'     => 'course_id',
						'compare' => 'IN',
						'value'   => $gl_course_ids,
					);
				} else {
					$q_vars['meta_query'][] = array(
						'key'     => 'course_id',
						'compare' => 'IN',
						'value'   => array( 0 ),
					);
				}
			}

			return $q_vars;
		}

		/**
		 * Filter the main query listing by the lesson_id
		 *
		 * @since 3.2.3.4
		 *
		 * @param  object $q_vars   Query vars used for the table listing.
		 * @param  array  $selector Array of attributes used to display the filter selector.
		 *
		 * @return object $q_vars.
		 */
		protected function listing_filter_by_lesson( $q_vars, $selector = array() ) {
			if ( ( isset( $selector['selected'] ) ) && ( ! empty( $selector['selected'] ) ) ) {
				if ( ( isset( $selector['show_empty_value'] ) ) && ( $selector['show_empty_value'] === $selector['selected'] ) ) {
					if ( ! isset( $q_vars['meta_query'] ) ) {
						$q_vars['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					}
					$q_vars['meta_query'][] = array(
						'relation' => 'OR',
						array(
							'key'     => 'lesson_id',
							'compare' => 'NOT EXISTS',
						),
						array(
							'key'     => 'lesson_id',
							'value'   => '0',
							'compare' => '=',
						),
					);
				} else {
					if ( ! isset( $q_vars['meta_query'] ) ) {
						$q_vars['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					}

					$lesson_ids = array( absint( $selector['selected'] ) );
					$course_id  = (int) $this->get_selector( 'course_id', 'selected' );
					if ( ! empty( $course_id ) ) {
						$topics = amrlms_get_topic_list( $selector['selected'], $course_id );
						if ( ! empty( $topics ) ) {
							$lesson_ids = array_merge( $lesson_ids, wp_list_pluck( $topics, 'ID' ) );
						}
					}

					$q_vars['meta_query'][] = array(
						'key'     => 'lesson_id',
						'compare' => 'IN',
						'value'   => $lesson_ids,
					);
				}
			}

			return $q_vars;
		}

		/**
		 * Filter the main query listing by the topic_id
		 *
		 * @since 3.2.3.4
		 *
		 * @param  object $q_vars   Query vars used for the table listing.
		 * @param  array  $selector Array of attributes used to display the filter selector.
		 *
		 * @return object $q_vars.
		 */
		protected function listing_filter_by_topic( $q_vars, $selector = array() ) {
			if ( ( isset( $selector['selected'] ) ) && ( ! empty( $selector['selected'] ) ) ) {
				if ( 'yes' === AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Builder', 'shared_steps' ) ) {
					$steps_ids = amrlms_course_get_steps_by_type( $selector['selected'], $this->post_type );
					if ( ! empty( $steps_ids ) ) {
						$q_vars['post__in'] = $steps_ids;
						$q_vars['orderby']  = 'post__in';
					}
				} else {

					if ( ! isset( $q_vars['meta_query'] ) ) {
						$q_vars['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					} else {
						$lesson_item_found = false;
						foreach ( $q_vars['meta_query'] as $meta_idx => &$meta_item ) {
							if ( ( isset( $meta_item['key'] ) ) && ( 'lesson_id' === $meta_item['key'] ) ) {
								$lesson_item_found  = true;
								$meta_item['value'] = absint( $selector['selected'] );
								break;
							}
						}
						if ( ! $lesson_item_found ) {
							$q_vars['meta_query'][] = array(
								'key'   => 'lesson_id',
								'value' => absint( $selector['selected'] ),
							);
						}
					}
				}
			}

			return $q_vars;
		}

		/**
		 * Adds 'Approve' option next to certain selects on the Essay edit screen in the admin.
		 *
		 * Fires on `admin_footer` hook.
		 *
		 * @since 3.2.3
		 *
		 * @todo  check if needed, jQuery selector seems incorrect
		 */
		public function essay_bulk_actions() {
			global $post;

			if ( ( ! empty( $post->post_type ) ) && ( amrlms_get_post_type_slug( 'essay' ) === $post->post_type ) ) {
				$approve_text = esc_html__( 'Approve', 'amrlms' );
				?>
					<script type="text/javascript">
						jQuery( function() {
							jQuery('<option>').val('approve_essay').text('<?php echo esc_attr( $approve_text ); ?>').appendTo("select[name='action']");
							jQuery('<option>').val('approve_essay').text('<?php echo esc_attr( $approve_text ); ?>').appendTo("select[name='action2']");
						});

						<?php
							// Hide the post status select on the Quick Edit panel.
						?>
						jQuery( 'table.wp-list-table' ).on( 'click', 'button.editinline', function( e ) {
							e.preventDefault();
							var select_post_status = jQuery('.inline-edit-row').find('select[name="_status"]');
							if ( typeof select_post_status !== 'undefined' ) {
								var select_parent_el = select_post_status.parents('.inline-edit-group');
								if ( typeof select_parent_el !== 'undefined' ) {
									select_parent_el.hide();
								}
							}
						});

					</script>
				<?php
			}
		}

		/**
		 * Add a download label to the script.
		 *
		 * @param array $script_data Existing script data.
		 *
		 * @return array
		 */
		public function add_amrlms_admin_settings_data( array $script_data ): array {
			$script_data['labels']['download'] = esc_html__( 'Download', 'amrlms' );

			return $script_data;
		}

		/**
		 * Adds inline actions to Essay on post listing hover in the admin.
		 *
		 * Fires on `post_row_actions` hook.
		 *
		 * @since 3.2.3
		 *
		 * @param array   $row_actions An array of post actions.
		 * @param WP_Post $post The `WP_Post` object.
		 *
		 * @return array $row_actions An array of post actions.
		 */
		public function add_inline_actions( array $row_actions, WP_Post $post ): array {
			$row_actions = parent::post_row_actions( $row_actions, $post );

			$file_path = get_post_meta( $post->ID, 'upload', true );

			$file_is_image = in_array(
				strtolower( pathinfo( $file_path, PATHINFO_EXTENSION ) ),
				array( 'jpg', 'jpeg', 'png', 'gif' ),
				true
			);

			// Quick view.

			if ( empty( $file_path ) || $file_is_image ) {
				$view_label = __( 'Quick View', 'amrlms' );
				$view_url   = admin_url(
					sprintf(
						'admin-ajax.php?action=%s&post=%d&al-listing-nonce=%s',
						self::VIEW_AJAX_ACTION,
						$post->ID,
						$this->listing_nonce
					)
				);

				$row_actions['quick_view'] = sprintf(
					'<a class="view-amrlms-essay" href="%s" aria-label="%s">%s</a>',
					esc_url( $view_url ),
					esc_attr( $view_label ),
					esc_html( $view_label )
				);
			}

			// Download.

			$file_url = amrlms_quiz_essay_get_download_url( $post->ID );

			if ( ! empty( $file_url ) ) {
				$row_actions['download'] = sprintf(
					'<a download href="%s" target="_blank">%s</a>',
					esc_url( $file_url ),
					esc_html__( 'Download', 'amrlms' )
				);
			}

			return $row_actions;
		}

		/**
		 * Handles the approval of the essay in bulk.
		 *
		 * Fires on `load-edit.php` hook.
		 *
		 * @since 3.2.3
		 */
		protected function essay_bulk_actions_approve() {
			if ( ( ! isset( $_REQUEST['al-listing-nonce'] ) ) || ( empty( $_REQUEST['al-listing-nonce'] ) ) || ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['al-listing-nonce'] ) ), get_called_class() ) ) ) {
				return;
			}

			if ( ( ! isset( $_REQUEST['post'] ) ) || ( empty( $_REQUEST['post'] ) ) || ( ! is_array( $_REQUEST['post'] ) ) ) {
				return;
			}

			if ( ( ! isset( $_REQUEST['post_type'] ) ) || ( amrlms_get_post_type_slug( 'essay' ) !== $_REQUEST['post_type'] ) ) {
				return;
			}

			$action = '';
			if ( isset( $_REQUEST['action'] ) && -1 != $_REQUEST['action'] ) {
				$action = sanitize_text_field( wp_unslash( $_REQUEST['action'] ) );

			} elseif ( isset( $_REQUEST['action2'] ) && -1 != $_REQUEST['action2'] ) {
				$action = sanitize_text_field( wp_unslash( $_REQUEST['action2'] ) );

			} elseif ( ( isset( $_REQUEST['al_action'] ) ) && ( 'approve_essay' === $_REQUEST['al_action'] ) ) {
				$action = 'approve_essay';
			}

			if ( 'approve_essay' === $action ) {

				if ( ( isset( $_REQUEST['post'] ) ) && ( ! empty( $_REQUEST['post'] ) ) ) { // @phpstan-ignore-line

					if ( ! is_array( $_REQUEST['post'] ) ) {
						$essays = array( $_REQUEST['post'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
					} else {
						$essays = $_REQUEST['post']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
					}

					foreach ( $essays as $essay_id ) {

						if ( ( ! isset( $_REQUEST['essay_points'][ $essay_id ] ) ) || ( '' === $_REQUEST['essay_points'][ $essay_id ] ) ) {
							continue;
						}

						// get the new assigned points.
						$submitted_essay['points_awarded'] = intval( $_REQUEST['essay_points'][ $essay_id ] );

						$essay_post = get_post( $essay_id );
						if ( ( ! empty( $essay_post ) ) && ( $essay_post instanceof WP_Post ) && ( amrlms_get_post_type_slug( 'essay' ) === $essay_post->post_type ) ) {

							if ( 'graded' !== $essay_post->post_status ) {
								$quiz_score_difference = 1;
							} else {
								$quiz_score_difference = 0;
							}

							// First we update the essay post with the new post_status.
							$essay_post->post_status = 'graded';
							wp_update_post( $essay_post );

							$user_id     = $essay_post->post_author;
							$quiz_id     = get_post_meta( $essay_post->ID, 'quiz_id', true );
							$question_id = get_post_meta( $essay_post->ID, 'question_id', true );

							// Stole the following section ot code from amrlms_save_essay_status_metabox_data().
							$submitted_essay_data = amrlms_get_submitted_essay_data( $quiz_id, $question_id, $essay_post );

							if ( isset( $submitted_essay_data['points_awarded'] ) ) {
								$original_points_awarded = $submitted_essay_data['points_awarded'];
							} else {
								$original_points_awarded = 0;
							}
							$original_points_awarded = amrlms_format_course_points( $original_points_awarded );

							$submitted_essay_data['status'] = 'graded';

							// get the new assigned points.
							$submitted_essay_data['points_awarded'] = amrlms_format_course_points(
								sanitize_text_field(
									wp_unslash( $_REQUEST['essay_points'][ $essay_id ] )
								)
							);

							/**
							 * Filter essay status data
							 *
							 * @since 2.5.0
							 *
							 * @param array $submitted_essay_data Essay data.
							 */
							$submitted_essay_data = apply_filters( 'amrlms_essay_status_data', $submitted_essay_data );
							amrlms_update_submitted_essay_data( $quiz_id, $question_id, $essay_post, $submitted_essay_data );

							if ( ! is_null( $submitted_essay_data['points_awarded'] ) ) {
								if ( $submitted_essay_data['points_awarded'] > $original_points_awarded ) {
									$points_awarded_difference = $submitted_essay_data['points_awarded'] - $original_points_awarded;
								} else {
									$points_awarded_difference = ( $original_points_awarded - $submitted_essay_data['points_awarded'] ) * -1;
								}

								$updated_scoring_data = array(
									'updated_question_score' => $submitted_essay_data['points_awarded'],
									'points_awarded_difference' => $points_awarded_difference,
									'score_difference' => $quiz_score_difference,
								);

								/**
								 * Filter updated scoring data
								 *
								 * @since 2.2.0
								 *
								 * @param array $updated_scoring_data Essay scoring data
								 */
								$updated_scoring = apply_filters( 'amrlms_updated_essay_scoring', $updated_scoring_data );
								amrlms_update_quiz_data( $quiz_id, $question_id, $updated_scoring_data, $essay_post );

								/**
								 * Perform action after all the quiz data is updated
								 *
								 * @since 2.2.0
								 *
								 * @param integer $quiz_id              Quiz Post ID
								 * @param integer $question_id          Question Post ID
								 * @param array   $updated_scoring_data Essay updated scoring data
								 * @param object  $essay_post           Essay WP_Post object
								 */
								do_action( 'amrlms_essay_all_quiz_data_updated', $quiz_id, $question_id, $updated_scoring_data, $essay_post );
							}
						}
					}
				}
			}
		}

		/**
		 * Show the Essay Approval Status.
		 *
		 * @since 3.2.3
		 *
		 * @param int $post_id Essay Post ID.
		 */
		protected function show_column_approval_status( $post_id = 0 ) {
			$post_id = absint( $post_id );
			if ( ! empty( $post_id ) ) {
				$essay              = get_post( $post_id );
				$post_status_object = get_post_status_object( $essay->post_status );
				if ( ( ! empty( $post_status_object ) ) && ( is_object( $post_status_object ) ) && ( property_exists( $post_status_object, 'label' ) ) ) {
					echo '<div class="al-approval-status">' . sprintf(
						// translators: placeholder: Status.
						esc_html_x( 'Status: %s', 'placeholder: Status', 'amrlms' ),
						esc_html( $post_status_object->label )
					) . '</div>';
				}

				$quiz_id     = get_post_meta( $post_id, 'quiz_id', true );
				$question_id = get_post_meta( $post_id, 'question_id', true );

				if ( ! empty( $quiz_id ) ) {
					$question_mapper = new WpProQuiz_Model_QuestionMapper();
					$question        = $question_mapper->fetchById( intval( $question_id ), null );
					if ( $question instanceof WpProQuiz_Model_Question ) {

						$submitted_essay_data = amrlms_get_submitted_essay_data( $quiz_id, $question_id, $essay );

						echo '<div class="al-approval-points">';

						$current_points = is_array( $submitted_essay_data )
							? amrlms_format_course_points( $submitted_essay_data['points_awarded'] ?? 0 )
							: 0;
						$max_points     = amrlms_format_course_points( $question->getPoints() );

						if ( 'not_graded' === $essay->post_status ) {
							$points_label = '<label class="amrlms-listing-row-fieal-label" for="essay_points_' . absint( $post_id ) . '">' . esc_html__( 'Points', 'amrlms' ) . '</label>';

							$points_input = '<input id="essay_points_' . absint( $post_id ) . '" class="small-text amrlms-award-points" type="number" value="' . esc_attr( (string) $current_points ) . '" min="0" step="any" name="essay_points[' . absint( $post_id ) . ']" />';

							echo sprintf(
								// translators: placeholders: Points label, points input, maximum points.
								esc_html_x( '%1$s: %2$s / %3$0.2f', 'placeholders: Points label, points input, maximum points', 'amrlms' ),
								$points_label, //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								$points_input, //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								$max_points //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							);
						} else {
							$points_field = '<span class="amrlms-listing-row-fieal-label">' . esc_html__( 'Points', 'amrlms' ) . '</span>';
							echo sprintf(
								// translators: placeholders: Points label, current points, maximum points.
								esc_html_x( '%1$s: %2$0.2f / %3$0.2f', 'placeholders: Points label, points input, maximum points', 'amrlms' ),
								$points_field, //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								$current_points, //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								$max_points //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							);
						}
						echo '</div>';
					}
				}

				if ( 'not_graded' === $essay->post_status ) {
					?>
					<div class="al-approval-action">
					<button id="essay_approve_<?php echo absint( $post_id ); ?>" class="small essay_approve_single"><?php esc_html_e( 'approve', 'amrlms' ); ?></button>
					</div>
					<?php
				}
			}
		}

		/**
		 * Show Course column for Essay.
		 *
		 * @since 3.2.3
		 *
		 * @param int $post_id The Essay post ID shown.
		 */
		protected function show_column_essay_course( $post_id = 0 ) {
			if ( ! empty( $post_id ) ) {
				$course_id = get_post_meta( $post_id, 'course_id', true );
				if ( ! empty( $course_id ) ) {
					$row_actions = array();

					$filter_url = add_query_arg( 'course_id', $course_id, $this->get_clean_filter_url() );
					echo '<a href="' . esc_url( $filter_url ) . '">' . wp_kses_post( get_the_title( $course_id ) ) . '</a>';
					$row_actions['al-post-filter'] = '<a href="' . esc_url( $filter_url ) . '">' . esc_html__( 'filter', 'amrlms' ) . '</a>';

					if ( current_user_can( 'edit_post', $course_id ) ) {
						$row_actions['al-post-edit'] = '<a href="' . esc_url( get_edit_post_link( $course_id ) ) . '">' . esc_html__( 'edit', 'amrlms' ) . '</a>';
					}
					if ( is_post_type_viewable( get_post_type( $course_id ) ) ) {
						$row_actions['al-post-view'] = '<a href="' . esc_url( get_permalink( $course_id ) ) . '">' . esc_html__( 'view', 'amrlms' ) . '</a>';
					}
					echo wp_kses_post( $this->list_table_row_actions( $row_actions ) );
				}
			}
		}

		/**
		 * Show Lesson column for Essay.
		 *
		 * @since 3.2.3
		 *
		 * @param int $post_id The Essay post ID shown.
		 */
		protected function show_column_essay_lesson( $post_id = 0 ) {
			$post_id = absint( $post_id );
			if ( ! empty( $post_id ) ) {
				$lesson_id = get_post_meta( $post_id, 'lesson_id', true );
				if ( ! empty( $lesson_id ) ) {
					$row_actions = array();

					$filter_url = add_query_arg( 'lesson_id', $lesson_id, $this->get_clean_filter_url() );
					echo '<a href="' . esc_url( $filter_url ) . '">' . wp_kses_post( get_the_title( $lesson_id ) ) . '</a>';
					$row_actions['al-post-filter'] = '<a href="' . esc_url( $filter_url ) . '">' . esc_html__( 'filter', 'amrlms' ) . '</a>';

					$course_id = get_post_meta( $post_id, 'course_id', true );
					if ( current_user_can( 'edit_post', $lesson_id ) ) {
						$edit_url = get_edit_post_link( $lesson_id );

						if ( ! empty( $course_id ) ) {
							$edit_url = add_query_arg( 'course_id', $course_id, $edit_url );
						}
						$row_actions['al-post-edit'] = '<a href="' . esc_url( $edit_url ) . '">' . esc_html__( 'edit', 'amrlms' ) . '</a>';
					}

					if ( is_post_type_viewable( get_post_type( $lesson_id ) ) ) {
						if ( ! empty( $course_id ) ) {
							$view_url = amrlms_get_step_permalink( $lesson_id, $course_id );
						} else {
							$view_url = get_permalink( $lesson_id );
						}
						$row_actions['al-post-view'] = '<a href="' . esc_url( $view_url ) . '">' . esc_html__( 'view', 'amrlms' ) . '</a>';
					}
					echo wp_kses_post( $this->list_table_row_actions( $row_actions ) );
				}
			}
		}

		/**
		 * Show Quiz column for Essay.
		 *
		 * @since 3.2.3
		 *
		 * @param int $post_id The Essay post ID shown.
		 */
		protected function show_column_essay_quiz( $post_id = 0 ) {
			$post_id = absint( $post_id );
			if ( ! empty( $post_id ) ) {
				$quiz_post_id = get_post_meta( $post_id, 'quiz_post_id', true );
				$quiz_post_id = absint( $quiz_post_id );
				if ( empty( $quiz_post_id ) ) {
					$user_quiz = amrlms_get_user_quiz_entry_for_essay( $post_id );
					if ( ( isset( $user_quiz['quiz'] ) ) && ( ! empty( $user_quiz['quiz'] ) ) ) {
						$quiz_post_id = absint( $user_quiz['quiz'] );
						update_post_meta( $post_id, 'quiz_post_id', $quiz_post_id );
					}
				}

				if ( ! empty( $quiz_post_id ) ) {
					$quiz_post = get_post( $quiz_post_id );
					if ( ( $quiz_post ) && ( is_a( $quiz_post, 'WP_Post' ) ) ) {
						$quiz_title = amrlms_format_step_post_title_with_status_label( $quiz_post );

						$filter_url = add_query_arg( 'quiz_id', $quiz_post_id, $this->get_clean_filter_url() );

						echo '<a href="' . esc_url( $filter_url ) . '" aria-label="' . esc_attr( $this->get_aria_label_for_post( $quiz_post_id, 'filter' ) ) . '">' . wp_kses_post( $quiz_title ) . '</a>';
						$row_actions['al-post-filter'] = '<a href="' . esc_url( $filter_url ) . '" aria-label="' . esc_attr( $this->get_aria_label_for_post( $quiz_post_id, 'filter' ) ) . '">' . esc_html__( 'filter', 'amrlms' ) . '</a>';

						$course_id = get_post_meta( $post_id, 'course_id', true );
						if ( current_user_can( 'edit_post', $quiz_post_id ) ) {
							$edit_url = get_edit_post_link( $quiz_post_id );

							if ( ! empty( $course_id ) ) {
								$edit_url = add_query_arg( 'course_id', $course_id, $edit_url );
							}

							$row_actions['al-post-edit'] = '<a href="' . esc_url( $edit_url ) . '" aria-label="' . esc_attr( $this->get_aria_label_for_post( $quiz_post_id, 'edit' ) ) . '">' . esc_html__( 'edit', 'amrlms' ) . '</a>';
						}

						if ( is_post_type_viewable( get_post_type( $quiz_post_id ) ) ) {
							if ( ! empty( $course_id ) ) {
								$view_url = amrlms_get_step_permalink( $quiz_post_id, $course_id );
							} else {
								$view_url = get_permalink( $quiz_post_id );
							}

							$row_actions['al-post-view'] = '<a href="' . esc_url( $view_url ) . '" aria-label="' . esc_attr( $this->get_aria_label_for_post( $quiz_post_id, 'view' ) ) . '">' . esc_html__( 'view', 'amrlms' ) . '</a>';
						}
						echo wp_kses_post( $this->list_table_row_actions( $row_actions ) );
					}
				}
			}
		}

		/**
		 * Show Quiz column for Essay.
		 *
		 * @since 3.2.3
		 *
		 * @param int $post_id The Essay post ID shown.
		 */
		protected function show_column_essay_question( $post_id = 0 ) {
			$post_id = absint( $post_id );
			if ( ! empty( $post_id ) ) {
				$question_post_id = get_post_meta( $post_id, 'question_post_id', true );
				$question_post_id = absint( $question_post_id );
				if ( empty( $question_post_id ) ) {
					$question_pro_id = get_post_meta( $post_id, 'question_id', true );
					$question_pro_id = absint( $question_pro_id );
					if ( ! empty( $question_pro_id ) ) {
						$question_post_id = amrlms_get_question_post_by_pro_id( $question_pro_id );
						$question_post_id = absint( $question_post_id );
						if ( ! empty( $question_post_id ) ) {
							update_post_meta( $post_id, 'question_post_id', $question_post_id );
						}
					}
				}

				if ( ! empty( $question_post_id ) ) {
					$question_post = get_post( $question_post_id );
					if ( ( $question_post ) && ( is_a( $question_post, 'WP_Post' ) ) ) {
						$question_title = amrlms_format_step_post_title_with_status_label( $question_post );

						$filter_url = add_query_arg( 'question_id', $question_post_id, $this->get_clean_filter_url() );

						echo '<a href="' . esc_url( $filter_url ) . '" aria-label="' . esc_attr( $this->get_aria_label_for_post( $question_post_id, 'filter' ) ) . '">' . wp_kses_post( $question_title ) . '</a>';
						$row_actions['al-post-filter'] = '<a href="' . esc_url( $filter_url ) . '" aria-label="' . esc_attr( $this->get_aria_label_for_post( $question_post_id, 'filter' ) ) . '">' . esc_html__( 'filter', 'amrlms' ) . '</a>';

						$quiz_id = get_post_meta( $question_post_id, 'quiz_id', true );
						if ( current_user_can( 'edit_post', $question_post_id ) ) {
							$edit_url = get_edit_post_link( $question_post_id );

							if ( ! empty( $quiz_id ) ) {
								$edit_url = add_query_arg( 'quiz_id', $quiz_id, $edit_url );
							}

							$row_actions['al-post-edit'] = '<a href="' . esc_url( $edit_url ) . '" aria-label="' . esc_attr( $this->get_aria_label_for_post( $question_post_id, 'edit' ) ) . '">' . esc_html__( 'edit', 'amrlms' ) . '</a>';
						}

						if ( is_post_type_viewable( get_post_type( $question_post_id ) ) ) {
							if ( ! empty( $quiz_id ) ) {
								$view_url = amrlms_get_step_permalink( $question_post_id, $quiz_id );

								$row_actions['al-post-view'] = '<a href="' . esc_url( $view_url ) . '" aria-label="' . esc_attr( $this->get_aria_label_for_post( $question_post_id, 'view' ) ) . '">' . esc_html__( 'view', 'amrlms' ) . '</a>';
							}
						}
						echo wp_kses_post( $this->list_table_row_actions( $row_actions ) );
					}
				}
			}
		}

		/**
		 * This function fill filter the table listing items based on filters selected.
		 * Called via 'parse_query' filter from WP.
		 *
		 * @since 3.2.3
		 *
		 * @param  object $q_vars   Query vars used for the table listing.
		 * @param  array  $selector Array of attributes used to display the filter selector.
		 *
		 * @return object $q_vars.
		 */
		protected function filter_by_approval_status( $q_vars, $selector ) {

			if ( ( isset( $selector['selected'] ) ) && ( ! empty( $selector['selected'] ) ) ) {
				if ( ! isset( $q_vars['meta_query'] ) ) {
					$q_vars['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				}

				if ( 'approved' === $selector['selected'] ) {
					$q_vars['meta_query'][] = array(
						'key'   => 'approval_status',
						'value' => 1,
					);
				} elseif ( 'not_approved' === $selector['selected'] ) {
					$q_vars['meta_query'][] = array(
						'key'     => 'approval_status',
						'compare' => 'NOT EXISTS',
					);
				}
			}

			return $q_vars;
		}

		/**
		 * Filter the main query listing by the quiz_id.
		 *
		 * @since 3.2.3
		 *
		 * @param  object $q_vars   Query vars used for the table listing.
		 * @param  array  $selector Array of attributes used to display the filter selector.
		 *
		 * @return object $q_vars.
		 */
		protected function filter_by_essay_quiz( $q_vars, $selector = array() ) {
			if ( ( isset( $selector['selected'] ) ) && ( ! empty( $selector['selected'] ) ) ) {
				$quiz_pro_id = get_post_meta( absint( $selector['selected'] ), 'quiz_pro_id', true );
				if ( ! empty( $quiz_pro_id ) ) {
					if ( ! isset( $q_vars['meta_query'] ) ) {
						$q_vars['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					}

					$q_vars['meta_query'][] = array(
						'key'   => 'quiz_id',
						'value' => absint( $quiz_pro_id ),
					);
				}
			}

			return $q_vars;
		}

		/**
		 * Filter the main query listing by the question_id.
		 *
		 * @since 3.2.3
		 *
		 * @param  array $q_vars   Query vars used for the table listing.
		 * @param  array $selector Array of attributes used to display the filter selector.
		 *
		 * @return array $q_vars.
		 */
		protected function filter_by_essay_question( $q_vars = array(), $selector = array() ) {
			if ( ( isset( $selector['selected'] ) ) && ( ! empty( $selector['selected'] ) ) ) {
				$question_pro_id = get_post_meta( $selector['selected'], 'question_pro_id', true );
				$question_pro_id = absint( $question_pro_id );
				if ( ! empty( $question_pro_id ) ) {
					if ( ! isset( $q_vars['meta_query'] ) ) {
						$q_vars['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					}

					$q_vars['meta_query'][] = array(
						'key'   => 'question_id',
						'value' => $question_pro_id,
					);
				}
			}

			return $q_vars;
		}

		/**
		 * Filter for Essay Quiz Selector
		 *
		 * @since 3.2.3
		 *
		 * @param  array $q_vars   Query vars used for the table listing.
		 * @param  array $selector Array of attributes used to display the filter selector.
		 *
		 * @return array $q_vars.
		 */
		protected function selector_filter_for_essay_quiz( $q_vars = array(), $selector = array() ) {
			global $amrlms_lms;

			$course_id = (int) $this->get_selector( 'course_id', 'selected' );
			$lesson_id = (int) $this->get_selector( 'lesson_id', 'selected' );

			if ( ( amrlms_is_group_leader_user( get_current_user_id() ) ) && ( 'advanced' !== amrlms_get_group_leader_manage_courses() ) ) {
				if ( empty( $course_id ) ) {
					$q_vars['post__in'] = array( 0 );
				} else {
					$quiz_items = $amrlms_lms->select_a_quiz( $course_id, $lesson_id );
					if ( ! empty( $quiz_items ) ) {
						$q_vars['post__in'] = array_keys( $quiz_items );
					} else {
						$q_vars['post__in'] = array( 0 );
					}
				}
			} else {
				if ( ! empty( $course_id ) ) {
					$quiz_items = $amrlms_lms->select_a_quiz( $course_id, $lesson_id );
					if ( ! empty( $quiz_items ) ) {
						$q_vars['post__in'] = array_keys( $quiz_items );
					}
				}
			}

			return $q_vars;
		}

		/**
		 * Filter for Essay Question Selector
		 *
		 * @since 3.2.3
		 *
		 * @param  array $q_vars   Query vars used for the table listing.
		 * @param  array $selector Array of attributes used to display the filter selector.
		 *
		 * @return array $q_vars.
		 */
		protected function selector_filter_for_essay_question( $q_vars = array(), $selector = array() ) {
			$quiz_id = (int) $this->get_selector( 'quiz_id', 'selected' );
			if ( empty( $quiz_id ) ) {
				$q_vars['post__in'] = array( 0 );
			} else {
				$questions_ids = amrlms_get_quiz_questions( $quiz_id );
				if ( ! empty( $questions_ids ) ) {
					$q_vars['post__in'] = array_keys( $questions_ids );
				} else {
					$q_vars['post__in'] = array( 0 );
				}
			}

			return $q_vars;
		}

		/**
		 * Show the Essay Question Selector.
		 *
		 * @since 3.2.3
		 *
		 * @param  array $selector Array of attributes used to display the filter selector.
		 */
		protected function show_essay_question_selector( $selector = array() ) {
			$this->show_selector_start( $selector );
			$this->show_selector_all_option( $selector );
			$this->show_selector_empty_option( $selector );

			$selector_options = array();
			$quiz_id          = (int) $this->get_selector( 'quiz_id', 'selected' );
			if ( ! empty( $quiz_id ) ) {
				$quiz_questions = amrlms_get_quiz_questions( $quiz_id );
				if ( ! empty( $quiz_questions ) ) {
					foreach ( $quiz_questions as $question_post_id => $question_pro_id ) {
						$selector_options[ $question_post_id ] = get_the_title( $question_post_id );
					}
				}
			}

			if ( ( isset( $selector['selected'] ) ) && ( ! empty( $selector['selected'] ) ) ) {
				$question_mapper = new WpProQuiz_Model_QuestionMapper();
				$question        = $question_mapper->fetchById( absint( $selector['selected'] ), null );
				if ( is_a( $question, 'WpProQuiz_Model_Question' ) ) {
					$selector_options[ $selector['selected'] ] = $question->getTitle();
				}
			}

			if ( ! empty( $selector_options ) ) {
				foreach ( $selector_options as $question_id => $question_title ) {
					echo '<option value="' . absint( $question_id ) . '" ' . selected( absint( $question_id ), absint( $selector['selected'] ), false ) . '>' . wp_kses_post( $question_title ) . '</option>';
				}
			}

			$this->show_selector_end( $selector );
		}

		/**
		 * Hides the list table views for non admin users.
		 *
		 * Fires on `views_edit-amrlms-essays` and `views_edit-amrlms-assignment` hook.
		 *
		 * @since 3.2.3
		 *
		 * @param array $views Optional. An array of available list table views. Default empty array.
		 */
		public function edit_list_table_views( $views = array() ) {
			if ( ! amrlms_is_admin_user() ) {
				$views = array();
			}

			return $views;
		}

		/**
		 * Hide some columns by default.
		 *
		 * @param array $hidden Hidden columns by default.
		 *
		 * @return array
		 * @since 4.1.0
		 */
		public function hide_not_needed_columns_by_default( array $hidden ): array {
			$hidden[] = 'question';
			$hidden[] = 'course';
			$hidden[] = 'lesson_topic';
			$hidden[] = 'comments';
			$hidden[] = 'date';

			return $hidden;
		}

		/**
		 * Add modal for a view action.
		 *
		 * @since 4.1.0
		 */
		public function add_view_modal() {
			?>
			<div id='amrlms-admin-table-modal' style="display: none"></div>
			<?php
		}

		/**
		 * Ajax handler for a view modal content.
		 *
		 * @since 5.3.2 Hardened access checks.
		 *
		 * @return void
		 */
		public static function load_modal_content(): void {
			if (
				empty( $_REQUEST['al-listing-nonce'] ) ||
				! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['al-listing-nonce'] ) ), get_called_class() )
			) {
				return;
			}

			if ( empty( $_REQUEST['action'] ) || self::VIEW_AJAX_ACTION !== $_REQUEST['action'] ) {
				return;
			}

			if ( empty( $_REQUEST['post'] ) ) {
				return;
			}

			$essay = get_post( intval( $_REQUEST['post'] ) );

			if (
				empty( $essay ) ||
				! ( $essay instanceof WP_Post ) ||
				amrlms_get_post_type_slug( 'essay' ) !== $essay->post_type
			) {
				return;
			}

			if ( ! self::current_user_can_view_essay( $essay ) ) {
				wp_send_json_error(
					[
						'message' => esc_html__( 'Sorry, you are not allowed to view this essay.', 'amrlms' ),
					],
					403
				);
			}

			$file_url = amrlms_quiz_essay_get_download_url( $essay->ID );

			if ( empty( $file_url ) ) {
				$content = nl2br( $essay->post_content );
			} else {
				$content = sprintf( '<img src="%s" />', $file_url );
			}

			wp_send_json_success(
				array(
					'title'   => $essay->post_title,
					'content' => $content,
				)
			);

			wp_die(); // @phpstan-ignore-line
		}

		/**
		 * Whether the current user may view the given essay, following the rules of the essay edit screen.
		 *
		 * The edit screen narrows a Group Leader to their groups with a `user_has_cap` filter that only runs on
		 * `post.php`, so this repeats that check for AJAX requests.
		 *
		 * @since 5.3.2
		 *
		 * @param WP_Post $essay The essay post.
		 *
		 * @return bool
		 */
		private static function current_user_can_view_essay( WP_Post $essay ): bool {
			if ( ! current_user_can( 'edit_post', $essay->ID ) ) {
				return false;
			}

			if ( ! amrlms_is_group_leader_user() ) {
				return true;
			}

			return amrlms_check_group_leader_course_user_intersect(
				get_current_user_id(),
				Cast::to_int( $essay->post_author ),
				Cast::to_int( get_post_meta( $essay->ID, 'course_id', true ) )
			);
		}

		// End of functions.
	}

	add_action( 'wp_ajax_' . AmrLms_Admin_Essays_Listing::VIEW_AJAX_ACTION, array( AmrLms_Admin_Essays_Listing::class, 'load_modal_content' ) );
}

new AmrLms_Admin_Essays_Listing();
