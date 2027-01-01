<?php
/**
 * AmrLms REST API V2 Groups Post Controller.
 *
 * This Controller class is used to GET/UPDATE/DELETE the AmrLms
 * custom post type Groups (groups).
 *
 * This class extends the al_REST_Posts_Controller_V2 class.
 *
 * @since 3.3.0
 * @package AmrLms\REST\V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'al_REST_Groups_Controller_V2' ) ) && ( class_exists( 'al_REST_Posts_Controller_V2' ) ) ) {

	/**
	 * Class AmrLms REST API V2 Groups Post Controller.
	 *
	 * @since 3.3.0
	 * @uses al_REST_Posts_Controller_V2
	 */
	class al_REST_Groups_Controller_V2 extends al_REST_Posts_Controller_V2 /* phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound */ {

		/**
		 * Public constructor for class
		 *
		 * @since 3.3.0
		 *
		 * @param string $post_type Post type.
		 */
		public function __construct( $post_type = '' ) {
			if ( empty( $post_type ) ) {
				$post_type = amrlms_get_post_type_slug( 'group' );
			}
			$this->post_type = $post_type;
			$this->metaboxes = array();

			parent::__construct( $this->post_type );

			/**
			 * Set the rest_base after the parent __constructor
			 * as it will set these var with WP specific details.
			 */
			$this->rest_base = $this->get_rest_base( 'groups' );
		}

		/**
		 * Registers the routes for the objects of the controller.
		 *
		 * @since 3.3.0
		 *
		 * @see register_rest_route() in WordPress core.
		 */
		public function register_routes() {
			// Register all the default routes first.
			parent::register_routes();

			include AMRLMS_REST_API_DIR . '/' . $this->version . '/class-al-rest-groups-courses-controller.php';
			$this->sub_controllers['al_REST_Groups_Courses_Controller_V2'] = new al_REST_Groups_Courses_Controller_V2();
			$this->sub_controllers['al_REST_Groups_Courses_Controller_V2']->register_routes();

			include AMRLMS_REST_API_DIR . '/' . $this->version . '/class-al-rest-groups-leaders-controller.php';
			$this->sub_controllers['al_REST_Groups_Leaders_Controller_V2'] = new al_REST_Groups_Leaders_Controller_V2();
			$this->sub_controllers['al_REST_Groups_Leaders_Controller_V2']->register_routes();

			include AMRLMS_REST_API_DIR . '/' . $this->version . '/class-al-rest-groups-users-controller.php';
			$this->sub_controllers['al_REST_Groups_Users_Controller_V2'] = new al_REST_Groups_Users_Controller_V2();
			$this->sub_controllers['al_REST_Groups_Users_Controller_V2']->register_routes();
		}

		/**
		 * Prepare the AmrLms Post Type Settings.
		 *
		 * @since 3.3.0
		 */
		protected function register_fields() {
			$this->register_fields_metabox();

			do_action( 'amrlms_rest_register_fields', $this->post_type, $this );
		}

		/**
		 * Register the Settings Fields from the Post Metaboxes.
		 *
		 * @since 3.3.0
		 */
		protected function register_fields_metabox() {
			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/settings-metaboxes/class-al-settings-metabox-group-display-content.php';
			$this->metaboxes['AmrLms_Settings_Metabox_Group_Display_Content'] = AmrLms_Settings_Metabox_Group_Display_Content::add_metabox_instance();

			require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/settings/settings-metaboxes/class-al-settings-metabox-group-access-settings.php';
			$this->metaboxes['AmrLms_Settings_Metabox_Group_Access_Settings'] = AmrLms_Settings_Metabox_Group_Access_Settings::add_metabox_instance();

			if ( ! empty( $this->metaboxes ) ) {
				foreach ( $this->metaboxes as $metabox ) {
					$metabox->load_settings_values();
					$metabox->load_settings_fields();
					$this->register_rest_fields( $metabox->get_rest_api_fields(), $metabox );
				}
			}
		}

		/**
		 * Permissions check for getting groups.
		 *
		 * @since 3.3.0
		 *
		 * @param WP_REST_Request $request Full details about the request.
		 *
		 * @return true|WP_Error True if the request has read access, otherwise WP_Error object.
		 */
		public function get_items_permissions_check( $request ) {
			if ( ( amrlms_is_admin_user() ) || ( amrlms_is_group_leader_user() ) ) {
				return true;
			} else {
				return new WP_Error( 'al_rest_cannot_view', esc_html__( 'Sorry, you are not allowed to view this item.', 'amrlms' ), array( 'status' => rest_authorization_required_code() ) );
			}
		}

		/**
		 * Checks if a given request has access to read a post.
		 *
		 * @since 3.3.0
		 *
		 * @param WP_REST_Request $request Full details about the request.
		 *
		 * @return bool|WP_Error True if the request has read access for the item, WP_Error object otherwise.
		 */
		public function get_item_permissions_check( $request ) {
			if ( ( amrlms_is_admin_user() ) || ( amrlms_is_group_leader_user() ) ) {
				return true;
			} else {
				return new WP_Error( 'al_rest_cannot_view', esc_html__( 'Sorry, you are not allowed to view this item.', 'amrlms' ), array( 'status' => rest_authorization_required_code() ) );
			}
		}

		/**
		 * Filters Groups request query arguments.
		 *
		 * @since 3.3.0
		 *
		 * @param array           $query_args    Key value array of query var to query value.
		 * @param WP_REST_Request $request The request used.
		 *
		 * @return array Key value array of query var to query value.
		 */
		public function rest_query_filter( $query_args, $request ) {
			if ( ! $this->is_rest_request( $request ) ) {
				return $query_args;
			}

			if ( amrlms_is_group_leader_user() ) {
				$group_ids = amrlms_get_administrators_group_ids( get_current_user_id() );
				if ( ! empty( $group_ids ) ) {
					$query_args['post__in'] = $group_ids;
				} else {
					$query_args['post__in'] = array( 0 );
				}
			}

			return $query_args;
		}

		/**
		 * Override the REST response links. This is needed when Course Shared Steps is enabled.
		 *
		 * @since 3.3.0
		 *
		 * @param WP_REST_Response $response WP_REST_Response instance.
		 * @param WP_Post          $post     WP_Post instance.
		 * @param WP_REST_Request  $request  WP_REST_Request instance.
		 */
		public function rest_prepare_response_filter( WP_REST_Response $response, WP_Post $post, WP_REST_Request $request ) {
			if ( $this->post_type === $post->post_type ) {
				$base          = sprintf( '/%s/%s', $this->namespace, $this->rest_base );
				$request_route = $request->get_route();

				if ( ( ! empty( $request_route ) ) && ( strpos( $request_route, $base ) !== false ) ) {
					$links = array();

					$current_links = $response->get_links();

					if ( ! isset( $current_links['users'] ) ) {
						$links['users'] = array(
							'href'       => rest_url( trailingslashit( $base ) . $post->ID ) . '/' . $this->get_rest_base( 'groups-users' ),
							'embeddable' => true,
						);
					}

					if ( ! isset( $current_links['leaders'] ) ) {
						$links['leaders'] = array(
							'href'       => rest_url( trailingslashit( $base ) . $post->ID ) . '/' . $this->get_rest_base( 'groups-leaders' ),
							'embeddable' => true,
						);
					}

					if ( ! isset( $current_links['courses'] ) ) {
						$links['courses'] = array(
							'href'       => rest_url( trailingslashit( $base ) . $post->ID ) . '/' . $this->get_rest_base( 'groups-courses' ),
							'embeddable' => true,
						);
					}

					if ( ! empty( $links ) ) {
						$response->add_links( $links );
					}
				}
			}

			return $response;
		}

		// End of functions.
	}
}
