<?php
/**
 * Amr LMS order functions.
 *
 * An "order" is a parent transaction (CPT amrlms-transactions) with one child
 * transaction per purchased course/group.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Order status meta key.
 *
 * @since 5.5.0
 */
if ( ! defined( 'AMRLMS_ORDER_STATUS_META_KEY' ) ) {
	define( 'AMRLMS_ORDER_STATUS_META_KEY', 'amrlms_order_status' );
}

if ( ! defined( 'AMRLMS_ORDER_KEY_META_KEY' ) ) {
	define( 'AMRLMS_ORDER_KEY_META_KEY', 'amrlms_order_key' );
}

if ( ! function_exists( 'amrlms_get_order_status' ) ) {
	/**
	 * Returns an order (or transaction) status.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order / transaction ID.
	 *
	 * @return string `pending`, `completed` or `cancelled`.
	 */
	function amrlms_get_order_status( int $order_id ): string {
		$status = (string) get_post_meta( $order_id, AMRLMS_ORDER_STATUS_META_KEY, true );

		return '' !== $status ? $status : 'pending';
	}
}

if ( ! function_exists( 'amrlms_set_order_status' ) ) {
	/**
	 * Sets an order (or transaction) status.
	 *
	 * @since 5.5.0
	 *
	 * @param int    $order_id Order / transaction ID.
	 * @param string $status   `pending`, `completed` or `cancelled`.
	 *
	 * @return void
	 */
	function amrlms_set_order_status( int $order_id, string $status ): void {
		update_post_meta( $order_id, AMRLMS_ORDER_STATUS_META_KEY, sanitize_key( $status ) );
	}
}

if ( ! function_exists( 'amrlms_get_order_status_label' ) ) {
	/**
	 * Returns the translated label of an order status.
	 *
	 * @since 5.5.0
	 *
	 * @param string $status Order status: `pending`, `completed` or `cancelled`.
	 *
	 * @return string
	 */
	function amrlms_get_order_status_label( string $status ): string {
		switch ( $status ) {
			case 'completed':
				return esc_html__( 'Paid', 'amrlms' );
			case 'cancelled':
				return esc_html__( 'Cancelled', 'amrlms' );
			default:
				return esc_html__( 'Pending payment', 'amrlms' );
		}
	}
}

if ( ! function_exists( 'amrlms_is_order_completed' ) ) {
	/**
	 * Whether an order is paid/completed.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return bool
	 */
	function amrlms_is_order_completed( int $order_id ): bool {
		return 'completed' === amrlms_get_order_status( $order_id );
	}
}

if ( ! function_exists( 'amrlms_get_order_children' ) ) {
	/**
	 * Returns the child transactions (purchased items) of an order.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order (parent transaction) ID.
	 *
	 * @return int[] Transaction IDs.
	 */
	function amrlms_get_order_children( int $order_id ): array {
		$children = get_children(
			array(
				'post_parent'    => $order_id,
				'post_type'      => amrlms_get_post_type_slug( 'transaction' ),
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'orderby'        => 'ID',
				'order'          => 'ASC',
			)
		);

		return array_map( 'absint', (array) $children );
	}
}

if ( ! function_exists( 'amrlms_get_transaction_product_id' ) ) {
	/**
	 * Returns the product ID stored in a transaction.
	 *
	 * @since 5.5.0
	 *
	 * @param Transaction $transaction Transaction model.
	 *
	 * @return int
	 */
	function amrlms_get_transaction_product_id( Transaction $transaction ): int {
		foreach ( Transaction::$product_id_meta_keys as $product_id_meta_key ) {
			$product_id = (int) $transaction->getAttribute( $product_id_meta_key, 0 );

			if ( $product_id > 0 ) {
				return $product_id;
			}
		}

		return 0;
	}
}

if ( ! function_exists( 'amrlms_get_order_items' ) ) {
	/**
	 * Returns the purchased items of an order.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	function amrlms_get_order_items( int $order_id ): array {
		$items = array();

		$transaction_ids = amrlms_get_order_children( $order_id );

		if ( empty( $transaction_ids ) ) {
			$transaction_ids = array( $order_id );
		}

		foreach ( $transaction_ids as $transaction_id ) {
			$transaction = Transaction::find( $transaction_id );

			if ( ! $transaction instanceof Transaction ) {
				continue;
			}

			$pricing = $transaction->get_pricing();

			$items[] = array(
				'transaction_id' => (int) $transaction_id,
				'product_id'     => amrlms_get_transaction_product_id( $transaction ),
				'title'          => $transaction->get_product_name(),
				'price'          => (float) $pricing->price,
				'discounted'     => (float) $pricing->discounted_price,
				'status'         => amrlms_get_order_status( (int) $transaction_id ),
			);
		}

		return $items;
	}
}

if ( ! function_exists( 'amrlms_get_order_total' ) ) {
	/**
	 * Returns the order total (sum of the purchased items).
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return float
	 */
	function amrlms_get_order_total( int $order_id ): float {
		$total = 0.0;

		foreach ( amrlms_get_order_items( $order_id ) as $item ) {
			$total += isset( $item['discounted'] ) ? (float) $item['discounted'] : (float) $item['price'];
		}

		return $total;
	}
}

