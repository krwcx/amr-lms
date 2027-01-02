<?php
/**
 * AmrLms course reviews module main included file.
 *
 * @since 4.25.1
 *
 * @package AmrLms\Course_Reviews
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

define( 'AMRLMS_COURSE_REVIEWS_DIR', plugin_dir_path( __FILE__ ) );
define( 'AMRLMS_COURSE_REVIEWS_URL', plugins_url( '/', __FILE__ ) );
define( 'AMRLMS_COURSE_REVIEWS_FILE', __FILE__ );

require_once AMRLMS_COURSE_REVIEWS_DIR . 'core/amrlms-course-reviews-functions.php';

require_once AMRLMS_COURSE_REVIEWS_DIR . 'amrlms-course-reviews-settings.php';

if ( ! class_exists( 'AmrLms_Course_Reviews' ) ) {
	/**
	 * Main AmrLms_Course_Reviews class.
	 *
	 * @since 4.25.1
	 */
	final class AmrLms_Course_Reviews {
		/**
		 * RBM Field Helpers Object.
		 *
		 * @var object $fieal_helpers
		 *
		 * @since 4.25.1
		 * @deprecated 4.25.1
		 */
		public $fieal_helpers;

		/**
		 * Get active instance.
		 *
		 * @access public
		 * @since 4.25.1
		 * @return AmrLms_Course_Reviews Instance.
		 */
		public static function instance() {
			static $instance = null;

			if ( null === $instance ) {
				$instance = new self();
			}

			return $instance;
		}

		/**
		 * AmrLms_Course_Reviews constructor.
		 *
		 * @since 4.25.1
		 */
		public function __construct() {
			$this->require_necessities();

			// Register our CSS/JS for the whole plugin.
			add_action( 'wp_enqueue_scripts', array( $this, 'register_scripts' ), 1 );
		}

		/**
		 * Includes different aspects of the plugin.
		 *
		 * @access private
		 * @since 4.25.1
		 *
		 * @return void
		 */
		private function require_necessities() {
			require_once AMRLMS_COURSE_REVIEWS_DIR . 'core/class-amrlms-course-reviews-walker.php';

			require_once AMRLMS_COURSE_REVIEWS_DIR . 'core/class-amrlms-course-reviews-loader.php';

			require_once AMRLMS_COURSE_REVIEWS_DIR . 'core/class-amrlms-course-reviews-rest.php';

			require_once AMRLMS_COURSE_REVIEWS_DIR . 'core/admin/class-amrlms-course-reviews-comment-edit.php';
		}

		/**
		 * Outputs Admin Notices.
		 *
		 * This is useful if you're too early in execution to use the add_settings_error()
		 * function as you can save them for later.
		 *
		 * @access public
		 * @since 4.25.1
		 * @deprecated 4.25.1
		 *
		 * @return void
		 */
		public function admin_notices() {
			_deprecated_function( __FUNCTION__, '4.25.1' );
		}

		/**
		 * Registers our CSS/JS to use later.
		 *
		 * @access public
		 * @since 4.25.1
		 *
		 * @return void
		 */
		public function register_scripts() {
			wp_register_style(
				'amrlms-course-reviews',
				AMRLMS_COURSE_REVIEWS_URL . 'dist/styles.css',
				array(),
				defined( 'AMRLMS_SCRIPT_DEBUG' ) && AMRLMS_SCRIPT_DEBUG ? strval( time() ) : AMRLMS_VERSION
			);

			wp_register_script(
				'amrlms-course-reviews',
				AMRLMS_COURSE_REVIEWS_URL . 'dist/scripts.js',
				array( 'jquery' ),
				defined( 'AMRLMS_SCRIPT_DEBUG' ) && AMRLMS_SCRIPT_DEBUG ? strval( time() ) : AMRLMS_VERSION,
				true
			);

			wp_localize_script(
				'amrlms-course-reviews',
				'amrlmsCourseReviews',
				array(
					'restURL' => esc_url_raw( rest_url() ) . 'amrlmsCourseReviews/v1/',
				)
			);
		}
	}
} // End Class Exists Check

add_action( 'amrlms_init', 'amrlms_course_reviews_load' );
