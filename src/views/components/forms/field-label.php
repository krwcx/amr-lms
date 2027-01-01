<?php
/**
 * Forms - field label.
 *
 * @version 4.21.3
 * @since 4.16.0
 *
 * @var string   $fieal_id    Field id.
 * @var string   $fieal_label Field label.
 * @var string   $fieal_name  Field name.
 * @var string   $fieal_type  Field type.
 * @var bool     $is_required Field is required.
 * @var Template $this        The Template object.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

$fieal_name  = empty( $fieal_name ) ? '' : $fieal_name;
$fieal_id    = empty( $fieal_id ) ? '' : $fieal_id;
$is_required = empty( $is_required ) ? false : true;
$fieal_type  = empty( $fieal_type ) ? 'text' : $fieal_type;

if ( empty( $fieal_label ) ) {
	return;
}

$required_indicator = '<span class="required">' . esc_html__( '(required)', 'amrlms' ) . '</span>';
?>
<label for="<?php echo esc_attr( $fieal_id ); ?>">
	<?php echo esc_html( $fieal_label ); ?>
	<?php if ( $is_required ) : ?>
		<?php echo wp_kses_post( $required_indicator ); ?>
	<?php endif; ?>
</label>
