<?php
/**
 * AmrLms Settings Metabox for Group Display and Content Options.
 *
 * @since 3.2.0
 * @package AmrLms\Settings\Metaboxes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Metabox' ) ) && ( ! class_exists( 'AmrLms_Settings_Metabox_Group_Display_Content' ) ) ) {
	/**
	 * Class AmrLms Settings Metabox for Group Display and Content Options.
	 *
	 * @since 3.2.0
	 */
	class AmrLms_Settings_Metabox_Group_Display_Content extends AmrLms_Settings_Metabox {

		/**
		 * Public constructor for class
		 *
		 * @since 3.2.0
		 */
		public function __construct() {
			// What screen ID are we showing on.
			$this->settings_screen_id = 'groups';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_metabox_key = 'amrlms-group-display-content-settings';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Display and Content Options', 'amrlms' );

			// Used to show the section description above the fields. Can be empty.
			$this->settings_section_description = sprintf(
				// translators: placeholder: group.
				esc_html_x( 'Controls the look and feel of the %s and optional content settings', 'placeholder: group', 'amrlms' ),
				amrlms_get_custom_label_lower( 'group' )
			);

			add_filter( 'amrlms_metabox_save_fields_' . $this->settings_metabox_key, array( $this, 'filter_saved_fields' ), 30, 3 );

			// Map internal settings field ID to legacy field ID.
			$this->settings_fields_map = array(
				// New fields.
				'group_materials_enabled'        => 'group_materials_enabled',
				'group_materials'                => 'group_materials',
				'certificate'                    => 'certificate',
				'group_disable_content_table'    => 'group_disable_content_table',
				'group_courses_per_page_enabled' => 'group_courses_per_page_enabled',
				'group_courses_per_page_custom'  => 'group_courses_per_page_custom',

				'group_courses_order_enabled'    => 'group_courses_order_enabled',
				'group_courses_orderby'          => 'group_courses_orderby',
				'group_courses_order'            => 'group_courses_order',
			);

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 3.2.0
		 */
		public function load_settings_values() {
			global $amrlms_lms;

			parent::load_settings_values();
			if ( true === $this->settings_values_loaded ) {

				if ( ! isset( $this->setting_option_values['group_materials_enabled'] ) ) {
					$this->setting_option_values['group_materials_enabled'] = '';
					if ( ( isset( $this->setting_option_values['group_materials'] ) ) && ( ! empty( $this->setting_option_values['group_materials'] ) ) ) {
						$this->setting_option_values['group_materials_enabled'] = 'on';
					}
				}

				if ( ! isset( $this->setting_option_values['group_materials'] ) ) {
					$this->setting_option_values['group_materials'] = '';
				}

				if ( ! isset( $this->setting_option_values['certificate'] ) ) {
					$this->setting_option_values['certificate'] = '';
				}

				if ( ! isset( $this->setting_option_values['group_disable_content_table'] ) ) {
					$this->setting_option_values['group_disable_content_table'] = '';
				}

				if ( ! isset( $this->setting_option_values['group_courses_per_page_enabled'] ) ) {
					$this->setting_option_values['group_courses_per_page_enabled'] = '';
				}

				if ( $this->setting_option_values['group_courses_per_page_enabled'] === 'on' ) {
					$this->setting_option_values['group_courses_per_page_custom'] = absint( $this->setting_option_values['group_courses_per_page_custom'] );
				} else {
					$this->setting_option_values['group_courses_per_page_custom'] = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Groups_Management_Display', 'group_pagination_courses' );
				}
				if ( ! isset( $this->setting_option_values['group_courses_order_enabled'] ) ) {
					$this->setting_option_values['group_courses_order_enabled'] = '';
				}

				if ( ! isset( $this->setting_option_values['group_courses_order'] ) ) {
					$this->setting_option_values['group_courses_order'] = '';
				}

				if ( ! isset( $this->setting_option_values['group_courses_orderby'] ) ) {
					$this->setting_option_values['group_courses_orderby'] = '';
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
		public function load_settings_fields() {
			global $amrlms_lms;

			$group_courses_options_labels = array(
				'orderby' => AmrLms_Settings_Section::get_section_setting_select_option_label( 'AmrLms_Settings_Groups_Management_Display', 'group_courses_orderby' ),

				'order'   => AmrLms_Settings_Section::get_section_setting_select_option_label( 'AmrLms_Settings_Section_Lessons_Display_Order', 'group_courses_order' ),
			);

			if ( amrlms_use_select2_lib() ) {
				$select_cert_options_default = array(
					'-1' => esc_html__( 'Search or select a certificate…', 'amrlms' ),
				);
			} else {
				$select_cert_options_default = array(
					'' => esc_html__( 'Select Certificate', 'amrlms' ),
				);
			}
			$select_cert_options = $amrlms_lms->select_a_certificate();
			if ( ( is_array( $select_cert_options ) ) && ( ! empty( $select_cert_options ) ) ) {
				$select_cert_options = $select_cert_options_default + $select_cert_options;
			} else {
				$select_cert_options = $select_cert_options_default;
			}

			$this->setting_option_fields = array(
				'group_materials_enabled'        => array(
					'name'                => 'group_materials_enabled',
					'type'                => 'checkbox-switch',
					'label'               => sprintf(
						// translators: placeholder: Group.
						esc_html_x( '%s Materials', 'placeholder: Group', 'amrlms' ),
						amrlms_get_custom_label( 'group' )
					),
					'help_text'           => sprintf(
						// translators: placeholder: group.
						esc_html_x( 'List and display support materials for the %s. This is visible to all users (including non-enrollees) by default.', 'placeholder: group', 'amrlms' ),
						amrlms_get_custom_label_lower( 'group' )
					),
					'value'               => $this->setting_option_values['group_materials_enabled'],
					'default'             => '',
					'options'             => array(
						'on' => sprintf(
							// translators: placeholder: Group.
							esc_html_x( 'Any content added below is displayed on the main %s page', 'placeholder: Group', 'amrlms' ),
							amrlms_get_custom_label( 'group' )
						),
						''   => '',

					),
					'chial_section_state' => ( 'on' === $this->setting_option_values['group_materials_enabled'] ) ? 'open' : 'closed',
					'rest'                => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'materials_enabled',
								'description' => esc_html__( 'Supplemental Materials Enabled', 'amrlms' ),
								'type'        => 'boolean',
								'default'     => false,
							),
						),
					),
				),
				'group_materials'                => array(
					'name'           => 'group_materials',
					'type'           => 'wpeditor',
					'parent_setting' => 'group_materials_enabled',
					'value'          => $this->setting_option_values['group_materials'],
					'default'        => '',
					'placeholder'    => esc_html__( 'Add a list of needed documents or URLs. This field supports HTML.', 'amrlms' ),
					'editor_args'    => array(
						'textarea_name' => $this->settings_metabox_key . '[group_materials]',
						'textarea_rows' => 3,
					),
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'arg_options' => [
									'sanitize_callback' => null, // Note: sanitization performed in rest_pre_insert_filter().
									'validate_callback' => null,
								],
								'default'     => '',
								'description' => esc_html__( 'Supplemental Materials', 'amrlms' ),
								'fieal_key'   => 'materials',
								'format'      => 'html',
								'type'        => 'string',
							),
						),
					),
				),
				'certificate'                    => array(
					'name'    => 'certificate',
					'type'    => 'select',
					'label'   => sprintf(
						// translators: placeholder: Group.
						esc_html_x( '%s Certificate', 'placeholder: Group', 'amrlms' ),
						amrlms_get_custom_label( 'group' )
					),
					'default' => '',
					'value'   => $this->setting_option_values['certificate'],
					'options' => $select_cert_options,
					'rest'    => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'type'    => 'integer',
								'default' => 0,
							),
						),
					),
				),
				'group_disable_content_table'    => array(
					'name'      => 'group_disable_content_table',
					'label'     => sprintf(
						// translators: placeholder: Group.
						esc_html_x( '%s Content', 'placeholder: Group', 'amrlms' ),
						amrlms_get_custom_label( 'group' )
					),
					'type'      => 'radio',
					'default'   => '',
					'help_text' => sprintf(
						// translators: placeholder: Group.
						esc_html_x( 'Choose whether to display the %s content table to ALL users or only enrollees', 'placeholder: Group', 'amrlms' ),
						amrlms_get_custom_label( 'group' )
					),
					'options'   => array(
						''   => esc_html__( 'Always visible', 'amrlms' ),
						'on' => esc_html__( 'Only visible to enrollees', 'amrlms' ),
					),
					'value'     => $this->setting_option_values['group_disable_content_table'],
					'rest'      => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key' => 'disable_content_table',
								'type'      => 'boolean',
								'default'   => false,
							),
						),
					),
				),

				'group_courses_per_page_enabled' => array(
					'name'                => 'group_courses_per_page_enabled',
					'label'               => esc_html__( 'Custom Pagination', 'amrlms' ),
					'type'                => 'checkbox-switch',
					'help_text'           => sprintf(
						// translators: placeholders: group.
						esc_html_x( 'Customize the pagination options for this %s content table.', 'placeholders: group', 'amrlms' ),
						amrlms_get_custom_label_lower( 'group' )
					),
					'options'             => array(
						''   => sprintf(
							// translators: placeholder: default per page number.
							esc_html_x( 'Currently showing default pagination %d', 'placeholder: default per page number', 'amrlms' ),
							AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Groups_Management_Display', 'group_pagination_courses' )
						),
						'on' => '',
					),
					'value'               => $this->setting_option_values['group_courses_per_page_enabled'],
					'chial_section_state' => $this->setting_option_values['group_courses_per_page_enabled'] === 'on' ? 'open' : 'closed',
					'rest'                => [
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => [
							'schema' => [
								'default'     => false,
								'description' => sprintf(
									// translators: placeholder: group label, courses label.
									__( 'Custom %1$s %2$s Pagination Enabled. This setting will not take effect if Modern %1$s Pages are enabled.', 'amrlms' ),
									amrlms_get_custom_label( 'group' ),
									amrlms_get_custom_label( 'courses' )
								),
								'fieal_key'   => 'courses_per_page_enabled',
								'type'        => 'boolean',
							],
						],
					],
				),
				'group_courses_per_page_custom'  => array(
					'name'           => 'group_courses_per_page_custom',
					'type'           => 'number',
					'class'          => 'small-text',
					'label'          => amrlms_get_custom_label( 'courses' ),
					'input_label'    => esc_html__( 'per page', 'amrlms' ),
					'value'          => $this->setting_option_values['group_courses_per_page_custom'],
					'default'        => '',
					'attrs'          => array(
						'step' => 1,
						'min'  => 0,
					),
					'parent_setting' => 'group_courses_per_page_enabled',
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => [
							'schema' => [
								'default'     => (int) $this->setting_option_values['group_courses_per_page_custom'],
								'description' => sprintf(
									// translators: placeholder: Courses per page.
									esc_html__( '%s per page. Requires the "courses_per_page_enabled" setting to be enabled.', 'amrlms' ),
									amrlms_get_custom_label( 'courses' )
								),
								'fieal_key'   => 'courses_per_page_custom',
								'type'        => 'integer',
							],
						],
					),
				),

				'group_courses_order_enabled'    => array(
					'name'                => 'group_courses_order_enabled',
					'label'               => sprintf(
						// translators: placeholder: Course.
						esc_html_x( 'Custom %s Order', 'placeholder: Course', 'amrlms' ),
						amrlms_get_custom_label( 'course' )
					),
					'type'                => 'checkbox-switch',
					'help_text'           => sprintf(
						// translators: placeholders: courses.
						esc_html_x( 'Customize the display order of %s.', 'placeholders: courses', 'amrlms' ),
						amrlms_get_custom_label_lower( 'courses' )
					),
					'options'             => array(
						''   => sprintf(
							// translators: placeholder: group course order by, group course order direction labels.
							esc_html_x( 'Using default sorting by %1$s in %2$s order', 'placeholder: group course order by, group course order direction labels.', 'amrlms' ),
							'<em>' .
							AmrLms_Settings_Section::get_section_setting_select_option_label( 'AmrLms_Settings_Groups_Management_Display', 'group_courses_orderby' )
							. '</em>',
							'<em>' .
							AmrLms_Settings_Section::get_section_setting_select_option_label( 'AmrLms_Settings_Groups_Management_Display', 'group_courses_order' )
							. '</em>'
						),
						'on' => '',
					),
					'value'               => $this->setting_option_values['group_courses_order_enabled'],
					'chial_section_state' => ( 'on' === $this->setting_option_values['group_courses_order_enabled'] ) ? 'open' : 'closed',
					'rest'                => [
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => [
							'schema' => [
								'default'     => false,
								'description' => esc_html(
									sprintf(
										// translators: placeholder: group label, courses label.
										__( 'Custom %1$s %2$s Order Enabled. This must be enabled when setting a custom order.', 'amrlms' ),
										amrlms_get_custom_label( 'group' ),
										amrlms_get_custom_label( 'courses' )
									)
								),
								'type'        => 'boolean',
							],
						],
					],
				),

				'group_courses_orderby'          => array(
					'name'           => 'group_courses_orderby',
					'label'          => esc_html__( 'Sort By', 'amrlms' ),
					'type'           => 'select',
					'options'        => array(
						''           => esc_html__( 'Use Default', 'amrlms' ) . ' ( ' . $group_courses_options_labels['orderby'] . ' )',
						'title'      => esc_html__( 'Title', 'amrlms' ),
						'date'       => esc_html__( 'Date', 'amrlms' ),
						'menu_order' => esc_html__( 'Menu Order', 'amrlms' ),
					),
					'default'        => '',
					'value'          => $this->setting_option_values['group_courses_orderby'],
					'parent_setting' => 'group_courses_order_enabled',
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'default'     => '',
								'description' => esc_html(
									sprintf(
										// translators: placeholder: group label, courses label.
										__( 'Custom %1$s %2$s Order By. This must be set when setting a custom order.', 'amrlms' ),
										amrlms_get_custom_label( 'group' ),
										amrlms_get_custom_label( 'courses' )
									)
								),
								'enum'        => [ '', 'title', 'date', 'menu_order' ],
								'fieal_key'   => 'courses_orderby',
								'type'        => 'string',
							),
						),
					),
				),
				'group_courses_order'            => array(
					'name'           => 'group_courses_order',
					'label'          => esc_html__( 'Order Direction', 'amrlms' ),
					'type'           => 'select',
					'options'        => array(
						''     => esc_html__( 'Use Default', 'amrlms' ) . ' ( ' . $group_courses_options_labels['order'] . ' )',
						'ASC'  => esc_html__( 'Ascending', 'amrlms' ),
						'DESC' => esc_html__( 'Descending', 'amrlms' ),
					),
					'default'        => '',
					'value'          => $this->setting_option_values['group_courses_order'],
					'parent_setting' => 'group_courses_order_enabled',
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'default'     => '',
								'description' => esc_html(
									sprintf(
										// translators: placeholder: group label, courses label.
										__( 'Custom %1$s %2$s Order Direction.', 'amrlms' ),
										amrlms_get_custom_label( 'group' ),
										amrlms_get_custom_label( 'courses' )
									)
								),
								'enum'        => [ '', 'ASC', 'DESC' ],
								'fieal_key'   => 'courses_order',
								'type'        => 'string',
							),
						),
					),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_metabox_key );

			parent::load_settings_fields();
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

				if ( ! isset( $settings_values['group_materials_enabled'] ) ) {
					$settings_values['group_materials_enabled'] = '';
				}

				if ( ! isset( $settings_values['group_materials'] ) ) {
					$settings_values['group_materials'] = '';
				}

				if ( 'on' !== $settings_values['group_materials_enabled'] ) {
					$settings_values['group_materials'] = '';
				}

				if ( ( 'on' === $settings_values['group_materials_enabled'] ) && ( empty( $settings_values['group_materials'] ) ) ) {
					$settings_values['group_materials_enabled'] = '';
				}

				/**
				 * Check Certificate choice.
				 */
				if ( ! isset( $settings_values['certificate'] ) ) {
					$settings_values['certificate'] = '';
				}
				if ( '-1' === $settings_values['certificate'] ) {
					$settings_values['certificate'] = '';
				}

				/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
				$settings_values = apply_filters( 'amrlms_settings_save_values', $settings_values, $this->settings_metabox_key );
			}

			return $settings_values;
		}

		// End of functions.
	}

	add_filter(
		'amrlms_post_settings_metaboxes_init_' . amrlms_get_post_type_slug( 'group' ),
		function( $metaboxes = array() ) {
			if ( ( ! isset( $metaboxes['AmrLms_Settings_Metabox_Group_Display_Content'] ) ) && ( class_exists( 'AmrLms_Settings_Metabox_Group_Display_Content' ) ) ) {
				$metaboxes['AmrLms_Settings_Metabox_Group_Display_Content'] = AmrLms_Settings_Metabox_Group_Display_Content::add_metabox_instance();
			}

			return $metaboxes;
		},
		50,
		1
	);
}
