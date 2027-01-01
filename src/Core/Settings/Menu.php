<?php
/**
 * Handles plugin menu.
 *
 * @since 4.22.1
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Settings;

/**
 * Plugin menu class.
 *
 * @since 4.22.1
 */
class Menu {
	/**
	 * Updates the main menu label to the translated label.
	 * This allows us to use the translated label in the menu so it looks correct, but not affect the screen IDs.
	 *
	 * @since 4.22.1
	 *
	 * @return void
	 */
	public function update_main_menu_label(): void {
		global $menu;

		if ( ! is_array( $menu ) ) {
			return;
		}

		$amrlms_menu_item_index = false;

		foreach ( $menu as $index => $item ) {
			if (
				isset( $item[2] ) &&
				$item[2] === 'amrlms-lms'
			) {
				$amrlms_menu_item_index = $index;
				break;
			}
		}

		if ( false === $amrlms_menu_item_index ) {
			return;
		}

		// Index 0 is the menu item name.
		$menu[ $amrlms_menu_item_index ][0] = __( 'Amr LMS', 'amrlms' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- This is WordPress core global.
	}
}
