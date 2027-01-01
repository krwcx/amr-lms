<?php
/**
 * AmrLms AL30 Displays a custom alert message
 *
 * This file contains the wrapper for a custom alert message
 *
 * @since 3.0.0
 * @version 4.21.5
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filters custom alert type.
 *
 * @since 3.1.4
 *
 * @param string $type Alert message type.
 */
$type = apply_filters(
	'al-alert-type',
	( ( isset( $type ) ) && ( ! empty( $type ) ) ? $type : '' )
);

/**
 * Filters custom alert icon CSS class.
 *
 * @since 3.0.0
 *
 * @param string $alert_class List of alert Icon CSS classes.
 * @param string $type        Alert message type.
 * @param string $icon        List of alert icon CSS classes.
 */
$icon = apply_filters(
	'al-alert-icon',
	'al-alert-icon al-icon' . ( ( isset( $icon ) ) && ( ! empty( $icon ) ) ? ' al-icon-' . $icon : '' ),
	( ! empty( $type ) ? $type : '' ),
	( ( isset( $icon ) ) && ( ! empty( $icon ) ) ? $icon : '' )
);

/**
 * Filters custom alert message CSS class.
 *
 * @since 3.0.0
 *
 * @param string $alert_class List of alert CSS classes.
 * @param string $type        Alert message type.
 * @param string $icon        List of alert icon CSS classes.
 */
$class = apply_filters(
	'al-alert-class',
	'al-alert ' . ( ! empty( $type ) ? 'al-alert-' . $type : '' ),
	( ! empty( $type ) ? $type : '' ),
	( ! empty( $icon ) ? $icon : '' )
);

/**
 * Filters the role attribute for the alert.
 *
 * @since 4.21.2
 *
 * @param string $role The role attribute for the alert.
 *                     Default is 'status' which means that's not urgent enough to justify interrupting the current task.
 *
 * @return string The role attribute for the alert.
 */
$role = apply_filters( 'amrlms_alert_role', $role ?? 'status' );

/**
 * Filters AmrLms custom alert message text.
 *
 * @since 3.0.0
 *
 * @param string $message Alert message text.
 * @param string $type    Alert message type.
 * @param string $icon    List of alert icon CSS classes.
 */
$message = apply_filters(
	'amrlms_alert_message',
	$message,
	( ! empty( $type ) ? $type : '' ),
	( ! empty( $icon ) ? $icon : '' )
);

if ( ( isset( $message ) ) && ( ! empty( $message ) ) ) :

	/**
	 * Fires before an alert.
	 *
	 * @since 3.0.0
	 *
	 * @param string $class   List of alert CSS classes.
	 * @param string $icon    List of alert icon CSS classes.
	 * @param string $message Alert message text.
	 * @param string $type    Alert message type.
	 */
	do_action( 'amrlms-alert-before', $class, $icon, $message, $type ); ?>

	<div
		class="<?php echo esc_attr( $class ); ?>"
		<?php if ( ! empty( $role ) ) : ?>
			role="<?php echo esc_attr( $role ); ?>"
		<?php endif; ?>
	>
		<div class="al-alert-content">

			<?php
			/**
			 * Fires before an alert icon.
			 *
			 * @since 3.0.0
			 *
			 * @param string $class   List of alert CSS classes.
			 * @param string $icon    List of alert icon CSS classes.
			 * @param string $message Alert message text.
			 * @param string $type    Alert message type.
			 */
			do_action( 'amrlms-alert-icon-before', $class, $icon, $message, $type );

			if ( ! empty( $icon ) ) :
				?>
				<div aria-hidden="true" class="<?php echo esc_attr( $icon ); ?>">
					<?php if ( isset( $icon_content ) && ! empty( $icon_content ) ) : ?>
						<?php echo $icon_content; ?>
					<?php endif; ?>
				</div>
				<?php
			endif;

			/**
			 * Fires after an alert icon.
			 *
			 * @since 3.0.0
			 *
			 * @param string $class   List of alert CSS classes.
			 * @param string $icon    List of alert icon CSS classes.
			 * @param string $message Alert message text.
			 * @param string $type    Alert message type.
			 */
			do_action( 'amrlms-alert-icon-after', $class, $icon, $message, $type );

			?>
			<div class="al-alert-messages">
			<?php
			echo wp_kses_post( $message );
			?>
			</div>
			<?php

			/**
			 * Fires after an alert message.
			 *
			 * @since 3.0.0
			 *
			 * @param string $class   List of alert CSS classes.
			 * @param string $icon    List of alert icon CSS classes.
			 * @param string $message Alert message text.
			 * @param string $type    Alert message type.
			 */
			do_action( 'amrlms-alert-message-after', $class, $icon, $message, $type );
			?>
		</div>

		<?php
		/**
		 * Fires between alert message and button
		 *
		 * @since 3.0.0
		 *
		 * @param string $class   List of alert CSS classes.
		 * @param string $icon    List of alert icon CSS classes.
		 * @param string $message Alert message text.
		 * @param string $type    Alert message type.
		 */
		do_action( 'amrlms-alert-between-message-button', $class, $icon, $message, $type );

		/**
		 * Filters alert button data.
		 *
		 * @since 3.1.4
		 *
		 * @param array $button An array of alert button data.
		 */
		$button = apply_filters(
			'al-alert-button',
			( ( isset( $button ) ) && ( ! empty( $button ) ) ? $button : array() )
		);

		if ( is_array( $button ) && ! empty( $button ) ) :

			$button_target = ( ( isset( $button['target'] ) ) && ( ! empty( $button['target'] ) ) ? 'target="' . esc_attr( $button['target'] ) . '"' : '' );
			$button_class  = 'class="al-button' . ( ( isset( $button['class'] ) ) && ( ! empty( $button['class'] ) ) ? ' ' . esc_attr( $button['class'] ) : '' ) . '"';
			$button_url    = ( ( isset( $button['url'] ) ) && ( ! empty( $button['url'] ) ) ? 'href="' . esc_url( $button['url'] ) . '"' : '' );
			$button_label  = ( ( isset( $button['label'] ) ) && ( ! empty( $button['label'] ) ) ? esc_html( $button['label'] ) : '' );
			$button_icon   = ( ( isset( $button['icon'] ) ) && ( ! empty( $button['icon'] ) ) ? '<span class="al-icon al-icon-' . esc_attr( $button['icon'] ) . '"></span>' : '' );

			// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above
			?>
			<a <?php echo $button_class; ?> <?php echo $button_url; ?> <?php echo $button_target; ?>>
				<?php echo $button_icon; ?>
				<?php echo $button_label; ?>
			</a>
			<?php
			// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
		endif;

		/**
		 * Fires after an alert button
		 *
		 * @since 3.0.0
		 *
		 * @param string $class   List of alert CSS classes.
		 * @param string $icon    List of alert icon CSS classes.
		 * @param string $message Alert message text.
		 * @param string $type    Alert message type.
		 */
		do_action( 'amrlms-alert-content-after', $class, $icon, $message, $type );
		?>
	</div>

	<?php
	/**
	 * Fires after an alert.
	 *
	 * @since 3.0.0
	 *
	 * @param string $class   List of alert CSS classes.
	 * @param string $icon    List of alert icon CSS classes.
	 * @param string $message Alert message text.
	 * @param string $type    Alert message type.
	 */
	do_action( 'amrlms-alert-after', $class, $icon, $message, $type );

endif; ?>
