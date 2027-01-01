<?php
/**
 * View: Course Pricing Closed With No Price and Url.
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
<section class="al-enrollment__pricing al-enrollment__pricing--closed">
	<h2 class="al-enrollment__pricing-price" id="al-enrollment__pricing-price">
		<?php esc_html_e( 'Closed', 'amrlms' ); ?>
	</h2>

	<span class="al-enrollment__pricing-label">
		<?php
		printf(
			// translators: placeholder: course label.
			esc_html_x( 'This %s is currently closed', 'placeholder: Course label', 'amrlms' ),
			esc_html( $product->get_type_label( true ) )
		);
		?>
	</span>
</section>
