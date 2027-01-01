<?php
/**
 * View: Dashboard Section Header.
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

if (
	empty( $section->get_title() )
	&& empty( $section->get_hint() )
) {
	return;
}
?>
<div class="al-dashboard-section__header">
	<?php $this->template( 'dashboard/section/header/title' ); ?>

	<?php $this->template( 'dashboard/section/header/hint' ); ?>
</div>
