<?php
/**
 * View: Lesson Navigation Previous.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Step     $progression The progression object.
 * @var Template $this        Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Progression\Step;
use AmrLms\Core\Template\Template;

?>
<div class="al-navigation__previous">
	<a
		class="al-navigation__previous-link"
		href="<?php echo esc_url( $progression->get_previous_url() ); ?>"
	>

		<?php
		$this->template(
			'components/icons/caret-' . esc_attr( is_rtl() ? 'right' : 'left' ),
			[ 'is_aria_hidden' => true ]
		);
		?>

		<span class="al-navigation__label al-navigation__label--previous al-navigation__label--short">
			<?php echo esc_html( $progression->get_previous_short_label() ); ?>
		</span>

		<span class="al-navigation__label al-navigation__label--previous al-navigation__label--long">
			<?php echo esc_html( $progression->get_previous_label() ); ?>
		</span>

	</a>
</div>
