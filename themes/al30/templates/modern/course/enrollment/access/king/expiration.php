<?php
/**
 * View: Course Enrollment Access King - Expiration.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Product  $product Product model.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;
use AmrLms\Core\Template\Template;
use AmrLms\Core\Utilities\Cast;

$expiration_in_days = Cast::to_int( $product->get_setting( 'expire_access_days' ) );
?>
<div class="al-enrollment__king al-enrollment__king--expiration">
	<?php $this->template( 'modern/course/enrollment/access/king/label' ); ?>

	<span class="al-enrollment__king-description">
		<?php
		printf(
			// translators: placeholder: %d = Number of days.
			esc_html_x( '%d-Day Access', 'When a course has expiration', 'amrlms' ),
			esc_html( (string) $expiration_in_days )
		);
		?>
	</span>
</div>
