<?php
/**
 * View: Course Enrollment Access Subject - Start Date.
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
<div class="al-enrollment__subject al-enrollment__subject--start-date">
	<?php
	printf(
		// translators: placeholder: %s = course start date.
		esc_html_x( 'Started %s', 'When a course has started', 'amrlms' ),
		esc_html( amrlms_adjust_date_time_display( (int) $product->get_start_date() ) )
	);
	?>
</div>
