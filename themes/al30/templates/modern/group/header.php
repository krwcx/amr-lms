<?php
/**
 * View: Group Header.
 *
 * @since 4.22.0
 * @version 4.24.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<div class="al-layout__header">
	<?php $this->template( 'modern/components/alerts' ); ?>

	<?php
	$this->template(
		'modern/components/progress-bar',
		[
			'label_steps' => amrlms_get_custom_label( 'courses' ),
		]
	);
	?>
</div>
