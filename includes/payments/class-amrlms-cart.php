<?php
/**
 * Amr LMS cart.
 *
 * A lightweight cart for courses and groups. The cart contents are stored in a
 * transient keyed by a random cart token stored in a cookie, so the cart works
 * without WordPress users being logged in and without any third party cart.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Product;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Cart' ) ) {
	/**
	 * Cart.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Cart {
		/**
		 * Cookie holding the cart token.
		 *
		 * @var string
		 */
		const COOKIE_NAME = 'amrlms_cart';

		/**
		 * Transient prefix.
		 *
		 * @var string
		 */
		const TRANSIENT_PREFIX = 'amrlms_cart_';

		/**
		 * Cart lifetime in seconds.
		 *
		 * @var int
		 */
		const LIFETIME = 604800; // 7 days.

		/**
		 * Singleton instance.
		 *
		 * @var AmrLms_Cart|null
		 */
		private static $instance = null;

		/**
		 * Current cart token.
		 *
		 * @var string
		 */
		private $token = '';

		/**
		 * Product (course/group) post IDs in the cart.
		 *
		 * @var int[]
		 */
		private $items = array();

		/**
		 * Coupon code applied to the cart.
		 *
		 * @var string
		 */
		private $coupon = '';

		/**
		 * Whether cart data has been loaded.
		 *
		 * @var bool
		 */
		private $loaded = false;

		/**
		 * Returns the cart instance.
		 *
		 * @since 5.5.0
		 *
		 * @return AmrLms_Cart
		 */
		public static function instance(): AmrLms_Cart {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor.
		 *
		 * @since 5.5.0
		 */
		private function __construct() {
			$this->load();
		}

		/**
		 * Returns the cart token from the request cookie.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		private function get_request_token(): string {
			if ( empty( $_COOKIE[ self::COOKIE_NAME ] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				return '';
			}

			$token = preg_replace( '/[^a-zA-Z0-9]/', '', (string) wp_unslash( $_COOKIE[ self::COOKIE_NAME ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

			return strlen( (string) $token ) >= 20 ? (string) $token : '';
		}

		/**
		 * Loads the cart from the transient.
		 *
		 * @since 5.5.0
		 *
		 * @return void
		 */
		private function load(): void {
			if ( $this->loaded ) {
				return;
			}

			$this->loaded = true;

			$token = $this->get_request_token();

			if ( '' === $token ) {
				return;
			}

			$data = get_transient( self::TRANSIENT_PREFIX . $token );

			if ( ! is_array( $data ) ) {
				return;
			}

			$this->token  = $token;
			$this->items  = array_values( array_filter( array_map( 'absint', (array) ( $data['items'] ?? array() ) ) ) );
			$this->coupon = sanitize_text_field( (string) ( $data['coupon'] ?? '' ) );
		}

		/**
		 * Returns the current token, creating one if needed.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		private function ensure_token(): string {
			if ( '' !== $this->token ) {
				return $this->token;
			}

			$this->token = bin2hex( random_bytes( 16 ) );

			if ( ! headers_sent() ) {
				setcookie(
					self::COOKIE_NAME,
					$this->token,
					array(
						'expires'  => time() + self::LIFETIME,
						'path'     => defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/',
						'domain'   => defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '',
						'secure'   => is_ssl(),
						'httponly' => true,
						'samesite' => 'Lax',
					)
				);

				$_COOKIE[ self::COOKIE_NAME ] = $this->token; // phpcs:ignore WordPressVIPMinimum.Variables.RestrictedVariables.cache_constraints___COOKIE
			}

			return $this->token;
		}

		/**
		 * Persists the cart.
		 *
		 * @since 5.5.0
		 *
		 * @return void
		 */
		private function save(): void {
			$token = $this->ensure_token();

			if ( empty( $this->items ) ) {
				delete_transient( self::TRANSIENT_PREFIX . $token );

				return;
			}

			set_transient(
				self::TRANSIENT_PREFIX . $token,
				array(
					'items'  => array_values( array_map( 'absint', $this->items ) ),
					'coupon' => $this->coupon,
				),
				self::LIFETIME
			);
		}

		/**
		 * Returns the raw cart product IDs.
		 *
		 * @since 5.5.0
		 *
		 * @return int[]
		 */
		public function get_ids(): array {
			return array_values( array_map( 'absint', $this->items ) );
		}

		/**
		 * Whether a product is in the cart.
		 *
		 * @since 5.5.0
		 *
		 * @param int $post_id Product post ID.
		 *
		 * @return bool
		 */
		public function has( int $post_id ): bool {
			return in_array( absint( $post_id ), $this->get_ids(), true );
		}

		/**
		 * Whether the cart is empty.
		 *
		 * @since 5.5.0
		 *
		 * @return bool
		 */
		public function is_empty(): bool {
			return empty( $this->items );
		}

		/**
		 * Number of items in the cart.
		 *
		 * @since 5.5.0
		 *
		 * @return int
		 */
		public function count(): int {
			return count( $this->items );
		}

		/**
		 * Adds a course or group to the cart.
		 *
		 * @since 5.5.0
		 *
		 * @param int $post_id Course or group post ID.
		 *
		 * @return true|WP_Error
		 */
		public function add( int $post_id ) {
			$post_id = absint( $post_id );

			if ( empty( $post_id ) || ! get_post( $post_id ) ) {
				return new WP_Error( 'amrlms_cart_invalid', __( 'Invalid product.', 'amrlms' ) );
			}

			if ( ! amrlms_is_course_post( $post_id ) && ! amrlms_is_group_post( $post_id ) ) {
				return new WP_Error( 'amrlms_cart_invalid_type', __( 'This item can not be purchased.', 'amrlms' ) );
			}

			$product = Product::find( $post_id );

			if ( $product && ! $product->can_be_purchased() ) {
				return new WP_Error( 'amrlms_cart_not_purchasable', __( 'This item can not be purchased.', 'amrlms' ) );
			}

			if ( ! $this->has( $post_id ) ) {
				$this->items[] = $post_id;
				$this->save();
			}

			/**
			 * Fires after a product was added to the Amr LMS cart.
			 *
			 * @since 5.5.0
			 *
			 * @param int         $post_id Product post ID.
			 * @param AmrLms_Cart $cart    Cart instance.
			 */
			do_action( 'amrlms_cart_item_added', $post_id, $this );

			return true;
		}

		/**
		 * Removes a product from the cart.
		 *
		 * @since 5.5.0
		 *
		 * @param int $post_id Product post ID.
		 *
		 * @return void
		 */
		public function remove( int $post_id ): void {
			$post_id = absint( $post_id );

			$key = array_search( $post_id, $this->items, true );

			if ( false !== $key ) {
				unset( $this->items[ $key ] );
				$this->items = array_values( $this->items );
				$this->save();
			}

			do_action( 'amrlms_cart_item_removed', $post_id, $this );
		}

		/**
		 * Empties the cart.
		 *
		 * @since 5.5.0
		 *
		 * @return void
		 */
		public function clear(): void {
			$this->items  = array();
			$this->coupon = '';
			$this->save();

			do_action( 'amrlms_cart_cleared', $this );
		}

		/**
		 * Returns the coupon code applied to the cart.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		public function get_coupon(): string {
			return (string) $this->coupon;
		}

		/**
		 * Sets the coupon code applied to the cart.
		 *
		 * @since 5.5.0
		 *
		 * @param string $code Coupon code.
		 *
		 * @return void
		 */
		public function set_coupon( string $code ): void {
			$this->coupon = sanitize_text_field( $code );
			$this->save();
		}

		/**
		 * Returns the cart contents with fresh pricing.
		 *
		 * @since 5.5.0
		 *
		 * @param int $user_id Optional. User ID used for coupon pricing. Default current user.
		 *
		 * @return array<int, array<string, mixed>>
		 */
		public function get_items( int $user_id = 0 ): array {
			if ( empty( $user_id ) ) {
				$user_id = get_current_user_id();
			}

			$items = array();

			foreach ( $this->get_ids() as $post_id ) {
				$post = get_post( $post_id );

				if ( ! $post ) {
					continue;
				}

				$pricing = amrlms_is_group_post( $post ) ? amrlms_get_group_price( $post, $user_id ) : amrlms_get_course_price( $post, $user_id );

				$price    = amrlms_get_price_as_float( (string) ( $pricing['price'] ?? 0 ) );
				$category = $pricing['type'] ?? '';

				$regular_price = isset( $pricing['regular_price'] ) && '' !== $pricing['regular_price']
					? amrlms_get_price_as_float( (string) $pricing['regular_price'] )
					: $price;

				if ( function_exists( 'amrlms_get_price_by_coupon' ) && $user_id > 0 ) {
					$price = (float) amrlms_get_price_by_coupon( $price, $post_id, $user_id );
				}

				$items[ $post_id ] = array(
					'id'            => $post_id,
					'title'         => get_the_title( $post ),
					'permalink'     => get_permalink( $post ),
					'type'          => amrlms_is_group_post( $post ) ? 'group' : 'course',
					'type_label'    => amrlms_is_group_post( $post ) ? amrlms_get_custom_label( 'group' ) : amrlms_get_custom_label( 'course' ),
					'regular_price' => $regular_price,
					'price'         => $price,
					'category'      => $category,
				);
			}

			/**
			 * Filters the Amr LMS cart items.
			 *
			 * @since 5.5.0
			 *
			 * @param array<int, array<string, mixed>> $items Cart items.
			 * @param AmrLms_Cart                      $cart  Cart instance.
			 */
			return apply_filters( 'amrlms_cart_get_items', $items, $this );
		}

		/**
		 * Returns the cart total.
		 *
		 * @since 5.5.0
		 *
		 * @param int $user_id Optional. User ID used for coupon pricing.
		 *
		 * @return float
		 */
		public function get_total( int $user_id = 0 ): float {
			$total = 0.0;

			foreach ( $this->get_items( $user_id ) as $item ) {
				$total += (float) $item['price'];
			}

			/**
			 * Filters the Amr LMS cart total.
			 *
			 * @since 5.5.0
			 *
			 * @param float       $total Cart total.
			 * @param AmrLms_Cart $cart  Cart instance.
			 */
			return (float) apply_filters( 'amrlms_cart_total', $total, $this );
		}
	}
}

if ( ! function_exists( 'amrlms_cart' ) ) {
	/**
	 * Returns the cart instance.
	 *
	 * @since 5.5.0
	 *
	 * @return AmrLms_Cart
	 */
	function amrlms_cart(): AmrLms_Cart {
		return AmrLms_Cart::instance();
	}
}
