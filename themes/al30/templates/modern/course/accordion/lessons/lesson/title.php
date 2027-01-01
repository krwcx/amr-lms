<?php
/**
 * View: Course Accordion Lesson - Title.
 *
 * @since 4.21.0
 * @version 4.21.3
 *
 * @var bool   $has_access Whether the user has access to the course or not.
 * @var Lesson $lesson Lesson model object.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Lesson;

?>
<div
	class="al-accordion__item-title-wrapper al-tooltip al-tooltip--modern"
>
	<a
		<?php if ( ! $has_access && ! $lesson->is_sample() ) : ?>
			aria-describedby="al-accordion__tooltip--lesson-<?php echo esc_attr( (string) $lesson->get_id() ); ?>"
		<?php endif; ?>
		class="al-accordion__item-title al-accordion__item-title--lesson"
		href="<?php echo esc_url( $lesson->get_permalink() ); ?>"
	>
		<?php echo wp_kses_post( $lesson->get_title() ); ?>
	</a>

	<?php if ( ! $has_access && ! $lesson->is_sample() ) : ?>
		<div
			class="al-tooltip__text"
			id="al-accordion__tooltip--lesson-<?php echo esc_attr( (string) $lesson->get_id() ); ?>"
			role="tooltip"
		>
			<?php esc_html_e( "You don't currently have access to this content", 'amrlms' ); ?>
		</div>
	<?php endif; ?>
</div>
