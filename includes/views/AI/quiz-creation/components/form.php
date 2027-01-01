<?php
/**
 * Quiz creation AI form component.
 *
 * @since 4.8.0
 *
 * @package AmrLms\Modules\AI\Quiz_Creation
 *
 * @var array<string, array<string, mixed>> $form_fields AmrLms answer types in key label pair.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<form
	class="al-bg-white al-shadow-lg al-rounded-md al-p-8"
	method="post"
	id="quiz-creation-ai"
	name="quiz_creation_ai"
	action="<?php echo esc_attr( admin_url( 'admin-post.php' ) ); ?>"
>
	<?php
	amrlms_LMS::get_view(
		'AI/quiz-creation/components/notices',
		[],
		true
	);
	?>
	<?php
	amrlms_LMS::get_view(
		'AI/quiz-creation/components/fields',
		[
			'form_fields' => $form_fields,
		],
		true
	);
	?>
	<?php
	amrlms_LMS::get_view(
		'AI/quiz-creation/components/button',
		[],
		true
	);
	?>
</form>
