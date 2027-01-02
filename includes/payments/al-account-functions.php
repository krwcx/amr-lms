<?php
/**
 * Amr LMS customer account area: My Account, Orders and Edit Profile.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Utilities\Countries;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amrlms_get_account_page_id' ) ) {
	/**
	 * Returns the account page ID.
	 *
	 * @since 5.5.0
	 *
	 * @return int
	 */
	function amrlms_get_account_page_id(): int {
		return amrlms_get_commerce_page_id( 'account' );
	}
}

if ( ! function_exists( 'amrlms_get_account_url' ) ) {
	/**
	 * Returns the account URL, optionally for a specific view.
	 *
	 * @since 5.5.0
	 *
	 * @param string $view Account view: `orders` or `profile`.
	 *
	 * @return string
	 */
	function amrlms_get_account_url( string $view = '' ): string {
		$page_id = amrlms_get_account_page_id();
		$url     = $page_id > 0 ? (string) get_permalink( $page_id ) : home_url( '/' );

		if ( '' !== $view ) {
			$url = add_query_arg( 'amrlms-view', $view, $url );
		}

		return $url;
	}
}

if ( ! function_exists( 'amrlms_get_account_views' ) ) {
	/**
	 * Returns the account views (tabs).
	 *
	 * @since 5.5.0
	 *
	 * @return array<string, string> View slug => label.
	 */
	function amrlms_get_account_views(): array {
		/**
		 * Filters the Amr LMS account views (tabs).
		 *
		 * @since 5.5.0
		 *
		 * @param array<string, string> $views View slug => label.
		 */
		return (array) apply_filters(
			'amrlms_account_views',
			array(
				'dashboard' => esc_html__( 'Dashboard', 'amrlms' ),
				'orders'    => esc_html__( 'Orders', 'amrlms' ),
				'profile'   => esc_html__( 'Profile details', 'amrlms' ),
				'tests'     => esc_html__( 'Personality tests', 'amrlms' ),
			)
		);
	}
}

if ( ! function_exists( 'amrlms_get_billing_fields' ) ) {
	/**
	 * Returns the billing address fields shown in the profile.
	 *
	 * The field keys match the WooCommerce billing user meta keys, so existing
	 * customer data keeps working.
	 *
	 * @since 5.5.0
	 *
	 * @return array<string, array<string, mixed>>
	 */
	function amrlms_get_billing_fields(): array {
		$fields = array(
			'billing_first_name' => array(
				'label' => esc_html__( 'First name', 'amrlms' ),
				'type'  => 'text',
			),
			'billing_last_name'  => array(
				'label' => esc_html__( 'Last name', 'amrlms' ),
				'type'  => 'text',
			),
			'billing_company'    => array(
				'label' => esc_html__( 'Company name', 'amrlms' ),
				'type'  => 'text',
			),
			'billing_country'    => array(
				'label'   => esc_html__( 'Country / Region', 'amrlms' ),
				'type'    => 'select',
				'options' => class_exists( Countries::class ) ? Countries::get_all() : array(),
			),
			'billing_address_1'  => array(
				'label'       => esc_html__( 'Street address', 'amrlms' ),
				'type'        => 'text',
				'placeholder' => esc_html__( 'House number and street name', 'amrlms' ),
			),
			'billing_address_2'  => array(
				'label'       => esc_html__( 'Apartment, suite, unit, etc.', 'amrlms' ),
				'type'        => 'text',
				'placeholder' => esc_html__( 'Optional', 'amrlms' ),
			),
			'billing_city'       => array(
				'label' => esc_html__( 'City', 'amrlms' ),
				'type'  => 'text',
			),
			'billing_state'      => array(
				'label' => esc_html__( 'State / County', 'amrlms' ),
				'type'  => 'text',
			),
			'billing_postcode'   => array(
				'label' => esc_html__( 'Postcode / ZIP', 'amrlms' ),
				'type'  => 'text',
			),
			'billing_phone'      => array(
				'label' => esc_html__( 'Phone', 'amrlms' ),
				'type'  => 'tel',
			),
			'billing_email'      => array(
				'label' => esc_html__( 'Billing email', 'amrlms' ),
				'type'  => 'email',
			),
		);

		/**
		 * Filters the Amr LMS billing address fields.
		 *
		 * @since 5.5.0
		 *
		 * @param array<string, array<string, mixed>> $fields Billing fields.
		 */
		return (array) apply_filters( 'amrlms_billing_fields', $fields );
	}
}

