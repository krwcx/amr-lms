<?php
/**
 * View: Value Comparison Dashboard Widget Value.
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
?>
<span class="al-dashboard-widget-value-comparison__value">
	<?php echo esc_html( (string) $widget->get_value() ); ?>
</span>
