<?php
/**
 * Amr LMS account endpoints (WooCommerce style).
 *
 * Each endpoint is appended to the account page URL, e.g.
 * `/my-account/orders/`, `/my-account/edit-account/`, `/my-account/customer-logout/`.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMRLMS_ACCOUNT_ENDPOINTS_OPTION' ) ) {
	define( 'AMRLMS_ACCOUNT_ENDPOINTS_OPTION', 'amrlms_settings_account_endpoints' );
}

if ( ! function_exists( 'amrlms_get_account_endpoint_definitions' ) ) {
	/**
	 * Returns the endpoint definitions.
	 *
	 * @since 5.5.0
	 *
	 * @return array<string, array<string, string>> Key => [label, default, view].
	 */
	function amrlms_get_account_endpoint_definitions(): array {
		return array(
			'order_pay'       => array(
				'label'   => esc_html__( 'Order pay', 'amrlms' ),
				'default' => 'order-pay',
				'view'    => 'orders',
			),
			'order_received'  => array(
				'label'   => esc_html__( 'Order received', 'amrlms' ),
				'default' => 'order-received',
				'view'    => 'orders',
			),
			'orders'          => array(
				'label'   => esc_html__( 'Orders', 'amrlms' ),
				'default' => 'orders',
				'view'    => 'orders',
			),
			'view_order'      => array(
				'label'   => esc_html__( 'View order', 'amrlms' ),
				'default' => 'view-order',
				'view'    => 'orders',
			),
			'edit_account'    => array(
				'label'   => esc_html__( 'Edit account', 'amrlms' ),
				'default' => 'edit-account',
				'view'    => 'profile',
			),
			'lost_password'   => array(
				'label'   => esc_html__( 'Lost password', 'amrlms' ),
				'default' => 'lost-password',
				'view'    => 'lostpassword',
			),
			'customer_logout' => array(
				'label'   => esc_html__( 'Customer logout', 'amrlms' ),
				'default' => 'customer-logout',
				'view'    => 'logout',
			),
		);
	}
}

if ( ! function_exists( 'amrlms_get_account_endpoint' ) ) {
	/**
	 * Returns the slug of an account endpoint.
	 *
	 * @since 5.5.0
	 *
	 * @param string $key Endpoint key.
	 *
	 * @return string
	 */
	function amrlms_get_account_endpoint( string $key ): string {
		$definitions = amrlms_get_account_endpoint_definitions();

		if ( ! isset( $definitions[ $key ] ) ) {
			return '';
		}

		$settings = get_option( AMRLMS_ACCOUNT_ENDPOINTS_OPTION, array() );
		$slug     = is_array( $settings ) && ! empty( $settings[ $key ] ) ? (string) $settings[ $key ] : $definitions[ $key ]['default'];

		return sanitize_title( $slug );
	}
}

if ( ! function_exists( 'amrlms_get_account_endpoint_url' ) ) {
	/**
	 * Returns the URL of an account endpoint.
	 *
	 * @since 5.5.0
	 *
	 * @param string $key      Endpoint key.
	 * @param int    $order_id Optional order ID appended to the URL.
	 *
	 * @return string
	 */
	function amrlms_get_account_endpoint_url( string $key, int $order_id = 0 ): string {
		$base     = amrlms_get_account_url();
		$endpoint = amrlms_get_account_endpoint( $key );

		if ( '' === $endpoint ) {
			return $base;
		}

		$url = trailingslashit( $base ) . $endpoint . '/';

		if ( $order_id > 0 ) {
			$url .= absint( $order_id ) . '/';
		}

		return $url;
	}
}

