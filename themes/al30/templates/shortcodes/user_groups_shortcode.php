<?php
/**
 * AmrLms AL30 Displays a user group lists.
 * This template is called from the [user_groups] shortcode.
 *
 * @param array   $admin_groups     Array of admin group IDs.
 * @param array   $user_groups      Array of user group IDs.
 * @param boolean $has_admin_groups True if there are admin groups.
 * @param boolean $has_user_groups  True if there are user groups.
 *
 * @since 3.0.0
 * @version 4.21.2
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="amrlms-wrapper">
	<div class="al-user-groups al-item-list">

		<?php if ( $has_admin_groups ) : ?>
			<div class="al-item-list-group-leader al-group-list">
				<div class="al-section-heading">
					<h2><?php esc_html_e( 'Group Leader', 'amrlms' ); ?></h2>
				</div> <!--/.al-section-heading-->
				<div class="al-item-list-items">
					<?php
					foreach ( $admin_groups as $amrlms_group_id ) :

						if ( empty( $amrlms_group_id ) ) {
							continue;
						}

						$amrlms_group = get_post( $amrlms_group_id );

						if ( ! $amrlms_group || ! is_a( $amrlms_group, 'WP_POST' ) ) {
							continue;
						}

						amrlms_get_template_part(
							'shortcodes/groups/row.php',
							array(
								'group'   => $amrlms_group,
								'context' => 'admin-group',
							),
							true
						);

					endforeach;
					?>
				</div> <!--/.al-table-list-items-->
			</div> <!--/.al-table-list-->
			<?php
		endif;

		if ( $has_user_groups ) :
			?>
			<div class="al-item-list-group-leader al-group-list">
				<div class="al-item-list-group-leader">
					<div class="al-section-heading">
						<h2>
						<?php
						printf(
							// translators: group.
							esc_html_x( 'Assigned %s(s)', 'placeholder: group', 'amrlms' ),
							amrlms_get_custom_label( 'group' )
						)
						?>
						</h2>
					</div>
					<div class="al-item-list-items">
						<?php
						foreach ( $user_groups as $amrlms_group_id ) :

							if ( empty( $amrlms_group_id ) ) {
								continue;
							}

							$amrlms_group = get_post( $amrlms_group_id );

							if ( ! $amrlms_group || ! is_a( $amrlms_group, 'WP_POST' ) ) {
								continue;
							}

							amrlms_get_template_part(
								'shortcodes/groups/row.php',
								array(
									'group'   => $amrlms_group,
									'context' => 'user-group',
								),
								true
							);

						endforeach;
						?>
					</div> <!--/.al-table-list-items-->
				</div> <!--/.al-table-list-->
			</div>
		<?php endif; ?>
	</div>
</div>
