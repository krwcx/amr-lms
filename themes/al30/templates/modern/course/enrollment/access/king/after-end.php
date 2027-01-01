<?php
/**
 * View: Course Enrollment Access King - After End.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Product $product Product model.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;

?>
<div class="al-enrollment__king al-enrollment__king--after-end">
	<span class="al-enrollment__king-description">
		<?php echo esc_html__( 'Ended', 'amrlms' ); ?>
	</span>

	<span class="al-enrollment__king-label">
		<?php
		printf(
			// translators: placeholder: %1$s = course label, placeholder: %2$s = course end date.
			esc_html_x( 'This %1$s ended on %2$s', 'When a course has ended', 'amrlms' ),
			esc_html( $product->get_type_label( true ) ),
			esc_html( amrlms_adjust_date_time_display( (int) $product->get_end_date() ) )
		);
		?>
	</span>
</div>
