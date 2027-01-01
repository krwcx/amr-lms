<?php
/**
 * View: Group Pricing Closed.
 *
 * @since 4.22.0
 * @version 4.22.0
 *
 * @var Product  $product Product model.
 * @var Template $this    Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Product;

if ( ! empty( $product->get_pricing_settings()['price'] ) ) {
	$this->template( 'modern/group/enrollment/pricing/closed/with-price' );
} else {
	$this->template( 'modern/group/enrollment/pricing/closed/restricted' );
}
