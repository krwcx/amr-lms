<?php
/**
 * View: Lesson Accordion Topic Quiz - Title.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var bool     $has_access Whether the user has access to the lesson or not.
 * @var Quiz     $quiz       Quiz model object.
 * @var Template $this       Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Quiz;
use AmrLms\Core\Template\Template;
?>
<div
	class="al-accordion__item-title-wrapper al-tooltip al-tooltip--modern"
>
	<a
		<?php if ( ! $has_access && ! $quiz->is_sample() ) : ?>
			aria-describedby="al-accordion__tooltip--topic-quiz-<?php echo esc_attr( (string) $quiz->get_id() ); ?>"
		<?php endif; ?>
		class="al-accordion__item-title al-accordion__item-title--topic-quiz"
		href="<?php echo esc_url( $quiz->get_permalink() ); ?>"
	>
		<?php echo wp_kses_post( $quiz->get_title() ); ?>
	</a>

	<?php if ( ! $has_access && ! $quiz->is_sample() ) : ?>
		<div
			class="al-tooltip__text"
			id="al-accordion__tooltip--topic-quiz-<?php echo esc_attr( (string) $quiz->get_id() ); ?>"
			role="tooltip"
		>
			<?php esc_html_e( "You don't currently have access to this content", 'amrlms' ); ?>
		</div>
	<?php endif; ?>
</div>
