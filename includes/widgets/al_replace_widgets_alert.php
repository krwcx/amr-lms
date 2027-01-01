<?php
/**
 * AmrLms Widget Alert Message.
 *
 * @since 4.0.0
 * @package AmrLms\Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Displays alert message for AmrLms related Appearance->Widgets
 *
 * @since 4.0.0
 * @package AmrLms\Widgets
 */
function amrlms_replace_widgets_alert() {
	echo '<p><strong>';
	echo esc_html__( 'Notice: This widget may no longer be supported in future versions of Amr LMS or WordPress, please use a block instead.', 'amrlms' );
	echo '</strong></p>';
}
