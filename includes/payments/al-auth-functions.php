<?php
/**
 * Amr LMS native registration (login uses the WordPress login form).
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amrlms_registration_notice_key' ) ) {
	/**
	 * Returns the transient key used to store registration notices.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_registration_notice_key(): string {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

		return 'amrlms_registration_notices_' . md5( $ip );
	}
}

if ( ! function_exists( 'amrlms_registration_add_notice' ) ) {
	/**
	 * Adds a registration notice.
	 *
	 * @since 5.5.0
	 *
	 * @param string $message Notice message.
	 *
	 * @return void
	 */
	function amrlms_registration_add_notice( string $message ): void {
		$key     = amrlms_registration_notice_key();
		$notices = get_transient( $key );
		$notices = is_array( $notices ) ? $notices : array();

		$notices[] = $message;

		set_transient( $key, $notices, 300 );
	}
}

if ( ! function_exists( 'amrlms_registration_get_notices' ) ) {
	/**
	 * Returns (and clears) the registration notices.
	 *
	 * @since 5.5.0
	 *
	 * @return string[]
	 */
	function amrlms_registration_get_notices(): array {
		$key     = amrlms_registration_notice_key();
		$notices = get_transient( $key );

		if ( ! is_array( $notices ) ) {
			return array();
		}

		delete_transient( $key );

		return $notices;
	}
}

if ( ! function_exists( 'amrlms_generate_username' ) ) {
	/**
	 * Builds a unique username from an email address.
	 *
	 * @since 5.5.0
	 *
	 * @param string $email Email address.
	 *
	 * @return string
	 */
	function amrlms_generate_username( string $email ): string {
		$parts    = explode( '@', $email );
		$username = sanitize_user( (string) $parts[0], true );
		$username = '' !== $username ? $username : 'user';

		if ( ! username_exists( $username ) ) {
			return $username;
		}

		$suffix = 1;

		while ( username_exists( $username . $suffix ) ) {
			++$suffix;
		}

		return $username . $suffix;
	}
}

if ( ! function_exists( 'amrlms_get_registration_redirect' ) ) {
	/**
	 * Returns the URL the user is redirected to after registering/logging in.
	 *
	 * @since 5.5.0
	 *
	 * @param string $requested Requested redirect URL.
	 *
	 * @return string
	 */
	function amrlms_get_registration_redirect( string $requested = '' ): string {
		$fallback = amrlms_get_cart_url();

		/**
		 * Filters the default redirect URL used after registration.
		 *
		 * @since 5.5.0
		 *
		 * @param string $fallback Default redirect URL.
		 */
		$fallback = (string) apply_filters( 'amrlms_registration_default_redirect', $fallback );

		return wp_validate_redirect( $requested, $fallback );
	}
}

