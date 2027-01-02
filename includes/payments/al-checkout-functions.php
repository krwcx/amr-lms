<?php
/**
 * Amr LMS checkout, cart and order pages.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMRLMS_COMMERCE_PAGES_OPTION' ) ) {
	define( 'AMRLMS_COMMERCE_PAGES_OPTION', 'amrlms_settings_payments_pages' );
}

if ( ! defined( 'AMRLMS_COMMERCE_PAGES_LEGACY_OPTION' ) ) {
	define( 'AMRLMS_COMMERCE_PAGES_LEGACY_OPTION', 'amrlms_commerce_pages' );
}

/* -------------------------------------------------------------------------
 * Pages
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_get_commerce_page_definitions' ) ) {
	/**
	 * Returns the Amr LMS store pages definitions.
	 *
	 * @since 5.5.0
	 *
	 * @return array<string, array<string, string>> Page key => label/shortcode.
	 */
	function amrlms_get_commerce_page_definitions(): array {
		/**
		 * Filters the Amr LMS store pages definitions.
		 *
		 * @since 5.5.0
		 *
		 * @param array<string, array<string, string>> $pages Page key => [label, shortcode].
		 */
		return (array) apply_filters(
			'amrlms_commerce_page_definitions',
			array(
				'checkout' => array(
					'label'     => __( 'Checkout', 'amrlms' ),
					'shortcode' => '[al-checkout]',
				),
				'account'  => array(
					'label'     => __( 'My Account', 'amrlms' ),
					'shortcode' => '[al-account]',
				),
			)
		);
	}
}

if ( ! function_exists( 'amrlms_get_commerce_page_id' ) ) {
	/**
	 * Returns the ID of a store page chosen in the Amr LMS settings.
	 *
	 * Pages are never created automatically; an empty value means the page was
	 * not selected yet.
	 *
	 * @since 5.5.0
	 *
	 * @param string $key Page key. See amrlms_get_commerce_page_definitions().
	 *
	 * @return int
	 */
	function amrlms_get_commerce_page_id( string $key ): int {
		$pages = get_option( AMRLMS_COMMERCE_PAGES_OPTION, false );

		if ( ! is_array( $pages ) ) {
			// Backwards compatibility: pages selected before the settings were moved.
			$pages = get_option( AMRLMS_COMMERCE_PAGES_LEGACY_OPTION, array() );
		}

		$id = is_array( $pages ) ? absint( $pages[ $key ] ?? 0 ) : 0;

		if ( $id > 0 && 'page' === get_post_type( $id ) && in_array( get_post_status( $id ), array( 'publish', 'private' ), true ) ) {
			return $id;
		}

		return 0;
	}
}

