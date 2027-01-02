<?php
/**
 * Amr LMS - WooCommerce order migration.
 *
 * Converts historical WooCommerce orders that contain WooCommerce products linked
 * to a course or group (product meta `_related_course` / `_related_group`) into
 * native Amr LMS orders (parent transaction + one child transaction per item).
 *
 * The migration is idempotent: the WooCommerce order ID is stored on the parent
 * transaction (`_amrlms_wc_order_id`) and already migrated orders are skipped.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Product;
use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMRLMS_WC_ORDER_ID_META_KEY' ) ) {
	define( 'AMRLMS_WC_ORDER_ID_META_KEY', '_amrlms_wc_order_id' );
}

if ( ! function_exists( 'amrlms_migration_resolve_order_user' ) ) {
	/**
	 * Resolves the WordPress user of a WooCommerce order.
	 *
	 * @since 5.5.0
	 *
	 * @param WC_Order $order WooCommerce order.
	 *
	 * @return WP_User|null
	 */
	function amrlms_migration_resolve_order_user( $order ): ?WP_User {
		$user_id = (int) $order->get_user_id();
		$user    = $user_id > 0 ? get_user_by( 'id', $user_id ) : null;

		if ( ! $user instanceof WP_User ) {
			$email = (string) $order->get_billing_email();
			$user  = $email ? get_user_by( 'email', $email ) : null;
		}

		return $user instanceof WP_User ? $user : null;
	}
}

if ( ! function_exists( 'amrlms_migration_get_product_targets' ) ) {
	/**
	 * Returns the course/group post IDs linked to a WooCommerce product.
	 *
	 * @since 5.5.0
	 *
	 * @param int $product_id WooCommerce product ID.
	 *
	 * @return int[] Course/group post IDs.
	 */
	function amrlms_migration_get_product_targets( int $product_id ): array {
		if ( $product_id <= 0 ) {
			return array();
		}

		$targets = array();

		foreach ( array( '_related_course', '_related_group' ) as $meta_key ) {
			$value = get_post_meta( $product_id, $meta_key, true );

			if ( is_array( $value ) ) {
				$targets = array_merge( $targets, array_map( 'absint', $value ) );
			} elseif ( ! empty( $value ) ) {
				$targets[] = absint( $value );
			}
		}

		foreach ( array( 'course_id', 'group_id' ) as $meta_key ) {
			$value = absint( get_post_meta( $product_id, $meta_key, true ) );

			if ( $value > 0 ) {
				$targets[] = $value;
			}
		}

		$targets = array_values( array_unique( array_filter( $targets ) ) );

		$valid = array();

		foreach ( $targets as $target_id ) {
			if ( $target_id > 0 && ( amrlms_is_course_post( $target_id ) || amrlms_is_group_post( $target_id ) ) ) {
				$valid[] = $target_id;
			}
		}

		return $valid;
	}
}

if ( ! function_exists( 'amrlms_migration_map_order_status' ) ) {
	/**
	 * Maps a WooCommerce order status to an Amr LMS order status.
	 *
	 * @since 5.5.0
	 *
	 * @param string $wc_status WooCommerce order status (without the `wc-` prefix).
	 *
	 * @return string `pending`, `completed` or `cancelled`.
	 */
	function amrlms_migration_map_order_status( string $wc_status ): string {
		$wc_status = str_replace( 'wc-', '', $wc_status );

		if ( in_array( $wc_status, array( 'completed', 'processing' ), true ) ) {
			return 'completed';
		}

		if ( in_array( $wc_status, array( 'cancelled', 'refunded', 'failed' ), true ) ) {
			return 'cancelled';
		}

		return 'pending';
	}
}

