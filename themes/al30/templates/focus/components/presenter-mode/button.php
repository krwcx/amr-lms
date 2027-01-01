<?php
/**
 * View: Presenter Mode Button.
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

<button
	aria-expanded="true"
	aria-controls="al-focus-sidebar al-focus-header"
	class="al-presenter-mode__button"
>
	<?php
	$this->template(
		'components/icons/play',
		[
			'classes'        => [
				'al-presenter-mode__icon',
				'al-presenter-mode__icon--activate',
			],
			'is_aria_hidden' => true,
		]
	);
	?>

	<?php
	$this->template(
		'components/icons/stop',
		[
			'classes'        => [
				'al-presenter-mode__icon',
				'al-presenter-mode__icon--deactivate',
			],
			'is_aria_hidden' => true,
		]
	);
	?>

	<?php $this->template( 'focus/components/presenter-mode/label-inactive' ); ?>

	<?php $this->template( 'focus/components/presenter-mode/label-active' ); ?>
</button>
