<?php
/**
 * View: Course Accordion Topic - Title.
 *
 * @since 4.21.0
 * @version 4.21.3
 *
 * @var bool  $has_access Whether the user has access to the course or not.
 * @var Topic $topic Topic model object.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Topic;

?>
<div
	class="al-accordion__item-title-wrapper al-tooltip al-tooltip--modern"
>
	<a
		<?php if ( ! $has_access && ! $topic->is_sample() ) : ?>
			aria-describedby="al-accordion__tooltip--lesson-topic-<?php echo esc_attr( (string) $topic->get_id() ); ?>"
		<?php endif; ?>
		class="al-accordion__item-title al-accordion__item-title--lesson-topic"
		href="<?php echo esc_url( $topic->get_permalink() ); ?>"
	>
		<?php echo wp_kses_post( $topic->get_title() ); ?>
	</a>

	<?php if ( ! $has_access && ! $topic->is_sample() ) : ?>
		<div
			class="al-tooltip__text"
			id="al-accordion__tooltip--lesson-topic-<?php echo esc_attr( (string) $topic->get_id() ); ?>"
			role="tooltip"
		>
			<?php esc_html_e( "You don't currently have access to this content", 'amrlms' ); ?>
		</div>
	<?php endif; ?>
</div>
