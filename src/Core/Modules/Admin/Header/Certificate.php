<?php
/**
 * AmrLms Admin Header Certificate service class.
 *
 * @since 4.23.1
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Admin\Header;

use AMRLMS_Post_Types;

/**
 * Service class for Admin Header Certificate additions.
 *
 * @since 4.23.1
 */
class Certificate {
	/**
	 * Add header buttons to the certificate admin page.
	 *
	 * @since 4.23.1
	 * @since 4.23.2 Removed the logic as it is no longer need.
	 *
	 * @param array<string,mixed> $buttons Array of header buttons.
	 *
	 * @return array<int|string,mixed> Modified array of header buttons.
	 */
	public function add_header_buttons( $buttons = [] ) {
		return $buttons;
	}
}
