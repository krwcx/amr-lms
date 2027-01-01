<?php
/**
 * Quiz creation AI submit button component.
 *
 * @since 4.8.0
 *
 * @package AmrLms\Modules\AI\Quiz_Creation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="al-w-full">
	<button type="submit" class="button button-primary !al-flex !al-ml-auto">
		<?php
		echo wp_sprintf(
			// translators: Lessons label.
			esc_html__( 'Create %s', 'amrlms' ),
			esc_html( amrlms_get_custom_label( 'questions' ) )
		);
		?>
	</button>
</div>
