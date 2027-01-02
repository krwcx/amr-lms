<?php
/**
 * WooCommerce course/product linking helper functions.
 *
 * @since 5.3.3
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amrlms_get_course_product_id' ) ) {
	/**
	 * Returns the WooCommerce product ID used to sell a course.
	 *
	 * The link is resolved from the course "Sold via" setting first and falls back to
	 * products linked to the course via the `_related_course` product meta.
	 *
	 * @since 5.3.3
	 *
	 * @param int $course_id Course post ID.
	 *
	 * @return int Product ID or 0 if none.
	 */
	function amrlms_get_course_product_id( $course_id = 0 ): int {
		static $cache = array();

		$course_id = absint( $course_id );
		if ( empty( $course_id ) ) {
			return 0;
		}

		if ( array_key_exists( $course_id, $cache ) ) {
			return $cache[ $course_id ];
		}

		$product_id = 0;

		if ( function_exists( 'wc_get_product' ) ) {
			// 1) Explicit "Sold via" course setting.
			$configured = absint( amrlms_get_setting( $course_id, 'course_product' ) );
			if ( $configured && 'product' === get_post_type( $configured ) ) {
				$product_id = $configured;
			}

			// 2) Fallback: product linked to this course via `_related_course`.
			if ( empty( $product_id ) ) {
				$products = get_posts(
					array(
						'post_type'      => 'product',
						'post_status'    => array( 'publish', 'private', 'draft' ),
						'posts_per_page' => 1,
						'fields'         => 'ids',
						'no_found_rows'  => true,
						'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
							array(
								'key'     => '_related_course',
								'value'   => 'i:' . $course_id . ';',
								'compare' => 'LIKE',
							),
						),
					)
				);

				if ( ! empty( $products ) ) {
					$product_id = absint( $products[0] );
				}
			}
		}

		$cache[ $course_id ] = $product_id;

		return $product_id;
	}
}

if ( ! function_exists( 'amrlms_get_course_product' ) ) {
	/**
	 * Returns the WooCommerce product object linked to a course.
	 *
	 * @since 5.3.3
	 *
	 * @param int $course_id Course post ID.
	 *
	 * @return WC_Product|null
	 */
	function amrlms_get_course_product( $course_id = 0 ) {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return null;
		}

		$product_id = amrlms_get_course_product_id( $course_id );
		if ( empty( $product_id ) ) {
			return null;
		}

		$product = wc_get_product( $product_id );

		return $product ? $product : null;
	}
}

if ( ! function_exists( 'amrlms_get_product_add_to_cart_link' ) ) {
	/**
	 * Returns the add-to-cart URL for a course or group.
	 *
	 * Uses the native Amr LMS cart since 5.5.0; the `$product` argument is kept
	 * for backwards compatibility and ignored.
	 *
	 * @since 5.4.0
	 * @since 5.5.0 Returns the native Amr LMS cart URL.
	 *
	 * @param int         $post_id Course or group post ID.
	 * @param object|null $product Unused. Former WooCommerce product object.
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
	 * @param int             $post_id Course or group post ID.
	 * @param WC_Product|null $product WooCommerce product object.
	 *
	 * @return string
	 */
	function amrlms_get_enroll_button_label( $post_id = 0, $product = null ): string {
		/**
		 * Filters the course/group enrollment button label.
		 *
		 * @since 5.4.0
		 *
		 * @param string          $label   Button label.
		 * @param int             $post_id Course or group post ID.
		 * @param WC_Product|null $product WooCommerce product object.
		 */
		return apply_filters( 'amrlms_enroll_button_label', __( 'Enroll Now', 'amrlms' ), $post_id, $product );
	}
}

