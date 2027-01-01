<?php
/**
 * View: Pricing Closed.
 *
 * @since 4.6.0
 * @version 4.6.0
 *
 * @package AmrLms\Core
 */

/** NOTICE: This code is currently under development and may not be stable.
 *  Its functionality, behavior, and interfaces may change at any time without notice.
 *  Please refrain from using it in production or other critical systems.
 *  By using this code, you assume all risks and liabilities associated with its use.
 *  Thank you for your understanding and cooperation.
 **/

// This filter is documented in themes/al30/templates/components/infobar/group.php.
$label = apply_filters( 'amrlms_no_price_price_label', __( 'Closed', 'amrlms' ) );
?>
<span class="al-pricing__main-price">
	<span class="al-pricing__note">
		<?php echo esc_html( $label ); ?>
	</span>
</span>
