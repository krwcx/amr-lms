<?php
/**
 * Reports Disabled Message.
 *
 * @since 4.23.1
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Reports\Disabled;

use AmrLms\Core\Utilities\Cast;
use AmrLms\Core\App;
use StellarWP\AmrLms\StellarWP\AdminNotices\AdminNotices;
use StellarWP\AmrLms\StellarWP\AdminNotices\AdminNotice;

/**
 * Reports Disabled Message.
 *
 * @since 4.23.1
 */
class Notice {
	/**
	 * Shows a disabled message for the reports page.
	 *
	 * @param string $screen_id The screen ID.
	 * @param string $page_id   The page ID.
	 *
	 * @return void
	 */
	public function show_notice( $screen_id, $page_id ): void {
		if (
			$page_id !== Cast::to_string(
				App::getVar( 'amrlms_settings_reports_page_id' )
			)
		) {
			return;
		}

		$notice = new AdminNotice(
			'amrlms-reports-disabled',
			function () {
				return sprintf(
					/* translators: %1$s: Opening strong tag, %2$s: Closing strong tag, %3$s: Opening anchor tag, %4$s: Closing anchor tag */
					esc_html__( '%1$sYou have disabled Reports.%2$s Please %3$sre-enable this in your settings%4$s to view these reports.', 'amrlms' ),
					'<strong>',
					'</strong>',
					'<a href="' . esc_url( admin_url( 'admin.php?page=amrlms_lms_advanced&section-advanced=settings_reports' ) ) . '">',
					'</a>'
				);
			}
		);

		$notice
			->asSuccess()
			->autoParagraph()
			->inline();

		AdminNotices::render( $notice );
	}
}
