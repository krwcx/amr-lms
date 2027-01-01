<?php
/**
 * View: Course Enrollment Access King - Before End.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Product  $product Product model.
 * @var Template $this    Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;
use AmrLms\Core\Template\Template;

?>
<div class="al-enrollment__king al-enrollment__king--before-end">
	<?php $this->template( 'modern/course/enrollment/access/king/label' ); ?>

	<span class="al-enrollment__king-description">
		<?php
		printf(
			// translators: placeholder: %s = course end date.
			esc_html_x( 'Ends %s', 'When a course has not ended', 'amrlms' ),
			esc_html( amrlms_adjust_date_time_display( (int) $product->get_end_date() ) )
		);
		?>
	</span>
</div>
