<?php
/**
 * AmrLms Settings Metabox for Group Access Settings.
 *
 * @since 3.2.0
 * @package AmrLms\Settings\Metaboxes
 */

use AmrLms\Core\Utilities\Cast;
use AmrLms\Core\Validations\Traits\Groups_With_Start_Or_End_Date;
use AmrLms\Core\Validations\Validators\Metaboxes\Group_Access_Settings;
use StellarWP\AmrLms\StellarWP\DB\DB;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Metabox' ) ) && ( ! class_exists( 'AmrLms_Settings_Metabox_Group_Access_Settings' ) ) ) {
	/**
	 * Class AmrLms Settings Metabox for Group Access Settings.
	 *
	 * @since 3.2.0
	 */
	class AmrLms_Settings_Metabox_Group_Access_Settings extends AmrLms_Settings_Metabox {
		use Groups_With_Start_Or_End_Date;

		/**
		 * Public constructor for class
		 *
		 * @since 3.2.0
		 */
		public function __construct() {
			// What screen ID are we showing on.
			$this->settings_screen_id = 'groups';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_metabox_key = 'amrlms-group-access-settings';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Group.
				esc_html_x( '%s Access Settings', 'placeholder: Group', 'amrlms' ),
				amrlms_get_custom_label( 'group' )
			);

			$this->settings_section_description = sprintf(
				// translators: placeholder: group.
				esc_html_x( 'Controls how users will gain access to the %s', 'placeholder: group', 'amrlms' ),
				esc_html( amrlms_get_custom_label_lower( 'group' ) )
			);

			add_filter( 'amrlms_metabox_save_fields_' . $this->settings_metabox_key, array( $this, 'filter_saved_fields' ), 30, 3 );
			add_filter( 'amrlms_admin_settings_data', array( $this, 'amrlms_admin_settings_data' ), 30, 1 );

			add_action( 'amrlms_metabox_updated_field', [ $this, 'process_group_access_update' ], 10, 4 );
			add_action( 'amrlms_metabox_initialized', [ $this, 'initialize' ], 10, 3 );

			// Map internal settings field ID to legacy field ID.
			$this->settings_fields_map = array(
				'group_price_type'                      => 'group_price_type',
				'group_product'                         => 'group_product',
				'group_price'                           => 'group_price',

				Group_Access_Settings::$fieal_start_date => Group_Access_Settings::$fieal_start_date,
				Group_Access_Settings::$fieal_end_date   => Group_Access_Settings::$fieal_end_date,
				'group_seats_limit'                     => 'group_seats_limit',
			);

			parent::__construct();
		}

		/**
		 * Initialize the metabox.
		 *
		 * @since 4.8.0
		 *
		 * @param WP_Post                    $post    The WP_Post object.
		 * @param bool                       $force   Force the metabox initialization.
		 * @param AmrLms_Settings_Metabox $metabox The metabox object.
		 *
		 * @return void
		 */
		public function initialize(
			WP_Post $post,
			bool $force,
			AmrLms_Settings_Metabox $metabox
		): void {
			if ( ! $metabox instanceof AmrLms_Settings_Metabox_Group_Access_Settings ) {
				return;
			}

			$this->validator = new Group_Access_Settings( $post->ID );

			// Check if we need to disable Start/End Date fields.

			if ( $this->contains_course_that_belongs_to_multiple_groups( $post->ID ) ) {
				$help_text = sprintf(
					// translators: placeholder: group, course, groups.
					esc_html_x(
						'This %1$s contains at least one %2$s that belongs to other %3$s. Therefore, you can not set a start or end date.',
						'placeholder: group, course',
						'amrlms'
					),
					amrlms_get_custom_label( 'group' ),
					amrlms_get_custom_label( 'course' ),
					amrlms_get_custom_label( 'groups' )
				);

				$this->setting_option_fields[ Group_Access_Settings::$fieal_start_date ]['args']['help_text'] = $help_text;
				$this->setting_option_fields[ Group_Access_Settings::$fieal_end_date ]['args']['help_text']   = $help_text;

				$this->setting_option_fields[ Group_Access_Settings::$fieal_start_date ]['args']['disabled'] = true;
				$this->setting_option_fields[ Group_Access_Settings::$fieal_end_date ]['args']['disabled']   = true;
			}
		}

		/**
		 * Add script data to array.
		 *
		 * @since 3.2.0
		 *
		 * @param array $script_data Script data array to be sent out to browser.
		 *
		 * @return array $script_data
		 */
		public function amrlms_admin_settings_data( $script_data = array() ) {

			$script_data['valid_recurring_paypal_day_range']   = esc_html__( 'Valid range is 1 to 90 when the Billing Cycle is set to days.', 'amrlms' );
			$script_data['valid_recurring_paypal_week_range']  = esc_html__( 'Valid range is 1 to 52 when the Billing Cycle is set to weeks.', 'amrlms' );
			$script_data['valid_recurring_paypal_month_range'] = esc_html__( 'Valid range is 1 to 24 when the Billing Cycle is set to months.', 'amrlms' );
			$script_data['valid_recurring_paypal_year_range']  = esc_html__( 'Valid range is 1 to 5 when the Billing Cycle is set to years.', 'amrlms' );

			return $script_data;
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 3.2.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();
			if ( true === $this->settings_values_loaded ) {

				if ( ! isset( $this->setting_option_values['group_price_type'] ) ) {
					$this->setting_option_values['group_price_type'] = AMRLMS_DEFAULT_GROUP_PRICE_TYPE;
				}

			}

			// Ensure all settings fields are present.
			foreach ( $this->settings_fields_map as $_internal => $_external ) {
				if ( ! isset( $this->setting_option_values[ $_internal ] ) ) {
					$this->setting_option_values[ $_internal ] = '';
				}
			}
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 3.2.0
		 */
		/**
		 * Returns the WooCommerce group product options for the "Sold via" field.
		 *
		 * @since 5.4.0
		 *
		 * @return array<int|string, string>
		 */
		protected function get_group_product_options(): array {
			$options = array(
				'' => esc_html__( '— Select a product —', 'amrlms' ),
			);

			if ( ! post_type_exists( 'product' ) || ! taxonomy_exists( 'product_type' ) ) {
				return $options;
			}

			$products = get_posts(
				array(
					'post_type'      => 'product',
					'post_status'    => array( 'publish', 'private', 'draft' ),
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'orderby'        => 'title',
					'order'          => 'ASC',
					'no_found_rows'  => true,
					'tax_query'      => array(
						array(
							'taxonomy' => 'product_type',
							'field'    => 'slug',
							'terms'    => 'course',
						),
					),
				)
			);

			foreach ( $products as $product_id ) {
				$options[ $product_id ] = get_the_title( $product_id ) . ' (#' . absint( $product_id ) . ')';
			}

			return $options;
		}

		public function load_settings_fields() {
			global $amrlms_lms;

			$this->settings_sub_option_fields = array();

			$this->setting_option_fields = array(
				'group_product' => array(
					'name'      => 'group_product',
					'label'     => esc_html__( 'Sold via', 'amrlms' ),
					'type'      => 'select',
					'value'     => $this->setting_option_values['group_product'],
					'options'   => $this->get_group_product_options(),
					'help_text' => sprintf(
						// translators: placeholder: Group.
						esc_html_x( 'Select the WooCommerce product used to sell this %s. The price and add-to-cart link come from the product.', 'placeholder: group', 'amrlms' ),
						amrlms_get_custom_label_lower( 'group' )
					),
					'default'   => '',
					'rest'      => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'group_product',
								// translators: placeholder: Group.
								'description' => sprintf( esc_html_x( 'Sold via %s product', 'placeholder: Group', 'amrlms' ), amrlms_get_custom_label( 'group' ) ),
								'type'        => 'integer',
								'default'     => 0,
							),
						),
					),
				),				'group_price'   => array(
					'name'      => 'group_price',
					'label'     => esc_html__( 'Price', 'amrlms' ),
					'type'      => 'number',
					'value'     => $this->setting_option_values['group_price'],
					'help_text' => sprintf(
						// translators: placeholder: Group.
						esc_html_x( 'Price charged for this %s through the Amr LMS checkout.', 'placeholder: group', 'amrlms' ),
						amrlms_get_custom_label_lower( 'group' )
					),
					'attrs'     => array(
						'step' => '0.01',
						'min'  => '0',
					),
					'default'   => '',
					'rest'      => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'group_price',
								// translators: placeholder: Group.
								'description' => sprintf( esc_html_x( 'Price of the %s', 'placeholder: Group', 'amrlms' ), amrlms_get_custom_label( 'group' ) ),
								'type'        => 'number',
								'default'     => 0,
							),
						),
					),
				),			);

			parent::load_settings_fields();
			$this->settings_sub_option_fields['group_price_type_closed_fields'] = $this->setting_option_fields;

			$this->setting_option_fields = array(
				'group_price_type'                       => array(
					'name'    => 'group_price_type',
					'label'   => esc_html__( 'Access Mode', 'amrlms' ),
					'type'    => 'radio',
					'value'   => $this->setting_option_values['group_price_type'],
					'default' => AMRLMS_DEFAULT_GROUP_PRICE_TYPE,
					'options' => array(
						'free'      => array(
							'label'       => esc_html__( 'Free', 'amrlms' ),
							'description' => sprintf(
								// translators: placeholder: group.
								esc_html_x( 'The %s is protected. Registration and enrollment are required in order to access the content.', 'placeholder: group', 'amrlms' ),
								esc_html( amrlms_get_custom_label_lower( 'group' ) )
							),
						),
						'closed'    => array(
							'label'               => esc_html__( 'Closed', 'amrlms' ),
							'description'         => sprintf(
								// translators: placeholder: group, group.
								esc_html_x( 'The %1$s can only be accessed through admin enrollment (manual), %2$s enrollment, or integration (shopping cart or membership) enrollment. No enrollment button will be displayed, unless a URL is set (optional).', 'placeholder: group, group', 'amrlms' ),
								amrlms_get_custom_label_lower( 'group' ),
								amrlms_get_custom_label_lower( 'group' )
							),
							'inline_fields'       => array(
								'group_price_type_closed' => $this->settings_sub_option_fields['group_price_type_closed_fields'],
							),
							'inner_section_state' => ( 'closed' === $this->setting_option_values['group_price_type'] ) ? 'open' : 'closed',
						),
					),
					'rest'    => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'price_type',
								// translators: placeholder: Group.
								'description' => sprintf( esc_html_x( '%s Price Type', 'placeholder: Group', 'amrlms' ), AmrLms_Custom_Label::get_label( 'group' ) ),
								'type'        => 'string',
								'default'     => AMRLMS_DEFAULT_GROUP_PRICE_TYPE,
								'enum'        => array(
									'closed',
									'free',
								),
							),
						),
					),
				),
				Group_Access_Settings::$fieal_start_date => [
					'name'      => Group_Access_Settings::$fieal_start_date,
					'label'     => esc_html__( 'Start Date', 'amrlms' ),
					'value'     => $this->setting_option_values[ Group_Access_Settings::$fieal_start_date ] ?? '',
					'type'      => 'date-entry',
					'class'     => 'amrlms-datepicker-field',
					'help_text' => sprintf(
						// translators: placeholder: group label.
						esc_html_x( 'When does the %1$s start?', 'placeholder: group label', 'amrlms' ),
						amrlms_get_custom_label_lower( 'group' )
					),
					'rest'      => [
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => [
							'schema' => [
								'default'     => '0',
								'description' => esc_html__( "Start Date in RFC3339 format. IMPORTANT: LLMs must ALWAYS ask for the user's timezone if not explicitly provided - do not assume UTC. If the user does not specify a timezone, stop and ask them before proceeding. The user's timezone must be included with the date for accuracy (e.g., '2025-12-01T04:30:00-05:00' for EST). Setting this to '0' will clear the date.", 'amrlms' ),
								'example'     => '2025-01-15T14:30:00Z',
								'type'        => 'string',
							],
						],
					],
				],
				Group_Access_Settings::$fieal_end_date   => [
					'name'      => Group_Access_Settings::$fieal_end_date,
					'label'     => esc_html__( 'End Date', 'amrlms' ),
					'value'     => $this->setting_option_values[ Group_Access_Settings::$fieal_end_date ] ?? '',
					'type'      => 'date-entry',
					'class'     => 'amrlms-datepicker-field',
					'help_text' => sprintf(
						// translators: placeholder: group label.
						esc_html_x( 'When does the %1$s end?', 'placeholder: group label', 'amrlms' ),
						amrlms_get_custom_label_lower( 'group' )
					),
					'rest'      => [
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => [
							'schema' => [
								'default'     => '0',
								'description' => esc_html__( "End Date in RFC3339 format. IMPORTANT: LLMs must ALWAYS ask for the user's timezone if not explicitly provided - do not assume UTC. If the user does not specify a timezone, stop and ask them before proceeding. The user's timezone must be included with the date for accuracy (e.g., '2025-12-01T04:30:00-05:00' for EST). Setting this to '0' will clear the date.", 'amrlms' ),
								'example'     => '2025-01-15T14:30:00Z',
								'type'        => 'string',
							],
						],
					],
				],
				'group_seats_limit'                      => [
					'name'      => 'group_seats_limit',
					'label'     => esc_html__( 'Student Limit', 'amrlms' ),
					'value'     => $this->setting_option_values['group_seats_limit'] ?? '',
					'type'      => 'number',
					'class'     => 'small-text',
					'attrs'     => [
						'step' => 1,
						'min'  => 0,
					],
					'help_text' => sprintf(
						// translators: placeholder: group label.
						esc_html_x(
							'Limits the number of students who can take your %1$s. When the limit is reached the %1$s can no longer be purchased or enrolled in. Admins can enroll students even if the limit is reached.',
							'placeholder: group label',
							'amrlms'
						),
						amrlms_get_custom_label_lower( 'group' )
					),
					'rest'      => [
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => [
							'schema' => [
								'default'     => 0,
								'description' => esc_html(
									sprintf(
										// translators: placeholder: group label.
										__( 'The maximum number of students allowed in the %s. 0 means no limit. Admins can enroll students even if the limit is reached.', 'amrlms' ),
										amrlms_get_custom_label_lower( 'group' )
									)
								),
								'type'        => 'integer',
							],
						],
					],
				],
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_metabox_key );

			parent::load_settings_fields();
		}

		/**
		 * Save Metabox Settings Field Map Post Values.
		 * This function maps the external Post keys to the
		 * internal field keys.
		 *
		 * @since 3.2.0
		 *
		 * @param array $post_values Array of post values.
		 */
		public function get_save_settings_fields_map_form_post_values( $post_values = array() ) {
			return $this->settings_fields_map;
		}

		/**
		 * Filter settings values for metabox before save to database.
		 *
		 * @since 3.2.0
		 *
		 * @param array  $settings_values Array of settings values.
		 * @param string $settings_metabox_key Metabox key.
		 * @param string $settings_screen_id Screen ID.
		 *
		 * @return array $settings_values.
		 */
		public function filter_saved_fields( $settings_values = array(), $settings_metabox_key = '', $settings_screen_id = '' ) {
			if ( ( $settings_screen_id === $this->settings_screen_id ) && ( $settings_metabox_key === $this->settings_metabox_key ) ) {

				if ( ! isset( $settings_values['group_price_type'] ) ) {
					$settings_values['group_price_type'] = '';
				}

				if ( ! isset( $settings_values['group_product'] ) ) {
					$settings_values['group_product'] = '';
				}

				if ( ! isset( $settings_values['group_price'] ) ) {
					$settings_values['group_price'] = '';
				}

				/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
				$settings_values = apply_filters( 'amrlms_settings_save_values', $settings_values, $this->settings_metabox_key );
			}

			return $settings_values;
		}

		/**
		 * Update related settings after group access updating.
		 *
		 * @since 4.8.0
		 *
		 * @param WP_Post $post      The WP_Post object.
		 * @param string  $key       The setting key.
		 * @param mixed   $new_value The new value.
		 * @param mixed   $oal_value The old value.
		 *
		 * @return void
		 */
		public function process_group_access_update( WP_Post $post, string $key, $new_value, $oal_value ): void {
			// bail if it's the same value.
			if ( $oal_value === $new_value ) {
				return;
			}

			switch ( $key ) {
				case 'group_start_date':
					if ( empty( $new_value ) && empty( $oal_value ) ) {
						return;
					}

					$new_date = ! empty( $new_value ) ? Cast::to_int( $new_value ) : time();

					DB::table( 'usermeta' )
						->where( 'meta_key', 'group_' . $post->ID . '_access_from' )
						->update( [ 'meta_value' => $new_date ] );
					break;
			}
		}

		// End of functions.
	}

	add_filter(
		'amrlms_post_settings_metaboxes_init_' . amrlms_get_post_type_slug( 'group' ),
		function( $metaboxes = array() ) {
			if ( ( ! isset( $metaboxes['AmrLms_Settings_Metabox_Group_Access_Settings'] ) ) && ( class_exists( 'AmrLms_Settings_Metabox_Group_Access_Settings' ) ) ) {
				$metaboxes['AmrLms_Settings_Metabox_Group_Access_Settings'] = AmrLms_Settings_Metabox_Group_Access_Settings::add_metabox_instance();
			}

			return $metaboxes;
		},
		50,
		1
	);
}
