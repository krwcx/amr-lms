<?php
/**
 * View: Values Dashboard Widget Item.
 *
 * @since 4.9.0
 * @version 4.9.0
 *
 * @var Template $this Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
?>
<div class="al-dashboard-widget-values__item">
	<?php $this->template( 'dashboard/widgets/values/label' ); ?>

	<div class="al-dashboard-widget-values__content">
		<?php $this->template( 'dashboard/widgets/values/value' ); ?>

		<?php $this->template( 'dashboard/widgets/values/sub-label' ); ?>
	</div>
</div>
