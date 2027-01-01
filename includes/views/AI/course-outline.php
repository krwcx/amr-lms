<?php
/**
 * Course outline form view file.
 *
 * @since 4.6.0
 *
 * @package AmrLms\Modules\AI\Course_Outline
 *
 * @var string $api_key
 */

use AmrLms\Core\Modules\AI\Course_Outline;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$al_wrapper_class = '';
if ( isset( $_GET['error'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$al_message        = urldecode( wp_kses_post( wp_unslash( $_GET['error'] ) ) );
	$al_wrapper_class .= ' al-text-red-800 al-bg-red-50 al-border-red-500';
} elseif ( isset( $_GET['success'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$al_message        = urldecode( wp_kses_post( wp_unslash( $_GET['success'] ) ) );
	$al_wrapper_class .= ' al-text-green-800 al-bg-green-50 al-border-green-500';
}

$al_settings_url = add_query_arg(
	[
		'section-advanced' => 'settings_ai_integrations',
	],
	menu_page_url( 'amrlms_lms_advanced', false )
);
?>

<div class="al-container al-mx-auto">
	<div class="al-flex al-flex-wrap al-flex-col al-items-center">
		<div class="al-flex al-mt-6">
			<h1 class="al-text-4xl">
				<?php
				echo wp_sprintf(
					// translators: Course label.
					esc_html__( 'Create %s Outline from AI.', 'amrlms' ),
					esc_html( amrlms_get_custom_label( 'course' ) )
				);
				?>
			</h1>
		</div>
		<div class="al-flex al-mt-6">
			<p class="al-text-xl">
				<?php
				echo wp_sprintf(
					// translators: Course label.
					esc_html__( 'You can take advantage of the latest breakthrough AI technology to create your %s outline.', 'amrlms' ),
					esc_html( amrlms_get_custom_label_lower( 'course' ) )
				);
				?>
			</p>
		</div>
		<div class="al-flex al-mt-10 al-w-1/2 al-justify-center">
			<?php if ( empty( $api_key ) ) : ?>
				<div class="notice notice-error">
					<p>
						<?php
						echo wp_sprintf(
							// translators: HTML tags.
							esc_html__( '%1$sClick here%2$s to configure your AI provider API key.', 'amrlms' ),
							'<a class="al-underline al-text-[#2271b1]" href="' . esc_url( $al_settings_url ) . '">',
							'</a>'
						);
						?>
					</p>
				</div>
			<?php else : ?>
				<div class="al-w-full">
					<form class="al-bg-white al-shadow-lg al-rounded-md al-p-8" method="post" action="<?php echo esc_attr( admin_url( 'admin-post.php' ) ); ?>">
						<?php if ( isset( $al_message ) ) : ?>
							<div class="al-mb-4 al-p-2 al-text-sm al-font-semibold al-rounded al-border al-border-solid <?php echo esc_attr( $al_wrapper_class ); ?>">
								<span>
									<?php echo wp_kses_post( wp_unslash( $al_message ) ); ?>
								</span>
							</div>
						<?php endif; ?>
						<input type="hidden" name="action" value="<?php echo esc_attr( Course_Outline::$slug ); ?>">
						<?php wp_nonce_field( Course_Outline::$slug ); ?>

						<div class="al-w-full al-mb-4">
							<label
								for="course_id"
								class="al-block al-text-gray-700 al-text-sm al-font-bold al-mb-1"
							>
								<?php
								echo wp_sprintf(
									// translators: Course label.
									esc_html__( '%s Title', 'amrlms' ),
									esc_html( amrlms_get_custom_label( 'course' ) )
								);
								?>
							</label>
							<select class="al-w-full al-block !al-max-w-full" type="text" name="course_id" id="course_id" required>

							</select>
							<p class="al-w-full al-italic">
								<?php
								echo wp_sprintf(
									// translators: Course label.
									esc_html__( 'You can select an existing %s or create a new one.', 'amrlms' ),
									esc_html( amrlms_get_custom_label_lower( 'course' ) )
								);
								?>
							</p>
						</div>

						<div class="al-w-full al-mb-4">
							<label
								for="lesson_count"
								class="al-block al-text-gray-700 al-text-sm al-font-bold al-mb-1"
							>
								<?php
								echo wp_sprintf(
									// translators: Lessons label.
									esc_html__( 'Number of %s', 'amrlms' ),
									esc_html( amrlms_get_custom_label( 'lessons' ) )
								);
								?>
							</label>
							<input class="al-w-full al-block !al-max-w-full" type="number" name="lesson_count" id="lesson_count" min="1" max="30" required>
							<p class="al-w-full al-italic">
								<?php
								echo wp_sprintf(
									// translators: Lessons label.
									esc_html__( 'Number of %s you want to generate the outline for.', 'amrlms' ),
									esc_html( amrlms_get_custom_label_lower( 'lessons' ) )
								);
								?>
							</p>
						</div>

						<div class="al-w-full al-mb-4">
							<label
								for="course_idea"
								class="al-block al-text-gray-700 al-text-sm al-font-bold al-mb-1"
							>
								<?php
								echo wp_sprintf(
									// translators: Course label.
									esc_html__( 'Describe Your %s', 'amrlms' ),
									esc_html( amrlms_get_custom_label( 'course' ) )
								);
								?>
							</label>
							<textarea class="al-w-full al-block !al-max-w-full al-py-1 al-px-1" name="course_idea" id="course_idea" required></textarea>
							<p class="al-w-full al-italic">
								<?php
								echo wp_sprintf(
									// translators: Course label.
									esc_html__( '%s idea in clear and brief description.', 'amrlms' ),
									esc_html( amrlms_get_custom_label( 'course' ) )
								);
								?>
							</p>
						</div>

						<div class="al-w-full">
							<button type="submit" class="button button-primary !al-flex !al-ml-auto">
								<?php
								echo wp_sprintf(
									// translators: Lessons label.
									esc_html__( 'Create %s', 'amrlms' ),
									esc_html( amrlms_get_custom_label( 'lessons' ) )
								);
								?>
							</button>
						</div>
					</form>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