if ( ! function_exists( 'amrlms_migration_find_migrated_order' ) ) {
	/**
	 * Returns the Amr LMS order already created from a WooCommerce order.
	 *
	 * @since 5.5.0
	 *
	 * @param int $wc_order_id WooCommerce order ID.
	 *
	 * @return int Amr LMS order ID or 0.
	 */
	function amrlms_migration_find_migrated_order( int $wc_order_id ): int {
		$found = get_posts(
			array(
				'post_type'      => amrlms_get_post_type_slug( 'transaction' ),
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => AMRLMS_WC_ORDER_ID_META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $wc_order_id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);

		return ! empty( $found ) ? absint( $found[0] ) : 0;
	}
}

if ( ! function_exists( 'amrlms_migration_get_order_items' ) ) {
	/**
	 * Builds the list of courses/groups purchased in a WooCommerce order.
	 *
	 * @since 5.5.0
	 *
	 * @param WC_Order $order WooCommerce order.
	 *
	 * @return array<int, array<string, mixed>> Items keyed by course/group post ID.
	 */
	function amrlms_migration_get_order_items( $order ): array {
		$items = array();

		foreach ( $order->get_items() as $item ) {
			$product_id = (int) $item->get_product_id();
			$targets    = amrlms_migration_get_product_targets( $product_id );

			if ( empty( $targets ) ) {
				continue;
			}

			$line_total = (float) $item->get_total() + (float) $item->get_total_tax();
			$quantity   = max( 1, (int) $item->get_quantity() );
			$price      = $line_total / $quantity;

			foreach ( $targets as $target_id ) {
				if ( isset( $items[ $target_id ] ) ) {
					$items[ $target_id ]['price'] += $price;
					continue;
				}

				$items[ $target_id ] = array(
					'id'            => $target_id,
					'product_id'    => $product_id,
					'price'         => $price,
					'regular_price' => $price,
					'quantity'      => $quantity,
				);
			}
		}

		return $items;
	}
}

if ( ! function_exists( 'amrlms_migration_migrate_order' ) ) {
	/**
	 * Migrates a single WooCommerce order to an Amr LMS order.
	 *
	 * @since 5.5.0
	 *
	 * @param WC_Order $order   WooCommerce order.
	 * @param bool     $dry_run True to only report what would be migrated.
	 *
	 * @return array<string, mixed> Result: `result` (migrated|skipped|dry-run|error), `order_id`, `items`, `message`.
	 */
	function amrlms_migration_migrate_order( $order, bool $dry_run = false ): array {
		$wc_order_id = (int) $order->get_id();

		$existing = amrlms_migration_find_migrated_order( $wc_order_id );
		if ( $existing > 0 ) {
			return array(
				'result'   => 'skipped',
				'order_id' => $existing,
				'message'  => 'already-migrated',
			);
		}

		$user = amrlms_migration_resolve_order_user( $order );
		if ( ! $user instanceof WP_User ) {
			return array(
				'result'  => 'skipped',
				'message' => 'no-user',
			);
		}

		$items = amrlms_migration_get_order_items( $order );
		if ( empty( $items ) ) {
			return array(
				'result'  => 'skipped',
				'message' => 'no-lms-items',
			);
		}

		if ( $dry_run ) {
			return array(
				'result'  => 'dry-run',
				'user_id' => $user->ID,
				'items'   => count( $items ),
				'message' => 'would-migrate',
			);
		}

		$status    = amrlms_migration_map_order_status( (string) $order->get_status() );
		$gateway   = (string) $order->get_payment_method();
		$currency  = (string) $order->get_currency();
		$order_key = (string) $order->get_order_key();
		$date      = $order->get_date_created();

		$date_string     = $date ? $date->date( 'Y-m-d H:i:s' ) : current_time( 'mysql' );
		$date_gmt_string = $date ? $date->date( 'Y-m-d H:i:s', true ) : current_time( 'mysql', true );

		$parent_id = 0;

		foreach ( $items as $item ) {
			$post = get_post( (int) $item['id'] );

			if ( ! $post instanceof WP_Post ) {
				continue;
			}

			$transaction_id = amrlms_transaction_create(
				array(
					Transaction::$meta_key_gateway_name   => $gateway,
					Transaction::$meta_key_price_type     => 'paynow',
					Transaction::$meta_key_pricing_info   => array(
						'currency'         => '' !== $currency ? $currency : amrlms_get_currency_code(),
						'price'            => (float) $item['regular_price'],
						'discount'         => 0,
						'discounted_price' => (float) $item['price'],
					),
					Transaction::$meta_key_gateway_transaction => array(
						'id'          => 'wc-' . $wc_order_id,
						'customer_id' => '',
						'event'       => array(),
					),
					amrlms_get_order_status_meta_key() => $status,
				),
				$post,
				$user,
				$parent_id
			);

			if ( empty( $transaction_id ) ) {
				continue;
			}

			amrlms_set_order_status( (int) $transaction_id, $status );

			wp_update_post(
				array(
					'ID'            => (int) $transaction_id,
					'post_date'     => $date_string,
					'post_date_gmt' => $date_gmt_string,
				)
			);

			if ( empty( $parent_id ) ) {
				$parent_id = (int) wp_get_post_parent_id( (int) $transaction_id );

				if ( $parent_id > 0 ) {
					amrlms_set_order_status( $parent_id, $status );

					update_post_meta( $parent_id, AMRLMS_WC_ORDER_ID_META_KEY, $wc_order_id );
					update_post_meta( $parent_id, Transaction::$meta_key_gateway_name, $gateway );

					$method_title = (string) $order->get_payment_method_title();
					if ( '' !== $method_title ) {
						update_post_meta( $parent_id, '_amrlms_payment_method_title', $method_title );
					}

					if ( '' !== $order_key ) {
						update_post_meta( $parent_id, AMRLMS_ORDER_KEY_META_KEY, $order_key );
					}

					if ( 'completed' === $status ) {
						$paid = $order->get_date_paid();
						update_post_meta( $parent_id, 'amrlms_order_paid_at', $paid ? $paid->getTimestamp() : ( $date ? $date->getTimestamp() : time() ) );
					}

					wp_update_post(
						array(
							'ID'            => $parent_id,
							'post_date'     => $date_string,
							'post_date_gmt' => $date_gmt_string,
							'post_title'    => sprintf(
								/* translators: %d: order ID. */
								__( 'Order #%d', 'amrlms' ),
								$parent_id
							),
						)
					);
				}
			}
		}

		if ( 0 === $parent_id ) {
			return array(
				'result'  => 'error',
				'message' => 'create-failed',
			);
		}

		/**
		 * Fires after a WooCommerce order has been migrated to an Amr LMS order.
		 *
		 * @since 5.5.0
		 *
		 * @param int      $parent_id   Amr LMS order ID.
		 * @param int      $wc_order_id WooCommerce order ID.
		 * @param WC_Order $order       WooCommerce order.
		 */
		do_action( 'amrlms_order_migrated_from_wc', $parent_id, $wc_order_id, $order );

		return array(
			'result'   => 'migrated',
			'order_id' => $parent_id,
			'items'    => count( $items ),
			'status'   => $status,
		);
	}
}

if ( ! function_exists( 'amrlms_get_order_status_meta_key' ) ) {
	/**
	 * Returns the order status meta key.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_get_order_status_meta_key(): string {
		return defined( 'AMRLMS_ORDER_STATUS_META_KEY' ) ? AMRLMS_ORDER_STATUS_META_KEY : 'amrlms_order_status';
	}
}

if ( ! function_exists( 'amrlms_migration_migrate_orders' ) ) {
	/**
	 * Migrates WooCommerce orders to native Amr LMS orders.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $args Arguments: dry_run (bool), limit (int), order_id (int), enroll (bool).
	 *
	 * @return array<string, mixed>|WP_Error Summary of the migration run.
	 */
	function amrlms_migration_migrate_orders( array $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'dry_run'  => false,
				'limit'    => -1,
				'order_id' => 0,
				'enroll'   => false,
			)
		);

		if ( ! function_exists( 'wc_get_orders' ) ) {
			return new WP_Error( 'amrlms_wc_missing', __( 'WooCommerce is not active.', 'amrlms' ) );
		}

		$query_args = array(
			'limit'  => (int) $args['limit'],
			'return' => 'objects',
			'type'   => 'shop_order',
		);

		if ( ! empty( $args['order_id'] ) ) {
			$query_args['post__in'] = array( absint( $args['order_id'] ) );
			$query_args['limit']    = 1;
		}

		$orders = wc_get_orders( $query_args );

		$summary = array(
			'total'     => 0,
			'migrated'  => 0,
			'skipped'   => 0,
			'errors'    => 0,
			'reasons'   => array(),
			'orders'    => array(),
		);

		// Historical orders must not trigger purchase emails.
		add_filter( 'amrlms_transaction_created_send_emails', '__return_false', 99 );

		foreach ( $orders as $order ) {
			++$summary['total'];

			$result = amrlms_migration_migrate_order( $order, (bool) $args['dry_run'] );

			switch ( $result['result'] ) {
				case 'migrated':
				case 'dry-run':
					++$summary['migrated'];
					break;
				case 'error':
					++$summary['errors'];
					break;
				default:
					++$summary['skipped'];
					$reason = $result['message'] ?? 'unknown';

					$summary['reasons'][ $reason ] = ( $summary['reasons'][ $reason ] ?? 0 ) + 1;
					break;
			}

			if ( 'migrated' === $result['result'] ) {
				$summary['orders'][ (int) $order->get_id() ] = (int) $result['order_id'];

				if ( ! empty( $args['enroll'] ) ) {
					amrlms_migration_enroll_order_user( (int) $result['order_id'] );
				}
			}
		}

		remove_filter( 'amrlms_transaction_created_send_emails', '__return_false', 99 );

		return $summary;
	}
}

