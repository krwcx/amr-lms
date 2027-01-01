<?php
/**
 * Settings for AL30 Modern Variations.
 *
 * @since 4.22.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Modern;

/**
 * Class Settings for modern settings.
 *
 * @since 4.22.0
 */
class Settings {
	/**
	 * Returns the modern settings.
	 *
	 * @since 4.22.0
	 *
	 * @return array{course_enabled: bool,  group_enabled: bool}
	 */
	public function get(): array {
		// Modern UI is always enabled for all post types; the Appearance setting was removed.
		return [
			'course_enabled' => true,
			'group_enabled'  => true,
		];
	}
}
