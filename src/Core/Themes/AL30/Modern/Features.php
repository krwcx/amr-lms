<?php
/**
 * AmrLms AL30 Modern Features.
 *
 * @since 4.21.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Modern;

use AMRLMS_Post_Types;
use AmrLms\Core\Version_Tracker;
use AmrLms_Settings_Section_General_Appearance;
use AmrLms_Theme_Register_AL30;
use AmrLms_Theme_Register;
use AmrLms\Core\Template\Template;
use WP_Post;

/**
 * AL30 Modern Features.
 *
 * @since 4.21.0
 */
class Features {
	/**
	 * Whether a given view is enabled based on the enabled Features.
	 *
	 * @since 4.21.0
	 *
	 * @param string $view_slug View slug.
	 *
	 * @return bool
	 */
	public static function enabled_for_view( string $view_slug ): bool {
		if (
			$view_slug === AMRLMS_Post_Types::COURSE
			|| $view_slug === AMRLMS_Post_Types::LESSON
			|| $view_slug === AMRLMS_Post_Types::TOPIC
			|| $view_slug === AMRLMS_Post_Types::GROUP
		) {
			// Modern UI is always enabled for all supported post types.
			return true;
		}

		return false;
	}

	/**
	 * Enables View support for the AL30 theme for template files supported by the Feature.
	 *
	 * @since 4.21.0
	 *
	 * @param bool                     $supports_views Whether the Theme supports views.
	 * @param string                   $view_slug      View slug to use as context when checking if the Theme supports views.
	 * @param AmrLms_Theme_Register $theme_instance Instance of the Theme.
	 *
	 * @return bool
	 */
	public function enable_view_support( $supports_views, $view_slug, $theme_instance ) {
		if (
			! $theme_instance instanceof AmrLms_Theme_Register_AL30
			|| ! self::enabled_for_view( $view_slug )
		) {
			return $supports_views;
		}

		return true;
	}

	/**
	 * Ensures that the the_content filter can be safely ran for the Modern AL30 theme without causing recursion.
	 *
	 * @since 4.21.0
	 *
	 * @param bool $remove Whether to temporarily remove the the_content filter at amrlms_CPT_Instance::template_content(). Default false.
	 *
	 * @return bool
	 */
	public function remove_template_content_filter( $remove = false ) {
		if (
			self::enabled_for_view( AMRLMS_Post_Types::COURSE )
			&& is_singular( AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::COURSE ) )
		) {
			return true;
		}

		if (
			self::enabled_for_view( AMRLMS_Post_Types::LESSON )
			&& is_singular( AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::LESSON ) )
		) {
			return true;
		}

		if (
			self::enabled_for_view( AMRLMS_Post_Types::TOPIC )
			&& is_singular( AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::TOPIC ) )
		) {
			return true;
		}

		if (
			self::enabled_for_view( AMRLMS_Post_Types::GROUP )
			&& is_singular( AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::GROUP ) )
		) {
			return true;
		}

		return $remove;
	}

	/**
	 * Filters the template filename to load a View-based version for the Modern AL30 theme.
	 *
	 * @since 4.21.0
	 *
	 * @param string              $template_filename Relative template file name.
	 * @param string              $name              Template name.
	 * @param array<string,mixed> $args              Template data.
	 * @param bool                $shoual_echo       Whether to echo the template output or not.
	 * @param bool                $return_file_path  Whether to return the template file path or not.
	 * @param Template|null       $instance          Current Instance of template engine rendering this template or null if not available (legacy).
	 *
	 * @return string
	 */
	public function load_modern_templates( $template_filename, $name, $args, $shoual_echo, $return_file_path, $instance ) {
		if (
			$instance === null
			|| ! self::enabled_for_view( $name )
		) {
			return $template_filename;
		}

		Assets::enqueue_scripts();

		return 'modern/' . ltrim( $template_filename, DIRECTORY_SEPARATOR );
	}

	/**
	 * Updates the wrapper class for Views loaded using the Modern AL30 theme.
	 *
	 * @since 4.21.0
	 *
	 * @param string  $wrapper_class CSS classes for the wrapper element.
	 * @param WP_Post $post          Current Post object.
	 *
	 * @return string
	 */
	public function update_wrapper_class( $wrapper_class, $post ) {
		if (
			! $post instanceof WP_Post
			|| ! self::enabled_for_view( AMRLMS_Post_Types::get_post_type_key( $post->post_type ) )
		) {
			return $wrapper_class;
		}

		$wrapper_class .= ' amrlms-wrapper--modern';

		return $wrapper_class;
	}

	/**
	 * Sets the new install appearance.
	 *
	 * This is hooked to the `amrlms_initialization_new_install` action and overrides the default
	 * appearance of the registration pages from classic to modern if this is a new install.
	 *
	 * @since 4.21.0
	 *
	 * @return void
	 */
	public function action_set_new_install_appearance(): void {
AmrLms_Settings_Section_General_Appearance::set_setting(
			'group_enabled',
			'yes',
		);
	}
}
