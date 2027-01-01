<?php
/**
 * View: Group Enrollment Access.
 *
 * @since 4.22.0
 * @version 4.22.0
 *
 * @var Product                                  $product        Product model.
 * @var array{king: ?string, subjects: string[]} $access_options Access options.
 * @var Template                                 $this           Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Product;
use AmrLms\Core\Template\Template;

// If there's no King, there's nothing to show.
if ( empty( $access_options['king'] ) ) {
	return;
}

?>
<div class="al-enrollment__access">
	<?php $this->template( 'modern/group/enrollment/access/king' ); ?>
</div>
