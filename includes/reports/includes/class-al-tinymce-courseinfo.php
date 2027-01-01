<?php
/**
 * ProPanel Shortcodes Section.
 *
 * @since 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;

if ( ( class_exists( 'AmrLms_Shortcodes_Section' ) ) && ( ! class_exists( 'AmrLms_Shortcodes_Section_al_propanel' ) ) ) {
	class AmrLms_Shortcodes_Section_al_propanel extends AmrLms_Shortcodes_Section {
		function __construct( $fields_args = array() ) {
			$this->fields_args = $fields_args;

			$this->shortcodes_section_key         = 'al_propanel';
			$this->shortcodes_section_title       = esc_html__( 'Reports', 'amrlms' );
			$this->shortcodes_section_type        = 1;
			$this->shortcodes_section_description = esc_html__( 'This shortcode displays reporting widgets.', 'amrlms' );

			parent::__construct();
		}

		function init_shortcodes_section_fields() {
			$this->shortcodes_option_fields = array(
				'widget'         => array(
					'id'        => $this->shortcodes_section_key . '_widget',
					'name'      => 'widget',
					'type'      => 'select',
					// translators: Reports Widget.
					'label'     => esc_html_x( 'Widget', 'Reports Widget', 'amrlms' ),
					'help_text' => esc_html__( 'Select which Reports widget to display', 'amrlms' ),
					'value'     => '',
					'options'   => array(
						// translators: Reports widget shortcode.
						'link'           => esc_html_x( 'Link to Reports Full Page', 'Reports widget shortcode', 'amrlms' ),
						// translators: Reports widget shortcode.
						'overview'       => esc_html_x( 'Overview Widget', 'Reports widget shortcode', 'amrlms' ),
						// translators: Reports widget shortcode.
						'filtering'      => esc_html_x( 'Filtering Widget', 'Reports widget shortcode', 'amrlms' ),
						// translators: Reports widget shortcode.
						'reporting'      => esc_html_x( 'Reporting Widget', 'Reports widget shortcode', 'amrlms' ),
						// translators: Reports widget shortcode.
						'activity'       => esc_html_x( 'Activity Widget', 'Reports widget shortcode', 'amrlms' ),
						// translators: Reports widget shortcode.
						'progress_chart' => esc_html_x( 'Progress Chart Widget', 'Reports widget shortcode', 'amrlms' ),
					),
				),
				'filter_groups'  => array(
					'id'        => $this->shortcodes_section_key . '_filter_groups',
					'name'      => 'filter_groups',
					'type'      => 'number',
					'label'     => esc_html__( 'Filter Groups', 'amrlms' ),
					'help_text' => esc_html__( 'Filter Widget by Group ID', 'amrlms' ),
					'value'     => '',
				),

				'filter_courses' => array(
					'id'        => $this->shortcodes_section_key . '_filter_courses',
					'name'      => 'filter_courses',
					'type'      => 'number',
					'label'     => sprintf(
										// translators: placeholder: Course.
						esc_html_x( 'Filter %s', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' )
					),
					'help_text' => sprintf(
										// translators: placeholder: Course.
						esc_html_x( 'Filter Widget by %s ID', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' )
					),
					'value'     => '',
				),

				'filter_users'   => array(
					'id'        => $this->shortcodes_section_key . '_filter_users',
					'name'      => 'filter_users',
					'type'      => 'number',
					'label'     => esc_html__( 'Filter Users', 'amrlms' ),
					'help_text' => esc_html__( 'Filter Widget by User ID', 'amrlms' ),
					'value'     => '',
				),

				'filter_status'  => array(
					'id'        => $this->shortcodes_section_key . '_filter_status',
					'name'      => 'filter_status',
					'type'      => 'select',
					'label'     => sprintf(
										// translators: placeholder: Course.
						esc_html_x( 'Filter %s Status', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' )
					),
					'help_text' => sprintf(
										// translators: placeholder: Course.
						esc_html_x( 'Filter Widget by %s Status', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' )
					),
					'value'     => '',
					// 'attrs'           =>  array( 'multiple' => 'multiple' ),
					'options'   => array(
						// translators: Course status - All Statuses.
						''            => esc_html_x( 'All Statuses', 'Course status - All Statuses', 'amrlms' ),
						// translators: Course status - Not Started.
						'not-started' => esc_html_x( 'Not Started', 'Course status - Not Started', 'amrlms' ),
						// translators: Course status - In Progress.
						'in-progress' => esc_html_x( 'In Progress', 'Course status - In Progress', 'amrlms' ),
						// translators: Course status - Completed.
						'completed'   => esc_html_x( 'Completed', 'Course status - Completed', 'amrlms' ),
					),

				),

				'display_chart'  => array(
					'id'        => $this->shortcodes_section_key . '_display_chart',
					'name'      => 'display_chart',
					'type'      => 'select',
					'label'     => esc_html__( 'Display Chart', 'amrlms' ),
					'help_text' => esc_html__( 'Display Chart Orientation', 'amrlms' ),
					'value'     => '',
					'options'   => array(
						// translators: Chart orientation.
						''             => esc_html_x( 'Stacked (default)', 'Chart orientation', 'amrlms' ),
						// translators: Chart orientation.
						'side-by-side' => esc_html_x( 'Side by Side', 'Chart orientation', 'amrlms' ),
					),

				),
				'per_page'       => array(
					'id'        => $this->shortcodes_section_key . '_per_page',
					'name'      => 'per_page',
					'type'      => 'number',
					// translators: Pagination for Widget output.
					'label'     => esc_html_x( 'Per Page', 'Pagination for Widget output', 'amrlms' ),
					// translators: Reports Widget.
					'help_text' => esc_html_x( 'Pagination for Widget output', 'Reports Widget', 'amrlms' ),
					'value'     => '',
				),
			);

			$this->shortcodes_option_fields = apply_filters( 'amrlms_settings_fields', $this->shortcodes_option_fields, $this->shortcodes_section_key );

			parent::init_shortcodes_section_fields();
		}

		function show_shortcodes_section_footer_extra() {
			?>
			<script>
				jQuery(document).ready(function() {
					if ( jQuery( 'form#amrlms_shortcodes_form_al_propanel select#al_propanel_widget' ).length) {
						jQuery( 'form#amrlms_shortcodes_form_al_propanel select#al_propanel_widget').change( function() {
							var selected_widget = jQuery(this).val();

							jQuery( 'form#amrlms_shortcodes_form_al_propanel input#al_propanel_filter_groups').val('');
							jQuery( 'form#amrlms_shortcodes_form_al_propanel input#al_propanel_filter_courses').val('');
							jQuery( 'form#amrlms_shortcodes_form_al_propanel input#al_propanel_filter_users').val('');
							jQuery( 'form#amrlms_shortcodes_form_al_propanel select#al_propanel_filter_status').val('');
							jQuery( 'form#amrlms_shortcodes_form_al_propanel select#al_propanel_display_chart').val('');
							jQuery( 'form#amrlms_shortcodes_form_al_propanel input#al_propanel_per_page').val('');

							if ( ( selected_widget == 'reporting' ) || ( selected_widget == 'activity' ) || ( selected_widget == 'progress_chart' ) ) {
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_groups_field').slideDown();
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_courses_field').slideDown();
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_users_field').slideDown();

								if ( selected_widget == 'progress_chart' ) {
									jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_display_chart_field').slideDown();
									jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_status_field').hide();
									jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_per_page_field').hide();
								} else {
									jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_display_chart_field').hide();
									jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_status_field').slideDown();
									jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_per_page_field').slideDown();
								}

								if ( ( selected_widget == 'progress_chart' ) || ( selected_widget == 'reporting' ) ) {
									if ( !jQuery( 'form#amrlms_shortcodes_form_al_propanel p#required-message').length ) {
										jQuery( '<p id="required-message" style="color: red;"><?php esc_html_e( 'When using the "reporting" or "progress_chart" widget shortcodes, a selection from the Group, Course or User filters is recommended unless also using the "filtering" widget shortcode on the same page.', 'amrlms' ); ?></p>' ).insertBefore( 'form#amrlms_shortcodes_form_al_propanel .amrlms_shortcodes_section' );
									}
									jQuery( 'form#amrlms_shortcodes_form_al_propanel p#required-message').show();
								} else {
									if ( jQuery( 'form#amrlms_shortcodes_form_al_propanel p#required-message').length ) {
										jQuery( 'form#amrlms_shortcodes_form_al_propanel p#required-message').hide();
									}
								}

							} else {
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_groups_field').hide();
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_courses_field').hide();
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_users_field').hide();
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_filter_status_field').hide();
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_display_chart_field').hide();
								jQuery( 'form#amrlms_shortcodes_form_al_propanel #al_propanel_per_page_field').hide();

								if ( jQuery( 'form#amrlms_shortcodes_form_al_propanel p#required-message').length ) {
									jQuery( 'form#amrlms_shortcodes_form_al_propanel p#required-message').hide();
								}
							}
						});
						jQuery( 'form#amrlms_shortcodes_form_al_propanel select#al_propanel_widget').change();
					}
				});
			</script>
			<?php
		}
	}
}