if ( ! function_exists( 'amrlms_account_handle_profile_save' ) ) {
	/**
	 * Handles the profile form submission.
	 *
	 * @since 5.5.0
	 *
	 * @return void
	 */
	function amrlms_account_handle_profile_save(): void {
		if ( ! isset( $_POST['amrlms_profile_nonce'] ) ) {
			return;
		}

		if ( ! is_user_logged_in() ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['amrlms_profile_nonce'] ) );

		if ( ! wp_verify_nonce( $nonce, 'amrlms_profile' ) ) {
			wp_safe_redirect( add_query_arg( 'amrlms-profile', 'error', amrlms_get_account_url( 'profile' ) ) );
			exit;
		}

		$user_id = get_current_user_id();
		$user    = get_user_by( 'id', $user_id );

		if ( ! $user instanceof WP_User ) {
			return;
		}

		$errors = array();

		// Account details.

		$first_name   = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
		$last_name    = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
		$display_name = isset( $_POST['display_name'] ) ? sanitize_text_field( wp_unslash( $_POST['display_name'] ) ) : '';
		$email        = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$password_1   = isset( $_POST['password_1'] ) ? (string) wp_unslash( $_POST['password_1'] ) : '';
		$password_2   = isset( $_POST['password_2'] ) ? (string) wp_unslash( $_POST['password_2'] ) : '';

		if ( '' !== $email && ! is_email( $email ) ) {
			$errors[] = esc_html__( 'Please enter a valid email address.', 'amrlms' );
		} elseif ( '' !== $email && strtolower( $email ) !== strtolower( $user->user_email ) && email_exists( $email ) ) {
			$errors[] = esc_html__( 'This email address is already registered.', 'amrlms' );
		}

		/** This filter is documented in includes/payments/al-auth-functions.php */
		$min_length = (int) apply_filters( 'amrlms_registration_min_password_length', 8 );

		if ( '' !== $password_1 || '' !== $password_2 ) {
			if ( $password_1 !== $password_2 ) {
				$errors[] = esc_html__( 'The two passwords do not match.', 'amrlms' );
			} elseif ( strlen( $password_1 ) < $min_length ) {
				$errors[] = sprintf(
					/* translators: %d: minimum password length. */
					esc_html__( 'Your password must be at least %d characters long.', 'amrlms' ),
					$min_length
				);
			}
		}

		// Billing fields.

		$meta_values = array();

		foreach ( amrlms_get_billing_fields() as $key => $field ) {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

			if ( 'email' === ( $field['type'] ?? 'text' ) ) {
				$meta_values[ $key ] = sanitize_email( (string) $raw );
			} else {
				$meta_values[ $key ] = sanitize_text_field( (string) $raw );
			}
		}

		if ( '' !== $meta_values['billing_email'] && ! is_email( $meta_values['billing_email'] ) ) {
			$errors[] = esc_html__( 'Please enter a valid billing email address.', 'amrlms' );
		}

		if ( ! empty( $errors ) ) {
			foreach ( $errors as $error ) {
				amrlms_checkout_add_notice( $error );
			}

			wp_safe_redirect( amrlms_get_account_url( 'profile' ) );
			exit;
		}

		$user_data = array(
			'ID'           => $user_id,
			'first_name'   => $first_name,
			'last_name'    => $last_name,
			'display_name' => '' !== $display_name ? $display_name : $user->display_name,
		);

		if ( '' !== $email && strtolower( $email ) !== strtolower( $user->user_email ) ) {
			$user_data['user_email'] = $email;
		}

		if ( '' !== $password_1 ) {
			$user_data['user_pass'] = $password_1;
		}

		$result = wp_update_user( $user_data );

		if ( is_wp_error( $result ) ) {
			amrlms_checkout_add_notice( $result->get_error_message() );
			wp_safe_redirect( amrlms_get_account_url( 'profile' ) );
			exit;
		}

		foreach ( $meta_values as $key => $value ) {
			update_user_meta( $user_id, $key, $value );
		}

		if ( '' !== $password_1 ) {
			wp_set_auth_cookie( $user_id );
			wp_set_current_user( $user_id );
		}

		/**
		 * Fires after a customer updated their Amr LMS profile.
		 *
		 * @since 5.5.0
		 *
		 * @param int   $user_id User ID.
		 * @param array $data    Submitted account and billing data.
		 */
		do_action( 'amrlms_profile_updated', $user_id, $meta_values );

		wp_safe_redirect( add_query_arg( 'amrlms-profile', 'updated', amrlms_get_account_url( 'profile' ) ) );
		exit;
	}
}
add_action( 'template_redirect', 'amrlms_account_handle_profile_save', 6 );

