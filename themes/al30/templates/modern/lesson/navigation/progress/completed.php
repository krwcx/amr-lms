<?php
/**
 * View: Lesson Navigation Progress area - Completed.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<div class="al-navigation__progress-completed">
	<div class="al-navigation__progress-completed-action">
		<?php
		$this->template(
			'components/icons/lesson-complete',
			[
				'is_aria_hidden' => true,
				'classes'        => [
					'al-navigation__icon',
					'al-navigation__icon--lesson-complete',
				],
			]
		);
		?>
		<span class="al-navigation__label al-navigation__label--completed">
			<?php
			printf(
				// translators: %s: Lesson label.
				esc_html__( '%s Marked Complete', 'amrlms' ),
				esc_html( AmrLms_Custom_Label::get_label( AMRLMS_Post_Types::LESSON ) )
			);
			?>
		</span>
	</div>
	<?php $this->template( 'modern/lesson/navigation/progress/mark-incomplete' ); ?>
</div>
