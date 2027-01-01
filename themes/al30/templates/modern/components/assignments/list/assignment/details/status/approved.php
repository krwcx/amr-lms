<?php
/**
 * View: Assignment Status Approved badge.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>

<div class="al-assignments__list-item-status al-assignments__list-item-status--approved">
	<?php
	$this->template(
		'components/icons/check-2',
		[
			'classes' => [
				'al-assignments__list-item-status-icon',
				'al-assignments__list-item-status-icon--approved',
			],
		]
	);
	?>

	<?php echo esc_html_x( 'Approved', 'Assignment status approved label', 'amrlms' ); ?>
</div>
