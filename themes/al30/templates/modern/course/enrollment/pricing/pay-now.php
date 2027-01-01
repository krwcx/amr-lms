<?php
/**
 * View: Course Pricing Pay Now.
 *
 * @since 4.21.0
 * @version 4.21.3
 *
 * @var Product $product Product model.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;

?>
<section class="al-enrollment__pricing al-enrollment__pricing--pay-now">
	<h2 class="al-enrollment__pricing-label" id="al-enrollment__pricing-label">
		<?php echo esc_html__( 'Price', 'amrlms' ); ?>
	</h2>

	<span class="al-enrollment__pricing-price">
		<?php echo wp_kses_post( $product->get_display_price() ); ?>
	</span>
</section>
