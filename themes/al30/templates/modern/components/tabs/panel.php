<?php
/**
 * View: Tab Panel.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Tabs\Tab $tab Tab.
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Tabs;
use AmrLms\Core\Template\Template;
?>
<div
	aria-labelledby="al-tab-<?php echo esc_attr( $tab->get_id() ); ?>"
	<?php if ( ! $tab->is_first() ) : ?>
		aria-hidden="true"
	<?php endif; ?>
	class="al-tab-bar__panel"
	id="al-tab-panel-<?php echo esc_attr( $tab->get_id() ); ?>"
	role="tabpanel"
>
	<?php
	if ( empty( $tab->get_template() ) ) {
		echo $tab->get_content(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		$this->template( $tab->get_template() );
	}
	?>
</div>
