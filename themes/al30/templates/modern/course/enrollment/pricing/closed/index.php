<?php
/**
 * View: Course Pricing Closed.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Product  $product Product model.
 * @var Template $this    Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Product;

if ( ! empty( $product->get_pricing_settings()['price'] ) ) {
	$this->template( 'modern/course/enrollment/pricing/closed/with-price' );
} else {
	$this->template( 'modern/course/enrollment/pricing/closed/restricted' );
}
