<?php
/**
 * View: Value Comparison Dashboard Widget Label.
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
<span class="al-dashboard-widget-value-comparison__label">
	<?php echo esc_html( $widget->get_label() ); ?>
</span>