if ( ! function_exists( 'amrlms_migration_enroll_order_user' ) ) {
	/**
	 * Makes sure the user of a completed order has access to the purchased items.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return int Number of items enrolled.
	 */
	function amrlms_migration_enroll_order_user( int $order_id ): int {
		if ( ! amrlms_is_order_completed( $order_id ) ) {
			return 0;
		}

		$transaction = Transaction::find( $order_id );
		if ( ! $transaction instanceof Transaction ) {
			return 0;
		}

		$user = $transaction->get_user();
		if ( ! $user instanceof WP_User ) {
			return 0;
		}

		$enrolled = 0;

		foreach ( amrlms_get_order_items( $order_id ) as $item ) {
			$product = Product::find( (int) $item['product_id'] );

			if ( $product && ! $product->user_has_access( $user ) ) {
				$product->enroll( $user );
				++$enrolled;
			}
		}

		return $enrolled;
	}
}

if ( defined( 'WP_CLI' ) && WP_CLI && ! class_exists( 'AmrLms_CLI_Migrate_WC_Orders' ) ) {
	/**
	 * Migrates WooCommerce orders to native Amr LMS orders.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Report what would be migrated without writing anything.
	 *
	 * [--order=<id>]
	 * : Migrate a single WooCommerce order.
	 *
	 * [--limit=<number>]
	 * : Maximum number of WooCommerce orders to process.
	 *
	 * [--enroll]
	 * : Also enroll the customer in any purchased course/group they can not access yet.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_CLI_Migrate_WC_Orders {
		/**
		 * Runs the migration.
		 *
		 * @param array<int, string>    $args       Positional arguments.
		 * @param array<string, string> $assoc_args Associative arguments.
		 *
		 * @return void
		 */
		public function __invoke( $args, $assoc_args ) {
			$result = amrlms_migration_migrate_orders(
				array(
					'dry_run'  => isset( $assoc_args['dry-run'] ),
					'order_id' => isset( $assoc_args['order'] ) ? absint( $assoc_args['order'] ) : 0,
					'limit'    => isset( $assoc_args['limit'] ) ? (int) $assoc_args['limit'] : -1,
					'enroll'   => isset( $assoc_args['enroll'] ),
				)
			);

			if ( is_wp_error( $result ) ) {
				WP_CLI::error( $result->get_error_message() );
			}

			WP_CLI::line(
				sprintf(
					'total=%d migrated=%d skipped=%d errors=%d reasons=%s',
					$result['total'],
					$result['migrated'],
					$result['skipped'],
					$result['errors'],
					wp_json_encode( $result['reasons'] )
				)
			);

			WP_CLI::success( 'WooCommerce order migration finished.' );
		}
	}

	WP_CLI::add_command( 'amrlms migrate-wc-orders', 'AmrLms_CLI_Migrate_WC_Orders' );
}
