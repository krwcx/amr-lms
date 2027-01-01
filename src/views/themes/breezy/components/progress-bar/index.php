<?php
/**
 * View: Progress Bar.
 *
 * @since 4.6.0
 * @version 4.6.0
 *
 * @var int      $value  Progress bar value.
 * @var string   $label  Progress bar label.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

/** NOTICE: This code is currently under development and may not be stable.
 *  Its functionality, behavior, and interfaces may change at any time without notice.
 *  Please refrain from using it in production or other critical systems.
 *  By using this code, you assume all risks and liabilities associated with its use.
 *  Thank you for your understanding and cooperation.
 **/

use AmrLms\Core\Template\Template;
?>
<div
	class="al-progress-bar"
	role="progressbar"
	aria-valuemin="0"
	aria-valuemax="100"
	aria-valuenow="<?php echo esc_attr( (string) $value ); ?>"
>
	<?php $this->template( 'components/progress-bar/heading' ); ?>

	<?php $this->template( 'components/progress-bar/bar' ); ?>

	<div class="al-progress-bar__stats">
		<div class="al-progress-bar__label">
			<?php
			echo sprintf(
				// translators: placeholder: Progress percentage.
				esc_html_x( '%1$s Completed', 'placeholder: Progress percentage', 'amrlms' ),
				esc_html( $value . '%' )
			);
			?>
		</div>

		<?php if ( ! empty( $label ) ) : ?>
			<div class="al-progress-bar__label al-progress-bar__label--secondary">
				<?php echo esc_html( $label ); ?>
			</div>
		<?php endif; ?>
	</div>
</div>