if ( ! function_exists( 'amrlms_handle_registration' ) ) {
	/**
	 * Handles the registration form submission.
	 *
	 * Fires on `template_redirect` before the page is rendered.
	 *
	 * @since 5.5.0
	 *
	 * @return void
	 */
	function amrlms_handle_registration(): void {
		if ( ! isset( $_POST['amrlms_register_nonce'] ) ) {
			return;
		}

		$nonce    = sanitize_text_field( wp_unslash( $_POST['amrlms_register_nonce'] ) );
		$redirect = isset( $_POST['redirect_to'] ) ? sanitize_text_field( wp_unslash( $_POST['redirect_to'] ) ) : '';
		$back     = amrlms_get_registration_redirect( $redirect );

		if ( ! wp_verify_nonce( $nonce, 'amrlms_register' ) ) {
			amrlms_registration_add_notice( esc_html__( 'Your session expired. Please try again.', 'amrlms' ) );
			wp_safe_redirect( $back );
			exit;
		}

		$first_name = isset( $_POST['amrlms_first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['amrlms_first_name'] ) ) : '';
		$last_name  = isset( $_POST['amrlms_last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['amrlms_last_name'] ) ) : '';
		$email      = isset( $_POST['amrlms_email'] ) ? sanitize_email( wp_unslash( $_POST['amrlms_email'] ) ) : '';
		$password   = isset( $_POST['amrlms_password'] ) ? (string) wp_unslash( $_POST['amrlms_password'] ) : '';
		$login      = isset( $_POST['amrlms_username'] ) ? sanitize_user( wp_unslash( $_POST['amrlms_username'] ), true ) : '';

		$errors = array();

		if ( '' === $email || ! is_email( $email ) ) {
			$errors[] = esc_html__( 'Please enter a valid email address.', 'amrlms' );
		} elseif ( email_exists( $email ) ) {
			$errors[] = esc_html__( 'This email address is already registered.', 'amrlms' );
		}

		$min_length = (int) apply_filters( 'amrlms_registration_min_password_length', 8 );

		if ( strlen( $password ) < $min_length ) {
			$errors[] = sprintf(
				/* translators: %d: minimum password length. */
				esc_html__( 'Your password must be at least %d characters long.', 'amrlms' ),
				$min_length
			);
		}

		if ( '' !== $login && username_exists( $login ) ) {
			$errors[] = esc_html__( 'This username is already taken.', 'amrlms' );
		}

		if ( empty( $errors ) ) {
			if ( '' === $login ) {
				$login = amrlms_generate_username( $email );
			}

			/**
			 * Filters the role assigned to newly registered users.
			 *
			 * @since 5.5.0
			 *
			 * @param string $role    User role.
			 * @param string $email   User email.
			 */
			$role = (string) apply_filters( 'amrlms_registration_user_role', 'subscriber', $email );

			$user_id = wp_insert_user(
				array(
					'user_login' => $login,
					'user_email' => $email,
					'user_pass'  => $password,
					'first_name' => $first_name,
					'last_name'  => $last_name,
					'role'       => $role,
				)
			);

			if ( is_wp_error( $user_id ) ) {
				amrlms_registration_add_notice( $user_id->get_error_message() );
				wp_safe_redirect( $back );
				exit;
			}

			/**
			 * Fires after a user registered through the Amr LMS registration form.
			 *
			 * @since 5.5.0
			 *
			 * @param int   $user_id User ID.
			 * @param array $data    Submitted registration data.
			 */
			do_action(
				'amrlms_user_registered',
				(int) $user_id,
				array(
					'email'      => $email,
					'first_name' => $first_name,
					'last_name'  => $last_name,
				)
			);

			wp_set_current_user( (int) $user_id );
			wp_set_auth_cookie( (int) $user_id, true );

			wp_safe_redirect( $back );
			exit;
		}

		foreach ( $errors as $error ) {
			amrlms_registration_add_notice( $error );
		}

		wp_safe_redirect( $back );
		exit;
	}
}
add_action( 'template_redirect', 'amrlms_handle_registration', 5 );

if ( ! function_exists( 'amrlms_registration_form' ) ) {
	/**
	 * Renders the registration form.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $args Form arguments: redirect_to (string).
	 *
	 * @return string
	 */
	function amrlms_registration_form( array $args = array() ): string {
		$redirect = isset( $args['redirect_to'] ) ? (string) $args['redirect_to'] : '';
		$notices  = amrlms_registration_get_notices();

		ob_start();

		foreach ( $notices as $notice ) {
			printf( '<div class="al-registration-notice al-registration-notice--error">%s</div>', esc_html( $notice ) );
		}
		?>
		<form class="al-registration__form" method="post" action="">
			<p class="al-registration__field">
				<label for="amrlms-first-name"><?php esc_html_e( 'First name', 'amrlms' ); ?></label>
				<input type="text" id="amrlms-first-name" name="amrlms_first_name" autocomplete="given-name">
			</p>
			<p class="al-registration__field">
				<label for="amrlms-last-name"><?php esc_html_e( 'Last name', 'amrlms' ); ?></label>
				<input type="text" id="amrlms-last-name" name="amrlms_last_name" autocomplete="family-name">
			</p>
			<p class="al-registration__field">
				<label for="amrlms-email"><?php esc_html_e( 'Email address', 'amrlms' ); ?> <span class="al-required">*</span></label>
				<input type="email" id="amrlms-email" name="amrlms_email" autocomplete="email" required>
			</p>
			<p class="al-registration__field">
				<label for="amrlms-username"><?php esc_html_e( 'Username (optional)', 'amrlms' ); ?></label>
				<input type="text" id="amrlms-username" name="amrlms_username" autocomplete="username">
			</p>
			<p class="al-registration__field">
				<label for="amrlms-password"><?php esc_html_e( 'Password', 'amrlms' ); ?> <span class="al-required">*</span></label>
				<input type="password" id="amrlms-password" name="amrlms_password" autocomplete="new-password" required>
			</p>

			<?php wp_nonce_field( 'amrlms_register', 'amrlms_register_nonce' ); ?>
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect ); ?>">

			<button class="al-button" type="submit"><?php esc_html_e( 'Create account', 'amrlms' ); ?></button>
		</form>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amrlms_registration_shortcode' ) ) {
	/**
	 * Renders the `[al_registration]` shortcode.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $atts Shortcode attributes.
	 *
	 * @return string
	 */
	function amrlms_registration_shortcode( $atts = array() ): string {
		if ( is_user_logged_in() ) {
			return '<p>' . esc_html__( 'You are already registered and logged in.', 'amrlms' ) . '</p>';
		}

		$atts = shortcode_atts(
			array(
				'redirect_to' => '',
			),
			(array) $atts,
			'al_registration'
		);

		return amrlms_registration_form(
			array(
				'redirect_to' => (string) $atts['redirect_to'],
			)
		);
	}
}
add_shortcode( 'al_registration', 'amrlms_registration_shortcode' );

if ( ! function_exists( 'amrlms_login_form' ) ) {
	/**
	 * Renders the login form.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $args Form arguments: redirect_to (string).
	 *
	 * @return string
	 */
	function amrlms_login_form( array $args = array() ): string {
		$redirect = isset( $args['redirect_to'] ) ? (string) $args['redirect_to'] : '';
		$redirect = amrlms_get_registration_redirect( $redirect );

		ob_start();
		?>
		<div class="al-login">
			<?php
			wp_login_form(
				array(
					'echo'           => true,
					'redirect'       => $redirect,
					'form_id'        => 'amrlms-login-form',
					'label_username' => esc_html__( 'Username or email address', 'amrlms' ),
					'label_password' => esc_html__( 'Password', 'amrlms' ),
					'label_remember' => esc_html__( 'Remember me', 'amrlms' ),
					'label_log_in'   => esc_html__( 'Log in', 'amrlms' ),
					'remember'       => true,
				)
			);
			?>
			<p class="al-login__links">
				<a class="al-login__lost" href="<?php echo esc_url( wp_lostpassword_url( $redirect ) ); ?>">
					<?php esc_html_e( 'Lost your password?', 'amrlms' ); ?>
				</a>
			</p>
			<p class="al-login__links">
				<?php
				printf(
					/* translators: %s: registration link. */
					esc_html__( 'New here? %s', 'amrlms' ),
					'<a class="al-login__register" href="' . esc_url( amrlms_get_registration_url( $redirect ) ) . '">' . esc_html__( 'Create an account', 'amrlms' ) . '</a>'
				);
				?>
			</p>
		</div>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amrlms_login_form_shortcode' ) ) {
	/**
	 * Renders the `[al_login]` shortcode.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $atts Shortcode attributes.
	 *
	 * @return string
	 */
	function amrlms_login_form_shortcode( $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'redirect_to' => '',
			),
			(array) $atts,
			'al_login'
		);

		if ( is_user_logged_in() ) {
			$history_url = amrlms_get_purchase_history_page_id() > 0 ? (string) get_permalink( amrlms_get_purchase_history_page_id() ) : '';

			$html = '<p>' . esc_html__( 'You are logged in.', 'amrlms' ) . '</p>';

			if ( '' !== $history_url ) {
				$html .= '<p><a class="al-button" href="' . esc_url( $history_url ) . '">' . esc_html__( 'View your purchase history', 'amrlms' ) . '</a></p>';
			}

			return $html;
		}

		$redirect = (string) $atts['redirect_to'];

		if ( '' === $redirect && isset( $_GET['redirect_to'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$redirect = sanitize_text_field( wp_unslash( $_GET['redirect_to'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		return amrlms_login_form(
			array(
				'redirect_to' => $redirect,
			)
		);
	}
}
add_shortcode( 'al_login', 'amrlms_login_form_shortcode' );
