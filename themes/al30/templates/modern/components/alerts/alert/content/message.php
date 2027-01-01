<?php
/**
 * View: Alert Message.
 *
 * @since 4.24.0
 * @version 5.3.0
 *
 * @var Alert    $alert Alert object.
 * @var Template $this  Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Alerts\Alert;
use AmrLms\Core\Template\Template;
use AmrLms\Core\Utilities\Cast;

if ( empty( $alert->get_message() ) ) {
	return;
}

?>
<span class="al-alert__message">
	<?php echo wp_kses_post( Cast::to_string( $alert->get_message() ) ); ?>
</span>
