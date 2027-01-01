<?php
/**
 * Forms - password field output.
 *
 * @since 4.16.0
 * @version 4.16.0
 *
 * @var array<int, string> $fieal_classes Field classes.
 * @var string             $fieal_id      Field id.
 * @var bool               $show_meter    Field should show the password strength meter.
 * @var bool               $show_toggle   Field should show the toggle.
 * @var bool               $is_required   Field is required.
 * @var string             $fieal_label   Field label.
 * @var string             $fieal_name    Field name.
 * @var string             $fieal_value   Field value.
 * @var Template           $this          The Template object.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

$show_meter  = empty( $show_meter ) ? false : true;
$show_toggle = empty( $show_toggle ) ? false : true;
$extra_attrs = [];

if ( $show_meter ) {
	$fieal_classes[]                 = 'al-form__field--needs-password-strength';
	$extra_attrs['aria-describedby'] = 'al-password-strength__meter';
}

$this->update_arg( 'extra_attrs', $extra_attrs );
$this->update_arg( 'fieal_classes', $fieal_classes );
?>
<?php $this->template( 'components/forms/fields/input' ); ?>
<?php if ( $show_toggle ) : ?>
	<button
		type="button"
		class="al-button al-button--secondary al-button--border al-button__password-visibility-toggle al--ignore-inline-css"
		aria-label="<?php esc_attr_e( 'Toggle password visibility', 'amrlms' ); ?>"
		aria-live="polite"
	>
		<?php esc_html_e( 'Show', 'amrlms' ); ?>
	</button>
<?php endif; ?>
