<?php
/**
 * Course enrollment metabox class file.
 *
 * @since 4.20.0
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Course enrollment metabox class.
 *
 * @since 4.20.0
 */
class AmrLms_Settings_Metabox_Course_Enrollment extends AmrLms_Settings_Metabox {
	/**
	 * Constructor.
	 *
	 * @since 4.20.0
	 */
	public function __construct() {
		$this->settings_screen_id = 'amrlms-courses';

		$this->settings_metabox_key = 'amrlms-course-enrollment';

		$this->settings_section_label = sprintf(
			// Translators: placeholder: Course.
			esc_html_x( '%s Enrollment', 'placeholder: Course', 'amrlms' ),
			amrlms_get_custom_label( 'course' )
		);

		$this->settings_section_description = sprintf(
			// Translators: placeholder: course.
			esc_html_x( 'Controls how students gain access to the %s', 'placeholder: course', 'amrlms' ),
			amrlms_get_custom_label_lower( 'course' )
		);

		add_filter( 'amrlms_admin_settings_data', [ $this, 'amrlms_admin_settings_data' ], 30, 1 );
		add_filter( 'amrlms_metabox_save_fields_' . $this->settings_metabox_key, array( $this, 'filter_saved_fields' ), 30, 3 );

		// Map internal settings field ID to legacy field ID.
		$this->settings_fields_map = array(
			'course_price_type' => 'course_price_type',
			'course_product'    => 'course_product',
			'course_price'      => 'course_price',
		);

		parent::__construct();
	}

	/**
	 * Add script data to array.
	 *
	 * @since 4.20.0
	 *
	 * @param array<string, string> $script_data Script data array to be sent out to browser.
	 *
	 * @return array<string, string> $script_data
	 */
	public function amrlms_admin_settings_data( $script_data = [] ) {
		$script_data['valid_recurring_paypal_day_range']   = esc_html__( 'Valid range is 1 to 90 when the Billing Cycle is set to days.', 'amrlms' );
		$script_data['valid_recurring_paypal_week_range']  = esc_html__( 'Valid range is 1 to 52 when the Billing Cycle is set to weeks.', 'amrlms' );
		$script_data['valid_recurring_paypal_month_range'] = esc_html__( 'Valid range is 1 to 24 when the Billing Cycle is set to months.', 'amrlms' );
		$script_data['valid_recurring_paypal_year_range']  = esc_html__( 'Valid range is 1 to 5 when the Billing Cycle is set to years.', 'amrlms' );

		return $script_data;
	}

