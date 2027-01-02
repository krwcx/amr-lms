<?php
/**
 * Amr LMS account tab content: dashboard, personality tests and lost password.
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Models\Product;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amrlms_account_get_user_course_ids' ) ) {
	/**
	 * Returns the courses the user has access to.
	 *
	 * @since 5.5.0
	 *
	 * @param int $user_id User ID.
	 *
	 * @return int[] Course post IDs.
	 */
	function amrlms_account_get_user_course_ids( int $user_id ): array {
		$course_ids = array();

		if ( function_exists( 'amrlms_get_user_courses_from_meta' ) ) {
			$course_ids = (array) amrlms_get_user_courses_from_meta( $user_id );
		}

		if ( function_exists( 'amrlms_get_user_groups_courses_ids' ) ) {
			$group_course_ids = (array) amrlms_get_user_groups_courses_ids( $user_id );
			$course_ids       = array_merge( $course_ids, $group_course_ids );
		}

		$course_ids = array_values( array_unique( array_filter( array_map( 'absint', $course_ids ) ) ) );

		return array_values(
			array_filter(
				$course_ids,
				static function ( $course_id ) {
					return 'publish' === get_post_status( $course_id );
				}
			)
		);
	}
}

if ( ! function_exists( 'amrlms_account_get_user_group_ids' ) ) {
	/**
	 * Returns the groups the user is a member of.
	 *
	 * @since 5.5.0
	 *
	 * @param int $user_id User ID.
	 *
	 * @return int[] Group post IDs.
	 */
	function amrlms_account_get_user_group_ids( int $user_id ): array {
		if ( ! function_exists( 'amrlms_get_users_group_ids' ) ) {
			return array();
		}

		$group_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) amrlms_get_users_group_ids( $user_id ) ) ) ) );

		return array_values(
			array_filter(
				$group_ids,
				static function ( $group_id ) {
					return 'publish' === get_post_status( $group_id );
				}
			)
		);
	}
}

if ( ! function_exists( 'amrlms_account_get_quiz_attempts' ) ) {
	/**
	 * Returns the quiz attempts of a user.
	 *
	 * @since 5.5.0
	 *
	 * @param int $user_id User ID.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	function amrlms_account_get_quiz_attempts( int $user_id ): array {
		$attempts = get_user_meta( $user_id, '_amrlms-quizzes', true );

		if ( ! is_array( $attempts ) ) {
			return array();
		}

		$attempts = array_values(
			array_filter(
				$attempts,
				static function ( $attempt ) {
					return is_array( $attempt ) && ! empty( $attempt['quiz'] );
				}
			)
		);

		usort(
			$attempts,
			static function ( $a, $b ) {
				return (int) ( $b['time'] ?? 0 ) <=> (int) ( $a['time'] ?? 0 );
			}
		);

		return $attempts;
	}
}

if ( ! function_exists( 'amrlms_account_get_quiz_attempts_filter' ) ) {
	/**
	 * Returns the taxonomy filter configured for the personality tests tab.
	 *
	 * @since 5.5.0
	 *
	 * @return array{taxonomy: string, terms: string[]}
	 */
	function amrlms_account_get_quiz_attempts_filter(): array {
		$settings = get_option( 'amrlms_settings_account_login', array() );
		$settings = is_array( $settings ) ? $settings : array();

		$taxonomy = isset( $settings['quiz_taxonomy'] ) ? sanitize_key( (string) $settings['quiz_taxonomy'] ) : '';
		$terms    = isset( $settings['quiz_terms'] ) ? (string) $settings['quiz_terms'] : '';

		$terms = array_values( array_filter( array_map( 'trim', explode( ',', $terms ) ) ) );

		return array(
			'taxonomy' => $taxonomy,
			'terms'    => $terms,
		);
	}
}

