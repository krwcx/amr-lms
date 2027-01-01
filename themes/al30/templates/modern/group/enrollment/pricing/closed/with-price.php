<?php
/**
 * View: Group Pricing Closed With Price.
 *
 * @since 4.22.0
 * @version 4.22.0
 *
 * @var Product $product Product model.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;

?>
<div class="al-enrollment__pricing al-enrollment__pricing--closed">
	<span class="al-enrollment__pricing-label">
		<?php echo esc_html__( 'Price', 'amrlms' ); ?>
	</span>

	<span class="al-enrollment__pricing-price">
		<?php echo wp_kses_post( $product->get_display_price() ); ?>
	</span>
</div>