	/**
	 * Initialize the metabox settings values.
	 *
	 * @since 4.20.0
	 *
	 * @return void
	 */
	public function load_settings_values() {
		parent::load_settings_values();
		if ( true === $this->settings_values_loaded ) {
			if ( ( ! isset( $this->setting_option_values['course_price_type'] ) ) || ( empty( $this->setting_option_values['course_price_type'] ) ) ) {
				$this->setting_option_values['course_price_type'] = AMRLMS_DEFAULT_COURSE_PRICE_TYPE;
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
	 * @since 4.20.0
	 *
	 * @return void
	 */
	/**
	 * Returns the WooCommerce course product options for the "Sold via" field.
	 *
	 * @since 5.3.3
	 *
	 * @return array<int|string, string>
	 */
	protected function get_course_product_options(): array {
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
		$this->settings_sub_option_fields = [];

		$this->setting_option_fields = [
			'course_product'                 => [
				'name'      => 'course_product',
				'label'     => esc_html__( 'Sold via', 'amrlms' ),
				'type'      => 'select',
				'value'     => $this->setting_option_values['course_product'],
				'options'   => $this->get_course_product_options(),
				'help_text' => sprintf(
					// Translators: placeholder: Course.
					esc_html_x( 'Select the WooCommerce product used to sell this %s.', 'placeholder: course', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' )
				),
				'default'   => '',
				'rest'      => [
					'show_in_rest' => AmrLms_REST_API::enabled(),
					'rest_args'    => [
						'schema' => [
							'fieal_key'   => 'course_product',
							// Translators: placeholder: Course.
							'description' => sprintf( esc_html_x( 'Sold via %s product', 'placeholder: Course', 'amrlms' ), amrlms_get_custom_label( 'course' ) ),
							'type'        => 'integer',
							'default'     => 0,
						],
					],
				],
			],
			'course_price'                   => [
				'name'      => 'course_price',
				'label'     => esc_html__( 'Price', 'amrlms' ),
				'type'      => 'number',
				'value'     => $this->setting_option_values['course_price'],
				'help_text' => sprintf(
					// Translators: placeholder: course.
					esc_html_x( 'Price charged for this %s through the Amr LMS checkout.', 'placeholder: course', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' )
				),
				'attrs'     => [
					'step' => '0.01',
					'min'  => '0',
				],
				'default'   => '',
				'rest'      => [
					'show_in_rest' => AmrLms_REST_API::enabled(),
					'rest_args'    => [
						'schema' => [
							'fieal_key'   => 'course_price',
							// Translators: placeholder: Course.
							'description' => sprintf( esc_html_x( 'Price of the %s', 'placeholder: Course', 'amrlms' ), amrlms_get_custom_label( 'course' ) ),
							'type'        => 'number',
							'default'     => 0,
						],
					],
				],
			],
		];

		parent::load_settings_fields();
		$this->settings_sub_option_fields['course_price_type_closed_fields'] = $this->setting_option_fields;

		$this->setting_option_fields = [
			'course_price_type' => [
				'name'    => 'course_price_type',
				'label'   => esc_html__( 'Enrollment Mode', 'amrlms' ),
				'type'    => 'radio',
				'value'   => $this->setting_option_values['course_price_type'],
				'default' => AMRLMS_DEFAULT_COURSE_PRICE_TYPE,
				'options' => [
					'open'   => [
						'label'       => esc_html__( 'Open', 'amrlms' ),
						'description' => sprintf(
							// Translators: placeholder: course.
							esc_html_x( 'The %s is not protected. Any student can access its content without the need to be logged-in or enrolled.', 'placeholder: course', 'amrlms' ),
							amrlms_get_custom_label_lower( 'course' )
						),
					],
					'closed' => [
						'label'               => esc_html__( 'Closed', 'amrlms' ),
						'description'         => sprintf(
							// Translators: placeholder: course, group.
							esc_html_x( 'The %1$s can only be accessed through admin enrollment (manual), %2$s enrollment, or integration (shopping cart or membership) enrollment. No enrollment button will be displayed, unless a URL is set (optional).', 'placeholder: course, group', 'amrlms' ),
							amrlms_get_custom_label_lower( 'course' ),
							amrlms_get_custom_label_lower( 'group' )
						),
						'inline_fields'       => [
							'course_price_type_closed' => $this->settings_sub_option_fields['course_price_type_closed_fields'],
						],
						'inner_section_state' => ( 'closed' === $this->setting_option_values['course_price_type'] ) ? 'open' : 'closed',
					],
				],
				'rest'    => [
					'show_in_rest' => AmrLms_REST_API::enabled(),
					'rest_args'    => [
						'schema' => [
							'fieal_key'   => 'price_type',
							// Translators: placeholder: Course.
							'description' => sprintf( esc_html_x( '%s Price Type', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
							'type'        => 'string',
							'default'     => 'open',
							'enum'        => [
								'open',
								'closed',
							],
						],
					],
				],
			],
		];

		if ( $this->_post instanceof WP_Post ) {
			$course_groups = amrlms_get_course_groups( $this->_post->ID );
			if ( ( ! empty( $course_groups ) ) && ( 'closed' !== $this->setting_option_values['course_price_type'] ) ) {
				if ( 1 === count( $course_groups ) ) {
					$alert_message = sprintf(
						// Translators: placeholders, course, groups, Group, course, groups.
						esc_html_x( 'This %1$s is a part of a %2$s. %3$s settings will override %4$s settings for any student enrolled in the %5$s.', 'placeholders, course, group, Group, course, group.', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' ),
						amrlms_get_custom_label_lower( 'group' ),
						amrlms_get_custom_label( 'group' ),
						amrlms_get_custom_label_lower( 'course' ),
						amrlms_get_custom_label_lower( 'group' )
					);
				} else {
					$alert_message = sprintf(
						// Translators: placeholders, course, groups, Group, course, groups.
						esc_html_x( 'This %1$s is a part of multiple %2$s. %3$s settings will override %4$s settings for any student enrolled in the %5$s.', 'placeholders, course, groups, Group, course, groups.', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' ),
						amrlms_get_custom_label_lower( 'groups' ),
						amrlms_get_custom_label( 'group' ),
						amrlms_get_custom_label_lower( 'course' ),
						amrlms_get_custom_label_lower( 'groups' )
					);
				}

				if ( ! empty( $alert_message ) ) {
					$this->setting_option_fields = array_merge(
						[
							'course_price_type_group_alert' => [
								'name'       => 'course_price_type_group_alert',
								'type'       => 'html',
								'input_full' => true,
								'value'      => wpautop( $alert_message ),
								'class'      => 'al-settings-info-banner al-settings-info-banner-alert',
							],
						],
						$this->setting_option_fields
					);
				}
			}
		}

		/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
		$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_metabox_key );

		parent::load_settings_fields();
	}

	/**
	 * Save Metabox Settings Field Map Post Values.
	 * This function maps the external Post keys to the
	 * internal field keys.
	 *
	 * @since 4.20.0
	 *
	 * @param array<string, mixed> $post_values Array of post values.
	 *
	 * @return array<string, mixed>
	 */
	public function get_save_settings_fields_map_form_post_values( $post_values = [] ) {
		return $this->settings_fields_map;
	}

	/**
	 * Filter settings values for metabox before save to database.
	 *
	 * @since 4.20.0
	 *
	 * @param array<string, mixed> $settings_values Array of settings values.
	 * @param string               $settings_metabox_key Metabox key.
	 * @param string               $settings_screen_id Screen ID.
	 *
	 * @return array<string, mixed> $settings_values.
	 */
	public function filter_saved_fields( $settings_values = [], $settings_metabox_key = '', $settings_screen_id = '' ) {
		if ( ( $settings_screen_id === $this->settings_screen_id ) && ( $settings_metabox_key === $this->settings_metabox_key ) ) {
			if ( ! isset( $settings_values['course_price_type'] ) ) {
				$settings_values['course_price_type'] = '';
			}

			if ( ! isset( $settings_values['course_product'] ) ) {
				$settings_values['course_product'] = '';
			}

			if ( ! isset( $settings_values['course_price'] ) ) {
				$settings_values['course_price'] = '';
			}

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$settings_values = apply_filters( 'amrlms_settings_save_values', $settings_values, $this->settings_metabox_key );
		}

		return $settings_values;
	}
}

add_filter(
	'amrlms_post_settings_metaboxes_init_' . amrlms_get_post_type_slug( 'course' ),
	function ( $metaboxes = [] ) {
		if (
			! isset( $metaboxes['AmrLms_Settings_Metabox_Course_Enrollment'] )
			&& class_exists( 'AmrLms_Settings_Metabox_Course_Enrollment' )
		) {
			$metaboxes['AmrLms_Settings_Metabox_Course_Enrollment'] = AmrLms_Settings_Metabox_Course_Enrollment::add_metabox_instance();
		}

		return $metaboxes;
	},
	50,
	1
);
