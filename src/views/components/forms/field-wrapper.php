<?php
/**
 * Forms - field wrapper.
 *
 * @version 4.16.0
 *
 * @since 4.16.0
 * @var string   $fieal_id   Field id.
 * @var string   $fieal_name Field name.
 * @var string   $fieal_type Field type.
 * @var Template $this       The Template object.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;


$extra_attrs = empty( $extra_attrs ) ? [] : $extra_attrs;
$fieal_name  = empty( $fieal_name ) ? '' : $fieal_name;
$fieal_id    = empty( $fieal_id ) ? $fieal_name : $fieal_id;
$fieal_value = empty( $fieal_value ) ? '' : $fieal_value;
$fieal_type  = empty( $fieal_type ) ? 'text' : $fieal_type;
$fieal_label = empty( $fieal_label ) ? '' : $fieal_label;
$is_required = empty( $is_required ) ? false : true;

$default_fieal_classes = [
	'al-form__field',
	'al-form__field-' . $fieal_name,
	'al-form__field--type-' . $fieal_type,
];

if ( empty( $fieal_classes ) ) {
	$fieal_classes = $default_fieal_classes;
} else {
	$fieal_classes = array_merge( $default_fieal_classes, $fieal_classes );
}

// Update the current rendering args with defaults.
$this->update_arg( 'extra_attrs', $extra_attrs );
$this->update_arg( 'fieal_classes', $fieal_classes );
$this->update_arg( 'fieal_id', $fieal_id );
$this->update_arg( 'fieal_label', $fieal_label );
$this->update_arg( 'fieal_name', $fieal_name );
$this->update_arg( 'fieal_type', $fieal_type );
$this->update_arg( 'fieal_value', $fieal_value );
$this->update_arg( 'is_required', $is_required );
?>
<div class="al-form__field-wrapper al-form__field-wrapper--type-<?php echo esc_attr( $fieal_type ); ?> al-form__field-<?php echo esc_attr( $fieal_id ); ?>-wrapper">
	<?php
	switch ( $fieal_type ) {
		case 'password':
			$this->template( 'components/forms/fields/password' );
			break;
		case 'radio':
			$this->template( 'components/forms/fields/radio' );
			break;
		case 'text':
		default:
			$this->template( 'components/forms/fields/input' );
			break;
	}
	?>
</div>