if ( ! function_exists( 'amrlms_account_profile_form' ) ) {
	/**
	 * Renders the profile form (account details + billing address).
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_account_profile_form(): string {
		$user = wp_get_current_user();

		ob_start();
		?>
		<form class="al-account-profile" method="post" action="<?php echo esc_url( amrlms_get_account_url( 'profile' ) ); ?>">
			<h2 class="al-account__heading"><?php esc_html_e( 'Account details', 'amrlms' ); ?></h2>

			<p class="al-account-profile__field">
				<label for="amrlms-first-name"><?php esc_html_e( 'First name', 'amrlms' ); ?></label>
				<input type="text" id="amrlms-first-name" name="first_name" value="<?php echo esc_attr( (string) $user->first_name ); ?>" autocomplete="given-name">
			</p>
			<p class="al-account-profile__field">
				<label for="amrlms-last-name"><?php esc_html_e( 'Last name', 'amrlms' ); ?></label>
				<input type="text" id="amrlms-last-name" name="last_name" value="<?php echo esc_attr( (string) $user->last_name ); ?>" autocomplete="family-name">
			</p>
			<p class="al-account-profile__field">
				<label for="amrlms-display-name"><?php esc_html_e( 'Display name', 'amrlms' ); ?></label>
				<input type="text" id="amrlms-display-name" name="display_name" value="<?php echo esc_attr( (string) $user->display_name ); ?>" autocomplete="nickname">
			</p>
			<p class="al-account-profile__field">
				<label for="amrlms-account-email"><?php esc_html_e( 'Email address', 'amrlms' ); ?> <span class="al-required">*</span></label>
				<input type="email" id="amrlms-account-email" name="email" value="<?php echo esc_attr( (string) $user->user_email ); ?>" autocomplete="email" required>
			</p>

			<h2 class="al-account__heading"><?php esc_html_e( 'Password change', 'amrlms' ); ?></h2>

			<p class="al-account-profile__field">
				<label for="amrlms-password-1"><?php esc_html_e( 'New password', 'amrlms' ); ?></label>
				<input type="password" id="amrlms-password-1" name="password_1" autocomplete="new-password">
			</p>
			<p class="al-account-profile__field">
				<label for="amrlms-password-2"><?php esc_html_e( 'Confirm new password', 'amrlms' ); ?></label>
				<input type="password" id="amrlms-password-2" name="password_2" autocomplete="new-password">
			</p>
			<p class="description"><?php esc_html_e( 'Leave the password fields empty to keep your current password.', 'amrlms' ); ?></p>

			<h2 class="al-account__heading"><?php esc_html_e( 'Billing address', 'amrlms' ); ?></h2>

			<?php foreach ( amrlms_get_billing_fields() as $key => $field ) : ?>
				<?php
				$value       = (string) get_user_meta( $user->ID, $key, true );
				$type        = (string) ( $field['type'] ?? 'text' );
				$placeholder = (string) ( $field['placeholder'] ?? '' );
				$id          = 'amrlms-' . str_replace( '_', '-', $key );
				?>
				<p class="al-account-profile__field">
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( (string) $field['label'] ); ?></label>
					<?php if ( 'select' === $type ) : ?>
						<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" autocomplete="country">
							<option value=""><?php esc_html_e( 'Select a country / region…', 'amrlms' ); ?></option>
							<?php foreach ( (array) ( $field['options'] ?? array() ) as $option_value => $option_label ) : ?>
								<option value="<?php echo esc_attr( (string) $option_value ); ?>" <?php selected( $value, (string) $option_value ); ?>>
									<?php echo esc_html( (string) $option_label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
					<?php endif; ?>
				</p>
			<?php endforeach; ?>

			<?php wp_nonce_field( 'amrlms_profile', 'amrlms_profile_nonce' ); ?>

			<p class="al-account-profile__submit">
				<button class="al-button" type="submit"><?php esc_html_e( 'Save changes', 'amrlms' ); ?></button>
			</p>
		</form>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amrlms_get_account_view_url' ) ) {
	/**
	 * Returns the URL of an account view.
	 *
	 * @since 5.5.0
	 *
	 * @param string $view View slug.
	 *
	 * @return string
	 */
	function amrlms_get_account_view_url( string $view ): string {
		switch ( $view ) {
			case 'orders':
				return amrlms_get_account_endpoint_url( 'orders' );
			case 'profile':
				return amrlms_get_account_endpoint_url( 'edit_account' );
			case 'dashboard':
				return amrlms_get_account_url();
			default:
				return add_query_arg( 'amrlms-view', $view, amrlms_get_account_url() );
		}
	}
}

