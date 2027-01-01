<?php
/**
 * View: Value Dashboard Widget.
 *
 * @since 4.9.0
 * @version 4.9.0
 *
 * @var Value    $widget Widget.
 * @var Template $this   Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Dashboards\Widgets\Types\Value;
use AmrLms\Core\Template\Template;
?>
<div class="al-dashboard-widget al-dashboard-widget-value">
	<?php $this->template( 'dashboard/widgets/value/label' ); ?>

	<div class="al-dashboard-widget-value__content">
		<?php $this->template( 'dashboard/widgets/value/value' ); ?>

		<?php $this->template( 'dashboard/widgets/value/sub-label' ); ?>
	</div>
</div>
