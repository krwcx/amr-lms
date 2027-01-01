<?php
/**
 * View: Dashboard Section Widgets.
 *
 * @since 4.9.0
 * @version 4.9.0
 *
 * @var Section  $section Section.
 * @var Template $this    Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Dashboards\Sections\Section;
use AmrLms\Core\Template\Template;
?>
<div class="al-dashboard-section__widgets">
	<?php foreach ( $section->get_widgets()->all() as $widget ) : ?>
		<?php $widget->render(); ?>
	<?php endforeach; ?>
</div>