if ( ! function_exists( 'amrlms_get_course_purchase_button' ) ) {
	/**
	 * Returns the purchase button HTML for a course.
	 *
	 * @since 5.3.3
	 * @since 5.5.0 Uses the native Amr LMS cart instead of WooCommerce.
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

if ( ! function_exists( 'amrlms_sync_course_product_related' ) ) {
	/**
	 * Syncs the `_related_course` product meta from the course "Sold via" link.
	 *
	 * Ensures the linked product grants course access and removes the course from
	 * any previously linked products.
	 *
	 * @since 5.3.3
	 *
	 * @param int $course_id Course post ID.
	 *
	 * @return void
	 */
	function amrlms_sync_course_product_related( $course_id = 0 ): void {
		$course_id = absint( $course_id );
		if ( empty( $course_id ) || ! post_type_exists( 'product' ) ) {
			return;
		}

		$new_product_id = absint( amrlms_get_setting( $course_id, 'course_product' ) );

		// Remove this course from all other products that reference it.
		$linked_products = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => '_related_course',
						'value'   => 'i:' . $course_id . ';',
						'compare' => 'LIKE',
					),
				),
			)
		);

		foreach ( $linked_products as $product_id ) {
			$product_id = absint( $product_id );
			if ( $product_id === $new_product_id ) {
				continue;
			}

			$courses = array_map( 'intval', (array) get_post_meta( $product_id, '_related_course', true ) );
			$courses = array_values( array_diff( $courses, array( $course_id ) ) );

			if ( ! empty( $courses ) ) {
				update_post_meta( $product_id, '_related_course', $courses );
			} else {
				delete_post_meta( $product_id, '_related_course' );
			}
		}

		// Add this course to the newly linked product.
		if ( $new_product_id && 'product' === get_post_type( $new_product_id ) ) {
			$courses = array_map( 'intval', (array) get_post_meta( $new_product_id, '_related_course', true ) );

			if ( ! in_array( $course_id, $courses, true ) ) {
				$courses[] = $course_id;
				update_post_meta( $new_product_id, '_related_course', array_values( array_unique( $courses ) ) );
			}
		}
	}
}

if ( ! function_exists( 'amrlms_handle_course_product_field_update' ) ) {
	/**
	 * Keeps the product `_related_course` meta in sync when the course "Sold via" field is saved.
	 *
	 * @since 5.3.3
	 *
	 * @param WP_Post|mixed $post      Post being saved.
	 * @param string        $key       Setting key updated.
	 * @param mixed         $new_value New value.
	 * @param mixed         $old_value Old value.
	 *
	 * @return void
	 */
	function amrlms_handle_course_product_field_update( $post, $key, $new_value, $old_value ): void {
		if ( 'course_product' !== $key || ! $post instanceof WP_Post ) {
			return;
		}

		if ( amrlms_get_post_type_slug( 'course' ) !== $post->post_type ) {
			return;
		}

		amrlms_sync_course_product_related( $post->ID );
	}
}
add_action( 'amrlms_metabox_updated_field', 'amrlms_handle_course_product_field_update', 10, 4 );

if ( ! function_exists( 'amrlms_get_group_product_id' ) ) {
	/**
	 * Returns the WooCommerce product ID used to sell a group.
	 *
	 * The link is resolved from the group "Sold via" setting first and falls back to
	 * products linked to the group via the `_related_group` product meta.
	 *
	 * @since 5.4.0
	 *
	 * @param int $group_id Group post ID.
	 *
	 * @return int Product ID or 0 if none.
	 */
	function amrlms_get_group_product_id( $group_id = 0 ): int {
		static $cache = array();

		$group_id = absint( $group_id );
		if ( empty( $group_id ) ) {
			return 0;
		}

		if ( array_key_exists( $group_id, $cache ) ) {
			return $cache[ $group_id ];
		}

		$product_id = 0;

		if ( function_exists( 'wc_get_product' ) ) {
			// 1) Explicit "Sold via" group setting.
			$configured = absint( amrlms_get_setting( $group_id, 'group_product' ) );
			if ( $configured && 'product' === get_post_type( $configured ) ) {
				$product_id = $configured;
			}

			// 2) Fallback: product linked to this group via `_related_group`.
			if ( empty( $product_id ) ) {
				$products = get_posts(
					array(
						'post_type'      => 'product',
						'post_status'    => array( 'publish', 'private', 'draft' ),
						'posts_per_page' => 1,
						'fields'         => 'ids',
						'no_found_rows'  => true,
						'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
							array(
								'key'     => '_related_group',
								'value'   => 'i:' . $group_id . ';',
								'compare' => 'LIKE',
							),
						),
					)
				);

				if ( ! empty( $products ) ) {
					$product_id = absint( $products[0] );
				}
			}
		}

		$cache[ $group_id ] = $product_id;

		return $product_id;
	}
}