if ( ! function_exists( 'amrlms_is_commerce_page' ) ) {
	/**
	 * Whether a page is one of the store pages selected in the settings.
	 *
	 * @since 5.5.0
	 *
	 * @param int $post_id Optional. Page ID. Defaults to the queried page.
	 *
	 * @return bool
	 */
	function amrlms_is_commerce_page( int $post_id = 0 ): bool {
		if ( 0 === $post_id ) {
			if ( ! is_page() ) {
				return false;
			}

			$post_id = (int) get_queried_object_id();
		}

		if ( $post_id <= 0 ) {
			return false;
		}

		foreach ( array_keys( amrlms_get_commerce_page_definitions() ) as $key ) {
			if ( amrlms_get_commerce_page_id( (string) $key ) === $post_id ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'amrlms_get_commerce_page_state_label' ) ) {
	/**
	 * Returns the "Amr LMS <page>" label of a store page.
	 *
	 * @since 5.5.0
	 *
	 * @param int $post_id Page ID.
	 *
	 * @return string Empty string when the page is not an Amr LMS page.
	 */
	function amrlms_get_commerce_page_state_label( int $post_id ): string {
		foreach ( amrlms_get_commerce_page_definitions() as $key => $definition ) {
			if ( amrlms_get_commerce_page_id( (string) $key ) === $post_id ) {
				return sprintf(
					/* translators: %s: store page label (Checkout, My Account, ...). */
					esc_html_x( 'Amr LMS %s', 'store page state label', 'amrlms' ),
					(string) $definition['label']
				);
			}
		}

		return '';
	}
}

/**
 * Adds the Amr LMS page state to the selected store pages in the pages list.
 *
 * @since 5.5.0
 *
 * @param array<string, string> $post_states Post states.
 * @param WP_Post               $post        Post object.
 *
 * @return array<string, string>
 */
function amrlms_commerce_page_post_states( $post_states, $post ) {
	if ( $post instanceof WP_Post && 'page' === $post->post_type ) {
		$label = amrlms_get_commerce_page_state_label( (int) $post->ID );

		if ( '' !== $label ) {
			$post_states['amrlms_commerce_page'] = $label;
		}
	}

	return $post_states;
}
add_filter( 'display_post_states', 'amrlms_commerce_page_post_states', 10, 2 );

if ( ! function_exists( 'amrlms_get_checkout_page_id' ) ) {
	/**
	 * Returns the checkout page ID.
	 *
	 * @since 5.5.0
	 *
	 * @return int
	 */
	function amrlms_get_checkout_page_id(): int {
		return amrlms_get_commerce_page_id( 'checkout' );
	}
}

if ( ! function_exists( 'amrlms_get_registration_page_id' ) ) {
	/**
	 * Returns the registration page ID.
	 *
	 * @since 5.5.0
	 *
	 * @return int
	 */
	function amrlms_get_registration_page_id(): int {
		return amrlms_get_commerce_page_id( 'account' );
	}
}

if ( ! function_exists( 'amrlms_get_purchase_history_page_id' ) ) {
	/**
	 * Returns the purchase history page ID.
	 *
	 * @since 5.5.0
	 *
	 * @return int
	 */
	function amrlms_get_purchase_history_page_id(): int {
		return amrlms_get_commerce_page_id( 'account' );
	}
}

if ( ! function_exists( 'amrlms_get_login_page_id' ) ) {
	/**
	 * Returns the login page ID.
	 *
	 * @since 5.5.0
	 *
	 * @return int
	 */
	function amrlms_get_login_page_id(): int {
		return amrlms_get_commerce_page_id( 'account' );
	}
}

/**
 * Warns the admin when the Amr LMS store pages are not all selected.
 *
 * @since 5.5.0
 *
 * @return void
 */
function amrlms_commerce_pages_admin_notice(): void {
	if ( ! current_user_can( AMRLMS_ADMIN_CAPABILITY_CHECK ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen instanceof WP_Screen || false === strpos( (string) $screen->id, 'amrlms' ) ) {
		return;
	}

	$missing = array();

	foreach ( amrlms_get_commerce_page_definitions() as $key => $definition ) {
		if ( 0 === amrlms_get_commerce_page_id( (string) $key ) ) {
			$missing[] = (string) $definition['label'];
		}
	}

	if ( empty( $missing ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%1$s</p><p><a class="button" href="%2$s">%3$s</a></p></div>',
		esc_html(
			sprintf(
				/* translators: %s: list of page labels. */
				__( 'Amr LMS store pages are not set: %s.', 'amrlms' ),
				implode( ', ', $missing )
			)
		),
		esc_url( add_query_arg( 'page', 'amrlms_lms_payments', admin_url( 'admin.php' ) ) ),
		esc_html__( 'Choose the store pages', 'amrlms' )
	);
}
add_action( 'admin_notices', 'amrlms_commerce_pages_admin_notice' );

/* -------------------------------------------------------------------------
 * URLs
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_get_cart_url' ) ) {
	/**
	 * Returns the cart/checkout URL.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_get_cart_url(): string {
		$page_id = amrlms_get_checkout_page_id();

		return $page_id > 0 ? (string) get_permalink( $page_id ) : home_url( '/' );
	}
}

if ( ! function_exists( 'amrlms_get_registration_url' ) ) {
	/**
	 * Returns the registration URL, optionally with a redirect target.
	 *
	 * @since 5.5.0
	 *
	 * @param string $redirect_to Optional URL to redirect to after registration.
	 *
	 * @return string
	 */
	function amrlms_get_registration_url( string $redirect_to = '' ): string {
		$page_id = amrlms_get_registration_page_id();
		$url     = $page_id > 0 ? (string) get_permalink( $page_id ) : wp_registration_url();

		if ( '' !== $redirect_to ) {
			$url = add_query_arg( 'redirect_to', $redirect_to, $url );
		}

		return $url;
	}
}

if ( ! function_exists( 'amrlms_get_login_url' ) ) {
	/**
	 * Returns the login URL, optionally with a redirect target.
	 *
	 * @since 5.5.0
	 *
	 * @param string $redirect_to Optional URL to redirect to after logging in.
	 *
	 * @return string
	 */
	function amrlms_get_login_url( string $redirect_to = '' ): string {
		$page_id = amrlms_get_login_page_id();
		$url     = $page_id > 0 ? (string) get_permalink( $page_id ) : wp_login_url();

		if ( '' !== $redirect_to ) {
			$url = add_query_arg( 'redirect_to', $redirect_to, $url );
		}

		return $url;
	}
}

if ( ! function_exists( 'amrlms_get_order_url' ) ) {
	/**
	 * Returns the order receipt URL.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return string
	 */
	function amrlms_get_order_url( int $order_id ): string {
		if ( function_exists( 'amrlms_get_account_endpoint_url' ) ) {
			return add_query_arg( 'key', amrlms_get_order_key( $order_id ), amrlms_get_account_endpoint_url( 'view_order', $order_id ) );
		}

		$page_id = amrlms_get_purchase_history_page_id();
		$url     = $page_id > 0 ? (string) get_permalink( $page_id ) : home_url( '/' );

		return add_query_arg(
			array(
				'order' => $order_id,
				'key'   => amrlms_get_order_key( $order_id ),
			),
			$url
		);
	}
}

if ( ! function_exists( 'amrlms_get_add_to_cart_url' ) ) {
	/**
	 * Returns the URL that adds a course/group to the cart.
	 *
	 * @since 5.5.0
	 *
	 * @param int $post_id Course or group ID.
	 *
	 * @return string
	 */
	function amrlms_get_add_to_cart_url( int $post_id ): string {
		$post_id = absint( $post_id );

		return add_query_arg(
			array(
				'amrlms-add-to-cart' => $post_id,
				'_wpnonce'           => wp_create_nonce( 'amrlms_add_to_cart_' . $post_id ),
			),
			amrlms_get_cart_url()
		);
	}
}

if ( ! function_exists( 'amrlms_get_remove_from_cart_url' ) ) {
	/**
	 * Returns the URL that removes a course/group from the cart.
	 *
	 * @since 5.5.0
	 *
	 * @param int $post_id Course or group ID.
	 *
	 * @return string
	 */
	function amrlms_get_remove_from_cart_url( int $post_id ): string {
		$post_id = absint( $post_id );

		return add_query_arg(
			array(
				'amrlms-remove-from-cart' => $post_id,
				'_wpnonce'                => wp_create_nonce( 'amrlms_remove_from_cart_' . $post_id ),
			),
			amrlms_get_cart_url()
		);
	}
}

/* -------------------------------------------------------------------------
 * Notices
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_checkout_notice_key' ) ) {
	/**
	 * Returns the transient key used to store checkout notices.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_checkout_notice_key(): string {
		$user_id = get_current_user_id();

		return 'amrlms_checkout_notices_' . ( $user_id > 0 ? $user_id : 'guest' );
	}
}

if ( ! function_exists( 'amrlms_checkout_add_notice' ) ) {
	/**
	 * Adds a checkout notice.
	 *
	 * @since 5.5.0
	 *
	 * @param string $message Notice message.
	 * @param string $type    Notice type: error|success.
	 *
	 * @return void
	 */
	function amrlms_checkout_add_notice( string $message, string $type = 'error' ): void {
		$key     = amrlms_checkout_notice_key();
		$notices = get_transient( $key );
		$notices = is_array( $notices ) ? $notices : array();

		$notices[] = array(
			'message' => $message,
			'type'    => $type,
		);

		set_transient( $key, $notices, 300 );
	}
}

if ( ! function_exists( 'amrlms_checkout_get_notices' ) ) {
	/**
	 * Returns (and clears) the checkout notices.
	 *
	 * @since 5.5.0
	 *
	 * @return array<int, array{message: string, type: string}>
	 */
	function amrlms_checkout_get_notices(): array {
		$key     = amrlms_checkout_notice_key();
		$notices = get_transient( $key );

		if ( ! is_array( $notices ) ) {
			return array();
		}

		delete_transient( $key );

		return $notices;
	}
}

/* -------------------------------------------------------------------------
 * Cart actions
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_handle_cart_actions' ) ) {
	/**
	 * Handles add/remove cart requests.
	 *
	 * Fires on `template_redirect`, early enough to set the cart cookie and redirect.
	 *
	 * @since 5.5.0
	 *
	 * @return void
	 */
	function amrlms_handle_cart_actions(): void {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
			return;
		}

		// Add to cart.
		if ( isset( $_GET['amrlms-add-to-cart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['amrlms-add-to-cart'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$nonce   = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

			if ( ! wp_verify_nonce( $nonce, 'amrlms_add_to_cart_' . $post_id ) ) {
				wp_die( esc_html__( 'Your session expired. Please try again.', 'amrlms' ), '', array( 'response' => 403 ) );
			}

			$result = amrlms_cart()->add( $post_id );

			if ( is_wp_error( $result ) ) {
				amrlms_checkout_add_notice( $result->get_error_message() );
			}

			$redirect_to = amrlms_get_cart_url();

			if ( function_exists( 'amrlms_checkout_setting' )
				&& function_exists( 'amrlms_commerce_switch_on' )
				&& ! amrlms_commerce_switch_on( amrlms_checkout_setting( 'redirect_to_cart', 'on' ) )
			) {
				$referer = wp_get_referer();

				if ( $referer ) {
					$redirect_to = $referer;
				} elseif ( $post_id > 0 ) {
					$redirect_to = (string) get_permalink( $post_id );
				}
			}

			/**
			 * Filters the URL the customer is redirected to after adding a product to the cart.
			 *
			 * @since 5.5.0
			 *
			 * @param string $redirect_to Redirect URL.
			 * @param int    $post_id     Added product ID.
			 */
			$redirect_to = (string) apply_filters( 'amrlms_add_to_cart_redirect', $redirect_to, $post_id );

			wp_safe_redirect( $redirect_to );
			exit;
		}

		// Remove from cart.
		if ( isset( $_GET['amrlms-remove-from-cart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['amrlms-remove-from-cart'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$nonce   = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

			if ( ! wp_verify_nonce( $nonce, 'amrlms_remove_from_cart_' . $post_id ) ) {
				wp_die( esc_html__( 'Your session expired. Please try again.', 'amrlms' ), '', array( 'response' => 403 ) );
			}

			amrlms_cart()->remove( $post_id );

			wp_safe_redirect( amrlms_get_cart_url() );
			exit;
		}
	}
}
add_action( 'template_redirect', 'amrlms_handle_cart_actions', 5 );

/* -------------------------------------------------------------------------
 * Checkout processing
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_process_checkout' ) ) {
	/**
	 * Processes the checkout form submission.
	 *
	 * Fires on `template_redirect` before the page is rendered.
	 *
	 * @since 5.5.0
	 *
	 * @return void
	 */
	function amrlms_process_checkout(): void {
		if ( ! isset( $_POST['amrlms_checkout_nonce'] ) ) {
			return;
		}

		$nonce     = sanitize_text_field( wp_unslash( $_POST['amrlms_checkout_nonce'] ) );
		$cart      = amrlms_cart();
		$cart_url  = amrlms_get_cart_url();

		if ( ! wp_verify_nonce( $nonce, 'amrlms_checkout' ) ) {
			amrlms_checkout_add_notice( esc_html__( 'Your session expired. Please try again.', 'amrlms' ) );
			wp_safe_redirect( $cart_url );
			exit;
		}

		if ( ! is_user_logged_in() ) {
			amrlms_checkout_add_notice( esc_html__( 'Please log in or create an account to complete your purchase.', 'amrlms' ) );
			wp_safe_redirect( $cart_url );
			exit;
		}

		if ( $cart->is_empty() ) {
			amrlms_checkout_add_notice( esc_html__( 'Your cart is empty.', 'amrlms' ) );
			wp_safe_redirect( $cart_url );
			exit;
		}

		$gateway_id = isset( $_POST['amrlms_gateway'] ) ? sanitize_key( wp_unslash( $_POST['amrlms_gateway'] ) ) : '';
		$gateway    = $gateway_id ? amrlms_get_payment_gateway( $gateway_id ) : null;

		if ( ! $gateway || ! $gateway->is_enabled() ) {
			amrlms_checkout_add_notice( esc_html__( 'Please choose a payment method.', 'amrlms' ) );
			wp_safe_redirect( $cart_url );
			exit;
		}

		$user  = wp_get_current_user();
		$items = $cart->get_items( $user->ID );

		$order_id = amrlms_create_order( $items, $user, $gateway );

		if ( is_wp_error( $order_id ) ) {
			amrlms_checkout_add_notice( $order_id->get_error_message() );
			wp_safe_redirect( $cart_url );
			exit;
		}

		// The cart has been turned into an order.
		$cart->clear();

		$order       = Transaction::find( $order_id );
		$redirect_to = amrlms_get_order_url( $order_id );

		if ( $order instanceof Transaction ) {
			$result = $gateway->process_payment( $order );

			if ( is_wp_error( $result ) ) {
				amrlms_checkout_add_notice( $result->get_error_message() );
				wp_safe_redirect( $cart_url );
				exit;
			}

			if ( is_array( $result ) ) {
				if ( ! empty( $result['message'] ) ) {
					amrlms_checkout_add_notice( (string) $result['message'], 'success' === ( $result['result'] ?? '' ) ? 'success' : 'error' );
				}

				if ( ! empty( $result['redirect'] ) ) {
					$redirect_to = (string) $result['redirect'];
				}
			}
		}

		/**
		 * Filters the URL the customer is redirected to after placing an order.
		 *
		 * @since 5.5.0
		 *
		 * @param string                   $redirect_to Redirect URL.
		 * @param int                      $order_id    Order ID.
		 * @param AmrLms_Payment_Gateway  $gateway     Payment gateway.
		 */
		$redirect_to = apply_filters( 'amrlms_checkout_redirect', $redirect_to, $order_id, $gateway );

		wp_safe_redirect( $redirect_to );
		exit;
	}
}
add_action( 'template_redirect', 'amrlms_process_checkout', 6 );

/* -------------------------------------------------------------------------
 * Checkout shortcode
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_checkout_shortcode' ) ) {
	/**
	 * Renders the `[al_checkout]` shortcode.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_checkout_shortcode(): string {
		$cart     = amrlms_cart();
		$notices  = amrlms_checkout_get_notices();
		$cart_url = amrlms_get_cart_url();

		ob_start();

		if ( ! empty( $notices ) ) {
			foreach ( $notices as $notice ) {
				printf(
					'<div class="al-checkout-notice al-checkout-notice--%1$s">%2$s</div>',
					esc_attr( 'success' === $notice['type'] ? 'success' : 'error' ),
					esc_html( $notice['message'] )
				);
			}
		}

		if ( $cart->is_empty() ) {
			?>
			<div class="al-checkout al-checkout--empty">
				<p><?php esc_html_e( 'Your cart is empty.', 'amrlms' ); ?></p>
				<p>
					<a class="al-button" href="<?php echo esc_url( (string) get_post_type_archive_link( amrlms_get_post_type_slug( 'course' ) ) ); ?>">
						<?php esc_html_e( 'Browse courses', 'amrlms' ); ?>
					</a>
				</p>
			</div>
			<?php
			return (string) ob_get_clean();
		}

		$items = $cart->get_items();
		$total = $cart->get_total();
		?>
		<div class="al-checkout">
			<h2 class="al-checkout__heading"><?php esc_html_e( 'Your order', 'amrlms' ); ?></h2>

			<table class="al-checkout__items">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Item', 'amrlms' ); ?></th>
						<th><?php esc_html_e( 'Total', 'amrlms' ); ?></th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $items as $item ) : ?>
						<tr>
							<td>
								<a href="<?php echo esc_url( (string) $item['permalink'] ); ?>"><?php echo esc_html( (string) $item['title'] ); ?></a>
							</td>
							<td><?php echo wp_kses_post( amrlms_get_price_formatted( $item['price'] ) ); ?></td>
							<td>
								<a class="al-checkout__remove" href="<?php echo esc_url( amrlms_get_remove_from_cart_url( (int) $item['id'] ) ); ?>">
									<?php esc_html_e( 'Remove', 'amrlms' ); ?>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
				<tfoot>
					<tr>
						<th><?php esc_html_e( 'Total', 'amrlms' ); ?></th>
						<th colspan="2"><?php echo wp_kses_post( amrlms_get_price_formatted( $total ) ); ?></th>
					</tr>
				</tfoot>
			</table>

			<?php if ( ! is_user_logged_in() ) : ?>
				<?php
				$enable_login_reminder = ! function_exists( 'amrlms_checkout_setting' ) || amrlms_commerce_switch_on( amrlms_checkout_setting( 'enable_login_reminder', 'on' ) );
				$enable_signup         = ! function_exists( 'amrlms_checkout_setting' ) || amrlms_commerce_switch_on( amrlms_checkout_setting( 'enable_signup', 'on' ) );
				?>
				<div class="al-checkout__auth">
					<?php if ( $enable_login_reminder ) : ?>
						<p>
							<?php
							printf(
								/* translators: %s: login link. */
								esc_html__( 'Have an account? %s', 'amrlms' ),
								'<a href="' . esc_url( amrlms_get_login_url( $cart_url ) ) . '">' . esc_html__( 'Log in', 'amrlms' ) . '</a>'
							);
							?>
						</p>
					<?php endif; ?>

					<?php if ( $enable_signup ) : ?>
						<h2 class="al-checkout__heading"><?php esc_html_e( 'Create your account', 'amrlms' ); ?></h2>
						<?php
						if ( $enable_login_reminder ) {
							echo do_shortcode( '[al_registration redirect_to="' . esc_url( $cart_url ) . '"]' );
						} else {
							echo amrlms_registration_form( array( 'redirect_to' => $cart_url ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the form renderer.
						}
						?>
					<?php elseif ( ! $enable_login_reminder ) : ?>
						<p><?php esc_html_e( 'Please log in to complete your purchase.', 'amrlms' ); ?></p>
						<p>
							<a class="al-button" href="<?php echo esc_url( amrlms_get_login_url( $cart_url ) ); ?>">
								<?php esc_html_e( 'Log in', 'amrlms' ); ?>
							</a>
						</p>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<?php $gateways = amrlms_get_active_payment_gateways(); ?>
				<form class="al-checkout__form" method="post" action="<?php echo esc_url( $cart_url ); ?>">
					<h2 class="al-checkout__heading"><?php esc_html_e( 'Payment method', 'amrlms' ); ?></h2>

					<?php if ( empty( $gateways ) ) : ?>
						<p><?php esc_html_e( 'No payment method is available right now.', 'amrlms' ); ?></p>
					<?php else : ?>
						<ul class="al-checkout__gateways">
							<?php foreach ( $gateways as $gateway ) : ?>
								<li>
									<label>
										<input type="radio" name="amrlms_gateway" value="<?php echo esc_attr( $gateway->get_id() ); ?>" <?php checked( 0, 1 ); ?> required>
										<span class="al-checkout__gateway-title"><?php echo esc_html( $gateway->get_title() ); ?></span>
										<?php if ( '' !== $gateway->get_description() ) : ?>
											<span class="al-checkout__gateway-description"><?php echo esc_html( $gateway->get_description() ); ?></span>
										<?php endif; ?>
									</label>
								</li>
							<?php endforeach; ?>
						</ul>

						<?php wp_nonce_field( 'amrlms_checkout', 'amrlms_checkout_nonce' ); ?>

						<button class="al-button" type="submit"><?php esc_html_e( 'Complete purchase', 'amrlms' ); ?></button>
					<?php endif; ?>
				</form>
			<?php endif; ?>
		</div>
		<?php

		return (string) ob_get_clean();
	}
}
add_shortcode( 'al_checkout', 'amrlms_checkout_shortcode' );
add_shortcode( 'al-checkout', 'amrlms_checkout_shortcode' );

/* -------------------------------------------------------------------------
 * Purchase history shortcode
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_purchase_history_shortcode' ) ) {
	/**
	 * Renders the `[al_purchase_history]` shortcode and the order receipt.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_purchase_history_shortcode( $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'order' => 0,
			),
			(array) $atts,
			'al_purchase_history'
		);

		$requested_order_id = absint( $atts['order'] );

		if ( 0 === $requested_order_id && function_exists( 'amrlms_get_account_view_order_id' ) ) {
			$requested_order_id = amrlms_get_account_view_order_id();
		}

		if ( 0 === $requested_order_id && isset( $_GET['order'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$requested_order_id = absint( wp_unslash( $_GET['order'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		ob_start();

		// Single order receipt.
		if ( $requested_order_id > 0 ) {
			$order_id = $requested_order_id;
			$key      = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$is_owner = is_user_logged_in() && (int) get_post_field( 'post_author', $order_id ) === get_current_user_id();

			if ( $order_id > 0 && ( hash_equals( amrlms_get_order_key( $order_id ), $key ) || $is_owner ) ) {
				$transaction = Transaction::find( $order_id );

				if ( $transaction instanceof Transaction ) {
					$status  = amrlms_get_order_status( $order_id );
					$items   = amrlms_get_order_items( $order_id );
					$gateway = amrlms_get_order_gateway( $order_id );
					?>
					<div class="al-order-receipt">
						<h2 class="al-order-receipt__heading">
							<?php
							/* translators: %d: order ID. */
							printf( esc_html__( 'Order #%d', 'amrlms' ), (int) $order_id );
							?>
						</h2>

						<p class="al-order-receipt__status">
							<?php echo esc_html( amrlms_get_order_status_label( $status ) ); ?>
						</p>

						<table class="al-order-receipt__items">
							<tbody>
							<?php foreach ( $items as $item ) : ?>
								<tr>
									<td><?php echo esc_html( (string) $item['title'] ); ?></td>
									<td><?php echo wp_kses_post( amrlms_get_price_formatted( $item['discounted'] ) ); ?></td>
								</tr>
							<?php endforeach; ?>
							</tbody>
							<tfoot>
								<tr>
									<th><?php esc_html_e( 'Total', 'amrlms' ); ?></th>
									<th><?php echo wp_kses_post( amrlms_get_price_formatted( amrlms_get_order_total( $order_id ) ) ); ?></th>
								</tr>
							</tfoot>
						</table>

						<?php if ( $gateway ) : ?>
							<p class="al-order-receipt__gateway">
								<?php
								/* translators: %s: payment method name. */
								printf( esc_html__( 'Payment method: %s', 'amrlms' ), esc_html( $gateway->get_title() ) );
								?>
							</p>
						<?php endif; ?>
					</div>
					<?php
					return (string) ob_get_clean();
				}
			}

			echo '<p class="al-order-receipt__error">' . esc_html__( 'Order not found.', 'amrlms' ) . '</p>';

			return (string) ob_get_clean();
		}

		if ( ! is_user_logged_in() ) {
			echo '<p>' . esc_html__( 'Please log in to see your purchase history.', 'amrlms' ) . '</p>';

			return (string) ob_get_clean();
		}

		$orders = get_posts(
			array(
				'post_type'      => amrlms_get_post_type_slug( 'transaction' ),
				'post_status'    => 'publish',
				'author'         => get_current_user_id(),
				'posts_per_page' => 50,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'meta_key'       => Transaction::$meta_key_is_parent, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => true, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'fields'         => 'ids',
			)
		);

		if ( empty( $orders ) ) {
			echo '<p>' . esc_html__( 'You have not purchased anything yet.', 'amrlms' ) . '</p>';

			return (string) ob_get_clean();
		}
		?>
		<table class="al-purchase-history">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Order', 'amrlms' ); ?></th>
					<th><?php esc_html_e( 'Date', 'amrlms' ); ?></th>
					<th><?php esc_html_e( 'Status', 'amrlms' ); ?></th>
					<th><?php esc_html_e( 'Total', 'amrlms' ); ?></th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ( $orders as $order_id ) : ?>
				<?php $order_id = (int) $order_id; ?>
				<tr>
					<td>
						<a href="<?php echo esc_url( amrlms_get_order_url( $order_id ) ); ?>">
							<?php
							/* translators: %d: order ID. */
							printf( esc_html__( 'Order #%d', 'amrlms' ), $order_id );
							?>
						</a>
					</td>
					<td><?php echo esc_html( (string) get_the_date( '', $order_id ) ); ?></td>
					<td><?php echo esc_html( amrlms_get_order_status_label( amrlms_get_order_status( $order_id ) ) ); ?></td>
					<td><?php echo wp_kses_post( amrlms_get_price_formatted( amrlms_get_order_total( $order_id ) ) ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php

		return (string) ob_get_clean();
	}
}
add_shortcode( 'al_purchase_history', 'amrlms_purchase_history_shortcode' );
add_shortcode( 'al-purchase-history', 'amrlms_purchase_history_shortcode' );
