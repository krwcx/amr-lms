<?php
/**
 * Sets up CSS/JS for the Gutenberg blocks.
 *
 * @since 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueues block editor styles and scripts.
 *
 * Fires on `enqueue_block_assets` hook.
 */
function amrlms_propanel_editor_scripts() {
	if ( ! is_admin() ) {
		return;
	}

	if (
		! amrlms_is_admin_user()
		&& ! amrlms_is_group_leader_user()
		&& ! current_user_can( 'propanel_widgets' )
	) {
		return;
	}

	// Make paths variables so we don't write em twice ;).
	$amrlms_block_path        = '../assets/js/index.js';
	$amrlms_editor_style_path = '../assets/js/index.css';
	$asset_path                  = dirname( __DIR__ ) . '/assets/js/index.asset.php';
	$amrlms_block_dependencies = file_exists( $asset_path )
		? include $asset_path
		: array(
			'dependencies' => array(),
			'version'      => al_PP_VERSION,
		);

	wp_enqueue_style( 'al-propanel-style', al_PP_PLUGIN_URL . 'dist/css/al-propanel.css', null, al_PP_VERSION );

	wp_register_script( 'al-propanel-chart-script', al_PP_PLUGIN_URL . 'dist/vendor/Chart.js', array( 'jquery' ), al_PP_VERSION, false );

	$amrlms_block_dependencies['dependencies'] = array_merge(
		$amrlms_block_dependencies['dependencies'],
		array(
			'al-propanel-chart-script',
			'amrlms-blocks-js',
		)
	);

	// Enqueue the bundled block JS file.
	wp_enqueue_script(
		'al-propanel-blocks-js',
		plugins_url( $amrlms_block_path, __FILE__ ),
		$amrlms_block_dependencies['dependencies'],
		AMRLMS_SCRIPT_VERSION_TOKEN
	);

	$amrlms_settings = array(
		'settings' => array(
			'per_page' => AmrLms_Settings_Section_General_Per_Page::get_section_settings_all(),
		),
		'nonce'    => wp_create_nonce( 'al-propanel' ),
	);

	// Load the MO file translations into wp.i18n script hook.
	// amrlms_load_inline_script_locale_data();

	wp_localize_script( 'al-propanel-blocks-js', 'al_propanel_settings', $amrlms_settings );

	// Enqueue optional editor only styles.
	wp_enqueue_style(
		'al-propanel-blocks-editor-css',
		plugins_url( $amrlms_editor_style_path, __FILE__ ),
		array(),
		AMRLMS_SCRIPT_VERSION_TOKEN
	);
	wp_style_add_data( 'al-propanel-blocks-editor-css', 'rtl', 'replace' );
}
// Hook scripts function into block editor hook.
add_action( 'enqueue_block_assets', 'amrlms_propanel_editor_scripts', 11 );

add_filter(
	'block_categories_all',
	function ( $block_categories ) {
		$al_block_cat_found = false;

		foreach ( $block_categories as $block_cat ) {
			if ( ( isset( $block_cat['slug'] ) ) && ( 'al-propanel-blocks' === $block_cat['slug'] ) ) {
				$al_block_cat_found = true;
			}
		}

		if ( false === $al_block_cat_found ) {
			$block_categories[] = array(
				'slug'  => 'al-propanel-blocks',
				'title' => esc_html__( 'Amr LMS Reporting Blocks', 'amrlms' ),
				'icon'  => false,
			);
		}

		// Always return $default_block_categories.
		return $block_categories;
	},
	30,
	1
);
