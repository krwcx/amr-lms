<?php
/**
 * View: Course Enrollment.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Product  $product Product model.
 * @var WP_User  $user    WP_User object.
 * @var Template $this    Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;
use AmrLms\Core\Template\Template;

?>
<div class="al-enrollment">
	<?php if ( $product->is_pre_ordered( $user ) ) : ?>
		<?php $this->template( 'modern/course/enrollment/status' ); ?>
	<?php else : ?>
		<?php $this->template( 'modern/course/enrollment/pricing' ); ?>
	<?php endif; ?>

	<?php $this->template( 'modern/course/enrollment/access' ); ?>

	<?php $this->template( 'modern/course/enrollment/join' ); ?>
</div>
