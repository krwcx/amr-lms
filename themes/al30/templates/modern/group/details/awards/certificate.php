<?php
/**
 * View: Group Details Awards - Certificate.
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
<div class="al-details__item">
	<div class="al-details__icon-wrapper">
		<?php
		$this->template(
			'components/icons/certificate',
			[
				'classes' => [ 'al-details__icon' ],
			]
		);
		?>
	</div>

	<span class="al-details__label al-details__label--certificate">
		<b><?php echo esc_html( amrlms_get_custom_label( 'certificate' ) ); ?></b>
	</span>
</div>
