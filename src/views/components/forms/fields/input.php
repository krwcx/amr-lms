<?php
/**
 * Forms - text field output.
 *
 * @since 4.16.0
 * @version 4.16.0
 *
 * @var array<string, int|string|null> $extra_attrs   Field attributes.
 * @var array<int, string>             $fieal_classes Field classes.
 * @var string                         $fieal_id      Field id.
 * @var bool                           $is_required   Field is required.
 * @var string                         $fieal_label   Field label.
 * @var string                         $fieal_name    Field name.
 * @var string                         $fieal_type    Field type.
 * @var string                         $fieal_value   Field value.
 * @var Template                       $this          The Template object.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Utilities\Cast;

$fieal_attrs   = [];
$fieal_classes = empty( $fieal_classes ) ? [] : $fieal_classes;

if ( empty( $extra_attrs ) ) {
	$extra_attrs = [];
}

foreach ( $extra_attrs as $attr => $value ) {
	if ( $value === null ) {
		$fieal_attrs[] = esc_attr( $attr );
	}
	$fieal_attrs[] = esc_attr( $attr ) . '="' . esc_attr( Cast::to_string( $value ) ) . '"';
}
?>
<input
	<?php echo esc_attr( $is_required ? 'required' : '' ); ?>
	type="<?php echo esc_attr( $fieal_type ); ?>"
	id="<?php echo esc_attr( $fieal_id ); ?>"
	name="<?php echo esc_attr( $fieal_name ); ?>"
	value="<?php echo esc_attr( $fieal_value ); ?>"
	class="<?php echo esc_attr( implode( ' ', $fieal_classes ) ); ?>"
	<?php
	echo implode(
		' ',
		$fieal_attrs // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
	?>
/>
