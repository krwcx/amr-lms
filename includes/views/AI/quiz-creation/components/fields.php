<?php
/**
 * Quiz creation AI fields component.
 *
 * @since 4.8.0
 *
 * @package AmrLms\Modules\AI\Quiz_Creation
 *
 * @var array<string, array{
 *     ?label: string,
 *     ?required: string|bool,
 *     ?type: string,
 *     ?help_text: string
 * }> $form_fields AmrLms answer types in key label pair.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\Modules\AI\Quiz_Creation;
?>

<input type="hidden" name="action" value="<?php echo esc_attr( Quiz_Creation::$slug ); ?>">

<?php wp_nonce_field( Quiz_Creation::$slug ); ?>

<?php if ( isset( $form_fields ) && is_array( $form_fields ) ) : ?>
	<?php foreach ( $form_fields as $al_fieal_id => $al_field ) : ?>
		<div class="al-w-full al-mb-4">
			<label
				for="<?php echo esc_attr( $al_fieal_id ); ?>"
				class="al-block al-text-gray-700 al-text-sm al-font-bold al-mb-2"
			>
				<?php echo esc_html( $al_field['label'] ); ?>

				<?php if ( isset( $al_field['required'] ) && $al_field['required'] ) : ?>
					<sup>*</sup>
				<?php endif; ?>
			</label>

			<?php
			$al_fieal_instance = AmrLms_Settings_Fields::get_fieal_instance( $al_field['type'] );

			if ( $al_fieal_instance instanceof AmrLms_Settings_Fields ) {
				$al_fieal_instance->create_section_field( $al_field );
			}
			?>

			<?php if ( ! empty( $al_field['help_text'] ) ) : ?>
				<p class="al-w-full al-italic">
					<?php echo esc_html( $al_field['help_text'] ); ?>
				</p>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
<?php endif; ?>

<div class="al-w-full al-mb-4 al-italic">
	<span><strong><sup>*</sup></strong> : <?php esc_html_e( 'Required', 'amrlms' ); ?></span>
</div>
