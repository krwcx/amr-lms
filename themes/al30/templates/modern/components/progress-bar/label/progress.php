<?php
/**
 * View: Progress Bar Label - In Progress.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Progress_Bar $progress_bar   Progress Bar.
 * @var string       $label_progress Progress label.
 * @var Template     $this           Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Progression\Bar as Progress_Bar;
use AmrLms\Core\Template\Template;

if ( empty( $label_progress ) ) {
	$label_progress = sprintf(
		// translators: placeholder: post type label.
		__( '%s Progress', 'amrlms' ),
		$progress_bar->get_label()
	);
}

?>

<div class="al-progress-bar__label al-progress-bar__label--progress">
	<?php echo esc_html( $label_progress ); ?>
</div>
