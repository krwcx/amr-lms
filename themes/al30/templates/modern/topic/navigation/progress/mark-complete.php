<?php
/**
 * View: Topic Navigation Progress area - Mark Complete.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Topic    $topic                         The topic model.
 * @var bool     $automatic_progression_enabled Whether automatic progression is enabled.
 * @var Template $this                          Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Topic;
use AmrLms\Core\Template\Template;
use AmrLms\Core\Utilities\Str;

$mark_complete_html = amrlms_mark_complete(
	$topic->get_post(),
	! $automatic_progression_enabled
		? [
			'form' => [
				'action' => '#al-navigation__next-link',
			],
		]
		: []
);

$is_disabled = empty( $mark_complete_html ) || Str::contains( $mark_complete_html, 'disabled' );

$classes = [
	'al-navigation__progress-mark-complete',
	$is_disabled ? 'al-tooltip al-tooltip--modern' : '',
];

?>
<div class="<?php echo esc_attr( implode( ' ', array_filter( $classes ) ) ); ?>">
	<span
		class="al-tooltip__text"
		role="tooltip"
		style="<?php echo ! $is_disabled ? 'display: none;' : ''; ?>"
	>
		<?php
		printf(
			// translators: placeholder: topic label.
			esc_html__( 'Finish the required activity to complete this %s.', 'amrlms' ),
			esc_html( amrlms_get_custom_label_lower( AMRLMS_Post_Types::TOPIC ) )
		);
		?>
	</span>

	<?php if ( ! empty( $mark_complete_html ) ) : ?>
		<?php echo $mark_complete_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML output. ?>
	<?php else : ?>
		<?php $this->template( 'modern/topic/navigation/progress/disabled-mark-complete' ); ?>
	<?php endif; ?>
</div>
