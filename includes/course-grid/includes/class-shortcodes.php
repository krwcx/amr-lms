<?php
/**
 * Shortcodes class file.
 *
 * @since 4.21.4
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Course_Grid;

use AmrLms\Course_Grid\Shortcodes\AmrLms_Course_Grid;
use AmrLms\Course_Grid\Shortcodes\AmrLms_Course_Grid_Filter;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Shortcodes module class.
 *
 * @since 4.21.4
 */
class Shortcodes {
	/**
	 * AmrLms_Course_Grid shortcode instance.
	 *
	 * @since 4.21.4
	 *
	 * @var AmrLms_Course_Grid
	 */
	public $amrlms_course_grid;

	/**
	 * AmrLms_Course_Grid_Filter shortcode instance.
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
		add_action( 'init', [ $this, 'init_shortcodes' ] );
	}

	/**
	 * Initialize shortcodes.
	 *
	 * @since 4.21.4
	 *
	 * @return void
	 */
	public function init_shortcodes() {
		$shortcodes = [
			'amrlms_course_grid'        => 'AmrLms_Course_Grid',
			'amrlms_course_grid_filter' => 'AmrLms_Course_Grid_Filter',
		];

		foreach ( $shortcodes as $tag => $class ) {
			$classname  = '\\AmrLms\\Course_Grid\\Shortcodes\\' . $class;
			$this->$tag = new $classname();
		}
	}
}
