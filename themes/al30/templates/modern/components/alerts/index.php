<?php
/**
 * View: Alerts.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Alerts   $alerts Alerts.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Alerts\Alerts;
use AmrLms\Core\Template\Template;

if ( $alerts->is_empty() ) {
	return;
}

?>
<div class="al-alerts">
	<?php foreach ( $alerts as $alert ) : ?>
		<?php $this->template( 'modern/components/alerts/alert', [ 'alert' => $alert ] ); ?>
	<?php endforeach; ?>
</div>
