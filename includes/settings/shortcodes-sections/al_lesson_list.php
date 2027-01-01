<?php
/**
 * AmrLms Shortcode Section for Lessons List [al_lesson_list].
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Shortcodes_Section' ) ) && ( ! class_exists( 'AmrLms_Shortcodes_Section_al_lesson_list' ) ) ) {
	/**
	 * Class AmrLms Shortcode Section for Lessons List [al_lesson_list].
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Shortcodes_Section_al_lesson_list extends AmrLms_Shortcodes_Section /* phpcs:ignore PEAR.NamingConventions.ValidClassName.Invalid */ {

		/**
		 * Public constructor for class.
		 *
		 * @since 2.4.0
		 *
		 * @param array $fields_args Field Args.
		 */
		public function __construct( $fields_args = array() ) {
			$this->fields_args = $fields_args;

			$this->shortcodes_section_key = 'al_lesson_list';
			// translators: placeholder: Lesson.
			$this->shortcodes_section_title = sprintf( esc_html_x( '%s List', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) );
			$this->shortcodes_section_type  = 1;
			// translators: placeholders: lessons, lessons (URL slug).
			$this->shortcodes_section_description = sprintf( wp_kses_post( _x( 'This shortcode shows list of %1$s. You can use this shortcode on any page if you do not want to use the default <code>/%2$s/</code> page.', 'placeholders: lessons, lessons (URL slug)', 'amrlms' ) ), amrlms_get_custom_label_lower( 'lessons' ), AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_Permalinks', 'lessons' ) );
			parent::__construct();
		}

		/**
		 * Initialize the shortcode fields.
		 *
		 * @since 2.4.0
		 */
		public function init_shortcodes_section_fields() {
			$this->shortcodes_option_fields = array(

				'course_id'      => array(
					'id'        => $this->shortcodes_section_key . '_course_id',
					'name'      => 'course_id',
					'type'      => 'number',
					// translators: placeholder: Course.
					'label'     => sprintf( esc_html_x( '%s ID', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ),
					// translators: placeholders: Course, Courses.
					'help_text' => sprintf( esc_html_x( 'Enter single %1$s ID. Leave blank for all %2$s.', 'placeholders: Course, Courses', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ), AmrLms_Custom_Label::get_label( 'courses' ) ),
					'value'     => '',
					'class'     => 'small-text',
				),
				'orderby'        => array(
					'id'        => $this->shortcodes_section_key . '_orderby',
					'name'      => 'orderby',
					'type'      => 'select',
					'label'     => esc_html__( 'Order by', 'amrlms' ),
					'help_text' => wp_kses_post( __( 'See <a target="_blank" href="https://codex.wordpress.org/Class_Reference/WP_Query#Order_.26_Orderby_Parameters">the full list of available orderby options here.</a>', 'amrlms' ) ),
					'value'     => 'ID',
					'options'   => array(
						// translators: placeholder: course.
						''           => sprintf( esc_html_x( 'Order by %s. (default)', 'placeholder: course', 'amrlms' ), amrlms_get_custom_label_lower( 'course' ) ),
						'id'         => esc_html__( 'ID - Order by post id.', 'amrlms' ),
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
						// translators: placeholder: course.
						''     => sprintf( esc_html_x( 'Order per %s (default)', 'placeholder: course', 'amrlms' ), amrlms_get_custom_label_lower( 'course' ) ),
						'DESC' => esc_html__( 'DESC - highest to lowest values', 'amrlms' ),
						'ASC'  => esc_html__( 'ASC - lowest to highest values', 'amrlms' ),
					),
				),
				'num'            => array(
					'id'        => $this->shortcodes_section_key . '_num',
					'name'      => 'num',
					'type'      => 'number',
					// translators: placeholder: Lessons.
					'label'     => sprintf( esc_html_x( '%s Per Page', 'placeholder: Lessons', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lessons' ) ),
					// translators: placeholders: Lessons, default per page.
					'help_text' => sprintf( esc_html_x( '%1$s per page. Default is %2$d. Set to zero for all.', 'placeholders: Lessons, default per page', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lessons' ), AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_Per_Page', 'per_page' ) ),
					'value'     => '',
					'class'     => 'small-text',
					'attrs'     => array(
						'min'  => 0,
						'step' => 1,
					),
				),
				'show_content'   => array(
					'id'        => $this->shortcodes_section_key . 'show_content',
					'name'      => 'show_content',
					'type'      => 'select',
					// translators: placeholder: Lesson.
					'label'     => sprintf( esc_html_x( 'Show %s Content', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
					// translators: placeholder: lesson.
					'help_text' => sprintf( esc_html_x( 'show %s content.', 'placeholders: lesson', 'amrlms' ), amrlms_get_custom_label_lower( 'lesson' ) ),
					'value'     => 'true',
					'options'   => array(
						''      => esc_html__( 'Yes (default)', 'amrlms' ),
						'false' => esc_html__( 'No', 'amrlms' ),
					),
				),
				'show_thumbnail' => array(
					'id'        => $this->shortcodes_section_key . 'show_thumbnail',
					'name'      => 'show_thumbnail',
					'type'      => 'select',
					// translators: placeholder: Lesson.
					'label'     => sprintf( esc_html_x( 'Show %s Thumbnail', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
					// translators: placeholder: lesson.
					'help_text' => sprintf( esc_html_x( 'shows a %s thumbnail.', 'placeholders: lesson', 'amrlms' ), amrlms_get_custom_label_lower( 'lesson' ) ),
					'value'     => 'true',
					'options'   => array(
						''      => esc_html__( 'Yes (default)', 'amrlms' ),
						'false' => esc_html__( 'No', 'amrlms' ),
					),
				),

			);

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Builder', 'shared_steps' ) != 'yes' ) {
				foreach ( $this->shortcodes_option_fields['orderby']['options'] as $option_key => $option_label ) {
					if ( empty( $option_key ) ) {
						unset( $this->shortcodes_option_fields['orderby']['options'][ $option_key ] );
					}
				}

				foreach ( $this->shortcodes_option_fields['order']['options'] as $option_key => $option_label ) {
					if ( empty( $option_key ) ) {
						unset( $this->shortcodes_option_fields['order']['options'][ $option_key ] );
					}
				}
			}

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

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Lessons_Taxonomies', 'al_lesson_category' ) == 'yes' ) {
				$this->shortcodes_option_fields['lesson_cat'] = array(
					'id'        => $this->shortcodes_section_key . '_lesson_cat',
					'name'      => 'lesson_cat',
					'type'      => 'number',
					// translators: placeholder: Lesson.
					'label'     => sprintf( esc_html_x( '%s Category ID', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
					// translators: placeholder: lessons.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned category id.', 'placeholder: lessons', 'amrlms' ), amrlms_get_custom_label_lower( 'lessons' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);

				$this->shortcodes_option_fields['lesson_category_name'] = array(
					'id'        => $this->shortcodes_section_key . '_lesson_category_name',
					'name'      => 'lesson_category_name',
					'type'      => 'text',
					// translators: placeholder: Lesson.
					'label'     => sprintf( esc_html_x( '%s Category Slug', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
					// translators: placeholder: lessons.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned category slug.', 'placeholders: lessons', 'amrlms' ), amrlms_get_custom_label_lower( 'lessons' ) ),
					'value'     => '',
				);

				$this->shortcodes_option_fields['lesson_categoryselector'] = array(
					'id'        => $this->shortcodes_section_key . '_lesson_categoryselector',
					'name'      => 'lesson_categoryselector',
					'type'      => 'checkbox',
					// translators: placeholder: Lesson.
					'label'     => sprintf( esc_html_x( '%s Category Selector', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
					// translators: placeholder: lesson.
					'help_text' => sprintf( esc_html_x( 'shows a %s category dropdown.', 'placeholder: lesson', 'amrlms' ), amrlms_get_custom_label_lower( 'lesson' ) ),
					'value'     => '',
					'options'   => array(
						'true' => esc_html__( 'Yes', 'amrlms' ),
					),
				);
			}

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Lessons_Taxonomies', 'al_lesson_tag' ) == 'yes' ) {
				$this->shortcodes_option_fields['lesson_tag_id'] = array(
					'id'        => $this->shortcodes_section_key . '_lesson_tag_id',
					'name'      => 'lesson_tag_id',
					'type'      => 'number',
					// translators: placeholder: Lesson.
					'label'     => sprintf( esc_html_x( '%s Tag ID', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'Lesson' ) ),
					// translators: placeholder: lessons.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned tag id.', 'placeholders: lessons', 'amrlms' ), amrlms_get_custom_label_lower( 'lessons' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);

				$this->shortcodes_option_fields['lesson_tag'] = array(
					'id'        => $this->shortcodes_section_key . '_lesson_tag',
					'name'      => 'lesson_tag',
					'type'      => 'text',
					// translators: placeholder: Lesson.
					'label'     => sprintf( esc_html_x( '%s Tag Slug', 'placeholder: Lesson', 'amrlms' ), AmrLms_Custom_Label::get_label( 'lesson' ) ),
					// translators: placeholder: lessons.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned tag slug.', 'placeholder: lessons', 'amrlms' ), amrlms_get_custom_label_lower( 'lessons' ) ),
					'value'     => '',
				);
			}

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Lessons_Taxonomies', 'wp_post_category' ) == 'yes' ) {

				$this->shortcodes_option_fields['cat'] = array(
					'id'        => $this->shortcodes_section_key . '_cat',
					'name'      => 'cat',
					'type'      => 'number',
					'label'     => esc_html__( 'WP Category ID', 'amrlms' ),
					// translators: placeholder: lessons.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned WP category id.', 'placeholder: lessons', 'amrlms' ), amrlms_get_custom_label_lower( 'lessons' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);

				$this->shortcodes_option_fields['category_name'] = array(
					'id'        => $this->shortcodes_section_key . '_category_name',
					'name'      => 'category_name',
					'type'      => 'text',
					'label'     => esc_html__( 'WP Category Slug', 'amrlms' ),
					// translators: placeholder: lessons.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned WP category slug.', 'placeholder: lessons', 'amrlms' ), amrlms_get_custom_label_lower( 'lessons' ) ),
					'value'     => '',
				);

				$this->shortcodes_option_fields['categoryselector'] = array(
					'id'        => $this->shortcodes_section_key . '_categoryselector',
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

			if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Lessons_Taxonomies', 'wp_post_tag' ) == 'yes' ) {
				$this->shortcodes_option_fields['tag'] = array(
					'id'        => $this->shortcodes_section_key . '_tag',
					'name'      => 'tag',
					'type'      => 'text',
					'label'     => esc_html__( 'WP Tag Slug', 'amrlms' ),
					// translators: placeholder: lessons.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned WP tag slug.', 'placeholder: lessons', 'amrlms' ), amrlms_get_custom_label_lower( 'lessons' ) ),
					'value'     => '',
				);

				$this->shortcodes_option_fields['tag_id'] = array(
					'id'        => $this->shortcodes_section_key . '_tag_id',
					'name'      => 'tag_id',
					'type'      => 'number',
					'label'     => esc_html__( 'WP Tag ID', 'amrlms' ),
					// translators: placeholder: lessons.
					'help_text' => sprintf( esc_html_x( 'shows %s with mentioned WP tag id.', 'placeholder: lessons', 'amrlms' ), amrlms_get_custom_label_lower( 'lessons' ) ),
					'value'     => '',
					'class'     => 'small-text',
				);
			}

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->shortcodes_option_fields = apply_filters( 'amrlms_settings_fields', $this->shortcodes_option_fields, $this->shortcodes_section_key );

			parent::init_shortcodes_section_fields();
		}
	}
}
