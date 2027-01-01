<?php
/**
 * View: Value Comparison Dashboard Widget Previous Value.
 *
 * @since 4.9.0
 * @version 4.9.0
 *
 * @var Value_Comparison $widget Widget.
 * @var Template         $this   Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Dashboards\Widgets\Types\Value_Comparison;
use AmrLms\Core\Template\Template;

if ( $widget->get_previous_value() <= 0 ) {
	return;
}
?>
<span class="al-dashboard-widget-value-comparison__prev-value">
	<?php
	printf(
		// translators: %d is the previous number.
		esc_html_x( 'from %d', 'It is a comparison against a current number and a previous one.', 'amrlms' ),
		esc_attr( (string) $widget->get_previous_value() )
	);
	?>
</span>