if ( ! function_exists( 'amrlms_register_account_endpoint_rules' ) ) {
	/**
	 * Registers the rewrite rules for the account endpoints.
	 *
	 * @since 5.5.0
	 *
	 * @return void
	 */
	function amrlms_register_account_endpoint_rules(): void {
		$account_id = amrlms_get_account_page_id();

		if ( $account_id <= 0 ) {
			return;
		}

		$page = get_post( $account_id );

		if ( ! $page instanceof WP_Post || '' === $page->post_name ) {
			return;
		}

		$slug  = $page->post_name;
		$hash  = array( $account_id, $slug );
		$order = array( 'order_pay', 'order_received', 'view_order' );

		foreach ( amrlms_get_account_endpoint_definitions() as $key => $definition ) {
			$endpoint = amrlms_get_account_endpoint( $key );
			$hash[]   = $key . ':' . $endpoint;

			if ( '' === $endpoint ) {
				continue;
			}

			$pattern = '^' . preg_quote( $slug, '/' ) . '/' . preg_quote( (string) $endpoint, '/' ) . '(?:/([0-9]+))?/?$';
			$query   = 'index.php?page_id=' . (int) $account_id . '&amrlms-view=' . $definition['view'];

			if ( in_array( $key, $order, true ) ) {
				$query .= '&amrlms-order=$matches[1]';
			}

			add_rewrite_rule( $pattern, $query, 'top' );
		}

		// Flush the rules only when the account page or an endpoint changed.
		$hash = md5( implode( '|', $hash ) );

		if ( get_option( 'amrlms_account_endpoints_hash' ) !== $hash ) {
			update_option( 'amrlms_account_endpoints_hash', $hash, false );

			// Rules flushed on the next request, once they are all registered.
			add_action( 'wp_loaded', 'flush_rewrite_rules', 99 );
		}
	}
}
add_action( 'init', 'amrlms_register_account_endpoint_rules', 5 );

if ( ! function_exists( 'amrlms_account_query_vars' ) ) {
	/**
	 * Registers the account query vars.
	 *
	 * @since 5.5.0
	 *
	 * @param string[] $vars Public query vars.
	 *
	 * @return string[]
	 */
	function amrlms_account_query_vars( $vars ): array {
		$vars[] = 'amrlms-view';
		$vars[] = 'amrlms-order';

		return $vars;
	}
}
add_filter( 'query_vars', 'amrlms_account_query_vars' );

if ( ! function_exists( 'amrlms_get_account_view' ) ) {
	/**
	 * Returns the current account view.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_get_account_view(): string {
		$view = '';

		$query_var = get_query_var( 'amrlms-view', '' );

		if ( is_string( $query_var ) && '' !== $query_var ) {
			$view = sanitize_key( $query_var );
		}

		if ( '' === $view && isset( $_GET['amrlms-view'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$view = sanitize_key( wp_unslash( $_GET['amrlms-view'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		if ( '' === $view ) {
			$view = 'dashboard';
		}

		return $view;
	}
}

if ( ! function_exists( 'amrlms_get_account_view_order_id' ) ) {
	/**
	 * Returns the order ID of the current account endpoint URL.
	 *
	 * @since 5.5.0
	 *
	 * @return int
	 */
	function amrlms_get_account_view_order_id(): int {
		$order_id = absint( get_query_var( 'amrlms-order', 0 ) );

		if ( 0 === $order_id && isset( $_GET['order'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$order_id = absint( wp_unslash( $_GET['order'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		return $order_id;
	}
}

if ( ! function_exists( 'amrlms_handle_account_view_actions' ) ) {
	/**
	 * Handles the account views that perform an action (logout).
	 *
	 * @since 5.5.0
	 *
	 * @return void
	 */
	function amrlms_handle_account_view_actions(): void {
		if ( ! is_page( amrlms_get_account_page_id() ) ) {
			return;
		}

		if ( 'logout' !== amrlms_get_account_view() ) {
			return;
		}

		if ( is_user_logged_in() ) {
			wp_logout();
		}

		wp_safe_redirect( add_query_arg( 'amrlms-view', 'loggedout', amrlms_get_account_url() ) );
		exit;
	}
}
add_action( 'template_redirect', 'amrlms_handle_account_view_actions', 1 );
