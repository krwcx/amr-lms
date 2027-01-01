<?php
/**
 * AmrLms ProPanel Overview
 *
 * @since 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'AmrLms_ProPanel_Overview' ) ) {
	class AmrLms_ProPanel_Overview extends AmrLms_ProPanel_Widget {
		/**
		 * @var string
		 */
		protected $name;

		/**
		 * @var string
		 */
		protected $label;

		/**
		 * AmrLms_ProPanel_Overview constructor.
		 */
		public function __construct() {
			$this->name  = 'overview';
			$this->label = esc_html__( 'Amr LMS Reports Overview', 'amrlms' );

			parent::__construct();
			add_filter( 'amrlms_propanel_template_ajax', array( $this, 'overview_template' ), 10, 2 );
		}

		function initial_template() {
			?>
			<div class="al-propanel-widget al-propanel-widget-<?php echo $this->name; ?> <?php echo al_propanel_get_widget_screen_type_class( $this->name ); ?>" data-al-widget-type="<?php echo $this->name; ?>"></div>
			<?php
		}

		public function overview_template( $output, $template ) {
			if ( 'overview' == $template ) {
				ob_start();
				include al_propanel_get_template( 'al-propanel-overview.php' );
				$output = ob_get_clean();
			}

			return $output;
		}
	}
}
