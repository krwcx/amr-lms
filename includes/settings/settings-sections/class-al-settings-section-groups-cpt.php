<?php
/**
 * AmrLms Settings Section for Groups Custom Post Type Metabox.
 *
 * @since 3.2.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Groups_CPT' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Groups Custom Post Type Metabox.
	 *
	 * @since 3.2.0
	 */
	class AmrLms_Settings_Groups_CPT extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 3.2.0
		 */
		protected function __construct() {

			// What screen ID are we showing on.
			$this->settings_screen_id = 'groups_page_groups-options';

			// The page ID (different than the screen ID).
			$this->settings_page_id = 'groups-options';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_groups_cpt';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_groups_cpt';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'cpt_options';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Group.
				esc_html_x( '%s Custom Post Type Options', 'Group Custom Post Type Options', 'amrlms' ),
				amrlms_get_custom_label( 'group' )
			);

			// Used to show the section description above the fields. Can be empty.
			$this->settings_section_description = sprintf(
				// translators: placeholder: Group.
				esc_html_x( 'Control the Amr LMS %s Custom Post Type Options.', 'placeholder: Group', 'amrlms' ),
				amrlms_get_custom_label( 'group' )
			);

			add_filter( 'amrlms_settings_row_outside_before', array( $this, 'amrlms_settings_row_outside_before' ), 30, 2 );

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 3.2.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			if (
				! $this->setting_option_initialized
				&& empty( $this->setting_option_values )
			) {
				$al_prior_version = amrlms_data_upgrades_setting( 'prior_version' );

				$this->setting_option_values = array(
					'public'            => ( 'new' === $al_prior_version ) ? 'yes' : '',
					'include_in_search' => 'yes',
					'has_archive'       => 'yes',
					'has_feed'          => '',
					'supports'          => array( 'thumbnail', 'revisions' ),
				);
			}

			if ( ! isset( $this->setting_option_values['public'] ) ) {
				$this->setting_option_values['public'] = '';
			}

			if ( ! isset( $this->setting_option_values['include_in_search'] ) ) {
				if ( ( isset( $this->setting_option_values['exclude_from_search'] ) ) && ( 'yes' === $this->setting_option_values['exclude_from_search'] ) ) {
					$this->setting_option_values['include_in_search'] = '';
				} else {
					$this->setting_option_values['include_in_search'] = 'yes';
				}
			}

			if ( ! isset( $this->setting_option_values['has_archive'] ) ) {
				$this->setting_option_values['has_archive'] = 'yes';
			}

			if ( ! isset( $this->setting_option_values['has_feed'] ) ) {
				$this->setting_option_values['has_feed'] = '';
			}

			if ( ! isset( $this->setting_option_values['supports'] ) ) {
				$this->setting_option_values['supports'] = array( 'thumbnail', 'revisions' );
			}
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 3.2.0
		 */
		public function load_settings_fields() {
			$cpt_archive_url = home_url( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_Permalinks', 'groups' ) );
			$cpt_rss_url     = add_query_arg( 'post_type', 'amrlms-courses', get_post_type_archive_feed_link( 'post' ) );

			$this->setting_option_fields = array(
				'public'            => array(
					'name'      => 'public',
					'type'      => 'checkbox-switch',
					'label'     => esc_html__( 'Public', 'amrlms' ),
					'help_text' => sprintf(
						// translators: placeholder: Groups.
						esc_html_x( '%s are public on the front-end', 'placeholder: Groups', 'amrlms' ),
						amrlms_get_custom_label( 'groups' )
					),
					'value'     => $this->setting_option_values['public'],
					'options'   => array(
						'yes' => '',
					),
				),
				'include_in_search' => array(
					'name'      => 'include_in_search',
					'type'      => 'checkbox-switch',
					'label'     => sprintf(
						// translators: placeholder: Group.
						esc_html_x( '%s Search', 'placeholder: Group', 'amrlms' ),
						amrlms_get_custom_label( 'group' )
					),
					'help_text' => sprintf(
						// translators: placeholder: group.
						esc_html_x( 'Includes the %s post type in front end search results', 'placeholder: group', 'amrlms' ),
						amrlms_get_custom_label_lower( 'group' )
					),
					'value'     => $this->setting_option_values['include_in_search'],
					'options'   => array(
						'yes' => '',
					),
				),
				'has_archive'       => array(
					'name'                => 'has_archive',
					'type'                => 'checkbox-switch',
					'label'               => esc_html__( 'Archive Page', 'amrlms' ),
					'help_text'           => sprintf(
						// translators: placeholders: groups, link to WP Permalinks page.
						esc_html_x( 'Enables the front end archive page where all %1$s are listed. You must %2$s for the change to take effect.', 'placeholders: groups, link to WP Permalinks page', 'amrlms' ),
						amrlms_get_custom_label_lower( 'groups' ),
						'<a href="' . admin_url( 'options-permalink.php' ) . '">' . esc_html__( 're-save your permalinks', 'amrlms' ) . '</a>'
					),
					'value'               => $this->setting_option_values['has_archive'],
					'options'             => array(
						''    => '',
						'yes' => sprintf(
							// translators: placeholder: URL for CPT Archive.
							esc_html_x( 'Archive URL: %s', 'placeholder: URL for CPT Archive', 'amrlms' ),
							'<code><a target="blank" href="' . $cpt_archive_url . '">' . $cpt_archive_url . '</a></code>'
						),
					),
					'chial_section_state' => ( 'yes' === $this->setting_option_values['has_archive'] ) ? 'open' : 'closed',
				),
				'has_feed'          => array(
					'name'           => 'has_feed',
					'type'           => 'checkbox-switch',
					'label'          => esc_html__( 'RSS/Atom Feed', 'amrlms' ),
					'help_text'      => sprintf(
						// translators: placeholder: group.
						esc_html_x( 'Enables an RSS feed for all %s posts.', 'placeholder: group', 'amrlms' ),
						amrlms_get_custom_label_lower( 'group' )
					),
					'value'          => $this->setting_option_values['has_feed'],
					'options'        => array(
						''    => '',
						'yes' => sprintf(
							// translators: placeholder: URL for CPT Archive.
							esc_html_x( 'RSS Feed URL: %s', 'placeholder: URL for RSS Feed', 'amrlms' ),
							'<code><a target="blank" href="' . $cpt_rss_url . '">' . $cpt_rss_url . '</a></code>'
						),
					),
					'parent_setting' => 'has_archive',
				),
				'supports'          => array(
					'name'      => 'supports',
					'type'      => 'checkbox',
					'label'     => esc_html__( 'Editor Supported Settings', 'amrlms' ),
					'help_text' => esc_html__( 'Enables WordPress supported settings within the editor and theme.', 'amrlms' ),
					'value'     => $this->setting_option_values['supports'],
					'options'   => array(
						'thumbnail'     => esc_html__( 'Featured image', 'amrlms' ),
						'comments'      => esc_html__( 'Comments', 'amrlms' ),
						'custom-fields' => esc_html__( 'Custom Fields', 'amrlms' ),
						'revisions'     => esc_html__( 'Revisions', 'amrlms' ),
					),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Intercept the WP options save logic and check that we have a valid nonce.
		 *
		 * @since 3.2.0
		 *
		 * @param array  $new_values         Array of section fields values.
		 * @param array  $oal_values         Array of old values.
		 * @param string $setting_option_key Section option key should match $this->setting_option_key.
		 */
		public function section_pre_update_option( $new_values = '', $oal_values = '', $setting_option_key = '' ) {
			if ( $setting_option_key === $this->setting_option_key ) {
				$new_values = parent::section_pre_update_option( $new_values, $oal_values, $setting_option_key );
				if ( ! isset( $new_values['public'] ) ) {
					$new_values['public'] = '';
				}
				if ( ! isset( $new_values['include_in_search'] ) ) {
					$new_values['include_in_search'] = '';
				}

				if ( ! isset( $new_values['has_archive'] ) ) {
					$new_values['has_archive'] = '';
					$new_values['has_feed']    = '';
				}

				if ( ! isset( $new_values['has_feed'] ) ) {
					$new_values['has_feed'] = '';
				}

				if ( ! isset( $new_values['supports'] ) ) {
					$new_values['supports'] = array();
				}

				if ( 'yes' !== $new_values['public'] ) {
					$new_values['include_in_search'] = '';
					$new_values['has_archive']       = '';
					$new_values['has_feed']          = '';
				}

				if ( $new_values !== $oal_values ) {
					if ( ( ! isset( $oal_values['has_archive'] ) ) || ( $new_values['has_archive'] !== $oal_values['has_archive'] ) ) {
						amrlms_setup_rewrite_flush();
					}
				}
			}

			return $new_values;
		}

		/**
		 * Settings row outside before
		 *
		 * @since 3.2.0
		 *
		 * @param string $content    Content to show before row.
		 * @param array  $fieal_args Row field Args.
		 */
		public function amrlms_settings_row_outside_before( $content = '', $fieal_args = array() ) {
			if ( ( isset( $fieal_args['name'] ) ) && ( in_array( $fieal_args['name'], array( 'public' ), true ) ) && AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Groups_CPT', 'public' ) === '' ) {

				$content .= '<div class="al-settings-info-banner al-settings-info-banner-alert">';

				$message = sprintf(
					// translators: placeholder: group.
					esc_html_x(
						'%s is not set to public, set to Public to allow access on the front end.',
						'placeholder: group',
						'amrlms'
					),
					amrlms_get_custom_label( 'group' )
				);
				$content .= wpautop( wptexturize( do_shortcode( $message ) ) );
				$content .= '</div>';
			}
			return $content;
		}

		// End of functions.
	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Groups_CPT::add_section_instance();
	}
);
