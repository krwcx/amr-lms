<?php
/**
 * AmrLms ProPanel Activity
 *
 * @since 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'AmrLms_ProPanel_Activity' ) ) {
	class AmrLms_ProPanel_Trends extends AmrLms_ProPanel_Widget {
		/**
		 * @var string
		 */
		protected $name;

		/**
		 * @var string
		 */
		protected $label;

		/**
		 * AmrLms_ProPanel_Trends constructor.
		 */
		public function __construct() {
			// $this->name = 'trends';
			// $this->label = esc_html__( 'ProPanel Trends', 'amrlms' );
			//
			// parent::__construct();
			// add_filter( 'amrlms_propanel_template_ajax', array( $this, 'trends_template' ), 10, 2 );
		}

		public function trends_template( $output, $template ) {
			if ( 'trends' == $template ) {
				ob_start();
				include al_propanel_get_template( 'al-propanel-trends.php' );
				$output = ob_get_clean();
			}

			return $output;
		}
	}
}
