<?php
/**
 * View: Alert Icon.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Alert    $alert Alert object.
 * @var Template $this  Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Alerts\Alert;
use AmrLms\Core\Template\Template;

if ( ! $alert->get_icon() ) {
	return;
}

?>
<div class="al-alert__icon al-alert__icon--<?php echo esc_attr( $alert->get_type() ); ?>">
	<?php
	$this->template(
		'components/icons/' . $alert->get_icon(),
		[
			'classes'        => [ 'al-alert__icon-svg' ],
			'is_aria_hidden' => true,
		]
	);
	?>
</div>
