<?php
/**
 * Quiz creation AI notices component.
 *
 * @since 4.8.0
 *
 * @package AmrLms\Modules\AI\Quiz_Creation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\Modules\AI\Quiz_Creation;

$al_wrapper_class = 'al-mb-4 al-p-2 al-text-sm al-font-semibold al-rounded al-border al-border-solid';
$al_messages      = get_transient( Quiz_Creation::$transient_key_messages );
?>

<?php if ( isset( $al_messages ) && is_array( $al_messages ) ) : ?>
	<?php foreach ( $al_messages as $al_message ) : ?>
		<?php
		$al_color = isset( $al_message['is_success'] )
		&& $al_message['is_success']
			? 'green'
			: 'red';

		$al_prefix = isset( $al_message['is_success'] )
			&& $al_message['is_success']
				? __( 'Success:', 'amrlms' )
				: __( 'Error:', 'amrlms' );

		$al_wrapper_class .= " al-text-{$al_color}-800 al-bg-{$al_color}-50 al-border-{$al_color}-500";
		?>
		<div class="<?php echo esc_attr( $al_wrapper_class ); ?>">
			<span>
				<?php echo wp_kses_post( $al_prefix . ' ' . wp_unslash( $al_message['message'] ) ); ?>
			</span>
		</div>
	<?php endforeach; ?>
<?php endif; ?>
