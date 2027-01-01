<?php
/**
 * AmrLms AL30 Displays the infobar in group context.
 *
 * @since   3.2.0
 * @version 4.21.3
 *
 * @var int    $group_id     Group ID.
 * @var int    $user_id      User ID.
 * @var bool   $has_access   User has access to group or is enrolled.
 * @var bool   $group_status User's Group Status. Completed, No Started, or In Complete.
 * @var object $post         Group Post Object.
 *
 * @package AmrLms\Templates\AL30\Modules
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\Models\Product;
use AmrLms\Core\Utilities\Cast;

/**
 * Product object.
 *
 * @var Product $al_product
 */
$al_product    = Product::find( $group_id );
$group_pricing = amrlms_get_group_price( $group_id );

$user_id = Cast::to_int( $user_id );

if ( is_user_logged_in() && isset( $has_access ) && $has_access ) :
	?>
	<div class="al-course-status al-course-status-enrolled">
		<?php
		/**
		 * Action to add custom content inside the al-course-status infobox before the progress bar
		 *
		 * @since 3.2.0
		 *
		 * @param string|false $post_type Post type slug.
		 * @param int          $group_id  Group ID.
		 * @param int          $user_id   User ID.
		 */
		do_action( 'amrlms-group-infobar-access-progress-before', get_post_type(), $group_id, $user_id );

		amrlms_get_template_part(
			'modules/progress-group.php',
			array(
				'context'  => 'group',
				'user_id'  => $user_id,
				'group_id' => $group_id,
			),
			true
		);

		/**
		 * Action to add custom content inside the al-course-status infobox after the progress bar
		 *
		 * @since 3.2.0
		 *
		 * @param string|false $post_type Post type slug.
		 * @param int          $group_id  Group ID.
		 * @param int          $user_id   User ID.
		 */
		do_action( 'amrlms-group-infobar-access-progress-after', get_post_type(), $group_id, $user_id );

		amrlms_status_bubble( $group_status );

		/**
		 * Action to add custom content inside the al-course-status infobox after the access status
		 *
		 * @since 3.2.0
		 *
		 * @param string|false $post_type Post type slug.
		 * @param int          $group_id  Group ID.
		 * @param int          $user_id   User ID.
		 */
		do_action( 'amrlms-group-infobar-access-status-after', get_post_type(), $group_id, $user_id );
		?>

	</div> <!--/.al-course-status-->

