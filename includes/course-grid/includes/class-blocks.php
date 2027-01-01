<?php
/**
 * Blocks class.
 *
 * @since 4.21.4
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Course_Grid;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

use AmrLms\Course_Grid;
use AmrLms\Course_Grid\Gutenberg\Blocks\AmrLms_Course_Grid;
use AmrLms\Course_Grid\Gutenberg\Blocks\AmrLms_Course_Grid_Filter;

/**
 * Blocks class.
 */
class Blocks {
	/**
	 * AmrLms_Course_Grid block instance.
	 *
	 * @since 4.21.4
	 *
	 * @var AmrLms_Course_Grid
	 */
	public $amrlms_course_grid;

	/**
	 * AmrLms_Course_Grid_Filter block instance.
	 *
	 * @since 4.21.4
	 *
	 * @var AmrLms_Course_Grid_Filter
	 */
	public $amrlms_course_grid_filter;

	/**
	 * Constructor.
	 *
	 * @since 4.21.4
	 */
	public function __construct() {
		add_action( 'plugins_loaded', [ $this, 'init_blocks' ] );
	}

	/**
	 * Initializes blocks.
	 *
	 * @since 4.21.4
	 *
	 * @return void
	 */
	public function init_blocks() {
		add_action( 'enqueue_block_assets', [ $this, 'enqueue_block_editor_assets' ], 20 );

		$blocks = [
			'amrlms_course_grid'        => 'AmrLms_Course_Grid',
			'amrlms_course_grid_filter' => 'AmrLms_Course_Grid_Filter',
		];

		foreach ( $blocks as $id => $class ) {
			$classname = '\\AmrLms\\Course_Grid\\Gutenberg\\Blocks\\' . $class;
			$this->$id = new $classname();
		}
	}

	/**
	 * Enqueue Block Editor Assets.
	 *
	 * @since 4.21.4
	 *
	 * @return void
	 */
	public function enqueue_block_editor_assets() {
		if ( ! is_admin() ) {
			return;
		}

		$asset_file = include AMRLMS_COURSE_GRID_PLUGIN_PATH . 'includes/gutenberg/assets/js/index.asset.php';

		wp_register_script( 'amrlms-course-grid-block-editor-helper', AMRLMS_COURSE_GRID_PLUGIN_URL . 'assets/js/editor.js', [], AMRLMS_VERSION, true );

		wp_enqueue_script( 'amrlms-course-grid-block-editor', AMRLMS_COURSE_GRID_PLUGIN_URL . 'includes/gutenberg/assets/js/index.js', array_merge( $asset_file['dependencies'], [ 'amrlms-course-grid-block-editor-helper' ] ), $asset_file['version'], true );

		amrlms_course_grid_load_inline_script_locale_data();

		wp_localize_script(
			'amrlms-course-grid-block-editor',
			'AmrLms_Course_Grid_Block_Editor',
			[
				'post_types'          => Utilities::get_post_types_for_block_editor(),
				'skins'               => Course_Grid::instance()->skins->get_skins(),
				'cards'               => Course_Grid::instance()->skins->get_cards(),
				'editor_fields'       => Course_Grid::instance()->skins->get_default_editor_fields(),
				'image_sizes'         => Utilities::get_image_sizes_for_block_editor(),
				'orderby'             => Utilities::get_orderby_for_block_editor(),
				'taxonomies'          => Utilities::get_taxonomies_for_block_editor(),
				'paginations'         => Utilities::get_paginations_for_block_editor(),
				'is_amrlms_active' => defined( 'AMRLMS_VERSION' ) ? true : false,
			]
		);
	}
}
