<?php
/**
 * AmrLms ProPanel Reporting - Emails section.
 *
 * @since 4.17.0
 * @version 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="email toggle-section" id="email">
	<div class="no-results">
		<strong class="note"><?php esc_html_e( 'Please select user(s) to send an email to.', 'amrlms' ); ?></strong>
	</div>
	<div class="results" style="display:none;">
		<input type="text" class="subject" placeholder="Subject">
		<textarea rows="10" class="message" placeholder="<?php esc_html_e( 'Your Message', 'amrlms' ); ?>"></textarea>
		<button id="propanel-send-email" class="button button-primary" disabled><?php echo esc_html__( 'Send', 'amrlms' ); ?></button> <button id="propanel-reset-email" class="button button-secondary" disabled><?php echo esc_html__( 'Reset', 'amrlms' ); ?></button>
		<span class="sending" style="display:none;">
			<?php esc_html_e( 'Sending...', 'amrlms' ); ?>
			<img src="<?php echo admin_url( 'images/spinner.gif' ); ?>">
		</span>
		<span class="sent" style="display:none;"></span>
	</div>
</div>
