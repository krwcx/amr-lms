<?php
/**
 * Quiz creation AI form view file.
 *
 * @since 4.8.0
 *
 * @package AmrLms\Modules\AI\Quiz_Creation
 *
 * @var string                              $api_key         ChatGPT API key.
 * @var array<string, string>               $question_types  AmrLms answer types in key label pair.
 * @var array<string, array<string, mixed>> $form_fields     Quiz Creation AI form fields.
 * @var string                              $ai_settings_url AmrLms AI settings page URL.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="al-container al-mx-auto">
	<div class="al-flex al-flex-wrap al-flex-col al-items-center">
		<?php
		amrlms_LMS::get_view(
			'AI/quiz-creation/components/header',
			[],
			true
		);
		?>
		<div class="al-flex al-mt-10 al-w-1/2 al-justify-center">
			<?php if ( empty( $api_key ) ) : ?>
				<?php
				$al_error = wp_sprintf(
					// translators: HTML tags.
								esc_html__( '%1$sClick here%2$s to configure your AI provider API key.', 'amrlms' ),
					'<a class="al-underline al-text-[#2271b1]" href="' . esc_url( $ai_settings_url ) . '">',
					'</a>'
				);

				amrlms_LMS::get_view(
					'AI/quiz-creation/components/error',
					[
						'al_error' => $al_error,
					],
					true
				);
				?>
			<?php else : ?>
				<div class="al-w-full">
					<?php
					amrlms_LMS::get_view(
						'AI/quiz-creation/components/form',
						[
							'form_fields' => $form_fields,
						],
						true
					);
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
