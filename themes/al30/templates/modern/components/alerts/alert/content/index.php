<?php
/**
 * View: Alert Content.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Template $this  Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<div class="al-alert__content">
	<?php $this->template( 'modern/components/alerts/alert/content/message' ); ?>

	<?php $this->template( 'modern/components/alerts/alert/content/action' ); ?>
</div>
