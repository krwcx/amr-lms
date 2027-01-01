<?php
/**
 * AmrLms AL30 Displays a group row.
 *
 * @since 3.0.0
 * @version 4.21.4
 *
 * @var WP_Post $group   The group post object.
 * @var string  $context The context of the group row. Available contexts are: 'admin-group', 'user-group'. Available since v4.21.2.
 *
 * @package AmrLms\Templates\AL30
 */

$context_class_suffix = $context ? '-' . $context : '';

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$has_content = ( empty( $group->post_content ) ? false : true ); ?>

<div class="al-item-list-item al-expandable al-item-group-item" id="<?php echo esc_attr( 'al-expand-' . $group->ID . $context_class_suffix ); ?>">
	<div class="al-item-list-item-preview al-group-row">
		<?php if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Groups_CPT', 'public' ) === 'yes' ) { ?>
			<a href="<?php echo esc_url( get_the_permalink( $group->ID ) ); ?>" class="al-item-name">
			<span class="al-item-name"><?php echo esc_html( get_the_title( $group->ID ) ); ?></span></a>
			<?php
		} else {
			echo esc_html( get_the_title( $group->ID ) );
		}
		?>
		<?php if ( $has_content ) : ?>
			<div class="al-item-details">
				<button
					aria-controls="<?php echo esc_attr( 'al-group-list-item-' . $group->ID . $context_class_suffix . '-container' ); ?>"
					aria-expanded="false"
					class="al-expand-button al-button-alternate"
					data-al-expands="<?php echo esc_attr( 'al-group-list-item-' . $group->ID . $context_class_suffix . '-container' ); ?>"
					id="<?php echo esc_attr( 'al-expand-button-' . $group->ID . $context_class_suffix ); ?>"
				>
					<span class="al-icon-arrow-down al-icon al-primary-background"></span>
					<span class="al-text al-primary-color"><?php esc_html_e( 'Expand', 'amrlms' ); ?></span>

					<span class="screen-reader-text">
						<?php echo esc_html( get_the_title( $group->ID ) ); ?>
					</span>
				</button> <!--/.al-expand-button-->
			</div> <!--/.al-item-details-->
		<?php endif; ?>
	</div> <!--/.al-item-list-item-preview-->
	<?php if ( $has_content ) : ?>
		<div
			class="al-item-list-item-expanded"
			data-al-expand-id="<?php echo esc_attr( 'al-group-list-item-' . $group->ID . $context_class_suffix . '-container' ); ?>"
			id="<?php echo esc_attr( 'al-group-list-item-' . $group->ID . $context_class_suffix . '-container' ); ?>"
		>
			<div class="al-item-list-content">
				<?php
				amrlms_LMS::content_filter_control( false );

				/** This filter is documented in https://developer.wordpress.org/reference/hooks/the_content/ */
				$group_content = apply_filters( 'the_content', $group->post_content );
				$group_content = str_replace( ']]>', ']]&gt;', $group_content );
				echo $group_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Outputting HTML content

				amrlms_LMS::content_filter_control( true );
				?>
			</div>
		</div>
	<?php endif; ?>
</div> <!--/.al-table-list-item-->