if ( ! function_exists( 'amrlms_account_quiz_attempt_matches_filter' ) ) {
	/**
	 * Whether a quiz attempt matches the configured taxonomy filter.
	 *
	 * @since 5.5.0
	 *
	 * @param array{taxonomy: string, terms: string[]} $filter  Filter.
	 * @param int                                      $quiz_id Quiz post ID.
	 *
	 * @return bool
	 */
	function amrlms_account_quiz_attempt_matches_filter( array $filter, int $quiz_id ): bool {
		if ( '' === $filter['taxonomy'] || empty( $filter['terms'] ) ) {
			return true;
		}

		$terms = wp_get_post_terms( $quiz_id, $filter['taxonomy'], array( 'fields' => 'all' ) );

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return false;
		}

		foreach ( $terms as $term ) {
			if ( in_array( (string) $term->slug, $filter['terms'], true ) || in_array( (string) $term->term_id, $filter['terms'], true ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'amrlms_account_dashboard_tab' ) ) {
	/**
	 * Renders the Dashboard tab: enrollment profile (courses, groups, quizzes).
	 *
	 * @since 5.5.0
	 *
	 * @param WP_User $user Current user.
	 *
	 * @return string
	 */
	function amrlms_account_dashboard_tab( WP_User $user ): string {
		$course_ids = amrlms_account_get_user_course_ids( $user->ID );
		$group_ids  = amrlms_account_get_user_group_ids( $user->ID );
		$attempts   = amrlms_account_get_quiz_attempts( $user->ID );

		$completed   = 0;
		$in_progress = 0;

		ob_start();
		?>
		<p class="al-account__welcome">
			<?php
			printf(
				/* translators: %s: customer display name. */
				esc_html__( 'Hello %s, welcome to your account.', 'amrlms' ),
				esc_html( $user->display_name )
			);
			?>
		</p>

		<div class="al-account__stats">
			<div class="al-account__stat">
				<span class="al-account__stat-value"><?php echo (int) count( $course_ids ); ?></span>
				<span class="al-account__stat-label"><?php echo esc_html( amrlms_get_custom_label( 'course' ) ); ?></span>
			</div>
			<div class="al-account__stat">
				<span class="al-account__stat-value"><?php echo (int) count( $group_ids ); ?></span>
				<span class="al-account__stat-label"><?php echo esc_html( amrlms_get_custom_label( 'group' ) ); ?></span>
			</div>
			<div class="al-account__stat">
				<span class="al-account__stat-value"><?php echo (int) count( $attempts ); ?></span>
				<span class="al-account__stat-label"><?php echo esc_html( amrlms_get_custom_label( 'quiz' ) ); ?></span>
			</div>
		</div>

		<h2 class="al-account__heading"><?php echo esc_html( sprintf( /* translators: %s: course label. */ __( 'My %s', 'amrlms' ), amrlms_get_custom_label( 'courses' ) ) ); ?></h2>

		<?php if ( empty( $course_ids ) ) : ?>
			<p class="description"><?php esc_html_e( 'You are not enrolled in any course yet.', 'amrlms' ); ?></p>
		<?php else : ?>
			<table class="al-account__table">
				<thead>
					<tr>
						<th><?php echo esc_html( amrlms_get_custom_label( 'course' ) ); ?></th>
						<th style="width:180px;"><?php esc_html_e( 'Progress', 'amrlms' ); ?></th>
						<th style="width:130px;"><?php esc_html_e( 'Status', 'amrlms' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $course_ids as $course_id ) : ?>
						<?php
						$progress = function_exists( 'amrlms_user_get_course_progress' ) ? amrlms_user_get_course_progress( $user->ID, $course_id, 'legacy' ) : array();
						$total    = (int) ( $progress['total'] ?? 0 );
						$done     = (int) ( $progress['completed'] ?? 0 );
						$percent  = $total > 0 ? (int) round( ( $done / $total ) * 100 ) : 0;
						$status   = (string) ( $progress['status'] ?? '' );

						if ( $percent >= 100 ) {
							++$completed;
						} elseif ( $percent > 0 ) {
							++$in_progress;
						}
						?>
						<tr>
							<td>
								<a href="<?php echo esc_url( (string) get_permalink( $course_id ) ); ?>">
									<?php echo esc_html( get_the_title( $course_id ) ); ?>
								</a>
							</td>
							<td>
								<div class="al-account__progress" role="progressbar" aria-valuenow="<?php echo (int) $percent; ?>" aria-valuemin="0" aria-valuemax="100">
									<span style="width:<?php echo (int) $percent; ?>%"></span>
								</div>
								<small><?php echo (int) $percent; ?>%</small>
							</td>
							<td>
								<?php
								if ( 'completed' === $status || $percent >= 100 ) {
									esc_html_e( 'Completed', 'amrlms' );
								} elseif ( $percent > 0 ) {
									esc_html_e( 'In progress', 'amrlms' );
								} else {
									esc_html_e( 'Not started', 'amrlms' );
								}
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>

		<?php if ( ! empty( $group_ids ) ) : ?>
			<h2 class="al-account__heading"><?php echo esc_html( sprintf( /* translators: %s: group label. */ __( 'My %s', 'amrlms' ), amrlms_get_custom_label( 'groups' ) ) ); ?></h2>
			<ul class="al-account__list">
				<?php foreach ( $group_ids as $group_id ) : ?>
					<li>
						<a href="<?php echo esc_url( (string) get_permalink( $group_id ) ); ?>">
							<?php echo esc_html( get_the_title( $group_id ) ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( ! empty( $attempts ) ) : ?>
			<h2 class="al-account__heading"><?php esc_html_e( 'Recent quiz attempts', 'amrlms' ); ?></h2>
			<?php echo amrlms_account_quiz_attempts_table( array_slice( $attempts, 0, 5 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the renderer. ?>
		<?php endif; ?>

		<p class="al-account__actions">
			<a class="al-button" href="<?php echo esc_url( amrlms_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View orders', 'amrlms' ); ?></a>
			<a class="al-button" href="<?php echo esc_url( amrlms_get_account_endpoint_url( 'edit_account' ) ); ?>"><?php esc_html_e( 'Edit profile', 'amrlms' ); ?></a>
		</p>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amrlms_account_quiz_attempts_table' ) ) {
	/**
	 * Renders a quiz attempts table.
	 *
	 * @since 5.5.0
	 *
	 * @param array<int, array<string, mixed>> $attempts Quiz attempts.
	 *
	 * @return string
	 */
	function amrlms_account_quiz_attempts_table( array $attempts ): string {
		$filter = amrlms_account_get_quiz_attempts_filter();

		ob_start();
		?>
		<table class="al-account__table al-account__tests">
			<thead>
				<tr>
					<th><?php echo esc_html( amrlms_get_custom_label( 'quiz' ) ); ?></th>
					<th style="width:150px;"><?php esc_html_e( 'Date', 'amrlms' ); ?></th>
					<th style="width:120px;"><?php esc_html_e( 'Score', 'amrlms' ); ?></th>
					<th style="width:110px;"><?php esc_html_e( 'Result', 'amrlms' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $attempts as $attempt ) : ?>
					<?php
					$quiz_id    = (int) ( $attempt['quiz'] ?? 0 );
					$percentage = isset( $attempt['percentage'] ) ? round( (float) $attempt['percentage'], 2 ) : 0;
					$passed     = ! empty( $attempt['pass'] );
					$time       = (int) ( $attempt['time'] ?? 0 );
					$terms_html = '';
					?>
					<tr>
						<td>
							<a href="<?php echo esc_url( (string) get_permalink( $quiz_id ) ); ?>">
								<?php echo esc_html( get_the_title( $quiz_id ) ); ?>
							</a>
							<?php
							if ( '' !== $filter['taxonomy'] ) {
								$terms = wp_get_post_terms( $quiz_id, $filter['taxonomy'], array( 'fields' => 'names' ) );

								if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
									$terms_html = '<div class="al-account__terms">' . esc_html( implode( ', ', $terms ) ) . '</div>';
								}
							}
							echo wp_kses_post( $terms_html );
							?>
						</td>
						<td><?php echo esc_html( $time > 0 ? date_i18n( get_option( 'date_format' ), $time ) : '—' ); ?></td>
						<td><?php echo esc_html( $percentage . '%' ); ?></td>
						<td>
							<?php
							if ( $passed ) {
								echo '<span class="al-account__badge al-account__badge--pass">' . esc_html__( 'Passed', 'amrlms' ) . '</span>';
							} else {
								echo '<span class="al-account__badge al-account__badge--fail">' . esc_html__( 'Not passed', 'amrlms' ) . '</span>';
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amrlms_account_tests_tab' ) ) {
	/**
	 * Renders the Personality tests tab: the user's quiz attempts.
	 *
	 * @since 5.5.0
	 *
	 * @param WP_User $user Current user.
	 *
	 * @return string
	 */
	function amrlms_account_tests_tab( WP_User $user ): string {
		$attempts = amrlms_account_get_quiz_attempts( $user->ID );
		$filter   = amrlms_account_get_quiz_attempts_filter();

		$attempts = array_values(
			array_filter(
				$attempts,
				static function ( $attempt ) use ( $filter ) {
					return amrlms_account_quiz_attempt_matches_filter( $filter, (int) $attempt['quiz'] );
				}
			)
		);

		ob_start();
		?>
		<h2 class="al-account__heading"><?php esc_html_e( 'Personality tests', 'amrlms' ); ?></h2>

		<?php if ( empty( $attempts ) ) : ?>
			<p class="description"><?php esc_html_e( 'You have not taken any test yet.', 'amrlms' ); ?></p>
		<?php else : ?>
			<?php echo amrlms_account_quiz_attempts_table( $attempts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the renderer. ?>
		<?php endif; ?>

		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amrlms_account_lost_password_form' ) ) {
	/**
	 * Renders the lost password form on the account page.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_account_lost_password_form(): string {
		ob_start();
		?>
		<div class="al-account__lost-password">
			<h2 class="al-account__heading"><?php esc_html_e( 'Lost your password?', 'amrlms' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Enter your username or email address and we will send you a link to set a new password.', 'amrlms' ); ?></p>

			<form name="lostpasswordform" class="al-lost-password" method="post" action="<?php echo esc_url( network_site_url( 'wp-login.php?action=lostpassword', 'login_post' ) ); ?>">
				<p class="al-registration__field">
					<label for="amrlms-lost-user-login"><?php esc_html_e( 'Username or email address', 'amrlms' ); ?></label>
					<input type="text" name="user_login" id="amrlms-lost-user-login" value="" size="20" autocapitalize="off" autocomplete="username" required>
				</p>

				<input type="hidden" name="redirect_to" value="<?php echo esc_attr( amrlms_get_account_url() ); ?>">

				<p class="al-account-profile__submit">
					<button class="al-button" type="submit"><?php esc_html_e( 'Reset password', 'amrlms' ); ?></button>
				</p>
			</form>
		</div>
		<?php

		return (string) ob_get_clean();
	}
}
