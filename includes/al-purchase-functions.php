<?php
/**
 * Amr LMS purchase helpers (purchase buttons and add-to-cart links).
 *
 * @since 5.4.0
 * @since 5.5.0 Native Amr LMS cart; WooCommerce product linking removed.
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amrlms_get_product_add_to_cart_link' ) ) {
	/**
	 * Returns the add-to-cart URL for a course or group.
	 *
	 * The second argument is kept for backwards compatibility and ignored.
	 *
	 * @since 5.4.0
	 * @since 5.5.0 Returns the native Amr LMS cart URL.
	 *
	 * @param int         $post_id Course or group post ID.
	 * @param object|null $product Unused.
	 *
	 * @return string
	 */
	function amrlms_get_product_add_to_cart_link( $post_id, $product = null ): string {
		$post_id = absint( $post_id );

		if ( 0 === $post_id || ! function_exists( 'amrlms_get_add_to_cart_url' ) ) {
			return '';
		}

		return amrlms_get_add_to_cart_url( $post_id );
	}
}

if ( ! function_exists( 'amrlms_get_enroll_button_label' ) ) {
	/**
	 * Returns the label used by the course/group enrollment buttons.
	 *
	 * @since 5.4.0
	 *
	 * @param int         $post_id  Course or group post ID.
	 * @param object|null $product  Unused.
	 *
	 * @return string
	 */
	function amrlms_get_enroll_button_label( $post_id = 0, $product = null ): string {
		/**
		 * Filters the course/group enrollment button label.
		 *
		 * @since 5.4.0
		 *
		 * @param string      $label   Button label.
		 * @param int         $post_id Course or group post ID.
		 * @param object|null $product Unused.
		 */
		return apply_filters( 'amrlms_enroll_button_label', __( 'Enroll Now', 'amrlms' ), $post_id, $product );
	}
}

if ( ! function_exists( 'amrlms_get_course_purchase_button' ) ) {
	/**
	 * Returns the purchase button HTML for a course.
	 *
	 * @since 5.3.3
	 * @since 5.5.0 Uses the native Amr LMS cart and pricing.
	 *
	 * @param int $course_id Course post ID.
	 *
	 * @return string Button HTML or empty string when not purchasable.
	 */
	function amrlms_get_course_purchase_button( $course_id = 0 ): string {
		$course_id = absint( $course_id ? $course_id : get_the_ID() );
		$product   = \AmrLms\Core\Models\Product::find( $course_id );

		if ( ! $product || ! $product->can_be_purchased() ) {
			return '';
		}

		$price_html = $product->get_display_price();
		$url        = amrlms_get_product_add_to_cart_link( $course_id );
		$text       = amrlms_get_enroll_button_label( $course_id, $product );

		if ( empty( $url ) ) {
			return '';
		}

		$html = '';
		if ( ! empty( $price_html ) ) {
			$html .= '<span class="al-course-price">' . wp_kses_post( $price_html ) . '</span>';
		}

		$html .= sprintf(
			'<a href="%1$s" data-quantity="1" class="button add_to_cart_button al-button" rel="nofollow">%2$s</a>',
			esc_url( $url ),
			esc_html( $text )
		);

		return $html;
	}
}

if ( ! function_exists( 'amrlms_get_group_purchase_button' ) ) {
	/**
	 * Returns the purchase button HTML for a group.
	 *
	 * @since 5.4.0
	 * @since 5.5.0 Uses the native Amr LMS cart and pricing.
	 *
	 * @param int $group_id Group post ID.
	 *
	 * @return string Button HTML or empty string when not purchasable.
	 */
	function amrlms_get_group_purchase_button( $group_id = 0 ): string {
		$group_id = absint( $group_id ? $group_id : get_the_ID() );
		$product  = \AmrLms\Core\Models\Product::find( $group_id );

		if ( ! $product || ! $product->can_be_purchased() ) {
			return '';
		}

		$price_html = $product->get_display_price();
		$url        = amrlms_get_product_add_to_cart_link( $group_id );
		$text       = amrlms_get_enroll_button_label( $group_id, $product );

		if ( empty( $url ) ) {
			return '';
		}

		$html = '';
		if ( ! empty( $price_html ) ) {
			$html .= '<span class="al-course-price">' . wp_kses_post( $price_html ) . '</span>';
		}

		$html .= sprintf(
			'<a href="%1$s" data-quantity="1" class="button add_to_cart_button al-button" rel="nofollow">%2$s</a>',
			esc_url( $url ),
			esc_html( $text )
		);

		return $html;
	}
}
