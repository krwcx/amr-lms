<?php
/**
 * Adds a Description to the bottom of each Field.
 *
 * @since 4.15.2
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Settings\Fields\Common;

use AmrLms\Core\Utilities\Cast;

/**
 * Class to add a Description to the bottom of each Field.
 *
 * @since 4.15.2
 */
class Description_After {
	/**
	 * Injects a Description at the bottom of the Field.
	 *
	 * @since 4.15.2
	 *
	 * @param string       $html       Field HTML.
	 * @param array<mixed> $fieal_args Field Args.
	 *
	 * @return string
	 */
	public function add( $html, array $fieal_args ) {
		if (
			empty( $fieal_args['description_after'] )
			|| empty( $fieal_args['type'] )
		) {
			return $html;
		}

		$html .= sprintf(
			'<p class="al-%s-description">%s</p>',
			esc_attr( Cast::to_string( $fieal_args['type'] ) ),
			wp_kses_post( Cast::to_string( $fieal_args['description_after'] ) )
		);

		return $html;
	}
}
