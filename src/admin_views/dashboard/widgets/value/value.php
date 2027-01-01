<?php
/**
 * View: Value Dashboard Widget Value.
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
<span class="al-dashboard-widget-value__value">
	<?php echo esc_html( (string) $widget->get_value() ); ?>
</span>
