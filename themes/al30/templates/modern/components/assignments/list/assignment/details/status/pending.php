<?php
/**
 * View: Assignment Status Pending badge.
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

<div class="al-assignments__list-item-status al-assignments__list-item-status--pending">
	<?php
	$this->template(
		'components/icons/clock',
		[
			'classes' => [
				'al-assignments__list-item-status-icon',
				'al-assignments__list-item-status-icon--pending',
			],
		]
	);
	?>

	<?php echo esc_html_x( 'Pending', 'Assignment status pending label', 'amrlms' ); ?>
</div>
