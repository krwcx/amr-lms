<?php
/**
 * View: Group Enrollment Access King - Seats Full.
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
<div class="al-enrollment__king al-enrollment__king--seats-full">
	<span class="al-enrollment__king-description">
		<?php echo esc_html__( 'Full', 'amrlms' ); ?>
	</span>

	<span class="al-enrollment__king-label">
		<?php
		printf(
			// translators: placeholder: %s = Group label.
			esc_html_x( 'This %s is Full', 'When a group is full', 'amrlms' ),
			esc_html( $product->get_type_label() )
		);
		?>
	</span>
</div>