if ( ! function_exists( 'amrlms_get_order_key' ) ) {
	/**
	 * Returns (and creates if missing) the order key used in the order URLs.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return string
	 */
	function amrlms_get_order_key( int $order_id ): string {
		$key = (string) get_post_meta( $order_id, AMRLMS_ORDER_KEY_META_KEY, true );

		if ( '' === $key ) {
			$key = wp_generate_password( 20, false, false );
			update_post_meta( $order_id, AMRLMS_ORDER_KEY_META_KEY, $key );
		}

		return $key;
	}
}

if ( ! function_exists( 'amrlms_get_order_user' ) ) {
	/**
	 * Returns the customer (user) of an order.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return WP_User|null
	 */
	function amrlms_get_order_user( int $order_id ): ?WP_User {
		$order_id = absint( $order_id );

		if ( empty( $order_id ) ) {
			return null;
		}

		$author_id = (int) get_post_field( 'post_author', $order_id );

		if ( $author_id > 0 ) {
			$user = get_user_by( 'id', $author_id );

			if ( $user instanceof WP_User ) {
				return $user;
			}
		}

		foreach ( amrlms_get_order_children( $order_id ) as $transaction_id ) {
			$transaction = Transaction::find( (int) $transaction_id );

			if ( ! $transaction instanceof Transaction ) {
				continue;
			}

			$user = $transaction->get_user();

			if ( $user instanceof WP_User && $user->exists() ) {
				return $user;
			}
		}

		return null;
	}
}

if ( ! function_exists( 'amrlms_create_order' ) ) {
	/**
	 * Creates a pending order with a transaction per item.
	 *
	 * @since 5.5.0
	 *
	 * @param array<int, array<string, mixed>> $items   Cart items.
	 * @param WP_User                          $user    User placing the order.
	 * @param AmrLms_Payment_Gateway           $gateway Payment gateway.
	 *
	 * @return int|WP_Error Order (parent transaction) ID.
	 */
	function amrlms_create_order( array $items, WP_User $user, AmrLms_Payment_Gateway $gateway ) {
		if ( empty( $items ) ) {
			return new WP_Error( 'amrlms_order_empty', __( 'Your cart is empty.', 'amrlms' ) );
		}

		$parent_id = 0;

		foreach ( $items as $item ) {
			$post = get_post( (int) ( $item['id'] ?? 0 ) );

			if ( ! $post ) {
				continue;
			}

			$transaction_id = amrlms_transaction_create(
				array(
					Transaction::$meta_key_gateway_name => $gateway->get_id(),
					Transaction::$meta_key_price_type   => 'paynow',
					Transaction::$meta_key_pricing_info => array(
						'currency'         => amrlms_get_currency_code(),
						'price'            => (float) ( $item['regular_price'] ?? $item['price'] ?? 0 ),
						'discount'         => max( 0, (float) ( $item['regular_price'] ?? $item['price'] ?? 0 ) - (float) ( $item['price'] ?? 0 ) ),
						'discounted_price' => (float) ( $item['price'] ?? 0 ),
					),
				),
				$post,
				$user,
				$parent_id
			);

			if ( empty( $transaction_id ) ) {
				continue;
			}

			amrlms_set_order_status( (int) $transaction_id, 'pending' );

			if ( empty( $parent_id ) ) {
				$parent_id = (int) wp_get_post_parent_id( (int) $transaction_id );
				amrlms_set_order_status( $parent_id, 'pending' );
				amrlms_get_order_key( $parent_id );
			}
		}

		if ( empty( $parent_id ) ) {
			return new WP_Error( 'amrlms_order_failed', __( 'The order could not be created.', 'amrlms' ) );
		}

		/**
		 * Fires after an Amr LMS order has been created.
		 *
		 * @since 5.5.0
		 *
		 * @param int                     $parent_id Order (parent transaction) ID.
		 * @param array<string, mixed>[]  $items     Ordered items.
		 * @param WP_User                 $user      User placing the order.
		 * @param AmrLms_Payment_Gateway  $gateway   Payment gateway.
		 */
		do_action( 'amrlms_order_created', $parent_id, $items, $user, $gateway );

		return $parent_id;
	}
}

