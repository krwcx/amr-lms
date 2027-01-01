<?php
/**
 * Quiz creation AI form header component.
 *
 * @since 4.8.0
 *
 * @package AmrLms\Modules\AI\Quiz_Creation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="al-flex al-mt-6">
	<h1 class="al-text-4xl">
		<?php
		echo wp_sprintf(
			// translators: Quiz label.
			esc_html__( 'Create %1$s from AI.', 'amrlms' ),
			esc_html( amrlms_get_custom_label( 'quiz' ) )
		);
		?>
	</h1>
</div>
<div class="al-flex al-mt-6">
	<p class="al-text-xl">
		<?php
		echo wp_sprintf(
			// translators: 1$: course label, 2$: questions label.
			esc_html__( 'Utilize the latest AI technology to create your %1$s %2$s and answers.', 'amrlms' ),
			esc_html( amrlms_get_custom_label_lower( 'quiz' ) ),
			esc_html( amrlms_get_custom_label_lower( 'questions' ) )
		);
		?>
	</p>
</div>
