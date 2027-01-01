<?php
/**
 * View: Lesson Navigation Next.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Step     $progression The progression object.
 * @var Template $this        Current Instance of template engine rendering this template.
 * @var WP_User  $user        The user object.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Progression\Step;
use AmrLms\Core\Template\Template;

$is_disabled = empty( $progression->get_next_url() );

$container_classes = [
	'al-navigation__next',
	$is_disabled ? 'al-tooltip al-tooltip--modern' : '',
];

$link_classes = [
	'al-navigation__next-link',
	$progression->is_just_completed() ? 'al-navigation__next-link--just-completed' : '',
	$is_disabled ? 'al-navigation__next-link--disabled' : '',
	// If the user is not logged in, we use a special style for the next link.
	! $user->exists() ? 'al-navigation__next-link--no-user' : '',
];

?>
<div class="<?php echo esc_attr( implode( ' ', array_filter( $container_classes ) ) ); ?>">
	<a
		aria-disabled="<?php echo $is_disabled ? 'true' : 'false'; ?>"
		class="<?php echo esc_attr( implode( ' ', array_filter( $link_classes ) ) ); ?>"
		<?php if ( ! $is_disabled ) : ?>
			href="<?php echo esc_url( $progression->get_next_url() ); ?>"
		<?php endif; ?>
		id="al-navigation__next-link"
		role="link"
	>
		<?php if ( $is_disabled ) : ?>
			<span class="al-tooltip__text" role="tooltip">
				<?php echo esc_html__( 'Finish the required activity on this page to continue.', 'amrlms' ); ?>
			</span>
		<?php endif; ?>

		<?php if ( $progression->is_just_completed() ) : ?>
			<span class="screen-reader-text">
				<?php
				echo esc_html(
					sprintf(
						// translators: placeholder: lesson label.
						__( '%s marked complete.', 'amrlms' ),
						AmrLms_Custom_Label::get_label( AMRLMS_Post_Types::LESSON )
					)
				);
				?>
			</span>
		<?php endif; ?>

		<span class="al-navigation__label al-navigation__label--next al-navigation__label--short">
			<?php echo esc_html( $progression->get_next_short_label() ); ?>
		</span>

		<span class="al-navigation__label al-navigation__label--next al-navigation__label--long">
			<?php echo esc_html( $progression->get_next_label() ); ?>
		</span>

		<?php
		$this->template(
			'components/icons/caret-' . esc_attr( is_rtl() ? 'left' : 'right' ),
			[ 'is_aria_hidden' => true ]
		);
		?>
	</a>
</div>
