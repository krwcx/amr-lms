<?php
/**
 * View: Progress Bar Label - Complete.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Progress_Bar $progress_bar   Progress Bar.
 * @var string       $label_complete Complete label.
 * @var Template     $this           Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Progression\Bar as Progress_Bar;
use AmrLms\Core\Template\Template;

if ( empty( $label_complete ) ) {
	$label_complete = sprintf(
		// translators: placeholder: post type label.
		__( '%s Complete', 'amrlms' ),
		$progress_bar->get_label()
	);
}

?>

<div class="al-progress-bar__label al-progress-bar__label--complete">
	<?php
	$this->template(
		'components/icons/check-circle',
		[
			'classes' => [
				'al-progress-bar__label-icon',
				'al-progress-bar__label-icon--complete',
			],
		]
	);
	?>

	<?php echo esc_html( $label_complete ); ?>
</div>
