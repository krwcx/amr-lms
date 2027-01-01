<?php
/**
 * View: Values Dashboard Widget Value.
 *
 * @since 4.9.0
 * @version 4.9.0
 *
 * @var Values_Item $item Item.
 * @var Template    $this Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Dashboards\Widgets\Types\DTO\Values_Item;
use AmrLms\Core\Template\Template;
?>
<span class="al-dashboard-widget-values__value">
	<?php echo esc_html( (string) $item->value ); ?>
</span>
