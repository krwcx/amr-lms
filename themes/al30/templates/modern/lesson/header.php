<?php
/**
 * View: Lesson Header.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<div class="al-layout__header">
	<?php $this->template( 'modern/components/alerts' ); ?>

	<?php $this->template( 'modern/components/breadcrumbs' ); ?>

	<?php $this->template( 'modern/components/progress-bar' ); ?>
</div>
