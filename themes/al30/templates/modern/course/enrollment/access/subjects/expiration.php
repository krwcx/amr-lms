<?php
/**
 * View: Course Enrollment Access Subject - Expiration.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Product $product Product model.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;
use AmrLms\Core\Utilities\Cast;

$expiration_in_days = Cast::to_int( $product->get_setting( 'expire_access_days' ) );

?>
<div class="al-enrollment__subject al-enrollment__subject--expiration">
	<?php
	printf(
		// translators: placeholder: %d = Number of days.
		esc_html_x( '%d-Day Access', 'When a course has expiration', 'amrlms' ),
		esc_html( (string) $expiration_in_days )
	);
	?>
</div>
