<?php
/**
 * View: Dashboard Section Hint.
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

$hint = $section->get_hint();

if ( empty( $hint ) ) {
	return;
}
?>
<div class="al-dashboard-section__hint al-group">
	<div class="al-dashboard-section__hint-tooltip">
		<span class="al-dashboard-section__hint-tooltip__arrow"></span>

		<span class="al-dashboard-section__hint-tooltip__content">
			<?php echo wp_kses( $hint, Section::get_hint_supported_html_tags() ); ?>
		</span>
	</div>

	<span class="al-dashboard-section__hint-tooltip__sign"></span>
</div>