if ( ! function_exists( 'amrlms_get_group_product' ) ) {
	/**
	 * Returns the WooCommerce product object linked to a group.
	 *
	 * @since 5.4.0
	 *
	 * @param int $group_id Group post ID.
	 *
	 * @return WC_Product|null
	 */
	function amrlms_get_group_product( $group_id = 0 ) {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return null;
		}

		$product_id = amrlms_get_group_product_id( $group_id );
		if ( empty( $product_id ) ) {
			return null;
		}

		$product = wc_get_product( $product_id );

		return $product ? $product : null;
	}
}

if ( ! function_exists( 'amrlms_get_group_purchase_button' ) ) {
	/**
	 * Returns the purchase button HTML for a group.
	 *
	 * @since 5.4.0
	 * @since 5.5.0 Uses the native Amr LMS cart instead of WooCommerce.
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

if ( ! function_exists( 'amrlms_sync_group_product_related' ) ) {
	/**
	 * Syncs the `_related_group` product meta from the group "Sold via" link.
	 *
	 * Ensures the linked product grants group access and removes the group from
	 * any previously linked products.
	 *
	 * @since 5.4.0
	 *
	 * @param int $group_id Group post ID.
	 *
	 * @return void
	 */
	function amrlms_sync_group_product_related( $group_id = 0 ): void {
		$group_id = absint( $group_id );
		if ( empty( $group_id ) || ! post_type_exists( 'product' ) ) {
			return;
		}

		$new_product_id = absint( amrlms_get_setting( $group_id, 'group_product' ) );

		// Remove this group from all other products that reference it.
		$linked_products = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => '_related_group',
						'value'   => 'i:' . $group_id . ';',
						'compare' => 'LIKE',
					),
				),
			)
		);

		foreach ( $linked_products as $product_id ) {
			$product_id = absint( $product_id );
			if ( $product_id === $new_product_id ) {
				continue;
			}

			$groups = array_map( 'intval', (array) get_post_meta( $product_id, '_related_group', true ) );
			$groups = array_values( array_diff( $groups, array( $group_id ) ) );

			if ( ! empty( $groups ) ) {
				update_post_meta( $product_id, '_related_group', $groups );
			} else {
				delete_post_meta( $product_id, '_related_group' );
			}
		}

		// Add this group to the newly linked product.
		if ( $new_product_id && 'product' === get_post_type( $new_product_id ) ) {
			$groups = array_map( 'intval', (array) get_post_meta( $new_product_id, '_related_group', true ) );

			if ( ! in_array( $group_id, $groups, true ) ) {
				$groups[] = $group_id;
				update_post_meta( $new_product_id, '_related_group', array_values( array_unique( $groups ) ) );
			}
		}
	}
}

if ( ! function_exists( 'amrlms_handle_group_product_field_update' ) ) {
	/**
	 * Keeps the product `_related_group` meta in sync when the group "Sold via" field is saved.
	 *
	 * @since 5.4.0
	 *
	 * @param WP_Post|mixed $post      Post being saved.
	 * @param string        $key       Setting key updated.
	 * @param mixed         $new_value New value.
	 * @param mixed         $old_value Old value.
	 *
	 * @return void
	 */
	function amrlms_handle_group_product_field_update( $post, $key, $new_value, $old_value ): void {
		if ( 'group_product' !== $key || ! $post instanceof WP_Post ) {
			return;
		}

		if ( amrlms_get_post_type_slug( 'group' ) !== $post->post_type ) {
			return;
		}

		amrlms_sync_group_product_related( $post->ID );
	}
}
add_action( 'amrlms_metabox_updated_field', 'amrlms_handle_group_product_field_update', 10, 4 );
