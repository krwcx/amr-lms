<?php
/**
 * View: Course Enrollment Login Link.
 *
 * @since 4.21.0
 * @version 4.21.2
 *
 * @var string  $login_url            Login url.
 * @var string  $payment_buttons      Payment Buttons HTML.
 * @var bool    $custom_login_enabled Custom AmrLms login is enabled.
 * @var Product $product              Product model.
 * @var WP_User $user                 Current user.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;

// If a user is logged in, we don't need to show the login link.
if ( $user->exists() ) {
	return;
}
?>
<div class="al-enrollment__login">
	<?php if ( ! empty( $payment_buttons ) ) : ?>
		<span class="al-enrollment__login-text">
			<?php esc_html_e( 'or', 'amrlms' ); ?>
		</span>
	<?php endif; ?>

	<a class="al-enrollment__login-link" href="<?php echo esc_url( $login_url ); ?>">
                <?php esc_html_e( 'Log In', 'amrlms' ); ?>
        </a>
</div>
