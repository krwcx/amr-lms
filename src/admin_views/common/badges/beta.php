<?php
/**
 * View: Beta badge
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<div class="al-settings__badge al-settings__badge--beta">
	<?php Template::show_template( 'components/icons/sparkle' ); ?>
	<span class="al-settings__badge-label al-settings__badge-label--beta">
		<?php esc_html_e( 'Beta', 'amrlms' ); ?>
	</span>
</div>
