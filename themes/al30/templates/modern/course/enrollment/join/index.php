<?php
/**
 * View: Course Enrollment Join Section.
 *
 * @since 4.21.0
 * @version 4.21.3
 *
 * @var Product  $product Product model.
 * @var WP_User  $user    WP_User object.
 * @var Template $this    Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;
use AmrLms\Core\Template\Template;

// If a product has ended, we don't show the join button.
if ( $product->has_ended() ) {
	return;
}

// If a product is full, we don't show the join button.
if ( $product->get_seats_available() === 0 ) {
	return;
}

// If the user is already enrolled, we don't show the join button.
if ( $product->is_pre_ordered( $user ) ) {
	return;
}

$payment_buttons = function_exists( 'amrlms_get_course_purchase_button' )
	? amrlms_get_course_purchase_button( $product->get_id() )
	: '';

// If there are no payment buttons and the user is logged in, we don't need to show the join container.
if (
	empty( $payment_buttons )
	&& $user->exists()
) {
	return;
}

?>
<section class="al-enrollment__join">
	<?php
	$this->template(
		'modern/course/enrollment/join/button',
		[
			'payment_buttons' => $payment_buttons,
		]
	);
	?>

	<?php
	$this->template(
		'modern/course/enrollment/join/login-link',
		[
			'payment_buttons' => $payment_buttons,
		]
	);
	?>
</section>
