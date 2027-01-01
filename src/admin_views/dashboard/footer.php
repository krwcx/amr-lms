<?php
/**
 * View: Dashboard Footer.
 *
 * @since 4.9.0
 * @version 4.17.0
 *
 * @var bool     $propanel_is_active Whether ProPanel is installed and active.
 * @var Template $this               Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

if ( $propanel_is_active ) {
	return;
}
?>
<div class="al-dashboard__footer">
	
		<?php esc_html_e( 'We will come here later.', 'amrlms' ); ?>
	
</div>
