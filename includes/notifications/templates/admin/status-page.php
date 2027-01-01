<?php
/**
 * Admin status page template.
 *
 * @since 5.2.0
 * @version 5.2.0
 *
 * @package AmrLms\Notifications
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>
<div id="amrlms-settings-status" class="amrlms-status">
	<h2><?php esc_html_e( 'Status', 'amrlms' ); ?></h2>

	<table cellspacing="0" class="amrlms-support-settings">
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'Server Cron Setup', 'amrlms' ); ?></th>
				<td>
					<?php echo isset( $values['cron_setup'] ) && $values['cron_setup'] == 'true' ? esc_html__( 'Yes', 'amrlms' ) : '<span style="color:red;">' . esc_html__( 'Not yet detected', 'amrlms' ) . '</span>'; ?>
					<?php
					echo ! isset( $values['cron_setup'] ) || $values['cron_setup'] == 'false'
						? wp_kses(
							sprintf(
								// translators: %s: URL of the cron setup documentation.
								__( ', <a href="%s" target="_blank" rel="noreferrer">click here</a> for cron setup instruction (it may take some times for this value to be updated)', 'amrlms' ),
								''
							),
							[
								'a' => [
									'href'   => [],
									'target' => [],
									'rel'    => [],
								],
							]
						)
						: '';
					?>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Queued Emails in DB', 'amrlms' ); ?></th>
				<td>
					<?php $emails_count = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}al_notifications_delayed_emails" ); ?>
					<?php $emails_count = $emails_count > 0 ? $emails_count : 0; ?>
					<?php echo $emails_count; ?>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Last Run', 'amrlms' ); ?></th>
				<td>
					<?php $amrlms_notifications_last_run = ! empty( $values['last_run'] ) ? gmdate( 'Y-m-d H:i:s', $values['last_run'] ) : __( 'Not yet detected', 'amrlms' ); ?>
					<?php echo esc_html( $amrlms_notifications_last_run ); ?>
				</td>
			</tr>
		</tbody>
	</table>
</div>

<div id="amrlms-settings-tools" class="amrlms-status">
	<h2><?php esc_html_e( 'Tools', 'amrlms' ); ?></h2>

	<table cellspacing="0" class="amrlms-support-settings">
		<thead>
			<tr>
				<th scope="col" class="amrlms-support-settings-left"></th>
				<th scope="col" class="amrlms-support-settings-right"></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'Empty DB Table', 'amrlms' ); ?></th>
				<td>
					<?php
					$url = add_query_arg(
						[
							'page'  => 'al-notifications-status',
							'tool'  => 'empty-table',
							'nonce' => wp_create_nonce( 'al_notifications_empty_db_table' ),
						],
						admin_url( '/admin.php' )
					);
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="empty-db-table button button-secondary"><?php esc_html_e( 'Run', 'amrlms' ); ?></a>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Fix Scheduled Notification Recipients', 'amrlms' ); ?></th>
				<td>
					<a href="#" id="al-fix-recipient-button" class="button button-secondary"><?php esc_html_e( 'Run', 'amrlms' ); ?></a>
				</td>
			</tr>
		</tbody>
	</table>
</div>
