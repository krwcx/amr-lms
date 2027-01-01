<?php
/**
 * AmrLms Admin Export Has Media Interface.
 *
 * @since 4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

interface AmrLms_Admin_Export_Has_Media {
	/**
	 * Returns media IDs.
	 *
	 * @since 4.3.0
	 *
	 * @return int[]
	 */
	public function get_media(): array;
}
