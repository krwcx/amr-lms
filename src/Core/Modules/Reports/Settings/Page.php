<?php
/**
 * Reports Settings Page.
 *
 * @since 4.17.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Reports\Settings;

use AmrLms\Core\Template\Admin_Views\Dashboards;
use AmrLms\Core\Utilities\Cast;
use AmrLms\Core\App;

/**
 * Reports Settings Page.
 *
 * @since 4.17.0
 */
class Page {
	/**
	 * Creates a dashboard to show our widgets within.
	 *
	 * @since 4.17.0
	 *
	 * @param string $screen_id Current Screen ID.
	 * @param string $page_id   Current Page ID.
	 *
	 * @return void
	 */
	public function create_dashboard( $screen_id, $page_id ): void {
		if (
			$page_id !== Cast::to_string(
				App::getVar( 'amrlms_settings_reports_page_id' )
			)
		) {
			return;
		}

		$template = new Dashboards\Reports();
		$template->show_html();
	}
}
