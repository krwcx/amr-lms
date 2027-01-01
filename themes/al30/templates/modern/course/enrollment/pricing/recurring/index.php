<?php
/**
 * View: Course Pricing Recurring.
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

if ( $product->has_trial() ) {
	$this->template( 'modern/course/enrollment/pricing/recurring/trial' );
} else {
	$this->template( 'modern/course/enrollment/pricing/recurring/no-trial' );
}
