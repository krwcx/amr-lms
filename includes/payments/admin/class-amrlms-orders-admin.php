<?php
/**
 * Amr LMS - Admin orders screen.
 *
 * Lists the native Amr LMS orders (parent transactions) and the order details,
 * with actions to mark an order as paid/completed or cancel it.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Orders_Admin' ) ) {
	/**
	 * Orders admin screen.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Orders_Admin {
		/**
		 * Admin page slug.
		 *
		 * @since 5.5.0
		 *
		 * @var string
		 */
		const PAGE_ID = 'amrlms_lms_orders';

		/**
		 * Orders per page.
		 *
		 * @since 5.5.0
		 *
		 * @var int
		 */
		const PER_PAGE = 20;

		/**
		 * Constructor.
		 *
		 * @since 5.5.0
		 */
		public function __construct() {
			add_action( 'admin_menu', array( $this, 'register_page' ) );
			add_filter( 'amrlms_submenu', array( $this, 'add_submenu_item' ), 20, 1 );
			add_action( 'admin_init', array( $this, 'handle_actions' ) );
		}

		/**
		 * Registers the admin page.
		 *
		 * @since 5.5.0
		 *
		 * @return void
		 */
		public function register_page(): void {
			if ( ! current_user_can( AMRLMS_ADMIN_CAPABILITY_CHECK ) ) {
				return;
			}

			add_submenu_page(
				'',
				esc_html__( 'Orders', 'amrlms' ),
				esc_html__( 'Orders', 'amrlms' ),
				AMRLMS_ADMIN_CAPABILITY_CHECK,
				self::PAGE_ID,
				array( $this, 'render' )
			);

			global $_registered_pages;
			$_registered_pages[ 'admin_page_' . self::PAGE_ID ] = true;
		}

		/**
		 * Adds the Orders item to the Amr LMS admin submenu.
		 *
		 * @since 5.5.0
		 *
		 * @param array<string, array<string, string>> $submenu Submenu items.
		 *
		 * @return array<string, array<string, string>>
		 */
		public function add_submenu_item( $submenu ) {
			if ( ! is_array( $submenu ) ) {
				return $submenu;
			}

			$submenu['amrlms-orders'] = array(
				'name'  => esc_html__( 'Orders', 'amrlms' ),
				'cap'   => AMRLMS_ADMIN_CAPABILITY_CHECK,
				'link'  => 'admin.php?page=' . self::PAGE_ID,
				'class' => 'submenu-amrlms-orders',
			);

			return $submenu;
		}

		/**
		 * Handles the order actions.
		 *
		 * @since 5.5.0
		 *
		 * @return void
		 */
		public function handle_actions(): void {
			if ( ! isset( $_GET['page'], $_GET['amrlms_order_action'], $_GET['order'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return;
			}

			if ( self::PAGE_ID !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return;
			}

			if ( ! current_user_can( AMRLMS_ADMIN_CAPABILITY_CHECK ) ) {
				return;
			}

			$action   = sanitize_key( wp_unslash( $_GET['amrlms_order_action'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$order_id = absint( wp_unslash( $_GET['order'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$nonce    = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

			if ( ! wp_verify_nonce( $nonce, 'amrlms_order_action_' . $action . '_' . $order_id ) ) {
				wp_die( esc_html__( 'Your session expired. Please try again.', 'amrlms' ), '', array( 'response' => 403 ) );
			}

			if ( 'complete' === $action ) {
				amrlms_complete_order( $order_id, '', true );
			} elseif ( 'cancel' === $action ) {
				amrlms_cancel_order( $order_id );
			}

			wp_safe_redirect(
				add_query_arg(
					array(
						'page'    => self::PAGE_ID,
						'order'   => $order_id,
						'message' => $action,
					),
					admin_url( 'admin.php' )
				)
			);
			exit;
		}

		/**
		 * Returns a gateway/payment method label for an order.
		 *
		 * @since 5.5.0
		 *
		 * @param int $order_id Order ID.
		 *
		 * @return string
		 */
		public static function get_payment_method_label( int $order_id ): string {
			$gateway = amrlms_get_order_gateway( $order_id );

			if ( $gateway ) {
				return $gateway->get_title();
			}

			$title = (string) get_post_meta( $order_id, '_amrlms_payment_method_title', true );

			if ( '' !== $title ) {
				return $title;
			}

			$name = (string) get_post_meta( $order_id, Transaction::$meta_key_gateway_name, true );

			return '' !== $name ? $name : '—';
		}

		/**
		 * Returns the status label of an order.
		 *
		 * @since 5.5.0
		 *
		 * @param string $status Order status.
		 *
		 * @return string
		 */
		public static function get_status_label( string $status ): string {
			switch ( $status ) {
				case 'completed':
					return esc_html__( 'Paid', 'amrlms' );
				case 'cancelled':
					return esc_html__( 'Cancelled', 'amrlms' );
				default:
					return esc_html__( 'Pending payment', 'amrlms' );
			}
		}

		/**
		 * Returns the billing address lines of an order customer.
		 *
		 * @since 5.5.0
		 *
		 * @param int $user_id User ID.
		 *
		 * @return string[]
		 */
		public static function get_billing_lines( int $user_id ): array {
			$lines = array();
			$meta  = function ( string $key ) use ( $user_id ): string {
				return (string) get_user_meta( $user_id, $key, true );
			};

			$name = trim( $meta( 'billing_first_name' ) . ' ' . $meta( 'billing_last_name' ) );

			if ( '' !== $name ) {
				$lines[] = $name;
			}

			if ( '' !== $meta( 'billing_company' ) ) {
				$lines[] = $meta( 'billing_company' );
			}

			$address = trim( $meta( 'billing_address_1' ) . ' ' . $meta( 'billing_address_2' ) );

			if ( '' !== $address ) {
				$lines[] = $address;
			}

			$city_line = trim( $meta( 'billing_city' ) . ' ' . $meta( 'billing_state' ) . ' ' . $meta( 'billing_postcode' ) );

			if ( '' !== $city_line ) {
				$lines[] = $city_line;
			}

			if ( '' !== $meta( 'billing_country' ) ) {
				$lines[] = $meta( 'billing_country' );
			}

			if ( '' !== $meta( 'billing_phone' ) ) {
				$lines[] = $meta( 'billing_phone' );
			}

			if ( '' !== $meta( 'billing_email' ) ) {
				$lines[] = $meta( 'billing_email' );
			}

			return $lines;
		}

		/**
		 * Renders the admin page.
		 *
		 * @since 5.5.0
		 *
		 * @return void
		 */
		public function render(): void {
			if ( ! current_user_can( AMRLMS_ADMIN_CAPABILITY_CHECK ) ) {
				wp_die( esc_html__( 'You do not have permission to view this page.', 'amrlms' ) );
			}

			$order_id = isset( $_GET['order'] ) ? absint( wp_unslash( $_GET['order'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

			echo '<div class="wrap amrlms-orders-wrap">';

			if ( $order_id > 0 ) {
				$this->render_order_view( $order_id );
			} else {
				$this->render_list_view();
			}

			echo '</div>';
		}

		/**
		 * Renders the orders list.
		 *
		 * @since 5.5.0
		 *
		 * @return void
		 */
		protected function render_list_view(): void {
			$status_filter = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$paged         = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$search        = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

			$meta_query = array(
				array(
					'key'     => Transaction::$meta_key_is_parent,
					'value'   => '1',
					'compare' => '=',
				),
			);

			$args = array(
				'post_type'      => amrlms_get_post_type_slug( 'transaction' ),
				'post_status'    => 'any',
				'posts_per_page' => self::PER_PAGE,
				'paged'          => $paged,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'fields'         => 'ids',
				'meta_query'     => $meta_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			);

			if ( in_array( $status_filter, array( 'pending', 'completed', 'cancelled' ), true ) ) {
				$args['meta_query'][] = array(
					'key'   => AMRLMS_ORDER_STATUS_META_KEY,
					'value' => $status_filter,
				);
			}

			if ( '' !== $search ) {
				$args['s'] = $search;
			}

			$query = new WP_Query( $args );
			$total = (int) $query->found_posts;
			$pages = (int) $query->max_num_pages;
			?>
			<h1 class="wp-heading-inline"><?php esc_html_e( 'Orders', 'amrlms' ); ?></h1>
			<hr class="wp-header-end">

			<ul class="subsubsub">
				<?php
				$statuses = array(
					''          => esc_html__( 'All', 'amrlms' ),
					'completed' => esc_html__( 'Paid', 'amrlms' ),
					'pending'   => esc_html__( 'Pending payment', 'amrlms' ),
					'cancelled' => esc_html__( 'Cancelled', 'amrlms' ),
				);
				$links    = array();

				foreach ( $statuses as $key => $label ) {
					$url     = add_query_arg(
						array(
							'page'   => self::PAGE_ID,
							'status' => $key,
						),
						admin_url( 'admin.php' )
					);
					$links[] = sprintf(
						'<li><a href="%1$s"%2$s>%3$s</a></li>',
						esc_url( $url ),
						$status_filter === $key ? ' class="current"' : '',
						esc_html( $label )
					);
				}

				echo implode( ' | ', $links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
				?>
			</ul>

			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" style="float:right;">
				<input type="hidden" name="page" value="<?php echo esc_attr( self::PAGE_ID ); ?>">
				<?php if ( '' !== $status_filter ) : ?>
					<input type="hidden" name="status" value="<?php echo esc_attr( $status_filter ); ?>">
				<?php endif; ?>
				<label class="screen-reader-text" for="amrlms-order-search"><?php esc_html_e( 'Search orders', 'amrlms' ); ?></label>
				<input type="search" id="amrlms-order-search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search by order ID', 'amrlms' ); ?>">
				<?php submit_button( __( 'Search orders', 'amrlms' ), '', '', false ); ?>
			</form>

			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th style="width:80px;"><?php esc_html_e( 'Order', 'amrlms' ); ?></th>
						<th style="width:150px;"><?php esc_html_e( 'Date', 'amrlms' ); ?></th>
						<th><?php esc_html_e( 'Customer', 'amrlms' ); ?></th>
						<th><?php esc_html_e( 'Items', 'amrlms' ); ?></th>
						<th style="width:110px;"><?php esc_html_e( 'Total', 'amrlms' ); ?></th>
						<th style="width:130px;"><?php esc_html_e( 'Status', 'amrlms' ); ?></th>
						<th style="width:150px;"><?php esc_html_e( 'Payment method', 'amrlms' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $query->posts ) ) : ?>
						<tr>
							<td colspan="7"><?php esc_html_e( 'No orders found.', 'amrlms' ); ?></td>
						</tr>
					<?php else : ?>
						<?php foreach ( $query->posts as $order_id ) : ?>
							<?php
							$order_id = (int) $order_id;
							$status   = amrlms_get_order_status( $order_id );
							$user_id  = (int) get_post_field( 'post_author', $order_id );
							$user     = $user_id > 0 ? get_userdata( $user_id ) : null;
							$items    = amrlms_get_order_items( $order_id );
							$titles   = array();

							foreach ( $items as $item ) {
								$titles[] = (string) $item['title'];
							}
							?>
							<tr>
								<td>
									<a href="<?php echo esc_url( add_query_arg( array( 'page' => self::PAGE_ID, 'order' => $order_id ), admin_url( 'admin.php' ) ) ); ?>">
										<strong>#<?php echo (int) $order_id; ?></strong>
									</a>
								</td>
								<td><?php echo esc_html( (string) get_the_date( 'Y/m/d H:i', $order_id ) ); ?></td>
								<td>
									<?php if ( $user instanceof WP_User ) : ?>
										<?php echo esc_html( $user->display_name ); ?><br>
										<span class="description"><?php echo esc_html( $user->user_email ); ?></span>
									<?php else : ?>
										<span class="description">—</span>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( implode( ', ', $titles ) ); ?></td>
								<td><?php echo wp_kses_post( amrlms_get_price_formatted( amrlms_get_order_total( $order_id ) ) ); ?></td>
								<td>
									<span class="amrlms-order-status amrlms-order-status--<?php echo esc_attr( $status ); ?>">
										<?php echo esc_html( self::get_status_label( $status ) ); ?>
									</span>
								</td>
								<td><?php echo esc_html( self::get_payment_method_label( $order_id ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>

			<?php if ( $pages > 1 ) : ?>
				<div class="tablenav">
					<div class="tablenav-pages">
						<span class="displaying-num">
							<?php
							/* translators: %d: number of orders. */
							printf( esc_html( _n( '%d order', '%d orders', $total, 'amrlms' ) ), (int) $total );
							?>
						</span>
						<span class="pagination-links">
							<?php
							$current_base = add_query_arg(
								array(
									'page'   => self::PAGE_ID,
									'status' => $status_filter,
									's'      => $search,
								),
								admin_url( 'admin.php' )
							);

							for ( $page = 1; $page <= $pages; $page++ ) {
								if ( $page === $paged ) {
									printf( '<span class="tablenav-pages-navspan button disabled">%d</span> ', (int) $page );
								} else {
									printf(
										'<a class="button" href="%1$s">%2$d</a> ',
										esc_url( add_query_arg( 'paged', $page, $current_base ) ),
										(int) $page
									);
								}
							}
							?>
						</span>
					</div>
				</div>
			<?php endif; ?>
			<?php
		}

		/**
		 * Renders a single order.
		 *
		 * @since 5.5.0
		 *
		 * @param int $order_id Order ID.
		 *
		 * @return void
		 */
		protected function render_order_view( int $order_id ): void {
			$transaction = Transaction::find( $order_id );

			if ( ! $transaction instanceof Transaction ) {
				echo '<h1>' . esc_html__( 'Order not found', 'amrlms' ) . '</h1>';
				echo '<p><a href="' . esc_url( add_query_arg( 'page', self::PAGE_ID, admin_url( 'admin.php' ) ) ) . '">' . esc_html__( 'Back to orders', 'amrlms' ) . '</a></p>';

				return;
			}

			$status     = amrlms_get_order_status( $order_id );
			$items      = amrlms_get_order_items( $order_id );
			$user_id    = (int) get_post_field( 'post_author', $order_id );
			$user       = $user_id > 0 ? get_userdata( $user_id ) : null;
			$billing    = self::get_billing_lines( $user_id );
			$list_url   = add_query_arg( 'page', self::PAGE_ID, admin_url( 'admin.php' ) );
			$action_url = function ( string $action ) use ( $order_id ): string {
				return wp_nonce_url(
					add_query_arg(
						array(
							'page'                => self::PAGE_ID,
							'order'               => $order_id,
							'amrlms_order_action' => $action,
						),
						admin_url( 'admin.php' )
					),
					'amrlms_order_action_' . $action . '_' . $order_id
				);
			};
			?>
			<h1 class="wp-heading-inline">
				<?php
				/* translators: %d: order ID. */
				printf( esc_html__( 'Order #%d', 'amrlms' ), (int) $order_id );
				?>
			</h1>
			<a href="<?php echo esc_url( $list_url ); ?>" class="page-title-action"><?php esc_html_e( 'Back to orders', 'amrlms' ); ?></a>
			<hr class="wp-header-end">

			<?php if ( isset( $_GET['message'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible">
					<p><?php esc_html_e( 'Order updated.', 'amrlms' ); ?></p>
				</div>
			<?php endif; ?>

			<div id="poststuff">
				<div id="post-body" class="metabox-holder columns-2">
					<div id="postbox-container-1" class="postbox-container">
						<div class="postbox">
							<h2 class="hndle"><span><?php esc_html_e( 'Order actions', 'amrlms' ); ?></span></h2>
							<div class="inside">
								<p><strong><?php esc_html_e( 'Status:', 'amrlms' ); ?></strong>
									<span class="amrlms-order-status amrlms-order-status--<?php echo esc_attr( $status ); ?>">
										<?php echo esc_html( self::get_status_label( $status ) ); ?>
									</span>
								</p>

								<?php if ( 'completed' !== $status ) : ?>
									<p>
										<a class="button button-primary" href="<?php echo esc_url( $action_url( 'complete' ) ); ?>">
											<?php esc_html_e( 'Mark as paid & enroll', 'amrlms' ); ?>
										</a>
									</p>
								<?php endif; ?>

								<?php if ( 'cancelled' !== $status ) : ?>
									<p>
										<a class="button" href="<?php echo esc_url( $action_url( 'cancel' ) ); ?>">
											<?php esc_html_e( 'Cancel order', 'amrlms' ); ?>
										</a>
									</p>
								<?php endif; ?>

								<hr>

								<p>
									<strong><?php esc_html_e( 'Payment method:', 'amrlms' ); ?></strong><br>
									<?php echo esc_html( self::get_payment_method_label( $order_id ) ); ?>
								</p>

								<p>
									<strong><?php esc_html_e( 'Order key:', 'amrlms' ); ?></strong><br>
									<code><?php echo esc_html( amrlms_get_order_key( $order_id ) ); ?></code>
								</p>

								<?php if ( '' !== (string) get_post_meta( $order_id, '_amrlms_wc_order_id', true ) ) : ?>
									<p>
										<strong><?php esc_html_e( 'Migrated from WooCommerce order:', 'amrlms' ); ?></strong><br>
										#<?php echo (int) get_post_meta( $order_id, '_amrlms_wc_order_id', true ); ?>
									</p>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<div id="postbox-container-2" class="postbox-container">
						<div class="postbox">
							<h2 class="hndle"><span><?php esc_html_e( 'Items', 'amrlms' ); ?></span></h2>
							<div class="inside">
								<table class="wp-list-table widefat striped">
									<thead>
										<tr>
											<th><?php esc_html_e( 'Item', 'amrlms' ); ?></th>
											<th style="width:120px;"><?php esc_html_e( 'Price', 'amrlms' ); ?></th>
											<th style="width:140px;"><?php esc_html_e( 'Status', 'amrlms' ); ?></th>
											<th style="width:110px;"><?php esc_html_e( 'Transaction', 'amrlms' ); ?></th>
										</tr>
									</thead>
									<tbody>
									<?php foreach ( $items as $item ) : ?>
										<tr>
											<td>
												<a href="<?php echo esc_url( (string) get_edit_post_link( (int) $item['product_id'] ) ); ?>">
													<?php echo esc_html( (string) $item['title'] ); ?>
												</a>
											</td>
											<td><?php echo wp_kses_post( amrlms_get_price_formatted( (float) $item['discounted'] ) ); ?></td>
											<td><?php echo esc_html( self::get_status_label( (string) $item['status'] ) ); ?></td>
											<td>
												<a href="<?php echo esc_url( (string) get_edit_post_link( (int) $item['transaction_id'] ) ); ?>">
													#<?php echo (int) $item['transaction_id']; ?>
												</a>
											</td>
										</tr>
									<?php endforeach; ?>
									</tbody>
									<tfoot>
										<tr>
											<th><?php esc_html_e( 'Total', 'amrlms' ); ?></th>
											<th colspan="3"><?php echo wp_kses_post( amrlms_get_price_formatted( amrlms_get_order_total( $order_id ) ) ); ?></th>
										</tr>
									</tfoot>
								</table>
							</div>
						</div>

						<div class="postbox">
							<h2 class="hndle"><span><?php esc_html_e( 'Customer & billing details', 'amrlms' ); ?></span></h2>
							<div class="inside">
								<?php if ( $user instanceof WP_User ) : ?>
									<p>
										<strong><?php echo esc_html( $user->display_name ); ?></strong><br>
										<a href="<?php echo esc_url( (string) get_edit_user_link( $user->ID ) ); ?>">
											<?php echo esc_html( $user->user_email ); ?>
										</a>
									</p>
								<?php else : ?>
									<p><?php esc_html_e( 'Unknown customer.', 'amrlms' ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $billing ) ) : ?>
									<address>
										<?php echo wp_kses_post( implode( '<br>', array_map( 'esc_html', $billing ) ) ); ?>
									</address>
								<?php else : ?>
									<p class="description"><?php esc_html_e( 'No billing details saved for this customer.', 'amrlms' ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
	}
}

add_action(
	'amrlms_init',
	function() {
		if ( is_admin() ) {
			new AmrLms_Orders_Admin();
		}
	}
);
