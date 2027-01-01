<?php
/**
 * View: Course Enrollment Access King Label
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Product  $product Product model.
 * @var WP_User  $user    WP_User object.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;
?>
<span class="al-enrollment__king-label">
	<?php if ( $product->is_pre_ordered( $user ) ) : ?>
		<?php esc_html_e( 'Schedule', 'amrlms' ); ?>
	<?php else : ?>
		<?php esc_html_e( 'Access', 'amrlms' ); ?>
	<?php endif; ?>
</span>
