<?php
/**
 * Amr LMS commerce settings: option readers and behaviour consumers.
 *
 * Translates the WooCommerce-like settings (Checkout Options, Login /
 * Registration, Account Endpoints, Course Reviews) into actual behaviour.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMRLMS_CHECKOUT_OPTION' ) ) {
	define( 'AMRLMS_CHECKOUT_OPTION', 'amrlms_settings_payments_checkout' );
}

if ( ! defined( 'AMRLMS_ACCOUNT_LOGIN_OPTION' ) ) {
	define( 'AMRLMS_ACCOUNT_LOGIN_OPTION', 'amrlms_settings_account_login' );
}

if ( ! function_exists( 'amrlms_commerce_setting' ) ) {
	/**
	 * Reads a switch/text setting from an Amr LMS commerce option.
	 *
	 * @since 5.5.0
	 *
	 * @param string $option   Option name.
	 * @param string $key      Setting key.
	 * @param string $default  Default value when the option/key was never saved.
	 *
	 * @return string
	 */
	function amrlms_commerce_setting( string $option, string $key, string $default = '' ): string {
		$settings = get_option( $option, null );

		if ( ! is_array( $settings ) ) {
			return $default;
		}

		return isset( $settings[ $key ] ) ? (string) $settings[ $key ] : '';
	}
}

if ( ! function_exists( 'amrlms_checkout_setting' ) ) {
	/**
	 * Reads a Checkout Options setting.
	 *
	 * @since 5.5.0
	 *
	 * @param string $key     Setting key.
	 * @param string $default Default value.
	 *
	 * @return string
	 */
	function amrlms_checkout_setting( string $key, string $default = '' ): string {
		return amrlms_commerce_setting( AMRLMS_CHECKOUT_OPTION, $key, $default );
	}
}

if ( ! function_exists( 'amrlms_account_login_setting' ) ) {
	/**
	 * Reads a Login / Registration setting.
	 *
	 * @since 5.5.0
	 *
	 * @param string $key     Setting key.
	 * @param string $default Default value.
	 *
	 * @return string
	 */
	function amrlms_account_login_setting( string $key, string $default = '' ): string {
		return amrlms_commerce_setting( AMRLMS_ACCOUNT_LOGIN_OPTION, $key, $default );
	}
}

if ( ! function_exists( 'amrlms_commerce_switch_on' ) ) {
	/**
	 * Whether a switch setting is on.
	 *
	 * @since 5.5.0
	 *
	 * @param string $value Raw setting value.
	 *
	 * @return bool
	 */
	function amrlms_commerce_switch_on( $value ): bool {
		return in_array( $value, array( 'on', 'yes', '1', 1, true, 'true' ), true );
	}
}

/* -------------------------------------------------------------------------
 * Customer role
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_register_customer_role' ) ) {
	/**
	 * Makes sure the `customer` role exists (WooCommerce used to register it).
	 *
	 * @since 5.5.0
	 *
	 * @return void
	 */
	function amrlms_register_customer_role(): void {
		$role = get_role( 'customer' );

		if ( $role instanceof WP_Role ) {
			if ( ! $role->has_cap( 'read' ) ) {
				$role->add_cap( 'read' );
			}

			return;
		}

		add_role(
			'customer',
			esc_html__( 'Customer', 'amrlms' ),
			array(
				'read' => true,
			)
		);
	}
}
add_action( 'init', 'amrlms_register_customer_role', 1 );

/* -------------------------------------------------------------------------
 * Upgrade subscribers to customers
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_upgrade_subscriber_to_customer' ) ) {
	/**
	 * Upgrades a subscriber to the customer role and logs the change.
	 *
	 * @since 5.5.0
	 *
	 * @param WP_User $user  User to upgrade.
	 * @param string  $source Where the upgrade came from (for the log).
	 *
	 * @return bool
	 */
	function amrlms_upgrade_subscriber_to_customer( WP_User $user, string $source = 'order' ): bool {
		if ( ! $user->exists() ) {
			return false;
		}

		$roles = (array) $user->roles;

		if ( ! in_array( 'subscriber', $roles, true ) ) {
			return false;
		}

		amrlms_register_customer_role();

		if ( null === get_role( 'customer' ) ) {
			return false;
		}

		$user->set_role( 'customer' );

		$log_file = WP_CONTENT_DIR . '/subscriber-role-change.log';
		$line     = sprintf(
			"[%s] user #%d (%s) role changed: subscriber -> customer (source: %s)\n",
			gmdate( 'Y-m-d H:i:s' ),
			$user->ID,
			$user->user_login,
			$source
		);

		if ( is_writable( WP_CONTENT_DIR ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			file_put_contents( $log_file, $line, FILE_APPEND | LOCK_EX );
		}

		/**
		 * Fires after a subscriber was upgraded to the customer role.
		 *
		 * @since 5.5.0
		 *
		 * @param WP_User $user   Upgraded user.
		 * @param string  $source Upgrade source.
		 */
		do_action( 'amrlms_subscriber_upgraded', $user, $source );

		return true;
	}
}

