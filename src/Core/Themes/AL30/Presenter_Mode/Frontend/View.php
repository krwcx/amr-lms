<?php
/**
 * Presenter Mode Frontend view.
 *
 * @since 4.23.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Presenter_Mode\Frontend;

use AMRLMS_Post_Types;
use AmrLms\Core\Themes\AL30\Presenter_Mode\Settings;
use AmrLms\Core\Template\Template;

/**
 * Presenter Mode Frontend view.
 *
 * @since 4.23.0
 */
class View {
	/**
	 * Injects the toggle button for presenter mode.
	 *
	 * @since 4.23.0
	 *
	 * @return void
	 */
	public function inject_toggle_button(): void {
		if ( ! $this->is_singular_course_step() ) {
			return;
		}

		Template::show_template(
			'focus/components/presenter-mode',
			[
				'course_id'        => amrlms_get_course_id(),
				'icon_position'    => Settings::get()['presenter_mode_icon_position'],
				'sidebar_position' => Settings::get()['focus_mode_sidebar_position'],
			]
		);
	}

	/**
	 * Updates the body class when Presenter Mode is enabled.
	 *
	 * @since 4.23.0
	 *
	 * @param string[] $classes The body classes.
	 *
	 * @return string[] The updated body classes.
	 */
	public function update_body_class( $classes ) {
		if ( ! $this->is_singular_course_step() ) {
			return $classes;
		}

		$classes[] = 'al-presenter-mode__body';

		return $classes;
	}

	/**
	 * Returns whether the current page is a singular course step.
	 *
	 * @since 4.23.0
	 *
	 * @return bool
	 */
	private function is_singular_course_step(): bool {
		$post_types = AMRLMS_Post_Types::get_post_types( 'course_steps' );

		return is_singular( $post_types );
	}
}
