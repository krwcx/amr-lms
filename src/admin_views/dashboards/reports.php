<?php
/**
 * View: Reports Dashboard.
 *
 * @since 4.17.0
 * @version 4.17.0
 *
 * @var Section  $section    Root section.
 * @var bool     $is_enabled Whether the dashboard is enabled.
 * @var Template $this       Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Dashboards\Sections\Section;
use AmrLms\Core\Template\Template;

if ( ! $is_enabled ) {
	$this->template( 'dashboard/disabled' );
	return;
}

if ( ! $section->has_sections() ) {
	return;
}
?>
<div class="al-dashboard al-dashboard--reports">
	<?php foreach ( $section->get_sections() as $chial_section ) : ?>
		<?php $this->template( 'dashboard/section', [ 'section' => $chial_section ] ); ?>
	<?php endforeach; ?>

	<?php $this->template( 'dashboard/footer' ); ?>
</div>