if ( ! function_exists( 'amrlms_maybe_upgrade_customers_on_order' ) ) {
	/**
	 * Upgrades the order customer from subscriber to customer when enabled.
	 *
	 * @since 5.5.0
	 *
	 * @param int $order_id Order ID.
	 *
	 * @return void
	 */
	function amrlms_maybe_upgrade_customers_on_order( $order_id ): void {
		if ( ! amrlms_commerce_switch_on( amrlms_checkout_setting( 'upgrade_subscribers', '' ) ) ) {
			return;
		}

		$user = amrlms_get_order_user( (int) $order_id );

		if ( $user instanceof WP_User ) {
			amrlms_upgrade_subscriber_to_customer( $user, 'order #' . (int) $order_id );
		}
	}
}
add_action( 'amrlms_order_completed', 'amrlms_maybe_upgrade_customers_on_order' );

/* -------------------------------------------------------------------------
 * My account login / logout URLs
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'amrlms_use_my_account_for_login' ) ) {
	/**
	 * Whether the account page should be used for login and logout URLs.
	 *
	 * @since 5.5.0
	 *
	 * @return bool
	 */
	function amrlms_use_my_account_for_login(): bool {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return false;
		}

		return amrlms_commerce_switch_on( amrlms_account_login_setting( 'use_my_account_for_login', 'on' ) );
	}
}

if ( ! function_exists( 'amrlms_filter_login_url' ) ) {
	/**
	 * Points the front-end login URL to the account page.
	 *
	 * @since 5.5.0
	 *
	 * @param string $login_url    Login URL.
	 * @param string $redirect     Redirect destination.
	 * @param bool   $force_reauth Whether to force re-authentication.
	 *
	 * @return string
	 */
	function amrlms_filter_login_url( $login_url, $redirect = '', $force_reauth = false ) {
		if ( ! amrlms_use_my_account_for_login() ) {
			return $login_url;
		}

		if ( $force_reauth ) {
			return $login_url;
		}

		if ( ! function_exists( 'amrlms_get_account_url' ) ) {
			return $login_url;
		}

		$account_url = amrlms_get_account_url();

		if ( '' === $account_url || untrailingslashit( $account_url ) === untrailingslashit( home_url( '/' ) ) ) {
			return $login_url;
		}

		if ( ! empty( $redirect ) ) {
			$account_url = add_query_arg( 'redirect_to', rawurlencode( $redirect ), $account_url );
		}

		return $account_url;
	}
}
add_filter( 'login_url', 'amrlms_filter_login_url', 10, 3 );

if ( ! function_exists( 'amrlms_filter_logout_url' ) ) {
	/**
	 * Points the front-end logout URL to the account logout endpoint.
	 *
	 * @since 5.5.0
	 *
	 * @param string $logout_url Logout URL.
	 * @param string $redirect   Redirect destination.
	 *
	 * @return string
	 */
	function amrlms_filter_logout_url( $logout_url, $redirect = '' ) {
		if ( ! amrlms_use_my_account_for_login() ) {
			return $logout_url;
		}

		if ( ! function_exists( 'amrlms_get_account_endpoint_url' ) ) {
			return $logout_url;
		}

		$url = amrlms_get_account_endpoint_url( 'customer_logout' );

		if ( '' === $url || untrailingslashit( $url ) === untrailingslashit( home_url( '/' ) ) ) {
			return $logout_url;
		}

		if ( ! empty( $redirect ) ) {
			$url = add_query_arg( 'redirect_to', rawurlencode( $redirect ), $url );
		}

		return $url;
	}
}
add_filter( 'logout_url', 'amrlms_filter_logout_url', 10, 2 );