<?php elseif ( 'open' !== $group_pricing['type'] ) : ?>

	<div class="al-course-status al-course-status-not-enrolled">

		<?php
		/**
		 * Action to add custom content inside the un-enrolled al-course-status infobox before the status
		 *
		 * @since 3.2.0
		 *
		 * @param string|false $post_type Post type slug.
		 * @param int          $group_id  Group ID.
		 * @param int          $user_id   User ID.
		 */
		do_action( 'amrlms-group-infobar-noaccess-status-before', get_post_type(), $group_id, $user_id );
		?>

		<section class="al-course-status-segment al-course-status-seg-price">

			<?php do_action( 'amrlms-group-infobar-status-cell-before', get_post_type(), $group_id, $user_id ); ?>

			<h2 class="al-course-status-label"><?php echo esc_html__( 'Current Status', 'amrlms' ); ?></h2>
			<div class="al-course-status-content">
				<?php
				$al_seats_available      = $al_product->get_seats_available( $user_id );
				$al_seats_available_text = ( ! empty( $al_seats_available )
					? sprintf(
						// translators: placeholder: number of places remaining.
						_nx(
							'(%s place remaining)',
							'(%s places remaining)',
							$al_seats_available,
							'placeholder: number of places remaining',
							'amrlms'
						),
						number_format_i18n( $al_seats_available )
					)
					: '' );
				?>
				<?php if ( $al_product->has_ended( $user_id ) ) : ?>
					<div class="al-status al-status-waiting al-tertiary-background al-tooltip">
						<span
							aria-describedby="al-infobar__group-status-tooltip--ended"
							tabindex="0"
						>
							<?php esc_html_e( 'Ended', 'amrlms' ); ?>
						</span>

						<div
							class="al-tooltip__text"
							id="al-infobar__group-status-tooltip--ended"
							role="tooltip"
						>
							<?php
							printf(
								// translators: placeholder: group label.
								esc_attr_x( 'This %s has ended', 'placeholder: group label', 'amrlms' ),
								esc_html( amrlms_get_custom_label_lower( 'group label' ) )
							);
							?>
						</div>
					</div>
				<?php elseif ( ! $al_product->has_started() ) : ?>
					<div class="al-status al-status-waiting al-tertiary-background al-tooltip">
						<span
							aria-describedby="al-infobar__group-status-tooltip--pre-order"
							tabindex="0"
						>
							<?php esc_html_e( 'Pre-order', 'amrlms' ); ?>
							<?php echo esc_html( $al_seats_available_text ); ?>
						</span>

						<div
							class="al-tooltip__text"
							id="al-infobar__group-status-tooltip--pre-order"
							role="tooltip"
						>
							<?php
							if ( ! $al_product->can_be_purchased( $user_id ) ) :
							printf(
								// translators: placeholder: group label, group start date.
								esc_attr_x( 'This %1$s starts on %2$s', 'placeholder: group label, group start date', 'amrlms' ),
								esc_html( amrlms_get_custom_label_lower( 'group' ) ),
								esc_html( amrlms_adjust_date_time_display( $al_product->get_start_date() ) )
							);
							else :
								printf(
									// translators: placeholder: group label, group start date.
									esc_attr_x( 'It is a pre-order. Enroll in this %1$s to get access after %2$s', 'placeholder: group label, group start date', 'amrlms' ),
									esc_html( amrlms_get_custom_label_lower( 'group' ) ),
									esc_html( amrlms_adjust_date_time_display( $al_product->get_start_date() ) )
								);
							endif;
							?>
						</div>
					</div>
				<?php else : ?>
					<div class="al-status al-status-waiting al-tertiary-background al-tooltip">
						<span
							aria-describedby="al-infobar__group-status-tooltip--not-enrolled"
							tabindex="0"
						>
							<?php esc_html_e( 'Not Enrolled', 'amrlms' ); ?>
							<?php echo esc_html( $al_seats_available_text ); ?>
						</span>

						<div
							class="al-tooltip__text"
							id="al-infobar__group-status-tooltip--not-enrolled"
							role="tooltip"
						>
							<?php
							if ( $al_product->can_be_purchased( $user_id ) ) :
								printf(
									// translators: placeholder: group label
									esc_attr_x( 'Enroll in this %s to get access', 'placeholder: group label', 'amrlms' ),
									esc_html( amrlms_get_custom_label_lower( 'group' ) )
								);
							else :
								printf(
									// translators: placeholder: group label.
									esc_attr_x( 'This %s is not available', 'placeholder: group label', 'amrlms' ),
									esc_html( amrlms_get_custom_label_lower( 'group' ) )
								);
							endif;
							?>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<?php do_action( 'amrlms-group-infobar-status-cell-after', get_post_type(), $group_id, $user_id ); ?>

		</section> <!--/.al-course-status-segment-->

		<?php
		/**
		 * Action to add custom content inside the un-enrolled al-course-status infobox before the price
		 *
		 * @since 3.0.0
		 *
		 * @param string|false $post_type Post type slug.
		 * @param int          $group_id  Group ID.
		 * @param int          $user_id   User ID.
		 */
		do_action( 'amrlms-group-infobar-noaccess-price-before', get_post_type(), $group_id, $user_id );

		/**
		 * Fires inside the un-enrolled course infobox before the price.
		 *
		 * @since 3.0.0
		 *
		 * @param string|false $post_type Post type slug.
		 * @param int          $course_id Course ID.
		 * @param int          $user_id   User ID.
		 */
		do_action( 'amrlms-course-infobar-noaccess-price-before', get_post_type(), $group_id, $user_id );
		?>

		<section class="al-course-status-segment al-course-status-seg-price al-course-status-mode-<?php echo esc_attr( $group_pricing['type'] ); ?>">

			<?php
			/**
			 * Fires before the course infobar price cell.
			 *
			 * @since 3.0.0
			 *
			 * @param string|false $post_type Post type slug.
			 * @param int          $course_id Course ID.
			 * @param int          $user_id   User ID.
			 */
			do_action( 'amrlms-course-infobar-price-cell-before', get_post_type(), $group_id, $user_id );
			?>

			<h2 class="al-course-status-label"><?php echo esc_html__( 'Price', 'amrlms' ); ?></h2>

			<div class="al-course-status-content">
			<?php
			// Some simple price settings validation logic. Not 100%.
			$group_pricing = wp_parse_args(
				$group_pricing,
				array(
					'type'             => AMRLMS_DEFAULT_GROUP_PRICE_TYPE,
					'price'            => '',
					'interval'         => '',
					'frequency'        => '',
					'trial_price'      => '',
					'trial_interval'   => '',
					'trial_frequency'  => '',
					'repeats'          => '',
					'repeat_frequency' => '',
				)
			);

			if ( 'subscribe' === $group_pricing['type'] ) {
				if ( ( empty( $group_pricing['price'] ) ) || ( empty( $group_pricing['interval'] ) ) || ( empty( $group_pricing['frequency'] ) ) ) {
					$group_pricing['type']             = AMRLMS_DEFAULT_GROUP_PRICE_TYPE;
					$group_pricing['interval']         = '';
					$group_pricing['frequency']        = '';
					$group_pricing['trial_price']      = '';
					$group_pricing['trial_interval']   = '';
					$group_pricing['trial_frequency']  = '';
					$group_pricing['repeats']          = '';
					$group_pricing['repeat_frequency'] = '';
				} else {
					if ( empty( $group_pricing['trial_price'] ) ) {
						$group_pricing['trial_price'] = 0;
					} elseif ( ( empty( $group_pricing['trial_interval'] ) ) || ( empty( $group_pricing['trial_frequency'] ) ) ) {
						$group_pricing['trial_price'] = '';
					}
				}
			}

			if ( 'subscribe' !== $group_pricing['type'] ) {
				?>
				<span class="al-course-status-price">
					<?php
					if ( ! empty( $group_pricing['price'] ) ) {
						$wc_product = function_exists( 'amrlms_get_group_product' ) ? amrlms_get_group_product( $group_id ) : null;

						if ( $wc_product ) {
							echo wp_kses_post( $wc_product->get_price_html() );
						} else {
							echo wp_kses_post( amrlms_get_price_formatted( $group_pricing['price'] ) );
						}
					} elseif ( in_array( $group_pricing['type'], array( 'closed', 'free' ), true ) ) {
							/**
							 * Filters label to be displayed when there is no price set for a course or it is closed.
							 *
							 * @since 3.0.0
							 *
							 * @param string $label The label displayed when there is no price.
							 */
							$label = apply_filters( 'amrlms_no_price_price_label', ( 'closed' === $group_pricing['type'] ? __( 'Closed', 'amrlms' ) : __( 'Free', 'amrlms' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Late escaped on output
							echo esc_html( $label );
					}
					?>
				</span>
				<?php
			} elseif ( 'subscribe' === $group_pricing['type'] ) {
				if ( ! empty( $group_pricing['price'] ) ) {
					if ( ! empty( $group_pricing['trial_frequency'] ) ) {
						?>
						<span class="al-course-status-trial-price">
						<?php
						echo '<p class="al-text al-trial-text">';
						echo wp_kses_post( amrlms_get_price_formatted( $group_pricing['trial_price'] ) );
						echo '</p>';
						echo '<p class="al-trial-pricing al-pricing">';
						if ( ( ! empty( $group_pricing['trial_interval'] ) ) && ( ! empty( $group_pricing['trial_frequency'] ) ) ) {
							printf(
								// translators: placeholders: Trial interval, Trial frequency.
								esc_html_x( 'Trial price for %1$s %2$s, then', 'placeholders: Trial interval, Trial frequency', 'amrlms' ),
								absint( $group_pricing['trial_interval'] ),
								esc_html( $group_pricing['trial_frequency'] )
							);
						}
						echo '</p>'; // closing '<p class="al-trial-pricing al-pricing">'
						?>
						</span>
						<span class="al-course-status-course-price">
							<?php
							echo '<p class="al-text al-course-text">';
							echo wp_kses_post( amrlms_get_price_formatted( $group_pricing['price'] ) );
							echo '</p>';
							echo '<p class="al-course-pricing al-pricing">';

							if ( ( ! empty( $group_pricing['interval'] ) ) && ( ! empty( $group_pricing['frequency'] ) ) ) {
								printf(
									// translators: placeholders: %1$s Interval of recurring payments (number), %2$s Frequency of recurring payments: day, week, month or year.
									esc_html_x( 'Full price every %1$s %2$s afterward', 'Recurring duration message', 'amrlms' ),
									absint( $group_pricing['interval'] ),
									esc_html( $group_pricing['frequency'] )
								);

								if ( ! empty( $group_pricing['repeats'] ) ) {
									echo ' ';
									printf(
										// translators: placeholders: %1$s Number of times the recurring payment repeats, %2$s Frequency of recurring payments: day, week, month, year.
										esc_html__( 'for %1$s %2$s', 'amrlms' ),
										// Get correct total time by multiplying interval by number of repeats
										absint( $group_pricing['interval'] * $group_pricing['repeats'] ),
										esc_html( $group_pricing['repeat_frequency'] )
									);
								}
							}

							echo '</p>'; // closing '<p class="al-course-pricing al-pricing">'.
							?>
						</span>
						<?php
					} else {
						?>
						<span class="al-course-status-price">
						<?php
						if ( ! empty( $group_pricing['price'] ) ) {
							echo wp_kses_post( amrlms_get_price_formatted( $group_pricing['price'] ) );
						}
						?>
						</span>
						<span class="al-text al-recurring-duration">
								<?php
								if ( ( ! empty( $group_pricing['interval'] ) ) && ( ! empty( $group_pricing['frequency'] ) ) ) {
									echo sprintf(
										// translators: Recurring duration message.
										esc_html_x( 'Every %1$s %2$s', 'Recurring duration message', 'amrlms' ),
										esc_html( $group_pricing['interval'] ),
										esc_html( $group_pricing['frequency'] )
									);

									if ( ( ! empty( $group_pricing['repeats'] ) ) && ( ! empty( $group_pricing['repeat_frequency'] ) ) ) {
										printf(
											// translators: placeholders: %1$s Number of times the recurring payment repeats, %2$s Frequency of recurring payments: day, week, month, year.
											esc_html__( ' for %1$s %2$s', 'amrlms' ),
											// Get correct total time by multiplying interval by number of repeats
											absint( $group_pricing['interval'] * $group_pricing['repeats'] ),
											esc_html( $group_pricing['repeat_frequency'] )
										);
									}
								}
								?>
						</span>
						<?php
					}
				}
			}
			?>
			</div>

			<?php
			/**
			 * Fires after the infobar price cell.
			 *
			 * @since 3.0.0
			 *
			 * @param string|false $post_type Post type slug.
			 * @param int          $course_id Course ID.
			 * @param int          $user_id   User ID.
			 */
			do_action( 'amrlms-course-infobar-price-cell-after', get_post_type(), $group_id, $user_id );
			?>

		</section> <!--/.al-group-status-segment-->

		<?php
		/**
		 * Action to add custom content inside the un-enrolled al-course-status infobox before the action
		 *
		 * @since 3.2.0
		 *
		 * @param string|false $post_type Post type slug.
		 * @param int          $group_id  Group ID.
		 * @param int          $user_id   User ID.
		 */
		do_action( 'amrlms-group-infobar-noaccess-action-before', get_post_type(), $group_id, $user_id );

		$group_status_class = apply_filters(
			'al-course-status-segment-class',
			'al-course-status-segment al-course-status-seg-action status-' .
			( isset( $group_pricing['type'] ) ? sanitize_title( $group_pricing['type'] ) : '' )
		);
		?>

		<section class="<?php echo esc_attr( $group_status_class ); ?>">
			<h2 class="al-course-status-label">
				<?php
				if ( $al_product->can_be_purchased( $user_id ) ) {
					echo esc_html_e( 'Get Started', 'amrlms' );
				}
				?>
			</h2>
			<div class="al-course-status-content">
				<div class="al-course-status-action">
					<?php
						do_action( 'amrlms-course-infobar-action-cell-before', get_post_type(), $group_id, $user_id );

						/** This filter is documented in themes/al30/includes/shortcode.php */
										$login_url = apply_filters( 'amrlms_login_url', wp_login_url( get_permalink() ) );

					switch ( $group_pricing['type'] ) {
						case ( 'open' ):
						case ( 'free' ):
							if (
								apply_filters( 'amrlms_login_modal', true, $group_id, $user_id )
								&& ! is_user_logged_in()
								&& $al_product->can_be_purchased( $user_id )
							) :

								echo '<a class="al-button" href="' . esc_url( $login_url ) . '">' . esc_html__( 'Log In to Enroll', 'amrlms' ) . '</a></span>';
							else :
								echo ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputs Payment button HTML
							endif;
							break;
						case ( 'paynow' ):
						case ( 'subscribe' ):
							// Price (Free / Price)
							$al_payment_buttons = '';
							echo $al_payment_buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputs Button HTML
							if (
								apply_filters( 'amrlms_login_modal', true, $group_id, $user_id )
								&& ! is_user_logged_in()
								&& $al_product->can_be_purchased( $user_id )
							) :
								echo '<span class="al-text">';
								if ( ! empty( $al_payment_buttons ) ) {
									esc_html_e( 'or', 'amrlms' );
								}

								echo '<a class="al-login-text" href="' . esc_url( $login_url ) . '">' . esc_html__( 'Log In', 'amrlms' ) . '</a></span>';
							endif;
							break;
						case ( 'closed' ):
							$button = '';
							if ( empty( $button ) ) :
								echo '<span class="al-text">' . sprintf(
									// translators: placeholder: group
									esc_html_x( 'This %s is currently closed', 'placeholder: group', 'amrlms' ),
									esc_html( amrlms_get_custom_label_lower( 'group' ) )
								)
									. '</span>';
								else :
									echo $button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputs Button HTML
								endif;
							break;
					}

					/**
					 * Fires after the group infobar action cell.
					 *
					 * @since 3.2.0
					 *
					 * @param string|false $post_type Post type slug.
					 * @param int          $group_id  Group ID.
					 * @param int          $user_id   User ID.
					 */
					do_action( 'amrlms-group-infobar-action-cell-after', get_post_type(), $group_id, $user_id );
					?>
				</div>
			</div>
		</section> <!--/.al-group-status-action-->

		<?php
		/**
		 * Fires inside the un-enrolled group infobox after the price
		 *
		 * @since 3.2.0
		 *
		 * @param string|false $post_type Post type slug.
		 * @param int          $group_id  Group ID.
		 * @param int          $user_id   User ID.
		 */
		do_action( 'amrlms-group-infobar-noaccess-price-after', get_post_type(), $group_id, $user_id );
		?>

	</div> <!--/.al-course-status-->

<?php endif; ?>