if ( ! function_exists( 'amrlms_account_shortcode' ) ) {
	/**
	 * Renders the `[al-account]` / `[al_account]` shortcode.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_account_shortcode(): string {
		$view = amrlms_get_account_view();

		if ( ! is_user_logged_in() ) {
			ob_start();
			?>
			<div class="al-account al-account--guest">
				<?php if ( 'loggedout' === $view ) : ?>
					<div class="al-account__notice al-account__notice--success"><?php esc_html_e( 'You have been logged out.', 'amrlms' ); ?></div>
				<?php endif; ?>

				<?php if ( 'lostpassword' === $view ) : ?>
					<?php echo amrlms_account_lost_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the form renderer. ?>
				<?php elseif ( function_exists( 'amrlms_login_register_form' ) ) : ?>
					<?php echo amrlms_login_register_form( array( 'redirect_to' => amrlms_get_account_url() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the form renderer. ?>
				<?php else : ?>
					<h2 class="al-account__heading"><?php esc_html_e( 'Log in to your account', 'amrlms' ); ?></h2>
					<?php echo amrlms_login_form( array( 'redirect_to' => amrlms_get_account_url() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the form renderer. ?>
				<?php endif; ?>
			</div>
			<?php

			return (string) ob_get_clean();
		}

		$user  = wp_get_current_user();
		$views = amrlms_get_account_views();

		if ( ! array_key_exists( $view, $views ) ) {
			$view = 'dashboard';
		}

		$logout_url = amrlms_get_account_endpoint_url( 'customer_logout' );

		ob_start();
		?>
		<div class="al-account">
			<nav class="al-account__nav">
				<ul>
					<?php foreach ( $views as $slug => $label ) : ?>
						<li class="<?php echo $slug === $view ? 'is-active' : ''; ?>">
							<a href="<?php echo esc_url( amrlms_get_account_view_url( (string) $slug ) ); ?>" data-view="<?php echo esc_attr( (string) $slug ); ?>">
								<?php echo esc_html( (string) $label ); ?>
							</a>
						</li>
					<?php endforeach; ?>
					<li class="al-account__logout">
						<a href="<?php echo esc_url( $logout_url ); ?>">
							<?php esc_html_e( 'Logout', 'amrlms' ); ?>
						</a>
					</li>
				</ul>
			</nav>

			<div class="al-account__content">
				<?php if ( 'orders' === $view ) : ?>
					<?php
					$order_id = amrlms_get_account_view_order_id();

					if ( $order_id > 0 ) {
						echo do_shortcode( '[al_purchase_history order="' . (int) $order_id . '"]' );
					} else {
						echo do_shortcode( '[al_purchase_history]' );
					}
					?>
				<?php elseif ( 'profile' === $view ) : ?>
					<?php
					$status = isset( $_GET['amrlms-profile'] ) ? sanitize_key( wp_unslash( $_GET['amrlms-profile'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

					if ( 'updated' === $status ) {
						echo '<div class="al-account__notice al-account__notice--success">' . esc_html__( 'Profile updated.', 'amrlms' ) . '</div>';
					} elseif ( 'error' === $status ) {
						echo '<div class="al-account__notice al-account__notice--error">' . esc_html__( 'Your session expired. Please try again.', 'amrlms' ) . '</div>';
					}

					foreach ( amrlms_checkout_get_notices() as $notice ) {
						printf(
							'<div class="al-account__notice al-account__notice--%1$s">%2$s</div>',
							esc_attr( 'success' === $notice['type'] ? 'success' : 'error' ),
							esc_html( $notice['message'] )
						);
					}

					echo amrlms_account_profile_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the form renderer.
					?>
				<?php elseif ( 'tests' === $view ) : ?>
					<?php echo amrlms_account_tests_tab( $user ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the renderer. ?>
				<?php else : ?>
					<?php echo amrlms_account_dashboard_tab( $user ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the renderer. ?>
				<?php endif; ?>
			</div>
		</div>
		<?php

		return (string) ob_get_clean();
	}
}
add_shortcode( 'al-account', 'amrlms_account_shortcode' );
add_shortcode( 'al_account', 'amrlms_account_shortcode' );
