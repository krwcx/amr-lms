<?php
/**
 * Enqueue scripts and stylesheets for Blocks
 *
 * @package AmrLms
 * @since 2.5.8
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueues block editor styles and scripts.
 *
 * Fires on `enqueue_block_assets` hook.
 *
 * @since 2.5.8
 */
function amrlms_editor_scripts() {
	if ( ! is_admin() ) {
		return;
	}

	// Make paths variables so we don't write em twice ;).
	$amrlms_block_path         = '../assets/js/index.js';
	$amrlms_editor_style_path  = '../assets/css/blocks.editor.css';
	$amrlms_block_dependencies = include dirname( dirname( __FILE__ ) ) . '/assets/js/index.asset.php';

	// Enqueue the bundled block JS file.
	wp_enqueue_script(
		'amrlms-blocks-js',
		plugins_url( $amrlms_block_path, __FILE__ ),
		$amrlms_block_dependencies['dependencies'],
		AMRLMS_SCRIPT_VERSION_TOKEN,
		true
	);

	// @TODO: This needs to move to an external JS library since it will be used globally.
	$amrlms = array(
		'settings' => array(),
	);

	$amrlms_settings['version'] = AMRLMS_VERSION;

	$amrlms_settings['settings']['custom_labels'] = AmrLms_Settings_Section_Custom_Labels::get_section_settings_all();
	if ( ( is_array( $amrlms_settings['settings']['custom_labels'] ) ) && ( ! empty( $amrlms_settings['settings']['custom_labels'] ) ) ) {
		foreach ( $amrlms_settings['settings']['custom_labels'] as $key => $val ) {
			if ( empty( $val ) ) {
				$amrlms_settings['settings']['custom_labels'][ $key ] = AmrLms_Custom_Label::get_label( $key );
				if ( substr( $key, 0, strlen( 'button' ) ) != 'button' ) {
					$amrlms_settings['settings']['custom_labels'][ $key . '_lower' ] = amrlms_get_custom_label_lower( $key );
					$amrlms_settings['settings']['custom_labels'][ $key . '_slug' ]  = amrlms_get_custom_label_slug( $key );
				}
			}
		}
	}

	$amrlms_settings['settings']['per_page']            = AmrLms_Settings_Section_General_Per_Page::get_section_settings_all();
	$amrlms_settings['settings']['courses_taxonomies']  = AmrLms_Settings_Courses_Taxonomies::get_section_settings_all();
	$amrlms_settings['settings']['lessons_taxonomies']  = AmrLms_Settings_Lessons_Taxonomies::get_section_settings_all();
	$amrlms_settings['settings']['topics_taxonomies']   = AmrLms_Settings_Topics_Taxonomies::get_section_settings_all();
	$amrlms_settings['settings']['quizzes_taxonomies']  = AmrLms_Settings_Quizzes_Taxonomies::get_section_settings_all();
	$amrlms_settings['settings']['groups_taxonomies']   = AmrLms_Settings_Groups_Taxonomies::get_section_settings_all();
	$amrlms_settings['settings']['groups_cpt']          = array( 'public' => AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Groups_CPT', 'public' ) );

	// Templates - Added AMR LMS v4.0.0.
	$amrlms_settings['templates'] = array(
		'active' => AmrLms_Theme_Register::get_active_theme_key(),
	);

	$themes = AmrLms_Theme_Register::get_themes();
	if ( ! is_array( $themes ) ) {
		$themes = array();
	}

	$themes_list = array();
	foreach ( $themes as $theme ) {
		$amrlms_settings['templates']['list'][ $theme['theme_key'] ] = $theme['theme_name'];
	}

	/**
	 * Include the AMR LMS post types with key.
	 *
	 * @since 4.0.0
	 */
	$amrlms_settings['post_types'] = AMRLMS_Post_Types::get_all_post_types_set();

	$amrlms_settings['plugins'] = array();

	$amrlms_settings['plugins']['amrlms-core']            = array();
	$amrlms_settings['plugins']['amrlms-core']['version'] = AMRLMS_VERSION;

	$amrlms_settings['plugins']['amrlms-course-grid']                = array();
	$amrlms_settings['plugins']['amrlms-course-grid']['enabled']     = amrlms_enqueue_course_grid_scripts();
	$amrlms_settings['plugins']['amrlms-course-grid']['col_default'] = 3;
	$amrlms_settings['plugins']['amrlms-course-grid']['col_max']     = 12;

	if ( true === $amrlms_settings['plugins']['amrlms-course-grid']['enabled'] ) {
		if ( defined( 'AMRLMS_COURSE_GRID_COLUMNS' ) ) {
			$col_default = intval( AMRLMS_COURSE_GRID_COLUMNS );
			if ( ( ! empty( $col_default ) ) && ( $col_default > 0 ) ) {
				$amrlms_settings['plugins']['amrlms-course-grid']['col_default'] = $col_default;
			}
		}

		if ( defined( 'AMRLMS_COURSE_GRID_MAX_COLUMNS' ) ) {
			$col_max = intval( AMRLMS_COURSE_GRID_MAX_COLUMNS );
			if ( ( ! empty( $col_max ) ) && ( $col_max > 0 ) ) {
				$amrlms_settings['plugins']['amrlms-course-grid']['col_max'] = $col_max;
			}
		}
	}

	$amrlms_settings['meta']                   = array();
	$amrlms_settings['meta']['posts_per_page'] = get_option( 'posts_per_page' ); // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page

	$amrlms_settings['meta']['post']              = array();
	$amrlms_settings['meta']['post']['post_id']   = 0;
	$amrlms_settings['meta']['post']['post_type'] = '';
	$amrlms_settings['meta']['post']['editing']   = '';
	$amrlms_settings['meta']['post']['course_id'] = 0;

	if ( is_admin() ) {
		$current_screen = get_current_screen();
		if ( 'post' === $current_screen->base ) {

			global $post, $post_type, $editing;
			$amrlms_settings['meta']['post'] = array();

			$amrlms_settings['meta']['post']['post_id']   = $post->ID;
			$amrlms_settings['meta']['post']['post_type'] = $post_type;
			$amrlms_settings['meta']['post']['editing']   = $editing;

			$amrlms_settings['meta']['post']['course_id'] = 0;

			if ( ! empty( $post_type ) ) {
				$course_post_types = AMRLMS_Post_Types::get_post_types( 'course' );

				if ( 'amrlms-courses' === $post_type ) {
					$amrlms_settings['meta']['post']['course_id'] = $post->ID;
				} elseif ( in_array( $post_type, $course_post_types, true ) ) {
					$amrlms_settings['meta']['post']['course_id'] = amrlms_get_course_id();
				}
			}
		}
	}

	// Load the MO file translations into wp.i18n script hook.
	amrlms_load_inline_script_locale_data();

	wp_localize_script( 'amrlms-blocks-js', 'amrlms_settings', $amrlms_settings );

	// Enqueue optional editor only styles.
	wp_enqueue_style(
		'amrlms-blocks-editor-css',
		plugins_url( $amrlms_editor_style_path, __FILE__ ),
		array(),
		AMRLMS_SCRIPT_VERSION_TOKEN
	);
	wp_style_add_data( 'amrlms-blocks-editor-css', 'rtl', 'replace' );

	// Call our function to load CSS/JS used by the shortcodes.
	amrlms_load_resources();

	$filepath = amrlms_LMS::get_template( 'amrlms_pager.css', null, null, true );
	if ( ! empty( $filepath ) ) {
		wp_enqueue_style( 'amrlms_pager_css', amrlms_template_url_from_path( $filepath ), array(), AMRLMS_SCRIPT_VERSION_TOKEN );
		wp_style_add_data( 'amrlms_pager_css', 'rtl', 'replace' );
		$amrlms_assets_loaded['styles']['amrlms_pager_css'] = __FUNCTION__;
	}

	$filepath = amrlms_LMS::get_template( 'amrlms_pager.js', null, null, true );
	if ( ! empty( $filepath ) ) {
		wp_enqueue_script( 'amrlms_pager_js', amrlms_template_url_from_path( $filepath ), array( 'jquery' ), AMRLMS_SCRIPT_VERSION_TOKEN, true );
		$amrlms_assets_loaded['scripts']['amrlms_pager_js'] = __FUNCTION__;
	}
}
// Hook scripts function into block editor hook.
add_action( 'enqueue_block_assets', 'amrlms_editor_scripts' );

/**
 * Enqueues the required styles and scripts for the course grid.
 *
 * @since 2.5.9
 *
 * @return boolean Returns true if the assets are enqueued otherwise false.
 */
function amrlms_enqueue_course_grid_scripts() {

	// Check if Course Grid add-on is installed.
	if ( ( defined( 'AMRLMS_COURSE_GRID_FILE' ) ) && ( file_exists( AMRLMS_COURSE_GRID_FILE ) ) ) {
		// Newer versions of Course Grid have a function to load resources.
		if ( function_exists( 'amrlms_course_grid_load_resources' ) ) {
			amrlms_course_grid_load_resources();
			return true;
		}
	}

	return false;
}


/**
 * Registers a custom block category.
 *
 * Fires on `block_categories` hook.
 *
 * @since 2.6.0
 *
 * @param array         $block_categories Optional. An array of current block categories. Default empty array.
 * @param WP_Post|false $post             Optional. The `WP_Post` instance of post being edited. Default false.
 *
 * @return array An array of block categories.
 */
function amrlms_block_categories( $block_categories = array(), $post = false ) {
	if ( is_array( $block_categories ) ) {
		if ( ! in_array( 'amrlms-blocks', wp_list_pluck( $block_categories, 'slug' ), true ) ) {
			if ( ( $post ) && ( is_a( $post, 'WP_Post' ) ) && ( in_array( $post->post_type, AMRLMS_Post_Types::get_post_types(), true ) ) ) {
				$block_categories = array_merge(
					array(
						array(
							'slug'  => 'amrlms-blocks',
							'title' => esc_html__( 'Amr LMS Blocks', 'amrlms' ),
							'icon'  => false,
						),
					),
					$block_categories
				);
			} else {
				$block_categories[] = array(
					'slug'  => 'amrlms-blocks',
					'title' => esc_html__( 'Amr LMS Blocks', 'amrlms' ),
					'icon'  => false,
				);
			}
		}
	}

	// Always return $default_block_categories.
	return $block_categories;
}

/**
 * Registers a custom block category.
 *
 * Fires on `block_categories_all` hook.
 *
 * @since 3.4.2
 *
 * @param array                   $block_categories Optional. An array of current block categories. Default empty array.
 * @param WP_Block_Editor_Context $block_editor_context The current block editor context.
 *
 * @return array An array of block categories.
 */
function amrlms_block_categories_all( $block_categories, $block_editor_context ) {
	if ( ( is_object( $block_editor_context ) ) && ( property_exists( $block_editor_context, 'post' ) ) && ( is_a( $block_editor_context->post, 'WP_Post' ) ) ) {
		$block_categories = amrlms_block_categories( $block_categories, $block_editor_context->post );
	} else {
		$block_categories = amrlms_block_categories( $block_categories );
	}

	return $block_categories;
}

/**
 * Register Block Pattern Categories.
 */
function amrlms_block_pattern_categories() {
	register_block_pattern_category(
		'amrlms',
		array(
			'label' => __( 'Amr LMS', 'amrlms' ),
		)
	);
}

/**
 * Register Block Patterns.
 */
function amrlms_register_block_patterns() {
	register_block_pattern(
		'amrlms/course-content',
		array(
			'title'       => __( 'Course Content Blocks', 'amrlms' ),
			'categories'  => array( 'amrlms' ),
			'description' => esc_html_x( 'Display the course or step content blocks collection.', 'Block pattern description', 'amrlms' ),
			'content'     => "<!-- wp:amrlms/al-infobar /-->\n<!-- wp:amrlms/al-course-content /-->",
			'blockTypes'  => array( 'al-course-content', 'al-course-progress' ),
		)
	);
}

add_action(
	'amrlms_init',
	function() {
		global $wp_version;

		if ( version_compare( $wp_version, '5.7.99', '>' ) ) {
			add_filter( 'block_categories_all', 'amrlms_block_categories_all', 30, 2 );
		} else {
			add_filter( 'block_categories', 'amrlms_block_categories', 30, 2 );
		}

		amrlms_block_pattern_categories();
		amrlms_register_block_patterns();
	}
);

/**
 * Get the Legacy template not supported message.
 *
 * This message is shows on blocks and shortcodes which don't support the "Legacy"
 * templates.
 *
 * @since 4.0.0
 */
function amrlms_get_legacy_not_supported_message() {
	$message = '';
	if ( 'legacy' === AmrLms_Theme_Register::get_active_theme_key() ) {
		$message = sprintf(
			// translators: placeholder: current template name.
			esc_html_x(
				'The current Amr LMS template "%s" may not support this block. Please select a different template.',
				'placeholder: current template name',
				'amrlms'
			),
			AmrLms_Theme_Register::get_active_theme_name()
		);
	}

	return $message;
}
