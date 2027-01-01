<?php
/**
 * View: Group Pricing Closed With No Price and Url.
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
	<span class="al-enrollment__pricing-price">
		<?php esc_html_e( 'Closed', 'amrlms' ); ?>
	</span>

	<span class="al-enrollment__pricing-label">
		<?php
		printf(
			// translators: placeholder: group label.
			esc_html_x( 'This %s is currently closed', 'placeholder: Group label', 'amrlms' ),
			esc_html( $product->get_type_label( true ) )
		);
		?>
	</span>
</div>
