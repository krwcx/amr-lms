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
	 * @param string $type    Notice type: error|success.
	 *
	 * @return void
	 */
	function amrlms_registration_add_notice( string $message, string $type = 'error' ): void {
		$key     = amrlms_registration_notice_key();
		$notices = get_transient( $key );
		$notices = is_array( $notices ) ? $notices : array();

		$notices[] = array(
			'message' => $message,
			'type'    => $type,
		);

		set_transient( $key, $notices, 300 );
	}
}

if ( ! function_exists( 'amrlms_registration_get_notices' ) ) {
	/**
	 * Returns (and clears) the registration notices.
	 *
	 * @since 5.5.0
	 *
	 * @return array<int, array{message: string, type: string}>
	 */
	function amrlms_registration_get_notices(): array {
		$key     = amrlms_registration_notice_key();
		$notices = get_transient( $key );

		if ( ! is_array( $notices ) ) {
			return array();
		}

		delete_transient( $key );

		$normalized = array();

		foreach ( $notices as $notice ) {
			if ( is_array( $notice ) ) {
				$normalized[] = $notice;
			} else {
				$normalized[] = array(
					'message' => (string) $notice,
					'type'    => 'error',
				);
			}
		}

		return $normalized;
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
		$fallback = function_exists( 'amrlms_get_account_url' ) ? amrlms_get_account_url() : home_url( '/' );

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

if ( ! function_exists( 'amrlms_send_password_setup_email' ) ) {
	/**
	 * Sends the "set your password" email to a new customer.
	 *
	 * @since 5.5.0
	 *
	 * @param WP_User $user User object.
	 *
	 * @return bool True when the email was sent.
	 */
	function amrlms_send_password_setup_email( WP_User $user ): bool {
		$key = get_password_reset_key( $user );

		if ( is_wp_error( $key ) ) {
			return false;
		}

		$set_password_url = add_query_arg(
			array(
				'action' => 'rp',
				'key'    => $key,
				'login'  => rawurlencode( $user->user_login ),
			),
			network_site_url( 'wp-login.php', 'login' )
		);

		$site_title = wp_specialchars_decode( (string) get_option( 'blogname' ), ENT_QUOTES );

		$subject = sprintf(
			/* translators: %s: site title. */
			__( '[%s] Set your password', 'amrlms' ),
			$site_title
		);

		$message = sprintf(
			/* translators: 1: customer name, 2: site title, 3: set password URL. */
			__( "Hi %1\$s,\n\nYour %2\$s account has been created. Set your password using the link below:\n\n%3\$s\n\nIf you did not request this, you can ignore this email.", 'amrlms' ),
			$user->display_name,
			$site_title,
			$set_password_url
		);

		/**
		 * Filters the password setup email.
		 *
		 * @since 5.5.0
		 *
		 * @param array<string, string> $email Email args: subject, message, content_type.
		 * @param WP_User               $user  User object.
		 * @param string                $url   Set password URL.
		 */
		$email = (array) apply_filters(
			'amrlms_password_setup_email',
			array(
				'subject'      => $subject,
				'message'      => $message,
				'content_type' => 'text/plain',
			),
			$user,
			$set_password_url
		);

		return amrlms_emails_send( $user->user_email, $email );
	}
}

if ( ! function_exists( 'amrlms_get_registration_policies' ) ) {
	/**
	 * Returns the registration policies content shown below the registration form.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_get_registration_policies(): string {
		$settings = get_option( 'amrlms_settings_account_login', array() );
		$policies = is_array( $settings ) && ! empty( $settings['registration_policies'] ) ? (string) $settings['registration_policies'] : '';

		/**
		 * Filters the registration policies content shown below the registration form.
		 *
		 * @since 5.5.0
		 *
		 * @param string $policies Policies content.
		 */
		return (string) apply_filters( 'amrlms_registration_policies', $policies );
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
		$login      = isset( $_POST['amrlms_username'] ) ? sanitize_user( wp_unslash( $_POST['amrlms_username'] ), true ) : '';

		$errors = array();

		if ( '' === $email || ! is_email( $email ) ) {
			$errors[] = esc_html__( 'Please enter a valid email address.', 'amrlms' );
		} elseif ( email_exists( $email ) ) {
			$errors[] = esc_html__( 'This email address is already registered.', 'amrlms' );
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
			 * @param string $role  User role.
			 * @param string $email User email.
			 */
			$role = (string) apply_filters( 'amrlms_registration_user_role', 'customer', $email );

			$user_id = wp_insert_user(
				array(
					'user_login'   => $login,
					'user_email'   => $email,
					'user_pass'    => wp_generate_password( 32 ),
					'first_name'   => $first_name,
					'last_name'    => $last_name,
					'display_name' => '' !== trim( $first_name . ' ' . $last_name ) ? trim( $first_name . ' ' . $last_name ) : $login,
					'role'         => $role,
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

			$user = get_user_by( 'id', (int) $user_id );

			if ( $user instanceof WP_User ) {
				// Account creation option: always send the password setup link.
				amrlms_send_password_setup_email( $user );
			}

			amrlms_registration_add_notice( esc_html__( 'Your account has been created. Check your email for the link to set your password.', 'amrlms' ), 'success' );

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
		$policies = amrlms_get_registration_policies();

		ob_start();

		foreach ( $notices as $notice ) {
			printf(
				'<div class="al-registration-notice al-registration-notice--%1$s">%2$s</div>',
				esc_attr( 'success' === ( $notice['type'] ?? 'error' ) ? 'success' : 'error' ),
				esc_html( (string) ( $notice['message'] ?? '' ) )
			);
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

			<?php wp_nonce_field( 'amrlms_register', 'amrlms_register_nonce' ); ?>
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect ); ?>">

			<button class="al-button" type="submit"><?php esc_html_e( 'Create account', 'amrlms' ); ?></button>

			<?php if ( '' !== $policies ) : ?>
				<div class="al-registration__policies">
					<?php echo wp_kses_post( wpautop( $policies ) ); ?>
				</div>
			<?php endif; ?>
		</form>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amrlms_login_register_form' ) ) {
	/**
	 * Renders the login / registration widget with a form switch.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $args Widget arguments: redirect_to (string), active (login|register).
	 *
	 * @return string
	 */
	function amrlms_login_register_form( array $args = array() ): string {
		$redirect = isset( $args['redirect_to'] ) ? (string) $args['redirect_to'] : '';
		$active   = isset( $args['active'] ) ? (string) $args['active'] : 'login';

		if ( isset( $_GET['amrlms-view'] ) && 'register' === sanitize_key( wp_unslash( $_GET['amrlms-view'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$active = 'register';
		}

		$active = in_array( $active, array( 'login', 'register' ), true ) ? $active : 'login';

		$settings       = get_option( 'amrlms_settings_account_login', array() );
		$allow_register = ! is_array( $settings ) || ! isset( $settings['create_account_on_account_page'] ) || 'on' === $settings['create_account_on_account_page'];

		ob_start();
		?>
		<div class="al-lr" data-active="<?php echo esc_attr( $active ); ?>">
			<div class="al-lr__switch" role="tablist">
				<button type="button" role="tab" class="al-lr__switch-btn" data-form="login" aria-selected="<?php echo 'login' === $active ? 'true' : 'false'; ?>">
					<?php esc_html_e( 'Login', 'amrlms' ); ?>
				</button>
				<?php if ( $allow_register ) : ?>
					<button type="button" role="tab" class="al-lr__switch-btn" data-form="register" aria-selected="<?php echo 'register' === $active ? 'true' : 'false'; ?>">
						<?php esc_html_e( 'Register', 'amrlms' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="al-lr__panel al-lr__panel--login" role="tabpanel"<?php echo 'login' === $active ? '' : ' hidden'; ?>>
				<?php echo amrlms_login_form( array( 'redirect_to' => $redirect ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the form renderer. ?>
			</div>

			<?php if ( $allow_register ) : ?>
				<div class="al-lr__panel al-lr__panel--register" role="tabpanel"<?php echo 'register' === $active ? '' : ' hidden'; ?>>
					<?php echo amrlms_registration_form( array( 'redirect_to' => $redirect ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the form renderer. ?>
				</div>
			<?php endif; ?>
		</div>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amrlms_login_register_shortcode' ) ) {
	/**
	 * Renders the `[al-login-register]` shortcode.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $atts Shortcode attributes.
	 *
	 * @return string
	 */
	function amrlms_login_register_shortcode( $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'redirect_to' => '',
			),
			(array) $atts,
			'al-login-register'
		);

		if ( is_user_logged_in() ) {
			$account_url = function_exists( 'amrlms_get_account_url' ) ? amrlms_get_account_url() : '';

			$html = '<p>' . esc_html__( 'You are logged in.', 'amrlms' ) . '</p>';

			if ( '' !== $account_url ) {
				$html .= '<p><a class="al-button" href="' . esc_url( $account_url ) . '">' . esc_html__( 'Go to my account', 'amrlms' ) . '</a></p>';
			}

			return $html;
		}

		$redirect = (string) $atts['redirect_to'];

		if ( '' === $redirect && isset( $_GET['redirect_to'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$redirect = sanitize_text_field( wp_unslash( $_GET['redirect_to'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		return amrlms_login_register_form( array( 'redirect_to' => $redirect ) );
	}
}
add_shortcode( 'al-login-register', 'amrlms_login_register_shortcode' );
add_shortcode( 'al_login_register', 'amrlms_login_register_shortcode' );

// Backwards compatible shortcodes: [al_registration] now renders the login/register widget.
if ( ! function_exists( 'amrlms_registration_shortcode' ) ) {
	/**
	 * Renders the legacy `[al_registration]` shortcode.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $atts Shortcode attributes.
	 *
	 * @return string
	 */
	function amrlms_registration_shortcode( $atts = array() ): string {
		return amrlms_login_register_shortcode( $atts );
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
	 * Renders the legacy `[al_login]` shortcode (now the login/register widget).
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $atts Shortcode attributes.
	 *
	 * @return string
	 */
	function amrlms_login_form_shortcode( $atts = array() ): string {
		return amrlms_login_register_shortcode( $atts );
	}
}
add_shortcode( 'al_login', 'amrlms_login_form_shortcode' );
