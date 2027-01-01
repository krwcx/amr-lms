<?php
/**
 * View: Group Enrollment Access Subject - End Date.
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
<div class="al-enrollment__subject al-enrollment__subject--end-date">
	<?php
	printf(
		// translators: placeholder: %s = group end date.
		esc_html_x( 'Ends %s', 'When a group has not ended', 'amrlms' ),
		esc_html( amrlms_adjust_date_time_display( (int) $product->get_end_date() ) )
	);
	?>
</div>
