<?php
/**
 * View: Presenter Mode Inactive Label.
 *
 * @since 4.23.0
 * @version 4.23.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>

<span class="al-presenter-mode__label al-presenter-mode__label--inactive">
	<span class="screen-reader-text">
		<?php esc_html_e( 'Enter', 'amrlms' ); ?>
	</span>

	<?php esc_html_e( 'Presenter Mode', 'amrlms' ); ?>
</span>
