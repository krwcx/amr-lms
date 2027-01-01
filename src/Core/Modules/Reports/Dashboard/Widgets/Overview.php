<?php
/**
 * Reports Dashboard Overview Widget.
 *
 * @since 4.17.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Reports\Dashboard\Widgets;

use AmrLms_ProPanel;

/**
 * Reports Dashboard Overview Widget.
 *
 * @since 4.17.0
 */
class Overview extends Types\ProPanel2_Widget {
	/**
	 * Loads required data.
	 *
	 * @since 4.17.0
	 *
	 * @return void
	 */
	public function load_data(): void {
		$propanel_2 = AmrLms_ProPanel::get_instance();
		$widget     = $propanel_2->overview_widget;

		$this->set_propanel2_widget( $widget );
	}
}
