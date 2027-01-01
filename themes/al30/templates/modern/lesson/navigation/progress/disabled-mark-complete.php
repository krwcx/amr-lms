<?php
/**
 * View: Lesson Navigation Progress area - Disabled Mark Complete.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

$classes = [
	'amrlms_mark_complete_button',
	'al-navigation__progress-mark-complete-button',
	'al-navigation__progress-mark-complete-button--lesson',
	'al--ignore-inline-css',
];
?>
<button class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" disabled>
	<?php
	$this->template(
		'components/icons/check-2',
		[
			'is_aria_hidden' => true,
			'classes'        => [
				'al-navigation__icon',
				'al-navigation__icon--disabled',
			],
		]
	);
	?>

	<?php echo esc_html( AmrLms_Custom_Label::get_label( 'button_mark_complete' ) ); ?>
</button>
