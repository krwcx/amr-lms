<?php
/**
 * View: Alert Icon.
 *
 * @since 4.6.0
 * @version 4.6.0
 *
 * @var string|null $icon Icon.
 * @var string      $type Alert type.
 * @var Template    $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

/** NOTICE: This code is currently under development and may not be stable.
 *  Its functionality, behavior, and interfaces may change at any time without notice.
 *  Please refrain from using it in production or other critical systems.
 *  By using this code, you assume all risks and liabilities associated with its use.
 *  Thank you for your understanding and cooperation.
 **/

use AmrLms\Core\Template\Template;

if ( ! $icon ) {
	return;
}
?>
<div class="al-alert__icon al-alert__icon--<?php echo esc_attr( $type ); ?>">
	<?php $this->template( 'components/icons/' . $icon, [ 'classes' => [ 'al-icon--xl' ] ] ); ?>
</div>
