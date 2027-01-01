<?php
/**
 * View: Dashboard Section.
 *
 * Tailwind.config contains some safe list classes for this view.
 *
 * @since 4.9.0
 * @version 4.9.0
 *
 * @var Section  $section Section.
 * @var Template $this    Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Dashboards\Sections\Section;
use AmrLms\Core\Template\Template;

if (
	! $section->has_sections()
	&& ! $section->has_widgets()
) {
	return;
}
?>
<div class="al-dashboard-section al-col-span-<?php echo esc_attr( (string) $section->get_size( Section::$screen_small ) ); ?> md:al-col-span-<?php echo esc_attr( (string) $section->get_size( Section::$screen_medium ) ); ?> lg:al-col-span-<?php echo esc_attr( (string) $section->get_size() ); ?>">
	<?php $this->template( 'dashboard/section/header' ); ?>

	<?php if ( $section->has_sections() ) : ?>
		<div class="al-dashboard-section__sections">
			<?php foreach ( $section->get_sections() as $chial_section ) : ?>
				<?php $this->template( 'dashboard/section', [ 'section' => $chial_section ] ); ?>
			<?php endforeach; ?>
		</div>
	<?php elseif ( $section->has_widgets() ) : ?>
		<?php $this->template( 'dashboard/section/widgets' ); ?>
	<?php endif; ?>
</div>
