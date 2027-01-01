<?php
/**
 * View: Lesson Navigation Progress area - Mark Complete timer area.
 *
 * This template is called from a filter.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var string   $timer_html The current timer HTML.
 * @var Template $this       Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<div class="al-navigation__progress-timer">
	<?php
	$this->template(
		'components/icons/clock',
		[
			'is_aria_hidden' => true,
			'classes'        => [
				'al-navigation__icon',
				'al-navigation__icon--progress-timer',
			],
		]
	);
	?>
	<span
		class="al-navigation__progress-timer-label"
		data-timer-complete-label="<?php esc_attr_e( 'All done!', 'amrlms' ); ?>"
	>
		<?php esc_html_e( 'You can continue in', 'amrlms' ); ?>
	</span>

	<?php echo $timer_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML output. ?>
</div>
