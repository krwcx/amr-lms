<?php
/**
 * AmrLms Shortcode Section for Courses List [al_course_list].
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Shortcodes_Section' ) ) && ( ! class_exists( 'AmrLms_Shortcodes_Section_al_course_list' ) ) ) {
	/**
	 * Class AmrLms Shortcode Section for Courses List [al_course_list].
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Shortcodes_Section_al_course_list extends AmrLms_Shortcodes_Section /* phpcs:ignore PEAR.NamingConventions.ValidClassName.Invalid */ {

		/**
		 * Public constructor for class.
		 *
		 * @since 2.4.0
		 *
		 * @param array $fields_args Field Args.
		 */
		public function __construct( $fields_args = array() ) {
			$this->fields_args = $fields_args;

			$this->shortcodes_section_key = 'al_course_list';
			// translators: placeholder: Course.
			$this->shortcodes_section_title = sprintf( esc_html_x( '%s List', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) );
			$this->shortcodes_section_type  = 1;
			// translators: placeholders: courses, courses (URL slug).
			$this->shortcodes_section_description = sprintf( wp_kses_post( _x( 'This shortcode shows list of %1$s. You can use this shortcode on any page if you do not want to use the default <code>/%2$s/</code> page.', 'placeholders: courses, courses (URL slug)', 'amrlms' ) ), amrlms_get_custom_label_lower( 'courses' ), AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_Permalinks', 'courses' ) );

			parent::__construct();
		}

		/**
		 * Initialize the shortcode fields.
		 *
		 * @since 2.4.0
		 */
		public function init_shortcodes_section_fields() {
			$this->shortcodes_option_fields = array(
				'orderby'        => array(
					'id'        => $this->shortcodes_section_key . '_orderby',
					'name'      => 'orderby',
					'type'      => 'select',
					'label'     => esc_html__( 'Order by', 'amrlms' ),
					'help_text' => wp_kses_post( __( 'See <a target="_blank" href="https://codex.wordpress.org/Class_Reference/WP_Query#Order_.26_Orderby_Parameters">the full list of available orderby options here.</a>', 'amrlms' ) ),
					'value'     => 'ID',
					'options'   => array(
						'ID'         => esc_html__( 'ID - Order by post id. (default)', 'amrlms' ),
						'title'      => esc_html__( 'Title - Order by post title', 'amrlms' ),
						'date'       => esc_html__( 'Date - Order by post date', 'amrlms' ),
						'menu_order' => esc_html__( 'Menu - Order by Page Order Value', 'amrlms' ),
					),
				),
				'order'          => array(
					'id'        => $this->shortcodes_section_key . '_order',
					'name'      => 'order',
					'type'      => 'select',
					'label'     => esc_html__( 'Order', 'amrlms' ),
					'help_text' => esc_html__( 'Order', 'amrlms' ),
					'value'     => 'ID',
					'options'   => array(
						''    => esc_html__( 'DESC - highest to lowest values (default)', 'amrlms' ),
						'ASC' => esc_html__( 'ASC - lowest to highest values', 'amrlms' ),
					),
				),
				'num'            => array(
					'id'        => $this->shortcodes_section_key . '_num',
					'name'      => 'num',
					'type'      => 'number',
					// translators: placeholder: Courses.
					'label'     => sprintf( esc_html_x( '%s Per Page', 'placeholder: Courses', 'amrlms' ), AmrLms_Custom_Label::get_label( 'courses' ) ),
					// translators: placeholders: courses, default per page.
					'help_text' => sprintf( esc_html_x( '%1$s per page. Default is %2$d. Set to zero for all.', 'placeholders: courses, default per page', 'amrlms' ), AmrLms_Custom_Label::get_label( 'courses' ), AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_Per_Page', 'per_page' ) ),
					'value'     => '',
					'class'     => 'small-text',
					'attrs'     => array(
						'min'  => 0,
						'step' => 1,
					),
				),

				'price_type'     => array(
					'id'        => $this->shortcodes_section_key . '_price_type',
					'name'      => 'price_type',
					'type'      => 'multiselect',
					// translators: placeholder: Course Access Mode(s).
					'label'     => sprintf( esc_html_x( '%s Access Mode(s)', 'placeholder: Course Access Mode(s)', 'amrlms' ), amrlms_get_custom_label( 'courses' ) ),
					// translators: placeholder: course.
					'help_text' => sprintf( esc_html_x( 'Filter %s by access mode(s), Ctrl+click to deselect selected items.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
					'options'   => array(
						'open'   => esc_html__( 'Open', 'amrlms' ),
						'closed' => esc_html__( 'Closed', 'amrlms' ),
					),
				),
				'mycourses'      => array(
					'id'        => $this->shortcodes_section_key . '_mycourses',
					'name'      => 'mycourses',
					'type'      => 'select',
					// translators: placeholder: Courses.
					'label'     => sprintf( esc_html_x( 'My %s', 'placeholder: Courses', 'amrlms' ), AmrLms_Custom_Label::get_label( 'courses' ) ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'show current user\'s %s.', 'placeholders: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
					'options'   => array(
						// translators: placeholders: courses.
						''             => sprintf( esc_html_x( 'Show All %s (default)', 'placeholders: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'Courses' ) ),
						// translators: placeholders: courses.
						'enrolled'     => sprintf( esc_html_x( 'Show Enrolled %s only', 'placeholders: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'Courses' ) ),
						// translators: placeholders: courses.
						'not-enrolled' => sprintf( esc_html_x( 'Show not-Enrolled %s only', 'placeholders: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'Courses' ) ),
					),
				),
				'status'         => array(
					'id'        => $this->shortcodes_section_key . '_status',
					'name'      => 'status',
					'type'      => 'multiselect',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( 'All %s Status', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'Filter %s by status, Ctrl+click to deselect selected items.', 'placeholders: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => array( 'not_started', 'in_progress', 'completed' ),
					'options'   => array(
						'not_started' => esc_html__( 'Not Started', 'amrlms' ),
						'in_progress' => esc_html__( 'In Progress', 'amrlms' ),
						'completed'   => esc_html__( 'Completed', 'amrlms' ),
					),
				),
				'show_content'   => array(
					'id'        => $this->shortcodes_section_key . 'show_content',
					'name'      => 'show_content',
					'type'      => 'select',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( 'Show %s Content', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholder: course.
					'help_text' => sprintf( esc_html_x( 'shows %s content.', 'placeholder: course', 'amrlms' ), amrlms_get_custom_label_lower( 'course' ) ),
					'value'     => 'true',
					'options'   => array(
						''      => esc_html__( 'Yes (default)', 'amrlms' ),
						'false' => esc_html__( 'No', 'amrlms' ),
					),
				),
				'show_thumbnail' => array(
					'id'        => $this->shortcodes_section_key . '_show_thumbnail',
					'name'      => 'show_thumbnail',
					'type'      => 'select',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( 'Show %s Thumbnail', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholder: course.
					'help_text' => sprintf( esc_html_x( 'shows a %s thumbnail.', 'placeholder: course', 'amrlms' ), amrlms_get_custom_label_lower( 'course' ) ),
					'value'     => 'true',
					'options'   => array(
						''      => esc_html__( 'Yes (default)', 'amrlms' ),
						'false' => esc_html__( 'No', 'amrlms' ),
					),
				),
			);

			if ( defined( 'AMRLMS_COURSE_GRID_FILE' ) ) {
				$this->shortcodes_option_fields['col'] = array(
					'id'        => $this->shortcodes_section_key . '_col',
					'name'      => 'col',
					'type'      => 'number',
					'label'     => esc_html__( 'Columns', 'amrlms' ),
					// translators: placeholder: course.
					'help_text' => sprintf( esc_html_x( 'number of columns to show when using %s grid addon', 'placeholder: course', 'amrlms' ), amrlms_get_custom_label_lower( 'course' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);
			}

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Taxonomies', 'al_course_category' ) == 'yes' ) {

				$this->shortcodes_option_fields['course_category_name'] = array(
					'id'        => $this->shortcodes_section_key . 'course_category_name',
					'name'      => 'course_category_name',
					'type'      => 'text',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( '%s Category Slug', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned category slug.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
				);

				$this->shortcodes_option_fields['course_cat'] = array(
					'id'        => $this->shortcodes_section_key . 'course_cat',
					'name'      => 'course_cat',
					'type'      => 'number',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( '%s Category ID', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned category id.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);

				$this->shortcodes_option_fields['course_categoryselector'] = array(
					'id'        => $this->shortcodes_section_key . 'course_categoryselector',
					'name'      => 'course_categoryselector',
					'type'      => 'checkbox',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( '%s Category Selector', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholder: course.
					'help_text' => sprintf( esc_html_x( 'shows a %s category dropdown.', 'placeholder: course', 'amrlms' ), amrlms_get_custom_label_lower( 'course' ) ),
					'value'     => '',
					'options'   => array(
						'true' => esc_html__( 'Yes', 'amrlms' ),
					),
				);
			}

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Taxonomies', 'al_course_tag' ) == 'yes' ) {
				$this->shortcodes_option_fields['course_tag'] = array(
					'id'        => $this->shortcodes_section_key . 'course_tag',
					'name'      => 'course_tag',
					'type'      => 'text',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( '%s Tag Slug', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned tag slug.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
				);

				$this->shortcodes_option_fields['course_tag_id'] = array(
					'id'        => $this->shortcodes_section_key . 'course_tag_id',
					'name'      => 'course_tag_id',
					'type'      => 'number',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( '%s Tag ID', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned tag id.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);
			}

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Taxonomies', 'wp_post_category' ) == 'yes' ) {

				$this->shortcodes_option_fields['category_name'] = array(
					'id'        => $this->shortcodes_section_key . 'category_name',
					'name'      => 'category_name',
					'type'      => 'text',
					'label'     => esc_html__( 'WP Category Slug', 'amrlms' ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned WP category slug.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
				);

				$this->shortcodes_option_fields['cat'] = array(
					'id'        => $this->shortcodes_section_key . 'cat',
					'name'      => 'cat',
					'type'      => 'number',
					'label'     => esc_html__( 'WP Category ID', 'amrlms' ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned WP category id.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);

				$this->shortcodes_option_fields['categoryselector'] = array(
					'id'        => $this->shortcodes_section_key . 'categoryselector',
					'name'      => 'categoryselector',
					'type'      => 'checkbox',
					'label'     => esc_html__( 'WP Category Selector', 'amrlms' ),
					'help_text' => esc_html__( 'shows a WP category dropdown.', 'amrlms' ),
					'value'     => '',
					'options'   => array(
						'true' => esc_html__( 'Yes', 'amrlms' ),
					),
				);
			}

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Taxonomies', 'wp_post_tag' ) == 'yes' ) {
				$this->shortcodes_option_fields['tag'] = array(
					'id'        => $this->shortcodes_section_key . 'tag',
					'name'      => 'tag',
					'type'      => 'text',
					'label'     => esc_html__( 'WP Tag Slug', 'amrlms' ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned WP tag slug.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
				);

				$this->shortcodes_option_fields['tag_id'] = array(
					'id'        => $this->shortcodes_section_key . 'tag_id',
					'name'      => 'tag_id',
					'type'      => 'number',
					'label'     => esc_html__( 'WP Tag ID', 'amrlms' ),
					// translators: placeholder: courses.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned WP tag id.', 'placeholder: courses', 'amrlms' ), amrlms_get_custom_label_lower( 'courses' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);
			}

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->shortcodes_option_fields = apply_filters( 'amrlms_settings_fields', $this->shortcodes_option_fields, $this->shortcodes_section_key );

			parent::init_shortcodes_section_fields();
		}

		/**
		 * Show Shortcode section footer extra
		 *
		 * @since 2.4.0
		 */
		public function show_shortcodes_section_footer_extra() {
			?>
			<script>
				jQuery( function() {
					if ( jQuery( 'form#amrlms_shortcodes_form_al_course_list select#al_course_list_mycourses' ).length) {
						jQuery( 'form#amrlms_shortcodes_form_al_course_list select#al_course_list_mycourses').on( 'change', function() {
							var selected = jQuery(this).val();
							if ( selected == 'enrolled' ) {
								jQuery( 'form#amrlms_shortcodes_form_al_course_list #al_course_list_status_field select option').attr('selected', true);
								jQuery( 'form#amrlms_shortcodes_form_al_course_list #al_course_list_status_field').slideDown();
							} else {
								jQuery( 'form#amrlms_shortcodes_form_al_course_list #al_course_list_status_field').hide();
								jQuery( 'form#amrlms_shortcodes_form_al_course_list #al_course_list_status_field select').val('');
							}
						});
						jQuery( 'form#amrlms_shortcodes_form_al_course_list select#al_course_list_mycourses').change();
					}
				});
			</script>
			<?php
		}
	}
}
