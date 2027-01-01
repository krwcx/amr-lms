<?php
/**
 * View: Group Enrollment Access King - After Start.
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
<div class="al-enrollment__king al-enrollment__king--after-start">
	<span class="al-enrollment__king-label">
		<?php echo esc_html__( 'Access', 'amrlms' ); ?>
	</span>

	<span class="al-enrollment__king-description">
		<?php
		printf(
			// translators: placeholder: %s = group start date.
			esc_html_x( 'Started %s', 'When a group has started', 'amrlms' ),
			esc_html( amrlms_adjust_date_time_display( (int) $product->get_start_date() ) )
		);
		?>
	</span>
</div>
