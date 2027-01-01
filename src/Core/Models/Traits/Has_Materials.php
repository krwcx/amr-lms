<?php
/**
 * Trait for models that have materials.
 *
 * @since 4.6.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Models\Traits;

use AMRLMS_Post_Types;

/**
 * Trait for models that have materials.
 *
 * @since 4.6.0
 */
trait Has_Materials {
	/**
	 * Returns the materials content.
	 *
	 * @since 4.6.0
	 *
	 * @return string
	 */
	public function get_materials(): string {
		$setting_prefix    = AMRLMS_Post_Types::get_post_type_key( $this->get_post()->post_type );
		$materials_enabled = $this->get_setting( $setting_prefix . '_materials_enabled' );
		$materials         = $this->get_setting( $setting_prefix . '_materials' );

		if ( empty( $materials ) ) {
			return '';
		}

		if ( 'on' !== $materials_enabled ) {
			return '';
		}

		if ( 'course' === $setting_prefix && method_exists( $this, 'get_product' ) ) {
			$settings = $this->get_settings();

			// Courses saved before this setting existed keep materials visible to non-enrolled users.
			$visible_to_non_enrolled = ! array_key_exists( 'course_materials_non_enrolled', $settings )
				|| 'on' === $settings['course_materials_non_enrolled'];

			if ( ! $visible_to_non_enrolled ) {
				$product = $this->get_product();

				if ( $product && ! $product->user_has_access() ) {
					return '';
				}
			}
		}

		$materials = wp_specialchars_decode( strval( $materials ), ENT_QUOTES );
		$materials = do_shortcode( $materials );
		$materials = wpautop( $materials );

		return $materials;
	}
}
