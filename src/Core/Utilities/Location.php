<?php
/**
 * AmrLms Location Utility class.
 *
 * @since 4.21.5
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Utilities;

/**
 * A helper class to provide helpers for determining location.
 *
 * @since 4.21.5
 */
class Location {
	/**
	 * Determines if the given screen ID is a AmrLms admin page.
	 *
	 * @since 4.21.5
	 *
	 * @param string|null $screen_id The screen ID to check. If null, the current screen ID will be used.
	 *
	 * @return bool True if the provided screen ID is a AmrLms page, false otherwise.
	 */
	public static function is_amrlms_admin_page( $screen_id = null ): bool {
		if (
			empty( $screen_id )
			&& is_admin()
			&& function_exists( 'get_current_screen' )
		) {
			$screen = get_current_screen();

			if ( ! empty( $screen->id ) ) {
				$screen_id = $screen->id;
			}
		}

		$return = false;

		$amrlms_partial_page_ids = [
			'amrlms',
			'amrlms',
			'al-',
			'al_',
			'lms-',
			'lms_',
		];

		if (
			! empty( $screen_id )
			&& Str::contains( $screen_id, $amrlms_partial_page_ids )
		) {
			$return = true;
		}

		$amrlms_full_page_ids = [
			'edit-groups', // AmrLms groups' listing page.
			'groups', // AmrLms groups' single editor page.
		];

		if (
			! empty( $screen_id )
			&& Str::matches( $screen_id, $amrlms_full_page_ids )
		) {
			$return = true;
		}

		/**
		 * Filters whether the screen ID is a AmrLms admin page.
		 *
		 * @since 4.21.5
		 *
		 * @param bool        $return True if the screen ID is a AmrLms page, false otherwise.
		 * @param string|null $screen The screen ID.
		 *
		 * @return bool True if the screen ID is a AmrLms page, false otherwise.
		 */
		return apply_filters(
			'amrlms_location_is_amrlms_admin_page',
			$return,
			$screen_id
		);
	}

	/**
	 * Determines if the current screen is the WordPress plugins page.
	 *
	 * @since 4.25.5
	 *
	 * @param string|null $screen_id The screen ID to check. If null, the current screen ID will be used.
	 *
	 * @return bool True if the current screen is the WordPress plugins page, false otherwise.
	 */
	public static function is_plugins_page( $screen_id = null ): bool {
		if (
			empty( $screen_id )
			&& is_admin()
			&& function_exists( 'get_current_screen' )
		) {
			$screen = get_current_screen();

			if ( ! empty( $screen->id ) ) {
				$screen_id = $screen->id;
			}
		}

		$return = false;

		if (
			! empty( $screen_id )
			&& $screen_id === 'plugins'
		) {
			$return = true;
		}

		/**
		 * Filters whether the screen ID is the WordPress plugins page.
		 *
		 * @since 4.25.5
		 *
		 * @param bool        $return True if the screen ID is a WordPress plugins page, false otherwise.
		 * @param string|null $screen The screen ID.
		 *
		 * @return bool True if the screen ID is a WordPress plugins page, false otherwise.
		 */
		return apply_filters(
			'amrlms_location_is_plugins_page',
			$return,
			$screen_id
		);
	}

	/**
	 * Determines if the current screen is the WordPress Dashboard -> Updates page.
	 *
	 * @since 4.25.5
	 *
	 * @param string|null $screen_id The screen ID to check. If null, the current screen ID will be used.
	 *
	 * @return bool True if the current screen is the WordPress Dashboard -> Updates page, false otherwise.
	 */
	public static function is_updates_page( $screen_id = null ): bool {
		if (
			empty( $screen_id )
			&& is_admin()
			&& function_exists( 'get_current_screen' )
		) {
			$screen = get_current_screen();

			if ( ! empty( $screen->id ) ) {
				$screen_id = $screen->id;
			}
		}

		$return = false;

		if (
			! empty( $screen_id )
			&& $screen_id === 'update-core'
		) {
			$return = true;
		}

		/**
		 * Filters whether the screen ID is the WordPress Dashboard -> Updates page.
		 *
		 * @since 4.25.5
		 *
		 * @param bool        $return    True if the screen ID is the WordPress Dashboard -> Updates page, false otherwise.
		 * @param string|null $screen_id The screen ID.
		 *
		 * @return bool True if the screen ID is the WordPress Dashboard -> Updates page, false otherwise.
		 */
		return apply_filters(
			'amrlms_location_is_updates_page',
			$return,
			$screen_id
		);
	}
}
