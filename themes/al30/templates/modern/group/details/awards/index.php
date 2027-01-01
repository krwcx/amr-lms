<?php
/**
 * View: Group Details - Awards.
 *
 * @since 4.22.0
 * @version 4.22.0
 *
 * @var Group    $group Group model.
 * @var Template $this  Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Group;

if ( ! $group->get_award_certificate() ) {
	return;
}
?>
<div class="al-details__section al-details__section--awards">
	<span
		aria-level="3"
		class="al-details__heading"
		role="heading"
	>
		<?php esc_html_e( 'Completion Awards', 'amrlms' ); ?>
	</span>

	<?php $this->template( 'modern/group/details/awards/certificate' ); ?>
</div>