if ( ! function_exists( 'amrlms_complete_order' ) ) {
	/**
	 * Marks an order as paid and enrolls the user into the purchased courses/groups.
	 *
	 * @since 5.5.0
	 *
	 * @param int    $order_id               Order (parent transaction) ID or a single transaction ID.
	 * @param string $gateway_transaction_id Gateway transaction ID. Optional.
	 * @param bool   $force                  Whether to complete even if "Auto-Complete Paid Orders" is off.
	 *
	 * @return bool
	 */
	function amrlms_complete_order( int $order_id, string $gateway_transaction_id = '', bool $force = false ): bool {
		$order_id = absint( $order_id );

		if ( empty( $order_id ) ) {
			return false;
		}

		if ( amrlms_is_order_completed( $order_id ) ) {
			return true;
		}

		if ( ! $force
			&& function_exists( 'amrlms_checkout_setting' )
			&& ! amrlms_commerce_switch_on( amrlms_checkout_setting( 'auto_complete_orders', 'on' ) )
		) {
			// The payment is recorded but the order is left pending for a manual completion.
			update_post_meta( $order_id, 'amrlms_order_paid_at', time() );

			if ( '' !== $gateway_transaction_id ) {
				update_post_meta( $order_id, 'amrlms_order_paid_transaction_id', $gateway_transaction_id );
			}

			/**
			 * Fires when a payment was received but the order awaits manual completion.
			 *
			 * @since 5.5.0
			 *
			 * @param int    $order_id               Order ID.
			 * @param string $gateway_transaction_id Gateway transaction ID.
			 */
			do_action( 'amrlms_order_paid_pending_completion', $order_id, $gateway_transaction_id );

			return true;
		}

		$transaction_ids = amrlms_get_order_children( $order_id );

		if ( empty( $transaction_ids ) ) {
			$transaction_ids = array( $order_id );
		}

		foreach ( $transaction_ids as $transaction_id ) {
			$transaction = Transaction::find( $transaction_id );

			if ( ! $transaction instanceof Transaction ) {
				continue;
			}

			$user    = $transaction->get_user();
			$product = $transaction->get_product();

			if ( $product && $user instanceof WP_User && $user->exists() ) {
				$product->enroll( $user );
			}

			amrlms_set_order_status( (int) $transaction_id, 'completed' );

			update_post_meta(
				(int) $transaction_id,
				Transaction::$meta_key_gateway_transaction,
				array(
					'id'          => $gateway_transaction_id,
					'customer_id' => '',
					'event'       => array(),
				)
			);
		}

		amrlms_set_order_status( $order_id, 'completed' );
		update_post_meta( $order_id, 'amrlms_order_paid_at', time() );

		/**
		 * Fires after an Amr LMS order has been paid and the user enrolled.
		 *
		 * @since 5.5.0
		 *
		 * @param int    $order_id               Order ID.
		 * @param string $gateway_transaction_id Gateway transaction ID.
		 */
		do_action( 'amrlms_order_completed', $order_id, $gateway_transaction_id );

		return true;
	}
}

if ( ! function_exists( 'amrlms_cancel_order' ) ) {
	/**
	 * Marks an order as cancelled.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return void
	 */
	function amrlms_cancel_order( int $order_id ): void {
		amrlms_set_order_status( $order_id, 'cancelled' );

		foreach ( amrlms_get_order_children( $order_id ) as $transaction_id ) {
			if ( ! amrlms_is_order_completed( $transaction_id ) ) {
				amrlms_set_order_status( $transaction_id, 'cancelled' );
			}
		}

		/**
		 * Fires after an Amr LMS order has been cancelled.
		 *
		 * @since 5.5.0
		 *
		 * @param int $order_id Order ID.
		 */
		do_action( 'amrlms_order_cancelled', $order_id );
	}
}

if ( ! function_exists( 'amrlms_get_order_gateway' ) ) {
	/**
	 * Returns the payment gateway of an order.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return AmrLms_Payment_Gateway|null
	 */
	function amrlms_get_order_gateway( int $order_id ): ?AmrLms_Payment_Gateway {
		$transaction = Transaction::find( $order_id );

		if ( ! $transaction instanceof Transaction ) {
			return null;
		}

		$gateway_name = $transaction->get_gateway_name();

		return '' !== $gateway_name ? amrlms_get_payment_gateway( $gateway_name ) : null;
	}
}
